<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Đồng bộ lệnh từ Binance (khóa API chỉ đọc).
 * nguon: app = ghi trong app (có thể đã khớp Binance), binance = vào thẳng trên sàn, app tự lấy về.
 * bn_ma: mã chu kỳ vị thế trên Binance "SYMBOL:POSITIONSIDE:id khớp đầu tiên" — chạy đồng bộ lại không tạo trùng.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('futures_lenh', function (Blueprint $t) {
            if (!Schema::hasColumn('futures_lenh', 'nguon')) $t->string('nguon', 10)->default('app');
            if (!Schema::hasColumn('futures_lenh', 'bn_ma')) $t->string('bn_ma', 80)->nullable()->unique();
            if (!Schema::hasColumn('futures_lenh', 'bn_luc')) $t->dateTime('bn_luc')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('futures_lenh', function (Blueprint $t) {
            $t->dropUnique(['bn_ma']);
            $t->dropColumn(['nguon', 'bn_ma', 'bn_luc']);
        });
    }
};
