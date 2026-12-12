<?php
namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Gọi API Binance USDⓈ-M Futures bằng khóa CHỈ ĐỌC. Lớp này chỉ có lệnh GET:
 * không đặt lệnh, không hủy lệnh, không chuyển/rút tiền.
 * Ký HMAC-SHA256 trên chuỗi tham số (timestamp + recvWindow), khóa gửi ở header X-MBX-APIKEY.
 * Lỗi trả về dạng BinanceLoi với câu tiếng Việt, không bao giờ chứa khóa.
 */
class BinanceFutures
{
    public const FAPI = 'https://fapi.binance.com';
    public const SAPI = 'https://api.binance.com';

    /** Địa chỉ API (đổi được qua BINANCE_FAPI_URL / BINANCE_SAPI_URL, ví dụ dùng testnet). */
    public static function fapi(): string { return rtrim((string) config('services.binance.fapi', self::FAPI), '/'); }
    public static function sapi(): string { return rtrim((string) config('services.binance.sapi', self::SAPI), '/'); }

    /** userTrades: mỗi lần hỏi tối đa 7 ngày; Binance chỉ giữ 3 tháng. */
    public const CUA_SO_MS = 7 * 86400000;
    public const LICH_SU_MS = 89 * 86400000;

    private ?int $lech = null; // giờ Binance − giờ máy chủ (ms)

    public function __construct(private string $key, private string $secret) {}

    /** Quyền của khóa (api.binance.com): enableReading, enableFutures, enableWithdrawals, ipRestrict… */
    public function quyen(): array
    {
        return $this->goi(self::sapi(), '/sapi/v1/account/apiRestrictions');
    }

    /** Số dư ví Futures theo từng tài sản (balance = số dư ví, chưa gồm lãi/lỗ chưa chốt). */
    public function soDu(): array
    {
        return $this->goi(self::fapi(), '/fapi/v3/balance');
    }

    /** Vị thế đang có (chỉ cặp có vị thế hoặc lệnh chờ). */
    public function viThe(): array
    {
        return $this->goi(self::fapi(), '/fapi/v3/positionRisk');
    }

    /** Đòn bẩy + chế độ ký quỹ hiện tại từng cặp. */
    public function cauHinh(): array
    {
        return $this->goi(self::fapi(), '/fapi/v1/symbolConfig');
    }

    /**
     * Lệnh chờ đang treo, gồm lệnh điều kiện (SL/TP) — từ 12/2025 Binance tách sang Algo Service.
     * @return array{thuong: array, algo: array}
     */
    public function lenhCho(): array
    {
        $thuong = $this->goi(self::fapi(), '/fapi/v1/openOrders');
        try {
            $algo = $this->goi(self::fapi(), '/fapi/v1/openAlgoOrders');
        } catch (BinanceLoi $e) {
            if ($e->maHttp === 451 || $e->maHttp === 401) throw $e;
            $algo = [];
        }
        return ['thuong' => $thuong, 'algo' => $algo];
    }

    /** Lịch sử thu/chi (REALIZED_PNL, COMMISSION, FUNDING_FEE, TRANSFER…) từ $tu tới $den (ms), tự lật trang. */
    public function thuNhap(int $tu, int $den, ?string $symbol = null, ?string $loai = null): array
    {
        $tat = [];
        for ($vong = 0; $vong < 60 && $tu <= $den; $vong++) {
            $p = array_filter(['symbol' => $symbol, 'incomeType' => $loai, 'startTime' => $tu, 'endTime' => $den, 'limit' => 1000], fn ($v) => $v !== null);
            $ds = $this->goi(self::fapi(), '/fapi/v1/income', $p);
            foreach ($ds as $x) $tat[($x['incomeType'] ?? '') . ':' . ($x['tranId'] ?? '') . ':' . ($x['time'] ?? '')] = $x;
            if (count($ds) < 1000) break;
            $cuoi = (int) end($ds)['time'];
            $tu = $cuoi > $tu ? $cuoi : $tu + 1; // cùng mốc giờ lặp lại: bản ghi trùng bị gộp theo khóa ở trên
        }
        $tat = array_values($tat);
        usort($tat, fn ($a, $b) => $a['time'] <=> $b['time']);
        return $tat;
    }

    /** Mọi lần khớp lệnh của một cặp từ $tu tới $den (ms), chia cửa sổ 7 ngày, cửa sổ đầy 1000 thì lật bằng fromId. */
    public function khop(string $symbol, int $tu, int $den): array
    {
        $tat = [];
        for ($a = $tu; $a <= $den; $a += self::CUA_SO_MS) {
            $b = min($den, $a + self::CUA_SO_MS - 1);
            $ds = $this->goi(self::fapi(), '/fapi/v1/userTrades', ['symbol' => $symbol, 'startTime' => $a, 'endTime' => $b, 'limit' => 1000]);
            foreach ($ds as $x) $tat[$x['id']] = $x;
            for ($vong = 0; count($ds) >= 1000 && $vong < 50; $vong++) {
                $ds = $this->goi(self::fapi(), '/fapi/v1/userTrades', ['symbol' => $symbol, 'fromId' => (int) end($ds)['id'] + 1, 'limit' => 1000]);
                $ds = array_values(array_filter($ds, fn ($x) => $x['time'] <= $b));
                foreach ($ds as $x) $tat[$x['id']] = $x;
            }
        }
        ksort($tat);
        return array_values($tat);
    }

    /** Giá hiện tại (công khai) — dùng quy đổi phí trả bằng BNB. */
    public function gia(string $symbol): ?float
    {
        try {
            $r = Http::timeout(8)->acceptJson()->get(self::fapi() . '/fapi/v1/ticker/price', ['symbol' => $symbol]);
            return $r->ok() ? (float) $r->json('price') : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function gioMs(): int
    {
        if ($this->lech === null) {
            $this->lech = 0;
            try {
                $r = Http::timeout(8)->acceptJson()->get(self::fapi() . '/fapi/v1/time');
                if ($r->ok() && $r->json('serverTime')) $this->lech = (int) $r->json('serverTime') - (int) floor(microtime(true) * 1000);
            } catch (\Throwable $e) {
            }
        }
        return (int) floor(microtime(true) * 1000) + $this->lech;
    }

    private function goi(string $goc, string $duong, array $p = [], bool $thuLai = true): array
    {
        $p['timestamp']  = $this->gioMs();
        $p['recvWindow'] = 10000;
        $qs = http_build_query($p, '', '&', PHP_QUERY_RFC3986);
        $qs .= '&signature=' . hash_hmac('sha256', $qs, $this->secret);
        try {
            $r = Http::timeout(20)->connectTimeout(8)->acceptJson()
                ->withHeaders(['X-MBX-APIKEY' => $this->key])
                ->get($goc . $duong . '?' . $qs);
        } catch (ConnectionException $e) {
            throw new BinanceLoi('Không kết nối được tới Binance (' . parse_url($goc, PHP_URL_HOST) . '). Thử lại sau ít phút.', 0, null);
        }
        if ($r->successful()) {
            $j = $r->json();
            return is_array($j) ? $j : [];
        }
        $ma = $r->json('code');
        if ($ma === -1021 && $thuLai) { // lệch giờ: lấy lại giờ Binance rồi thử một lần nữa
            $this->lech = null;
            return $this->goi($goc, $duong, array_diff_key($p, ['timestamp' => 1, 'recvWindow' => 1]), false);
        }
        throw new BinanceLoi(self::cauLoi($r->status(), is_int($ma) ? $ma : null, (string) $r->json('msg')), $r->status(), is_int($ma) ? $ma : null);
    }

    public static function cauLoi(int $http, ?int $ma, string $msg = ''): string
    {
        if ($http === 451 || stripos($msg, 'restricted location') !== false) {
            return 'Binance chặn máy chủ của web vì máy chủ đặt ở khu vực bị Binance hạn chế. Cần đổi máy chủ sang khu vực khác (ví dụ Singapore) mới đồng bộ được.';
        }
        if ($http === 418 || $http === 429) return 'Binance đang giới hạn số lần gọi. Đợi vài phút rồi đồng bộ lại.';
        return match ($ma) {
            -2014 => 'API Key không đúng định dạng — kiểm tra lại, chép đủ cả chuỗi.',
            -2015 => 'Binance từ chối khóa: API Key sai/đã xóa, hoặc khóa có giới hạn IP mà chưa thêm IP máy chủ của web.',
            -1022 => 'Secret Key không đúng (chữ ký sai) — chép lại Secret Key.',
            -1021 => 'Giờ máy chủ lệch với Binance — thử lại sau ít phút.',
            default => 'Binance báo lỗi' . ($ma ? " {$ma}" : '') . ($msg !== '' ? ': ' . mb_substr($msg, 0, 160) : " (HTTP {$http})") . '.',
        };
    }
}
