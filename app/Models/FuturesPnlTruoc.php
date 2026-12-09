<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Lãi/lỗ trước đó chép từ Binance (ngày / tháng / mốc trọn đời). Bảng futures_pnl_truoc. */
class FuturesPnlTruoc extends Model
{
    protected $table = 'futures_pnl_truoc';
    protected $guarded = [];

    protected $casts = [
        'ngay'    => 'date:Y-m-d',
        'so_tien' => 'float',
    ];
}
