<?php
namespace App\Services;

/**
 * Mã vạch Code 128 — cùng thuật toán với "Phần mềm in barcode" (IN TEM DALI): tự chuyển bộ B ↔ C
 * (chuỗi ≥ 4 chữ số in theo cặp ở bộ C nên mã ngắn hơn). Ký tự ngoài ASCII 32–126 bị bỏ.
 * Máy quét cầm tay đọc như gõ phím rồi Enter.
 */
class MaVach
{
    /** Độ rộng vạch/khoảng của 107 ký hiệu (0–102 dữ liệu, 99 = sang C, 100 = sang B, 104/105 bắt đầu B/C, 106 kết thúc). */
    private const MAU = [
        '212222', '222122', '222221', '121223', '121322', '131222', '122213', '122312', '132212', '221213',
        '221312', '231212', '112232', '122132', '122231', '113222', '123122', '123221', '223211', '221132',
        '221231', '213212', '223112', '312131', '311222', '321122', '321221', '312212', '322112', '322211',
        '212123', '212321', '232121', '111323', '131123', '131321', '112313', '132113', '132311', '211313',
        '231113', '231311', '112133', '112331', '132131', '113123', '113321', '133121', '313121', '211331',
        '231131', '213113', '213311', '213131', '311123', '311321', '331121', '312113', '312311', '332111',
        '314111', '221411', '431111', '111224', '111422', '121124', '121421', '141122', '141221', '112214',
        '112412', '122114', '122411', '142112', '142211', '241211', '221114', '413111', '241112', '134111',
        '111242', '121142', '121241', '114212', '124112', '124211', '411212', '421112', '421211', '212141',
        '214121', '412121', '111143', '111341', '131141', '114113', '114311', '411113', '411311', '113141',
        '114131', '311141', '411131', '211412', '211214', '211232', '2331112',
    ];

    /** Chuỗi module (1 = vạch đen) của mã, chưa gồm vùng trắng hai bên. */
    public static function module(string $ma): string
    {
        $s = preg_replace('/[^\x20-\x7E]/', '', trim($ma));
        if ($s === '') throw new \InvalidArgumentException('Mã vạch rỗng.');
        $n = strlen($s);
        $so = fn (int $i) => $i < $n && ctype_digit($s[$i]);
        $soLienTiep = function (int $i) use ($so) { $k = 0; while ($so($i + $k)) $k++; return $k; };

        $gt = [];
        $i = 0;
        if ($soLienTiep(0) >= 4 || ($soLienTiep(0) === $n && $n % 2 === 0)) { $bo = 'C'; $gt[] = 105; }
        else { $bo = 'B'; $gt[] = 104; }
        while ($i < $n) {
            if ($bo === 'C') {
                if ($so($i) && $so($i + 1)) { $gt[] = (int) substr($s, $i, 2); $i += 2; }
                else { $bo = 'B'; $gt[] = 100; }
            } else {
                $k = $soLienTiep($i);
                if ($k >= 4) {
                    if ($k % 2 === 1) { $gt[] = ord($s[$i]) - 32; $i++; }
                    $bo = 'C'; $gt[] = 99;
                } else { $gt[] = ord($s[$i]) - 32; $i++; }
            }
        }
        $tong = $gt[0];
        for ($k = 1; $k < count($gt); $k++) $tong += $gt[$k] * $k;
        $gt[] = $tong % 103;
        $gt[] = 106;

        $bits = '';
        foreach ($gt as $v) {
            foreach (str_split(self::MAU[$v]) as $j => $w) $bits .= str_repeat($j % 2 === 0 ? '1' : '0', (int) $w);
        }
        return $bits;
    }

    /**
     * Đường SVG (thuộc tính d) vẽ các vạch của $ma bắt đầu tại ($x, $y), mỗi module rộng $mod, cao $cao (cùng đơn vị viewBox).
     * Trả [d, bề rộng phần vạch]. Vùng trắng hai bên do người gọi chừa (chuẩn ≥ 10 module).
     */
    public static function duong(string $ma, float $x, float $y, float $mod, float $cao): array
    {
        $bits = self::module($ma);
        $d = '';
        $vt = 0;
        foreach (preg_split('/(?<=(.))(?!\1)/', $bits, -1, PREG_SPLIT_NO_EMPTY) as $doan) {
            $w = strlen($doan);
            if ($doan[0] === '1') $d .= 'M' . round($x + $vt * $mod, 4) . ' ' . $y . 'h' . round($w * $mod, 4) . 'v' . $cao . 'h-' . round($w * $mod, 4) . 'z';
            $vt += $w;
        }
        return [$d, round(strlen($bits) * $mod, 4)];
    }
}
