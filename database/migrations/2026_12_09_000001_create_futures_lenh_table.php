<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Nhật ký lệnh Binance Futures (trang admin "Kỷ luật Futures").
 * Mọi số tiền bằng USDT. rui_ro = số USDT mất nếu chạm SL (đã gồm phí), chốt lúc vào lệnh.
 * vi_pham: danh sách quy tắc bị phá (lúc vào + lúc đóng) -> dùng tính điểm kỷ luật.
 * Quy tắc lưu ở admin_settings.key = 'futures_quy_tac' (JSON).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('futures_lenh')) return;
        Schema::create('futures_lenh', function (Blueprint $t) {
            $t->id();
            $t->string('symbol', 30);
            $t->string('huong', 5);                       // long | short
            $t->string('trang_thai', 8)->default('mo');   // mo | dong
            $t->decimal('gia_vao', 24, 10);
            $t->decimal('sl', 24, 10)->nullable();
            $t->decimal('tp', 24, 10)->nullable();
            $t->decimal('so_luong', 28, 10);
            $t->unsignedSmallInteger('don_bay')->default(1);
            $t->decimal('rui_ro', 18, 6)->nullable();
            $t->decimal('gia_ra', 24, 10)->nullable();
            $t->decimal('phi', 18, 6)->default(0);
            $t->decimal('funding', 18, 6)->default(0);
            $t->decimal('pnl', 18, 6)->nullable();
            $t->decimal('r', 10, 4)->nullable();
            $t->json('vi_pham')->nullable();
            $t->string('setup', 160)->nullable();
            $t->string('cam_xuc', 30)->nullable();
            $t->text('ghi_chu')->nullable();
            $t->dateTime('mo_luc');
            $t->dateTime('dong_luc')->nullable();
            $t->timestamps();
            $t->index(['trang_thai', 'dong_luc']);
            $t->index('mo_luc');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('futures_lenh');
    }
};
