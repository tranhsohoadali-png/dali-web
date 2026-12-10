<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sổ nạp / rút vốn vào ví Futures. Vốn hiện tại = vốn ban đầu + nạp − rút + lãi/lỗ đã chốt − phí mở lệnh đang mở.
 * Tách riêng để tiền nạp không bị tính là lợi nhuận, và hạn mức lỗ ngày/tháng tính theo vốn đầu kỳ.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('futures_nap_rut')) return;
        Schema::create('futures_nap_rut', function (Blueprint $t) {
            $t->id();
            $t->string('loai', 3);            // nap | rut
            $t->decimal('so_tien', 18, 6);    // USDT, luôn dương
            $t->dateTime('luc');
            $t->string('ghi_chu', 200)->nullable();
            $t->timestamps();
            $t->index('luc');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('futures_nap_rut');
    }
};
