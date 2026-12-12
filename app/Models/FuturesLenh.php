<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Một lệnh Binance Futures trong nhật ký kỷ luật. Bảng futures_lenh. */
class FuturesLenh extends Model
{
    protected $table = 'futures_lenh';

    /**
     * Tên cặp chuẩn USDⓈ-M: "xau", "XAU/USDT", "XAUUSD", "btc usdt" → XAUUSDT, BTCUSDT.
     * Tránh một tài sản bị tách thành nhiều cặp trong thống kê vì gõ tay khác nhau.
     */
    public static function chuanCap(?string $s): string
    {
        $s = preg_replace('/PERP$/', '', preg_replace('/[^A-Z0-9]/', '', strtoupper(trim((string) $s))));
        if ($s === '' || preg_match('/(USDT|USDC)$/', $s)) return $s;
        return str_ends_with($s, 'USD') ? $s . 'T' : $s . 'USDT';
    }
    protected $guarded = [];

    protected $casts = [
        'gia_vao'  => 'float',
        'sl'       => 'float',
        'tp'       => 'float',
        'so_luong' => 'float',
        'don_bay'  => 'integer',
        'rui_ro'   => 'float',
        'gia_ra'   => 'float',
        'phi'      => 'float',
        'funding'  => 'float',
        'pnl'      => 'float',
        'r'        => 'float',
        'vi_pham'  => 'array',
        'mo_luc'   => 'datetime',
        'dong_luc' => 'datetime',
        'bn_luc'   => 'datetime',
    ];

    /** Giờ gửi cho trình duyệt: ISO có múi giờ, để JS đọc đúng giờ Việt Nam. */
    protected function serializeDate(\DateTimeInterface $date): string
    {
        return \Carbon\Carbon::instance($date)->toIso8601String();
    }
}
