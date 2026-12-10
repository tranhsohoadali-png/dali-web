<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Một lần nạp / rút vốn vào ví Futures. Bảng futures_nap_rut. */
class FuturesNapRut extends Model
{
    protected $table = 'futures_nap_rut';
    protected $guarded = [];

    protected $casts = [
        'so_tien' => 'float',
        'luc'     => 'datetime',
    ];

    /** Số tiền có dấu: nạp dương, rút âm. */
    public function getRongAttribute(): float
    {
        return $this->loai === 'rut' ? -$this->so_tien : $this->so_tien;
    }

    protected function serializeDate(\DateTimeInterface $date): string
    {
        return \Carbon\Carbon::instance($date)->toIso8601String();
    }
}
