<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Một dòng của đơn POD (giá chốt lúc đặt). Bảng pod_don_dong. mau_ngoai = mẫu ngoài POD xưởng lên đơn hộ (mau_id = bien_the_id = 0). */
class PodDonDong extends Model
{
    protected $table = 'pod_don_dong';
    protected $guarded = [];
    protected $casts = ['gram' => 'float', 'mau_ngoai' => 'boolean'];

    public function don()
    {
        return $this->belongsTo(PodDon::class, 'don_id');
    }
}
