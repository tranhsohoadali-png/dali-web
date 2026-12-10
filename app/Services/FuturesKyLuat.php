<?php
namespace App\Services;

use App\Models\FuturesLenh;
use App\Models\FuturesNapRut;
use App\Models\FuturesPnlTruoc;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Kỷ luật giao dịch Binance Futures: quy tắc, trạng thái khóa trong ngày/tháng, kiểm lệnh mới, tính lãi/lỗ,
 * gộp lãi/lỗ trước đó (chép từ Binance) với nhật ký để lập kế hoạch dài hạn.
 * Tiền tính bằng USDT. Một "ngày giao dịch" bắt đầu lúc gio_chot giờ VN (mặc định 07:00 = 00:00 UTC,
 * trùng mốc "PNL hôm nay" của Binance).
 *
 * Nới lỏng quy tắc (tăng rủi ro, tăng lỗ ngày, bỏ bớt checklist, đổi giờ chốt…) KHÔNG có hiệu lực ngay:
 * phải chờ sang ngày giao dịch sau — chống "đang thua thì sửa luật". Siết chặt thì áp dụng ngay.
 * Trang admin dùng lại đúng các câu vi phạm này (JS kiểm trước, máy chủ kiểm lại khi ghi).
 */
class FuturesKyLuat
{
    public const KHOA_CAI_DAT = 'futures_quy_tac';

    /** Ký quỹ duy trì ước tính để tính giá thanh lý (bậc 1 phần lớn cặp USDT-M ~0,4–1%). */
    public const MMR = 0.005;

    /** MMR bậc 1 riêng từng cặp (BTCUSDT 0,4%: khớp giá thanh lý thật trên Binance). */
    public const MMR_RIENG = ['BTCUSDT' => 0.004];

    public const MAC_DINH = [
        'von'            => 1000,  // vốn gốc USDT (sửa khi nạp/rút)
        'rui_ro_lenh'    => 1,     // % vốn tối đa mất mỗi lệnh
        'lo_ngay'        => 3,     // % vốn đầu ngày: chạm thì khóa tới mai
        'lenh_ngay'      => 5,     // số lệnh mở tối đa mỗi ngày
        'lenh_mo_max'    => 2,     // số lệnh đang mở cùng lúc
        'don_bay_max'    => 10,
        'rr_min'         => 1.5,   // R:R tối thiểu (0 = không bắt buộc TP)
        'thua_lien_tiep' => 2,     // thua liên tiếp N lệnh thì nghỉ
        'nghi_phut'      => 60,
        'muc_tieu_ngay'  => 0,     // % lãi ngày: đạt thì dừng (0 = tắt)
        'lo_thang'       => 10,    // % vốn đầu tháng: chạm thì khóa tới tháng sau (0 = tắt)
        'gio_chot'       => 7,     // giờ VN bắt đầu ngày giao dịch (7 = giống Binance)
        'phi_taker'      => 0.05,  // % phí mỗi chiều (Binance USDT-M VIP0 taker)
        'ky_quy'         => 'cross', // chế độ ký quỹ trên Binance: cross (cả ví gánh) | isolated
        'checklist'      => [
            'Đúng setup trong kế hoạch giao dịch',
            'Đã xác định SL và TP trước khi vào',
            'Không vào lệnh để gỡ lệnh vừa thua',
            'Không đuổi giá vì sợ lỡ sóng (FOMO)',
            'Đã xem tin tức và giờ funding',
        ],
        'watchlist'      => ['BTCUSDT', 'ETHUSDT', 'SOLUSDT', 'BNBUSDT', 'XRPUSDT', 'DOGEUSDT', 'XAUUSDT', 'XAGUSDT'],
    ];

    /** +1: tăng là nới lỏng; -1: giảm là nới lỏng. */
    private const CHIEU_NOI = [
        'rui_ro_lenh' => 1, 'lo_ngay' => 1, 'lenh_ngay' => 1, 'lenh_mo_max' => 1,
        'don_bay_max' => 1, 'thua_lien_tiep' => 1, 'rr_min' => -1, 'nghi_phut' => -1,
    ];

    /** Lỗi có thể tự khai khi đóng lệnh (tính vào điểm kỷ luật). */
    public const VI_PHAM_DONG = [
        'Dời SL ra xa hơn kế hoạch',
        'Gồng lỗ quá SL',
        'Chốt non trước TP không theo kế hoạch',
        'Nhồi thêm vị thế ngoài kế hoạch',
        'Tăng đòn bẩy giữa lệnh',
    ];

    public const KHOA_KE_HOACH = 'futures_ke_hoach';

    /** @return array{qt: array, cho: ?array} quy tắc đang hiệu lực + thay đổi chờ áp dụng. */
    public function quyTac(): array
    {
        $raw = json_decode((string) DB::table('admin_settings')->where('key', self::KHOA_CAI_DAT)->value('value'), true) ?: [];
        $qt  = array_merge(self::MAC_DINH, $raw['qt'] ?? []);
        $cho = $raw['cho'] ?? null;
        if ($cho && now() >= Carbon::parse($cho['tu'], config('app.timezone'))) {
            $qt  = array_merge($qt, $cho['gia_tri']);
            $cho = null;
            $this->ghi($qt, null);
        }
        return ['qt' => $qt, 'cho' => $cho];
    }

    /** Lưu quy tắc mới: phần siết chặt áp dụng ngay, phần nới lỏng chờ sang ngày giao dịch sau. */
    public function luu(array $moi): array
    {
        $qt = $this->quyTac()['qt'];
        $ngay = [];
        $cho  = [];
        foreach ($moi as $k => $v) {
            if (!array_key_exists($k, self::MAC_DINH)) continue;
            if ($this->noiLong($k, $qt[$k], $v)) $cho[$k] = $v;
            else $ngay[$k] = $v;
        }
        $qt  = array_merge($qt, $ngay);
        $cho = $cho ? ['tu' => self::dauNgay(now(), (int) $qt['gio_chot'])->addDay()->toIso8601String(), 'gia_tri' => $cho] : null;
        $this->ghi($qt, $cho);
        return ['qt' => $qt, 'cho' => $cho];
    }

    public function noiLong(string $k, $cu, $moi): bool
    {
        if (isset(self::CHIEU_NOI[$k])) return ((float) $moi - (float) $cu) * self::CHIEU_NOI[$k] > 1e-9;
        if ($k === 'muc_tieu_ngay' || $k === 'lo_thang') return $cu > 0 && ($moi <= 0 || $moi > $cu);
        if ($k === 'gio_chot') return (int) $cu !== (int) $moi;
        if ($k === 'checklist') return count(array_diff((array) $cu, (array) $moi)) > 0;
        return false; // vốn, phí, watchlist: trung tính
    }

    private function ghi(array $qt, ?array $cho): void
    {
        DB::table('admin_settings')->updateOrInsert(
            ['key' => self::KHOA_CAI_DAT],
            ['value' => json_encode(['qt' => $qt, 'cho' => $cho], JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]
        );
    }

    /** Trạng thái vốn + các khóa đang có hiệu lực tại thời điểm $luc. */
    public function trangThai(array $qt, ?Carbon $luc = null): array
    {
        $luc   ??= now();
        $g       = (int) $qt['gio_chot'];
        $dau     = self::dauNgay($luc, $g);
        $mai     = $dau->copy()->addDay();
        $thang   = substr(self::ngayGd($luc, $g), 0, 7);
        $dauThang = Carbon::parse($thang . '-01', config('app.timezone'))->addHours($g);
        $daDong  = FuturesLenh::where('trang_thai', 'dong')->where('dong_luc', '<=', $luc)
            ->orderBy('dong_luc')->orderBy('id')->get(['id', 'pnl', 'dong_luc']);

        $tongPnl   = (float) $daDong->sum('pnl');
        $ngayNay   = self::ngayGd($luc, $g);
        // Có số "PNL hôm nay" chép từ Binance thì dùng số đó (+ lệnh đóng sau lúc chép), không thì cộng nhật ký
        $pnlHomNay = self::congKy(
            FuturesPnlTruoc::where('ky', 'ngay')->whereDate('ngay', $ngayNay)->get(),
            $daDong->filter(fn ($l) => $l->dong_luc >= $dau)
        );
        $moLenh    = FuturesLenh::where('trang_thai', 'mo')->get(['symbol', 'gia_vao', 'so_luong', 'don_bay', 'funding']);
        // Binance trừ phí mở vào số dư ví ngay khi vào lệnh và trừ/cộng funding mỗi kỳ; app chốt cả hai lúc đóng.
        // Trừ trước phí mở + funding của lệnh đang mở để Vốn hiện tại luôn khớp số dư ví trên sàn.
        $phiMo     = (float) $moLenh->sum(fn ($l) => $l->gia_vao * $l->so_luong) * $qt['phi_taker'] / 100;
        $fundMo    = (float) $moLenh->sum('funding');
        // Nạp/rút: cộng vào vốn ngay, nhưng hạn mức lỗ ngày/tháng chỉ tính tiền có từ đầu kỳ
        // (nạp thêm giữa ngày không nới được hạn mức lỗ hôm nay)
        $napRut    = FuturesNapRut::where('luc', '<=', $luc)->get(['loai', 'so_tien', 'luc']);
        $napRong   = (float) $napRut->sum(fn ($x) => $x->rong);
        $napTruoc  = fn (Carbon $moc) => (float) $napRut->filter(fn ($x) => $x->luc < $moc)->sum(fn ($x) => $x->rong);
        $vonChot   = $qt['von'] + $napRong + $tongPnl; // vốn theo lệnh đã chốt
        // Vốn đầu kỳ = vốn bây giờ − lãi/lỗ trong kỳ − nạp trong kỳ (cùng nguồn số với lãi/lỗ kỳ đó)
        $vonDau    = $vonChot - $pnlHomNay - ($napRong - $napTruoc($dau));
        if ($vonDau <= 0) $vonDau = $qt['von'] + $napTruoc($dau) + $tongPnl - (float) $daDong->filter(fn ($l) => $l->dong_luc >= $dau)->sum('pnl');
        $vonNay    = $vonChot - $phiMo + $fundMo;
        $lenhNay   = FuturesLenh::whereBetween('mo_luc', [$dau, $luc])->count();
        $dangMo    = $moLenh->count();

        $chuoi = 0;
        $thuaCuoi = null;
        foreach ($daDong->reverse() as $l) {
            if ($l->pnl >= 0) break;
            $chuoi++;
            $thuaCuoi ??= $l;
        }
        $nghiDen = null;
        if ($thuaCuoi && $chuoi >= $qt['thua_lien_tiep'] && $qt['nghi_phut'] > 0) {
            $den = $thuaCuoi->dong_luc->copy()->addMinutes((int) $qt['nghi_phut']);
            if ($den > $luc) $nghiDen = $den;
        }

        $gioiHanLo = $vonDau * $qt['lo_ngay'] / 100;
        $mucTieu   = $qt['muc_tieu_ngay'] > 0 ? $vonDau * $qt['muc_tieu_ngay'] / 100 : 0;
        $khoa = [];
        if ($pnlHomNay <= -$gioiHanLo) {
            $khoa[] = ['ma' => 'lo_ngay', 'text' => 'Đã chạm lỗ tối đa ngày (' . self::so($qt['lo_ngay']) . '% vốn) — nghỉ tới mai', 'den' => $mai->toIso8601String()];
        }
        if ($mucTieu > 0 && $pnlHomNay >= $mucTieu) {
            $khoa[] = ['ma' => 'muc_tieu', 'text' => 'Đã đạt mục tiêu lãi ngày — dừng, giữ thành quả', 'den' => $mai->toIso8601String()];
        }
        if ($lenhNay >= $qt['lenh_ngay']) {
            $khoa[] = ['ma' => 'lenh_ngay', 'text' => "Đã đủ {$qt['lenh_ngay']} lệnh hôm nay", 'den' => $mai->toIso8601String()];
        }
        if ($nghiDen) {
            $khoa[] = ['ma' => 'nghi', 'text' => "Thua {$chuoi} lệnh liên tiếp — nghỉ {$qt['nghi_phut']} phút", 'den' => $nghiDen->toIso8601String()];
        }
        $m = $this->daiHan($qt)['thang'][$thang] ?? [];
        $pnlThang = (float) (($m['usdm']['v'] ?? 0) + ($m['coinm']['v'] ?? 0));
        $vonDauThang = $vonChot - $pnlThang - ($napRong - $napTruoc($dauThang));
        if ($vonDauThang <= 0) $vonDauThang = $qt['von'] + $napTruoc($dauThang) + (float) $daDong->filter(fn ($l) => $l->dong_luc < $dauThang)->sum('pnl');
        $gioiHanThang = 0.0;
        if ($qt['lo_thang'] > 0) {
            $gioiHanThang = $vonDauThang * $qt['lo_thang'] / 100;
            if ($pnlThang <= -$gioiHanThang) {
                $khoa[] = ['ma' => 'lo_thang', 'text' => 'Đã chạm lỗ tối đa tháng (' . self::so($qt['lo_thang']) . '% vốn) — nghỉ tới tháng sau', 'den' => $dauThang->copy()->addMonthNoOverflow()->toIso8601String()];
            }
        }
        if ($dangMo >= $qt['lenh_mo_max']) {
            $khoa[] = ['ma' => 'dang_mo', 'text' => "Đang mở {$dangMo} lệnh (tối đa {$qt['lenh_mo_max']})", 'den' => null];
        }

        return [
            'von_goc'      => (float) $qt['von'] + $napRong, // tiền đã bỏ vào: ban đầu + nạp − rút
            'von_ban_dau'  => (float) $qt['von'],
            'nap_rong'     => round($napRong, 6),
            'nap_hom_nay'  => round($napRong - $napTruoc($dau), 6),
            'tong_pnl'     => round($tongPnl, 6),
            'phi_mo'       => round($phiMo, 6),
            'funding_mo'   => round($fundMo, 6),
            'ky_quy_mo'    => round((float) $moLenh->sum(fn ($l) => $l->gia_vao * $l->so_luong / max(1, $l->don_bay)), 6),
            'mm_mo'        => round((float) $moLenh->sum(fn ($l) => $l->gia_vao * $l->so_luong * self::mmr($l->symbol)), 6),
            'von_hien_tai' => round($vonNay, 6),
            'von_dau_ngay' => round($vonDau, 6),
            'pnl_hom_nay'  => round($pnlHomNay, 6),
            'gioi_han_lo'  => round($gioiHanLo, 6),
            'muc_tieu'     => round($mucTieu, 6),
            'lenh_hom_nay' => $lenhNay,
            'dang_mo'      => $dangMo,
            'chuoi_thua'   => $chuoi,
            'pnl_thang'    => round($pnlThang, 6),
            'von_dau_thang' => round($vonDauThang, 6),
            'gioi_han_thang' => round($gioiHanThang, 6),
            'dau_ngay'     => $dau->toIso8601String(),
            'khoa'         => $khoa,
            'luc'          => $luc->toIso8601String(),
        ];
    }

    /** Đầu ngày giao dịch chứa $luc (giờ app). */
    public static function dauNgay(Carbon $luc, int $g): Carbon
    {
        $d = $luc->copy()->setTimezone(config('app.timezone'));
        return $d->copy()->subHours($g)->startOfDay()->addHours($g);
    }

    /** Ngày giao dịch (Y-m-d) của một thời điểm: với giờ chốt 7 chính là ngày UTC như Binance. */
    public static function ngayGd(Carbon $luc, int $g): string
    {
        return $luc->copy()->setTimezone(config('app.timezone'))->subHours($g)->toDateString();
    }

    /**
     * Lãi/lỗ dài hạn gộp 2 nguồn. Theo ngày: số Binance (nếu có) ghi đè tổng nhật ký ngày đó.
     * Theo tháng: số tháng Binance (nếu có) ghi đè tổng các ngày. Trọn đời mỗi tài khoản = mốc gần nhất
     * + các ngày sau mốc (không có mốc: cộng mọi tháng). Nhật ký lệnh tính vào USDⓈ-M.
     * @return array{ngay: array, thang: array, tron_doi: array}  giá trị dạng ['v' => số, 'n' => nguồn]
     */
    public function daiHan(array $qt): array
    {
        $g = (int) $qt['gio_chot'];
        $rows = FuturesPnlTruoc::orderBy('ngay')->get();
        $dong = FuturesLenh::where('trang_thai', 'dong')->get(['pnl', 'dong_luc']);
        $ngay = [];
        foreach ($dong as $l) {
            $d = self::ngayGd($l->dong_luc, $g);
            $ngay[$d]['usdm'] ??= ['v' => 0.0, 'n' => 'nhat_ky'];
            $ngay[$d]['usdm']['v'] += $l->pnl;
        }
        foreach ($rows->where('ky', 'ngay') as $r) {
            $d = $r->ngay->toDateString();
            // Số Binance là ảnh chụp lúc chép: lệnh trong ngày đóng sau lúc đó vẫn được cộng thêm
            $sau = $r->loai === 'usdm' ? self::congSau($r, $dong->filter(fn ($l) => self::ngayGd($l->dong_luc, $g) === $d)) : 0.0;
            $ngay[$d][$r->loai] = ['v' => $r->so_tien + $sau, 'n' => 'binance', 'sau' => round($sau, 6)];
        }
        ksort($ngay);

        $thang = [];
        foreach ($ngay as $d => $ls) {
            foreach ($ls as $loai => $x) {
                $m = substr($d, 0, 7);
                if (!isset($thang[$m][$loai])) $thang[$m][$loai] = ['v' => 0.0, 'n' => $x['n']];
                elseif ($thang[$m][$loai]['n'] !== $x['n']) $thang[$m][$loai]['n'] = 'gop';
                $thang[$m][$loai]['v'] += $x['v'];
            }
        }
        foreach ($rows->where('ky', 'thang') as $r) {
            $m = $r->ngay->format('Y-m');
            $sau = $r->loai === 'usdm' ? self::congSau($r, $dong->filter(fn ($l) => substr(self::ngayGd($l->dong_luc, $g), 0, 7) === $m)) : 0.0;
            $thang[$m][$r->loai] = ['v' => $r->so_tien + $sau, 'n' => 'binance_thang', 'sau' => round($sau, 6)];
        }
        ksort($thang);

        $tronDoi = ['moc' => []];
        foreach (['usdm', 'coinm'] as $loai) {
            $moc = $rows->where('ky', 'tron_doi')->where('loai', $loai)->sortByDesc('ngay')->first();
            if (!$moc) {
                $tronDoi[$loai] = array_sum(array_map(fn ($ls) => $ls[$loai]['v'] ?? 0, $thang));
                continue;
            }
            $D = $moc->ngay->toDateString();
            $mD = substr($D, 0, 7);
            $sum = $moc->so_tien;
            foreach ($thang as $m => $ls) if ($m > $mD) $sum += $ls[$loai]['v'] ?? 0;
            foreach ($ngay as $d => $ls) if ($d > $D && substr($d, 0, 7) === $mD) $sum += $ls[$loai]['v'] ?? 0;
            $tronDoi[$loai] = $sum;
            $tronDoi['moc'][$loai] = ['so_tien' => $moc->so_tien, 'ngay' => $D];
        }
        $tronDoi['tong'] = $tronDoi['usdm'] + $tronDoi['coinm'];

        return ['ngay' => $ngay, 'thang' => $thang, 'tron_doi' => $tronDoi];
    }

    /** Lãi/lỗ một kỳ: có số Binance thì số đó + lệnh (USDⓈ-M) đóng sau lúc chép; không thì tổng nhật ký. */
    public static function congKy($rows, $lenh): float
    {
        if ($rows->isEmpty()) return (float) $lenh->sum('pnl');
        $u = $rows->firstWhere('loai', 'usdm');
        return (float) $rows->sum('so_tien') + ($u ? self::congSau($u, $lenh) : (float) $lenh->sum('pnl'));
    }

    /** Tổng lệnh đóng sau thời điểm chép số Binance $r. */
    private static function congSau(FuturesPnlTruoc $r, $lenh): float
    {
        $moc = $r->updated_at ?? $r->created_at;
        return $moc ? (float) $lenh->filter(fn ($l) => $l->dong_luc > $moc)->sum('pnl') : 0.0;
    }

    public function keHoach(): array
    {
        $raw = json_decode((string) DB::table('admin_settings')->where('key', self::KHOA_KE_HOACH)->value('value'), true) ?: [];
        return array_merge(['bat_dau' => now()->format('Y-m'), 'so_thang' => 12, 'muc_tieu_tong' => 0], $raw);
    }

    public function luuKeHoach(array $kh): array
    {
        DB::table('admin_settings')->updateOrInsert(
            ['key' => self::KHOA_KE_HOACH],
            ['value' => json_encode($kh, JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]
        );
        return $this->keHoach();
    }

    /**
     * Kiểm một lệnh định vào. $d: huong, gia_vao, sl, tp, so_luong, don_bay, checklist[], setup.
     * @return string[] các quy tắc bị phá (rỗng = được vào lệnh)
     */
    public function kiemLenh(array $qt, array $tt, array $d): array
    {
        $v    = array_column($tt['khoa'], 'text');
        $long = $d['huong'] === 'long';
        $vao  = (float) $d['gia_vao'];
        $sl   = isset($d['sl']) && $d['sl'] !== '' ? (float) $d['sl'] : null;
        $tp   = isset($d['tp']) && $d['tp'] !== '' ? (float) $d['tp'] : null;
        $qty  = (float) $d['so_luong'];
        $lev  = max(1, (int) $d['don_bay']);
        $slDung = $sl !== null && ($long ? $sl < $vao : $sl > $vao);

        if ($sl === null) $v[] = 'Chưa đặt Stop Loss';
        elseif (!$slDung) $v[] = 'Stop Loss nằm sai phía giá vào';
        else {
            $ruiRo = self::ruiRo($vao, $sl, $qty, $qt['phi_taker']);
            $max   = $tt['von_hien_tai'] * $qt['rui_ro_lenh'] / 100;
            if ($ruiRo > $max * 1.02 + 1e-9) {
                $v[] = 'Rủi ro ' . self::so($ruiRo) . ' USDT vượt mức ' . self::so($max) . ' USDT (' . self::so($qt['rui_ro_lenh']) . '% vốn)';
            }
            $liq = self::giaThanhLy($long, $vao, $qty, self::mmr((string) ($d['symbol'] ?? '')), self::kyQuyGanh($qt, $tt, $vao, $qty, $lev));
            if ($liq !== null && ($long ? $sl <= $liq : $sl >= $liq)) $v[] = 'Stop Loss nằm sau giá thanh lý ước tính';
        }
        if ($lev > $qt['don_bay_max']) $v[] = "Đòn bẩy {$lev}x vượt giới hạn {$qt['don_bay_max']}x";
        if ($qt['rr_min'] > 0) {
            if ($tp === null) $v[] = 'Chưa đặt Take Profit để tính R:R';
            elseif ($long ? $tp <= $vao : $tp >= $vao) $v[] = 'Take Profit nằm sai phía giá vào';
            elseif ($slDung) {
                $rr = abs($tp - $vao) / abs($vao - $sl);
                if ($rr < $qt['rr_min'] - 1e-9) $v[] = 'R:R ' . number_format($rr, 2, ',', '.') . ' thấp hơn tối thiểu ' . self::so($qt['rr_min']);
            }
        }
        // Binance từ chối lệnh nếu số dư khả dụng (ví − ký quỹ lệnh đang mở) không đủ ký quỹ + phí mở
        $can = $vao * $qty / $lev + $vao * $qty * $qt['phi_taker'] / 100;
        $kd  = max(0, $tt['von_hien_tai'] - ($tt['ky_quy_mo'] ?? 0));
        if ($can > $kd + 1e-9) $v[] = 'Ký quỹ ' . self::so($can) . ' USDT vượt số dư khả dụng ' . self::so($kd) . ' USDT';
        $thieu = array_values(array_diff($qt['checklist'], (array) ($d['checklist'] ?? [])));
        if ($thieu) $v[] = 'Checklist chưa đủ: ' . implode('; ', $thieu);
        if (trim((string) ($d['setup'] ?? '')) === '') $v[] = 'Chưa ghi lý do / setup vào lệnh';
        return $v;
    }

    /** USDT mất nếu chạm SL, gồm phí taker 2 chiều. */
    public static function ruiRo(float $vao, float $sl, float $qty, float $phiPct): float
    {
        return abs($vao - $sl) * $qty + ($vao + $sl) * $qty * $phiPct / 100;
    }

    public static function mmr(string $symbol): float
    {
        return self::MMR_RIENG[strtoupper($symbol)] ?? self::MMR;
    }

    /**
     * Tiền đứng sau vị thế khi bị kéo ngược. Isolated: đúng ký quỹ của lệnh.
     * Cross: số dư ví (= vốn hiện tại) − ký quỹ duy trì các lệnh khác − phí mở lệnh này.
     */
    public static function kyQuyGanh(array $qt, array $tt, float $vao, float $qty, int $lev): float
    {
        if (($qt['ky_quy'] ?? 'cross') === 'isolated') return $vao * $qty / max(1, $lev);
        return $tt['von_hien_tai'] - ($tt['mm_mo'] ?? 0) - $vao * $qty * $qt['phi_taker'] / 100;
    }

    /**
     * Giá thanh lý theo công thức Binance (one-way, bậc 1):
     * LP = (K − side·qty·vào) / (qty·MMR − side·qty), K = tiền gánh vị thế (xem kyQuyGanh).
     * null = ví đủ gánh, giá về 0 (long) cũng không bị thanh lý.
     */
    public static function giaThanhLy(bool $long, float $vao, float $qty, float $mmr, float $k): ?float
    {
        if ($qty <= 0) return null;
        $lp = $long ? ($qty * $vao - $k) / ($qty * (1 - $mmr)) : ($k + $qty * $vao) / ($qty * (1 + $mmr));
        return $lp > 0 ? $lp : null;
    }

    public static function phi(float $vao, float $ra, float $qty, float $phiPct): float
    {
        return ($vao + $ra) * $qty * $phiPct / 100;
    }

    /** Lãi/lỗ ròng: chênh giá − phí + funding (funding âm = đã trả). */
    public static function pnl(string $huong, float $vao, float $ra, float $qty, float $phi, float $funding): float
    {
        return ($huong === 'long' ? $ra - $vao : $vao - $ra) * $qty - $phi + $funding;
    }

    /** Số gọn kiểu Việt: 1.234,5 (tối đa 2 số lẻ). */
    public static function so(float $x): string
    {
        $s = number_format($x, 2, ',', '.');
        return str_contains($s, ',') ? rtrim(rtrim($s, '0'), ',') : $s;
    }
}
