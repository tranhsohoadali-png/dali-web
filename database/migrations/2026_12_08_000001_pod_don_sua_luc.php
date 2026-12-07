<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * pod_don.sua_luc: lần cuối XƯỞNG sửa dòng đơn (sản phẩm, SL, màu, chữ, giá mẫu ngoài) khi đơn còn Chờ nạp tiền / Chờ in.
 * Tiền chênh lệch ghi thành dòng mới trong sổ ví (trừ thêm / hoàn), cổng seller hiện "Xưởng đã sửa đơn".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pod_don', function (Blueprint $t) {
            if (!Schema::hasColumn('pod_don', 'sua_luc')) $t->timestamp('sua_luc')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pod_don', fn (Blueprint $t) => $t->dropColumn('sua_luc'));
    }
};
