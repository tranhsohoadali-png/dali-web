<?php
namespace App\Services;

use App\Models\PodDon;

/**
 * Tem đơn POD theo khổ giấy của phần mềm "IN TEM DALI": mỗi tem 35×22 mm, 2 tem/hàng cách 2 mm (cuộn rộng 72 mm),
 * viền bo góc. Mỗi đơn 1 tem: tên mẫu, MÃ ĐƠN (chữ to), mã vạch, phân loại · màu ×SL, chữ khắc, ngày + mã seller/mã sàn.
 * Mã vạch = mã quét 8 số ("9" + số thứ tự đơn) — mã đơn đầy đủ (178 module) quá dài cho tem 35 mm, máy quét đọc trượt.
 * Ô tìm ở trang Đơn POD nhận cả mã quét lẫn mã đơn.
 */
class TemPod
{
    public const RONG = 35;
    public const CAO = 22;
    public const CACH = 2;
    public const MOI_HANG = 2;
    private const MODULE = 0.25;   // mm/module = 2 điểm ở máy in nhiệt 203 dpi

    public static function rongTrang(): float
    {
        return self::MOI_HANG * self::RONG + (self::MOI_HANG - 1) * self::CACH;
    }

    public static function maQuet(PodDon $d): string
    {
        return '9' . str_pad((string) $d->id, 7, '0', STR_PAD_LEFT);
    }

    public static function idTuMaQuet(string $s): ?int
    {
        return preg_match('/^9(\d{7})$/', trim($s), $m) ? (int) $m[1] : null;
    }

    /** Các trang in (mỗi trang = 1 hàng 72×22 mm gồm tối đa 2 tem) dạng SVG. */
    public static function trang(iterable $don, bool $anSeller = false): array
    {
        $ds = [];
        foreach (array_chunk(is_array($don) ? $don : iterator_to_array($don), self::MOI_HANG) as $hang) {
            $g = '';
            foreach ($hang as $k => $d) $g .= '<g transform="translate(' . ($k * (self::RONG + self::CACH)) . ' 0)">' . self::tem($d, $anSeller) . '</g>';
            $w = self::rongTrang();
            $ds[] = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $w . 'mm" height="' . self::CAO . 'mm" viewBox="0 0 ' . $w . ' ' . self::CAO . '" font-family="Arial,Helvetica,sans-serif">'
                . '<rect width="' . $w . '" height="' . self::CAO . '" fill="#fff"/>' . $g . '</svg>';
        }
        return $ds;
    }

    /** Nội dung 1 tem (toạ độ mm, gốc ở góc trên trái tem). */
    public static function tem(PodDon $d, bool $anSeller = false): string
    {
        $W = self::RONG;
        $giua = $W / 2;
        $rongChu = $W - 3;
        $dong = $d->dong;
        $chiTiet = fn ($x) => collect([$x->ten_bien_the, trim(($x->chat_lieu ?? '') . ' ' . ($x->mau_sac ?? ''))])->filter()->implode(' · ') . ' ×' . $x->so_luong;
        $chu = $dong->filter(fn ($x) => $x->chu_ca_nhan)->map(fn ($x) => '"' . $x->chu_ca_nhan . '"' . ($x->font ? ' ' . $x->font : ''))->implode(' | ');
        if ($dong->count() > 1) {
            $tieuDe = $dong->pluck('ten_mau')->unique()->implode(', ');
            $pl = $dong->count() . ' SP · ' . $dong->sum('so_luong') . ' chiếc: ' . $dong->map($chiTiet)->implode(', ');
        } else {
            $x = $dong->first();
            $tieuDe = $x->ten_mau ?? '';
            $pl = $x ? $chiTiet($x) : '';
        }

        [$vach, $rongVach] = MaVach::duong(self::maQuet($d), 0, 0, self::MODULE, 5.6);
        $xVach = round(($W - $rongVach) / 2 / self::MODULE) * self::MODULE;
        $phai = collect([$anSeller ? null : optional($d->seller)->ma, $d->ma_don_san])->filter()->implode(' · ');

        return '<rect x=".35" y=".35" width="' . ($W - .7) . '" height="' . (self::CAO - .7) . '" rx="1.6" fill="none" stroke="#000" stroke-width=".25"/>'
            . self::chu($tieuDe, $giua, 3.1, 2.2, 700, $rongChu)
            . self::chu($d->ma, $giua, 6.15, 2.75, 900, $rongChu)
            . '<path transform="translate(' . $xVach . ' 6.95)" d="' . $vach . '" fill="#000" shape-rendering="crispEdges"/>'
            . self::chu($pl, $giua, 15.0, 2.05, 700, $rongChu)
            . self::chu($chu, $giua, 17.65, 2.0, 700, $rongChu)
            . self::chu(optional($d->created_at)->format('d/m') ?? '', 1.5, 20.45, 1.6, 700, 8, 'start')
            . self::chu($phai, $W - 1.5, 20.45, 1.6, 400, 23, 'end');
    }

    /** Ô chữ 1 dòng: quá rộng thì ép hẹp (≤ 30 %), dài hơn nữa thì cắt bớt + "…". */
    private static function chu(string $s, float $x, float $y, float $co, int $dam, float $toiDa, string $neo = 'middle'): string
    {
        $s = trim(preg_replace('/\s+/u', ' ', $s));
        if ($s === '') return '';
        $rong = function (string $t) use ($co, $dam) {
            $em = 0;
            foreach (mb_str_split($t) as $c) {
                $em += match (true) {
                    $c === ' ' => .28,
                    ctype_digit($c) => .56,
                    mb_strtoupper($c) === $c && mb_strtolower($c) !== $c => .7,
                    mb_strtolower($c) === $c && mb_strtoupper($c) !== $c => .55,
                    default => .4,
                };
            }
            return $em * $co * ($dam >= 700 ? 1.06 : 1);
        };
        while (mb_strlen($s) > 2 && $rong($s) > $toiDa * 1.3) $s = rtrim(mb_substr($s, 0, mb_strlen($s) - 2)) . '…';
        $ep = $rong($s) > $toiDa ? ' textLength="' . $toiDa . '" lengthAdjust="spacingAndGlyphs"' : '';
        return '<text x="' . $x . '" y="' . $y . '" font-size="' . $co . '" font-weight="' . $dam . '" text-anchor="' . $neo . '"' . $ep . ' fill="#000">'
            . htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8') . '</text>';
    }
}
