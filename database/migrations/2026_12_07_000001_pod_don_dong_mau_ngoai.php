<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * pod_don_dong.mau_ngoai: dòng MẪU NGOÀI POD — xưởng lên đơn hộ một sản phẩm không có trong kho mẫu
 * (tên, phân loại, giá 1 chiếc nhập tay). mau_id = bien_the_id = 0, gram = 0, thanh_tien = giá × SL.
 * Seller không tự đặt được mẫu ngoài (PodSo::tinhDong chỉ nhận khi xưởng tạo hộ).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pod_don_dong', function (Blueprint $t) {
            if (!Schema::hasColumn('pod_don_dong', 'mau_ngoai')) $t->boolean('mau_ngoai')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('pod_don_dong', fn (Blueprint $t) => $t->dropColumn('mau_ngoai'));
    }
};
