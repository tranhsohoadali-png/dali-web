<?php
namespace App\Services;

use App\Models\FuturesLenh;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Đồng bộ nhật ký lệnh với Binance USDⓈ-M bằng khóa API chỉ đọc.
 *
 * Cách làm: lấy mọi lần khớp lệnh (userTrades) của các cặp có hoạt động, đi từ một thời điểm vị thế bằng 0
 * rồi cộng dồn để dựng lại từng "chu kỳ vị thế" (mở → về 0). Mỗi chu kỳ là một lệnh trong app:
 * giá vào/ra = giá khớp bình quân, phí = phí thật, funding = FUNDING_FEE trong lúc giữ, lãi/lỗ = số Binance.
 *
 * Ghép với lệnh đã ghi trong app (cùng cặp, cùng hướng, giờ/giá/khối lượng gần nhau): lệnh ghép được giữ
 * setup, ghi chú, SL kế hoạch, lỗi đã khai; số liệu lấy theo Binance. Chu kỳ không ghép được là lệnh vào
 * thẳng trên sàn → thêm mới, đánh dấu vi phạm "không qua app" + các khóa đang có hiệu lực lúc vào.
 *
 * Lần đầu (hoặc đổi ngày bắt đầu) chỉ chạy XEM TRƯỚC trong transaction rồi hoàn tác; người dùng bấm Áp dụng mới ghi.
 * Cấu hình lưu ở admin_settings.key = futures_binance (khóa + secret mã hóa bằng APP_KEY, không gửi ra trình duyệt).
 */
class FuturesDongBo
{
    public const KHOA = 'futures_binance';
    public const NGOAI_APP = 'Vào lệnh thẳng trên Binance, không qua app';
    public const DOI_SL = 'Dời SL ra xa hơn kế hoạch';
    private const EPS = 1e-9;
    private const GIO_MS = 3600000;

    /** Quyền không được bật trên khóa (app chỉ đọc). */
    private const QUYEN_CAM = [
        'enableWithdrawals' => 'Rút tiền', 'enableInternalTransfer' => 'Chuyển tiền nội bộ',
        'permitsUniversalTransfer' => 'Chuyển tiền giữa các ví', 'enableFutures' => 'Giao dịch Futures',
        'enableSpotAndMarginTrading' => 'Giao dịch Spot & Margin', 'enableMargin' => 'Vay/trả Margin',
        'enableVanillaOptions' => 'Giao dịch Options', 'enablePortfolioMarginTrading' => 'Giao dịch Portfolio Margin',
        'enableFixApiTrade' => 'Giao dịch qua FIX API',
    ];

    /** Hàm tạo client — test thay bằng client giả. */
    public static ?\Closure $taoClient = null;

    public function __construct(private FuturesKyLuat $kl) {}

    // ───────────── Cấu hình ─────────────

    public function cauHinh(): array
    {
        return json_decode((string) DB::table('admin_settings')->where('key', self::KHOA)->value('value'), true) ?: [];
    }

    private function luuCauHinh(array $c): void
    {
        DB::table('admin_settings')->updateOrInsert(
            ['key' => self::KHOA],
            ['value' => json_encode($c, JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]
        );
    }

    private function sua(array $doi): void
    {
        $c = $this->cauHinh();
        if (!$c) return;
        $this->luuCauHinh(array_merge($c, $doi));
    }

    public function client(?array $c = null): ?BinanceFutures
    {
        $c ??= $this->cauHinh();
        if (empty($c['key']) || empty($c['secret'])) return null;
        try {
            $k = Crypt::decryptString($c['key']);
            $s = Crypt::decryptString($c['secret']);
        } catch (\Throwable $e) {
            return null;
        }
        return self::$taoClient ? (self::$taoClient)($k, $s) : new BinanceFutures($k, $s);
    }

    /** Trạng thái gửi cho trình duyệt — không có khóa, không có secret. */
    public function trangThai(): array
    {
        $c = $this->cauHinh();
        $co = !empty($c['key']);
        return [
            'co'        => $co,
            'hong'      => $co && !$this->client($c),
            'duoi'      => $c['duoi'] ?? null,
            'tu'        => $c['tu'] ?? null,
            'xac_nhan'  => (bool) ($c['xac_nhan'] ?? false),
            'luc'       => $c['luc'] ?? null,
            'so_du'     => $c['so_du'] ?? null,
            'so_du_luc' => $c['so_du_luc'] ?? null,
            'loi'       => $c['loi'] ?? null,
            'loi_luc'   => $c['loi_luc'] ?? null,
            'han_ip'    => (bool) ($c['han_ip'] ?? false),
            'tom_tat'   => $c['tom_tat'] ?? null,
        ];
    }

    /** IP công khai của máy chủ — để người dùng thêm vào danh sách IP của khóa. */
    public static function ipMayChu(): ?string
    {
        return Cache::remember('futures_bn_ip', 86400, function () {
            try {
                $ip = trim((string) Http::timeout(4)->get('https://api.ipify.org')->body());
                if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
            } catch (\Throwable $e) {
            }
            // Dự phòng: IP gắn trên máy chủ, nếu là IP công khai (VPS)
            $ip = $_SERVER['SERVER_ADDR'] ?? gethostbyname(gethostname());
            return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) ? $ip : null;
        });
    }

    /**
     * Kiểm khóa rồi lưu. Từ chối khóa có bất kỳ quyền giao dịch/chuyển/rút tiền nào.
     * @return string[] cảnh báo (không chặn)
     */
    public function ketNoi(string $key, string $secret, Carbon $tu): array
    {
        $cl = self::$taoClient ? (self::$taoClient)($key, $secret) : new BinanceFutures($key, $secret);
        $q = $cl->quyen();
        if (empty($q['enableReading'])) throw new BinanceLoi('Khóa chưa bật quyền đọc (Enable Reading). Bật quyền đó trên Binance rồi kết nối lại.');
        $cam = [];
        foreach (self::QUYEN_CAM as $k => $ten) if (!empty($q[$k])) $cam[] = $ten;
        if ($cam) {
            throw new BinanceLoi('Khóa này đang bật quyền: ' . implode(', ', $cam) . '. App chỉ cần quyền đọc — trên Binance vào Quản lý API › Chỉnh sửa hạn chế, bỏ các quyền trên, chỉ giữ "Enable Reading", lưu rồi kết nối lại.');
        }
        try {
            $soDu = $cl->soDu();
        } catch (BinanceLoi $e) {
            if ($e->maBinance === -2015 || $e->maHttp === 401) {
                throw new BinanceLoi('Khóa đúng nhưng không đọc được ví Futures. Khóa tạo trước khi mở tài khoản Futures sẽ không dùng được — tạo khóa mới (chỉ bật Enable Reading).', $e->maHttp, $e->maBinance);
            }
            throw $e;
        }
        $cu = $this->cauHinh();
        $this->luuCauHinh([
            'key'       => Crypt::encryptString($key),
            'secret'    => Crypt::encryptString($secret),
            'duoi'      => substr($key, -4),
            'tu'        => $tu->toIso8601String(),
            'xac_nhan'  => false,
            'moc'       => null,
            'han_ip'    => !empty($q['ipRestrict']),
            'ket_noi_luc' => now()->toIso8601String(),
            'so_du'     => self::tongSoDu($soDu),
            'so_du_luc' => now()->toIso8601String(),
            'bo_qua'    => $cu['bo_qua'] ?? [],
        ]);
        return empty($q['ipRestrict'])
            ? ['Khóa chưa giới hạn IP. Nên vào Binance › Quản lý API, chọn "Chỉ IP tin cậy" và thêm IP máy chủ của web để an toàn hơn.']
            : [];
    }

    public function ngat(): void
    {
        DB::table('admin_settings')->where('key', self::KHOA)->delete();
    }

    /** Lệnh lấy từ Binance bị xóa: ghi nhớ để lần đồng bộ sau không thêm lại. */
    public function boQua(string $bnMa): void
    {
        $c = $this->cauHinh();
        if (!$c) return;
        $c['bo_qua'] = array_values(array_unique(array_merge($c['bo_qua'] ?? [], [$bnMa])));
        $this->luuCauHinh($c);
    }

    private static function tongSoDu(array $ds): ?float
    {
        $t = null;
        foreach ($ds as $x) if (in_array($x['asset'] ?? '', ['USDT', 'USDC'], true)) $t = ($t ?? 0) + (float) ($x['balance'] ?? 0);
        return $t === null ? null : round($t, 6);
    }

    // ───────────── Đồng bộ ─────────────

    /**
     * @param bool $apDung false = xem trước (không ghi gì)
     * @return array{them: array, cap_nhat: array, khong_thay: array, canh_bao: array, giu: int, so_du: ?float}
     */
    public function chay(bool $apDung): array
    {
        $c = $this->cauHinh();
        $cl = $this->client($c);
        if (!$cl) throw new BinanceLoi(empty($c) ? 'Chưa kết nối Binance.' : 'Khóa đã lưu không đọc được (máy chủ đổi APP_KEY?) — kết nối lại.');
        $khoa = Cache::lock('futures_bn_dong_bo', 240);
        if (!$khoa->get()) throw new BinanceLoi('Đang đồng bộ ở một cửa sổ khác — đợi vài giây.');
        @set_time_limit(180);
        try {
            $kq = $this->chayTrong($cl, $c, $apDung);
        } catch (BinanceLoi $e) {
            if ($apDung) $this->sua(['loi' => $e->getMessage(), 'loi_luc' => now()->toIso8601String()]);
            throw $e;
        } finally {
            $khoa->release();
        }
        return $kq;
    }

    private function chayTrong(BinanceFutures $cl, array $c, bool $apDung): array
    {
        $qt   = $this->kl->quyTac()['qt'];
        $now  = $cl->gioMs();
        $sau  = $now - BinanceFutures::LICH_SU_MS;            // Binance chỉ giữ 3 tháng lịch sử khớp lệnh
        $tuMs = max($sau, Carbon::parse($c['tu'] ?? now()->subDays(30))->getTimestampMs());
        $tang = $apDung && !empty($c['xac_nhan']) && !empty($c['moc']);
        $batDau = $tang ? max($tuMs, (int) $c['moc'] - 6 * self::GIO_MS) : $tuMs;
        $canhBao = [];

        // ── 1. Lấy dữ liệu (chưa đụng tới CSDL) ──
        $viThe  = $cl->viThe();
        $cfg    = collect($cl->cauHinh())->keyBy('symbol');
        $cho    = $cl->lenhCho();
        $thu    = $cl->thuNhap($batDau, $now);
        $soDu   = self::tongSoDu($cl->soDu());

        $hien = [];   // "SYM:SIDE" => ['amt' => có dấu, 'entry' => giá vào Binance]
        foreach ($viThe as $v) {
            $amt = (float) ($v['positionAmt'] ?? 0);
            if (abs($amt) < self::EPS) continue;
            $side = $v['positionSide'] ?? 'BOTH';
            $hien[$v['symbol'] . ':' . $side] = ['amt' => $side === 'LONG' ? abs($amt) : ($side === 'SHORT' ? -abs($amt) : $amt), 'entry' => (float) ($v['entryPrice'] ?? 0)];
        }
        $syms = [];
        foreach ($thu as $x) if (in_array($x['incomeType'] ?? '', ['REALIZED_PNL', 'COMMISSION', 'FUNDING_FEE'], true) && !empty($x['symbol'])) $syms[$x['symbol']] = 1;
        foreach (array_keys($hien) as $g) $syms[explode(':', $g)[0]] = 1;
        foreach (FuturesLenh::whereNotNull('bn_ma')->where('trang_thai', 'mo')->pluck('bn_ma') as $m) $syms[explode(':', $m)[0]] = 1;
        $syms = array_keys($syms);
        sort($syms);

        $bnb = null;
        $doiPhi = function (array $f) use ($cl, &$bnb): float {
            $a = $f['commissionAsset'] ?? 'USDT';
            $c = (float) ($f['commission'] ?? 0);
            if ($c == 0.0 || in_array($a, ['USDT', 'USDC', 'FDUSD', 'BUSD'], true)) return $c;
            if ($a === 'BNB') { $bnb ??= $cl->gia('BNBUSDT') ?? 0.0; return $c * $bnb; }
            return $c * ($cl->gia($a . 'USDT') ?? 0.0);
        };

        $chuKy = [];
        $fund = [];   // sym => [[time, income]]
        foreach ($thu as $x) if (($x['incomeType'] ?? '') === 'FUNDING_FEE') $fund[$x['symbol']][] = [(int) $x['time'], (float) $x['income']];
        foreach ($syms as $sym) {
            $a = $batDau;
            $fills = $cl->khop($sym, $a, $now);
            // Lùi dần từng 7 ngày tới khi mọi phía của cặp này bằng 0 ở điểm bắt đầu
            for ($vong = 0; $vong < 14; $vong++) {
                $p0 = self::viTheDau($sym, $fills, $hien);
                if (!array_filter($p0, fn ($p) => abs($p) > self::EPS) || $a <= $sau) break;
                $b = max($sau, $a - BinanceFutures::CUA_SO_MS);
                $fills = array_merge($cl->khop($sym, $b, $a - 1), $fills);
                $a = $b;
            }
            if ($a < $batDau) foreach ($cl->thuNhap($a, $batDau - 1, $sym, 'FUNDING_FEE') as $x) $fund[$sym][] = [(int) $x['time'], (float) $x['income']];
            $p0 = self::viTheDau($sym, $fills, $hien);
            foreach (self::dungChuKy($sym, $fills, $p0, $doiPhi) as $ck) {
                $g = $ck['symbol'] . ':' . $ck['side'];
                if ($ck['mo_cua']) {
                    if (!isset($hien[$g])) { $canhBao[] = "{$sym}: dữ liệu khớp lệnh không khớp vị thế hiện tại — bỏ qua chu kỳ mở dở."; continue; }
                    if (abs(abs($ck['pos']) - abs($hien[$g]['amt'])) > 1e-6) $canhBao[] = "{$sym}: khối lượng tính từ lịch sử lệch với vị thế trên sàn — dùng số trên sàn.";
                } elseif ($ck['thieu_dau']) {
                    continue; // mở trước giới hạn 3 tháng, không dựng lại được
                }
                $chuKy[] = $ck;
            }
        }
        // Vị thế đang mở nhưng không thấy lệnh khớp nào trong 3 tháng (rất hiếm): vẫn hiện như lệnh mở
        foreach ($hien as $g => $h) {
            if (collect($chuKy)->contains(fn ($ck) => $ck['mo_cua'] && $ck['symbol'] . ':' . $ck['side'] === $g)) continue;
            [$sym, $side] = explode(':', $g);
            $canhBao[] = "{$sym}: không tìm thấy lịch sử khớp của vị thế đang mở (quá 3 tháng?) — lấy theo vị thế hiện tại.";
            $chuKy[] = ['ma' => "{$g}:vt", 'symbol' => $sym, 'side' => $side, 'dir' => $h['amt'] > 0 ? 1 : -1, 'mo' => $now, 'dong' => null,
                'qVao' => abs($h['amt']), 'vVao' => abs($h['amt']) * $h['entry'], 'qRa' => 0, 'vRa' => 0, 'phi' => 0, 'rp' => 0, 'pos' => $h['amt'], 'mo_cua' => true, 'thieu_dau' => true];
        }
        // Funding: mỗi khoản thuộc chu kỳ đang giữ lúc đó; mở cả Long lẫn Short (hedge) thì chia theo khối lượng
        foreach ($chuKy as &$ck) $ck['funding'] = 0.0;
        unset($ck);
        foreach ($fund as $sym => $ds) {
            foreach ($ds as [$t, $v]) {
                $idx = [];
                foreach ($chuKy as $i => $ck) if ($ck['symbol'] === $sym && $t >= $ck['mo'] && $t <= ($ck['dong'] ?? $now)) $idx[$i] = $ck['mo_cua'] ? abs($ck['pos']) : $ck['qVao'];
                $tong = array_sum($idx);
                foreach ($idx as $i => $q) $chuKy[$i]['funding'] += $tong > 0 ? $v * $q / $tong : $v / count($idx);
            }
        }
        foreach ($chuKy as &$ck) {
            if ($ck['mo_cua']) {
                $h = $hien[$ck['symbol'] . ':' . $ck['side']];
                $ck['qty'] = abs($h['amt']);
                $ck['vao'] = $h['entry'] > 0 ? $h['entry'] : $ck['vVao'] / max(self::EPS, $ck['qVao']);
                [$ck['sl'], $ck['tp']] = self::slTp($ck, $cho);
            }
            $ck['lev'] = (int) ($cfg[$ck['symbol']]['leverage'] ?? 0);
        }
        unset($ck);
        usort($chuKy, fn ($x, $y) => [$x['mo'], $x['ma']] <=> [$y['mo'], $y['ma']]);

        // ── 2. Ghi vào CSDL (xem trước: hoàn tác ở cuối) ──
        DB::beginTransaction();
        try {
            $kq = $this->ghi($chuKy, $qt, $tuMs, $c['bo_qua'] ?? [], !$tang);
            $kq['canh_bao'] = array_values(array_unique($canhBao));
            $kq['so_du'] = $soDu;
            if ($apDung) DB::commit(); else DB::rollBack();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        if ($apDung) {
            $this->sua([
                'xac_nhan' => true, 'moc' => $now, 'luc' => now()->toIso8601String(),
                'so_du' => $soDu, 'so_du_luc' => now()->toIso8601String(), 'loi' => null, 'loi_luc' => null,
                'tom_tat' => ['them' => count($kq['them']), 'cap_nhat' => count($kq['cap_nhat']), 'khong_thay' => count($kq['khong_thay'])],
            ]);
        }
        return $kq;
    }

    /** Vị thế (có dấu) ở trước lần khớp đầu tiên, mỗi phía của cặp: vị thế hiện tại − tổng thay đổi. */
    private static function viTheDau(string $sym, array $fills, array $hien): array
    {
        $p = [];
        foreach ($hien as $g => $h) if (str_starts_with($g, $sym . ':')) $p[explode(':', $g)[1]] = $h['amt'];
        foreach ($fills as $f) {
            $s = $f['positionSide'] ?? 'BOTH';
            $p[$s] = round(($p[$s] ?? 0) - self::delta($f), 10);
        }
        return $p;
    }

    private static function delta(array $f): float
    {
        return ($f['side'] ?? '') === 'BUY' ? (float) $f['qty'] : -(float) $f['qty'];
    }

    /**
     * Dựng chu kỳ vị thế từ chuỗi khớp lệnh của một cặp. One-way (BOTH): một lần khớp có thể vừa đóng vừa
     * mở ngược chiều → tách làm hai, lãi/lỗ chốt thuộc phần đóng, phí chia theo khối lượng.
     */
    private static function dungChuKy(string $sym, array $fills, array $p0, \Closure $doiPhi): array
    {
        usort($fills, fn ($a, $b) => [(int) $a['time'], (int) $a['id']] <=> [(int) $b['time'], (int) $b['id']]);
        $nhom = [];
        foreach ($fills as $f) $nhom[$f['positionSide'] ?? 'BOTH'][] = $f;
        foreach ($p0 as $s => $p) $nhom[$s] ??= [];
        $xong = [];
        foreach ($nhom as $side => $ds) {
            $pos = round($p0[$side] ?? 0, 10);
            $cur = null;
            $moi = function (string $ma, int $dir, int $t, bool $thieu = false) use ($sym, $side) {
                return ['ma' => $ma, 'symbol' => $sym, 'side' => $side, 'dir' => $dir, 'mo' => $t, 'dong' => null,
                    'qVao' => 0.0, 'vVao' => 0.0, 'qRa' => 0.0, 'vRa' => 0.0, 'phi' => 0.0, 'rp' => 0.0, 'pos' => 0.0, 'mo_cua' => true, 'thieu_dau' => $thieu];
            };
            if (abs($pos) > self::EPS) $cur = $moi("{$sym}:{$side}:dau", $pos > 0 ? 1 : -1, $ds ? (int) $ds[0]['time'] : 0, true);
            foreach ($ds as $f) {
                $q = (float) $f['qty'];
                if ($q <= 0) continue;
                $d = self::delta($f);
                $gia = (float) $f['price'];
                $phi = $doiPhi($f);
                $t = (int) $f['time'];
                if (abs($pos) <= self::EPS) {
                    $pos = 0.0;
                    $cur = $moi("{$sym}:{$side}:{$f['id']}", $d > 0 ? 1 : -1, $t);
                }
                if (($d > 0) === ($pos > 0) || abs($pos) <= self::EPS) {
                    $cur['qVao'] += $q; $cur['vVao'] += $q * $gia; $cur['phi'] += $phi;
                    $pos = round($pos + $d, 10);
                    $cur['pos'] = $pos;
                    continue;
                }
                $qDong = min($q, abs($pos));
                $ti = $qDong / $q;
                $cur['qRa'] += $qDong; $cur['vRa'] += $qDong * $gia; $cur['phi'] += $phi * $ti; $cur['rp'] += (float) ($f['realizedPnl'] ?? 0);
                $pos = round($pos + ($d > 0 ? $qDong : -$qDong), 10);
                $cur['pos'] = $pos;
                if (abs($pos) <= self::EPS) {
                    $pos = 0.0;
                    $cur['mo_cua'] = false;
                    $cur['dong'] = $t;
                    $xong[] = $cur;
                    $cur = null;
                }
                $con = round($q - $qDong, 10);
                if ($con > self::EPS) {
                    $cur = $moi("{$sym}:{$side}:{$f['id']}b", $d > 0 ? 1 : -1, $t);
                    $cur['qVao'] = $con; $cur['vVao'] = $con * $gia; $cur['phi'] = $phi * (1 - $ti);
                    $pos = $d > 0 ? $con : -$con;
                    $cur['pos'] = $pos;
                }
            }
            if ($cur) $xong[] = $cur;
        }
        return $xong;
    }

    /** SL/TP đang treo trên sàn cho vị thế mở: lệnh thường + lệnh điều kiện (Algo). */
    private static function slTp(array $ck, array $cho): array
    {
        $long = $ck['dir'] > 0;
        $dongBen = $long ? 'SELL' : 'BUY';
        $sl = [];
        $tp = [];
        $hop = fn ($o) => ($o['symbol'] ?? '') === $ck['symbol'] && ($o['side'] ?? '') === $dongBen
            && in_array($o['positionSide'] ?? 'BOTH', [$ck['side'], 'BOTH'], true);
        foreach ($cho['thuong'] ?? [] as $o) {
            if (!$hop($o)) continue;
            $p = (float) ($o['stopPrice'] ?? 0);
            if ($p <= 0) continue;
            $loai = $o['type'] ?? $o['origType'] ?? '';
            if (in_array($loai, ['STOP_MARKET', 'STOP'], true)) $sl[] = $p;
            elseif (in_array($loai, ['TAKE_PROFIT_MARKET', 'TAKE_PROFIT'], true)) $tp[] = $p;
        }
        foreach ($cho['algo'] ?? [] as $o) {
            if (!$hop($o)) continue;
            $loai = $o['orderType'] ?? '';
            $p = (float) ($o['triggerPrice'] ?? 0);
            if ($p > 0 && in_array($loai, ['STOP_MARKET', 'STOP'], true)) $sl[] = $p;
            elseif ($p > 0 && in_array($loai, ['TAKE_PROFIT_MARKET', 'TAKE_PROFIT'], true)) $tp[] = $p;
            if ((float) ($o['slTriggerPrice'] ?? 0) > 0) $sl[] = (float) $o['slTriggerPrice'];
            if ((float) ($o['tpTriggerPrice'] ?? 0) > 0) $tp[] = (float) $o['tpTriggerPrice'];
        }
        // Nhiều lệnh: SL gần giá nhất (chốt chặn đầu tiên), TP gần nhất
        return [
            $sl ? ($long ? max($sl) : min($sl)) : null,
            $tp ? ($long ? min($tp) : max($tp)) : null,
        ];
    }

    private static function gio(int $ms): Carbon
    {
        return Carbon::createFromTimestampMs($ms)->setTimezone(config('app.timezone'));
    }

    /** Ghép + ghi từng chu kỳ. Gọi trong transaction. */
    private function ghi(array $chuKy, array $qt, int $tuMs, array $boQua, bool $daDu): array
    {
        $daLink = FuturesLenh::whereNotNull('bn_ma')->get()->keyBy('bn_ma');
        $tuDo = FuturesLenh::whereNull('bn_ma')->orderBy('mo_luc')->get()->keyBy('id');
        $them = $capNhat = [];
        $giu = 0;
        $moSan = [];   // nhóm "SYM:huong" đang mở trên sàn
        // Ghép trước: vị thế đang mở nhận lệnh đang mở trong app trước, rồi tới các chu kỳ đã đóng theo thời gian
        $gan = [];
        $thuTu = array_merge(array_filter($chuKy, fn ($ck) => $ck['mo_cua']), array_filter($chuKy, fn ($ck) => !$ck['mo_cua']));
        foreach ($thuTu as $ck) {
            $huong = $ck['dir'] > 0 ? 'long' : 'short';
            if ($ck['mo_cua']) $moSan[FuturesLenh::chuanCap($ck['symbol']) . ':' . $huong] = true;
            if (in_array($ck['ma'], $boQua, true)) continue;
            $l = $daLink[$ck['ma']] ?? $this->timKhop($ck, $huong, $tuDo);
            if ($l) $tuDo->forget($l->id);
            $gan[$ck['ma']] = $l;
        }
        foreach ($chuKy as $ck) {
            if (!array_key_exists($ck['ma'], $gan)) continue;       // bị bỏ qua (đã xóa trước đó)
            $huong = $ck['dir'] > 0 ? 'long' : 'short';
            $l = $gan[$ck['ma']];
            if (!$l && !$ck['mo_cua'] && $ck['mo'] < $tuMs) continue; // trước ngày bắt đầu đồng bộ: không lấy
            if ($l) {
                $truoc = $l->only(['gia_vao', 'so_luong', 'gia_ra', 'pnl', 'trang_thai', 'sl', 'funding']);
                $this->apChuKy($l, $ck, $qt, false);
                $thay = self::soSanh($truoc, $l);
                $l->save();
                if ($thay) $capNhat[] = self::tomLenh($l) + ['thay' => $thay];
                else $giu++;
            } else {
                $l = new FuturesLenh(['symbol' => FuturesLenh::chuanCap($ck['symbol']), 'huong' => $huong, 'nguon' => 'binance']);
                $this->apChuKy($l, $ck, $qt, true);
                $l->save();
                $them[] = self::tomLenh($l);
            }
        }
        $khongThay = [];
        foreach ($tuDo as $l) {
            if ($l->trang_thai === 'mo' && empty($moSan[$l->symbol . ':' . $l->huong])) {
                $khongThay[] = self::tomLenh($l) + ['ly' => 'Đang mở trong app nhưng trên Binance không có vị thế này'];
            } elseif ($daDu && $l->trang_thai === 'dong' && $l->mo_luc && $l->mo_luc->getTimestampMs() >= $tuMs) {
                $khongThay[] = self::tomLenh($l) + ['ly' => 'Ghi trong app nhưng không thấy lệnh tương ứng trên Binance'];
            }
        }
        return ['them' => $them, 'cap_nhat' => $capNhat, 'khong_thay' => $khongThay, 'giu' => $giu];
    }

    /**
     * Tìm lệnh ghi tay ứng với một chu kỳ Binance. Vòng 1: giờ mở lệch ≤ 12 giờ, giá vào lệch ≤ 1,5%,
     * khối lượng gấp/chia ≤ 2 lần. Vòng 2 (ghi tay sai giờ): trong ±7 ngày, giá vào và giá ra lệch ≤ 0,3%,
     * khối lượng lệch ≤ 25%. Lấy ứng viên gần nhất.
     */
    private function timKhop(array $ck, string $huong, Collection $tuDo): ?FuturesLenh
    {
        $ung = $tuDo->filter(fn ($l) => $l->symbol === FuturesLenh::chuanCap($ck['symbol']) && $l->huong === $huong);
        if ($ung->isEmpty()) return null;
        $mo = $ck['mo'];
        $vao = $ck['mo_cua'] ? $ck['vao'] : $ck['vVao'] / max(self::EPS, $ck['qVao']);
        $ra = !$ck['mo_cua'] && $ck['qRa'] > 0 ? $ck['vRa'] / $ck['qRa'] : null;
        $qty = $ck['mo_cua'] ? $ck['qty'] : $ck['qVao'];
        if ($ck['mo_cua']) {
            return $ung->filter(fn ($l) => $l->trang_thai === 'mo')
                ->sortBy(fn ($l) => abs($l->mo_luc->getTimestampMs() - $mo))->first();
        }
        $tot = null;
        $diemTot = INF;
        foreach ($ung as $l) {
            $dt = abs($l->mo_luc->getTimestampMs() - $mo) / self::GIO_MS;
            $dVao = abs($l->gia_vao - $vao) / $vao * 100;
            $tl = $qty > 0 && $l->so_luong > 0 ? $l->so_luong / $qty : 0;
            if ($tl <= 0) continue;
            $dRa = $ra && $l->gia_ra ? abs($l->gia_ra - $ra) / $ra * 100 : null;
            if ($l->trang_thai === 'mo' && $l->mo_luc->getTimestampMs() > $ck['dong'] + 300000) continue;
            $vong1 = $dt <= 12 && $dVao <= 1.5 && $tl >= 0.5 && $tl <= 2;
            $vong2 = $l->trang_thai === 'dong' && $dt <= 168 && $dVao <= 0.3 && $dRa !== null && $dRa <= 0.3 && $tl >= 0.8 && $tl <= 1.25;
            if (!$vong1 && !$vong2) continue;
            $diem = ($vong1 ? $dt : 12 + $dt / 24) + $dVao * 2 + abs(log($tl)) * 2 + ($dRa ?? 0) * 2;
            if ($diem < $diemTot) { $diemTot = $diem; $tot = $l; }
        }
        return $tot;
    }

    /** Ghi số liệu Binance vào lệnh. Lệnh ghép được giữ setup, ghi chú, SL/TP kế hoạch, lỗi đã khai. */
    private function apChuKy(FuturesLenh $l, array $ck, array $qt, bool $moi): void
    {
        $long = $ck['dir'] > 0;
        $moLuc = self::gio($ck['mo']);
        $l->mo_luc = $moLuc;
        $l->bn_ma = $ck['ma'];
        $l->bn_luc = now();
        if ($ck['lev'] > 0 && ($moi || $ck['mo_cua'] || !$l->don_bay)) $l->don_bay = $ck['lev'];
        $l->don_bay = max(1, (int) ($l->don_bay ?: 1));
        $viPham = $l->vi_pham ?? [];
        if ($ck['mo_cua']) {
            $l->gia_vao = round($ck['vao'], 10);
            $l->so_luong = round($ck['qty'], 10);
            $bnSl = $ck['sl'];
            if ($l->sl === null) $l->sl = $bnSl;
            elseif ($bnSl !== null && ($long ? $bnSl < $l->sl * 0.9995 : $bnSl > $l->sl * 1.0005)) $viPham[] = self::DOI_SL;
            if ($l->tp === null) $l->tp = $ck['tp'];
        } else {
            $l->gia_vao = round($ck['vVao'] / $ck['qVao'], 10);
            $l->so_luong = round($ck['qVao'], 10);
        }
        $slDung = $l->sl !== null && ($long ? $l->sl < $l->gia_vao : $l->sl > $l->gia_vao);
        $l->rui_ro = $slDung ? round(FuturesKyLuat::ruiRo($l->gia_vao, $l->sl, $l->so_luong, $qt['phi_taker']), 6) : null;

        if ($moi) {
            $viPham = array_merge([self::NGOAI_APP], $this->viPhamLucVao($qt, $moLuc, $l->don_bay));
            if ($ck['mo_cua'] && $l->sl === null) $viPham[] = 'Chưa đặt Stop Loss';
        }
        if ($ck['mo_cua']) {
            $l->fill(['trang_thai' => 'mo', 'gia_ra' => null, 'pnl' => null, 'r' => null, 'dong_luc' => null, 'phi' => 0, 'funding' => round($ck['funding'], 6)]);
        } else {
            $ra = $ck['vRa'] / $ck['qRa'];
            $phi = $ck['phi'];
            $fund = $ck['funding'];
            $thuc = $ck['rp'] - $phi + $fund;                       // lãi/lỗ ròng đúng như Binance
            $gia = ($long ? $ra - $l->gia_vao : $l->gia_vao - $ra) * $l->so_luong;
            // Giữ quy ước của app: chênh giá − phí + funding = lãi/lỗ ròng; phần lệch làm tròn dồn vào phí
            $phi = $gia + $fund - $thuc;
            if ($phi < 0) { $fund -= $phi; $phi = 0.0; }
            $l->fill([
                'trang_thai' => 'dong', 'gia_ra' => round($ra, 10), 'phi' => round($phi, 6), 'funding' => round($fund, 6),
                'pnl' => round($thuc, 6), 'r' => $l->rui_ro > 0 ? round($thuc / $l->rui_ro, 4) : null, 'dong_luc' => self::gio($ck['dong']),
            ]);
        }
        $l->vi_pham = array_values(array_unique($viPham));
    }

    /**
     * Nhập vị thế đã đóng chép từ trang "Lịch sử vị thế" của Binance (khi chưa kết nối khóa API).
     * Mỗi dòng: symbol, huong, don_bay, gia_vao, gia_ra, so_luong, pnl (= "Lãi lỗ ghi nhận": ròng, đã trừ phí
     * và funding), mo_luc, dong_luc (giờ Việt Nam). Ghi như lệnh đồng bộ vào thẳng trên sàn (nguon = binance,
     * vi phạm "không qua app" + khóa/đòn bẩy lúc vào) nhưng để trống bn_ma: khi kết nối khóa API sau này,
     * lần đồng bộ ghép đúng chu kỳ vào các lệnh này (timKhop) thay vì tạo trùng.
     * Bỏ qua dòng đã có trong nhật ký: cùng cặp/hướng, giờ mở lệch ≤ 5 phút và giá vào lệch ≤ 0,3%,
     * hoặc lệnh ghi tay mà lần đồng bộ cũng sẽ coi là lệnh này. Lệnh có sẵn không bị sửa.
     */
    public function nhapLichSu(array $ds): array
    {
        $qt = $this->kl->quyTac()['qt'];
        $tz = config('app.timezone');
        return DB::transaction(function () use ($ds, $qt, $tz) {
            $tatCa = FuturesLenh::orderBy('mo_luc')->get();
            $tuDo = $tatCa->whereNull('bn_ma')->keyBy('id');
            $moi = $trung = [];
            foreach ($ds as $r) {
                $sym = FuturesLenh::chuanCap($r['symbol'] ?? '');
                $huong = ($r['huong'] ?? '') === 'short' ? 'short' : 'long';
                $vao = (float) ($r['gia_vao'] ?? 0); $ra = (float) ($r['gia_ra'] ?? 0); $q = (float) ($r['so_luong'] ?? 0);
                $mo = Carbon::parse($r['mo_luc'], $tz);
                $dong = Carbon::parse($r['dong_luc'], $tz);
                if ($sym === '' || $vao <= 0 || $ra <= 0 || $q <= 0 || $dong < $mo || !is_numeric($r['pnl'] ?? null)) {
                    throw new \InvalidArgumentException('Dòng lịch sử Binance không hợp lệ: ' . json_encode($r));
                }
                $ck = ['symbol' => $sym, 'mo_cua' => false, 'mo' => $mo->getTimestampMs(), 'dong' => $dong->getTimestampMs(),
                    'vVao' => $vao * $q, 'qVao' => $q, 'vRa' => $ra * $q, 'qRa' => $q];
                $da = $tatCa->first(fn ($l) => $l->symbol === $sym && $l->huong === $huong
                        && abs($l->mo_luc->getTimestampMs() - $ck['mo']) <= 300000 && abs($l->gia_vao - $vao) / $vao <= 0.003)
                    ?? $this->timKhop($ck, $huong, $tuDo);
                if ($da) {
                    $tuDo->forget($da->id);
                    $trung[] = self::tomLenh($da);
                    continue;
                }
                $thuc = (float) $r['pnl'];
                $gia = ($huong === 'long' ? $ra - $vao : $vao - $ra) * $q;
                // Quy ước của app: chênh giá − phí + funding = lãi/lỗ ròng. Binance chỉ cho số ròng: phần chênh là phí (+ funding)
                $phi = $gia - $thuc;
                $fund = 0.0;
                if ($phi < 0) { $fund = -$phi; $phi = 0.0; }
                $l = new FuturesLenh([
                    'symbol' => $sym, 'huong' => $huong, 'nguon' => 'binance', 'trang_thai' => 'dong',
                    'gia_vao' => $vao, 'so_luong' => $q, 'don_bay' => max(1, (int) ($r['don_bay'] ?? 1)), 'gia_ra' => $ra,
                    'phi' => round($phi, 6), 'funding' => round($fund, 6), 'pnl' => round($thuc, 6), 'r' => null, 'rui_ro' => null,
                    'mo_luc' => $mo, 'dong_luc' => $dong, 'vi_pham' => [],
                ]);
                $l->save();
                $tatCa->push($l);
                $moi[] = $l;
            }
            // Vi phạm lúc vào tính sau khi đã có đủ các lệnh: số lệnh đang mở, khóa sau chuỗi thua… đúng theo thời gian
            foreach ($moi as $l) {
                $l->vi_pham = array_values(array_unique(array_merge([self::NGOAI_APP], $this->viPhamLucVao($qt, $l->mo_luc, $l->don_bay))));
                $l->save();
            }
            return ['them' => array_map(fn ($l) => self::tomLenh($l), $moi), 'trung' => $trung];
        });
    }

    /** Lệnh vào thẳng trên sàn: các khóa của app đang có hiệu lực lúc đó + giới hạn đòn bẩy/số lệnh mở. */
    private function viPhamLucVao(array $qt, Carbon $luc, int $lev): array
    {
        $v = [];
        foreach ($this->kl->trangThai($qt, $luc)['khoa'] as $k) if ($k['ma'] !== 'dang_mo') $v[] = $k['text'];
        $dangMo = FuturesLenh::where('mo_luc', '<', $luc)
            ->where(fn ($q) => $q->whereNull('dong_luc')->orWhere('dong_luc', '>', $luc))->count();
        if ($dangMo >= $qt['lenh_mo_max']) $v[] = "Đang mở {$dangMo} lệnh (tối đa {$qt['lenh_mo_max']})";
        if ($lev > $qt['don_bay_max']) $v[] = "Đòn bẩy {$lev}x vượt giới hạn {$qt['don_bay_max']}x";
        return $v;
    }

    private static function soSanh(array $t, FuturesLenh $l): array
    {
        $s = fn ($x) => FuturesKyLuat::so((float) $x);
        $lech = fn ($a, $b) => ($a === null) !== ($b === null) || ($a !== null && abs((float) $a - (float) $b) > max(1e-8, abs((float) $b) * 1e-6));
        $thay = [];
        if ($t['trang_thai'] !== $l->trang_thai) $thay[] = $l->trang_thai === 'dong' ? 'Đã đóng trên Binance' : 'Binance vẫn đang mở — mở lại';
        if ($lech($t['gia_vao'], $l->gia_vao)) $thay[] = 'Giá vào ' . $s($t['gia_vao']) . ' → ' . $s($l->gia_vao);
        if ($lech($t['so_luong'], $l->so_luong)) $thay[] = 'KL ' . rtrim(rtrim(number_format((float) $t['so_luong'], 8, ',', '.'), '0'), ',') . ' → ' . rtrim(rtrim(number_format($l->so_luong, 8, ',', '.'), '0'), ',');
        if ($l->trang_thai === 'dong' && $lech($t['gia_ra'], $l->gia_ra)) $thay[] = 'Giá ra ' . ($t['gia_ra'] === null ? '—' : $s($t['gia_ra'])) . ' → ' . $s($l->gia_ra);
        if ($l->trang_thai === 'dong' && $lech($t['pnl'], $l->pnl) && abs((float) $t['pnl'] - $l->pnl) >= 0.005) $thay[] = 'Lãi/lỗ ' . ($t['pnl'] === null ? '—' : $s($t['pnl'])) . ' → ' . $s($l->pnl);
        if ($t['sl'] === null && $l->sl !== null) $thay[] = 'Thêm SL ' . $s($l->sl) . ' (lệnh đang treo trên sàn)';
        if ($l->trang_thai === 'mo' && abs((float) $t['funding'] - (float) $l->funding) >= 0.005) $thay[] = 'Funding ' . $s($t['funding']) . ' → ' . $s($l->funding);
        return $thay;
    }

    private static function tomLenh(FuturesLenh $l): array
    {
        return [
            'id' => $l->id, 'symbol' => $l->symbol, 'huong' => $l->huong, 'trang_thai' => $l->trang_thai,
            'mo_luc' => $l->mo_luc?->toIso8601String(), 'dong_luc' => $l->dong_luc?->toIso8601String(),
            'so_luong' => $l->so_luong, 'gia_vao' => $l->gia_vao, 'gia_ra' => $l->gia_ra, 'pnl' => $l->pnl,
            'nguon' => $l->nguon, 'vi_pham' => $l->vi_pham ?? [],
        ];
    }
}
