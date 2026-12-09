<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lãi/lỗ trước đó chép từ Binance (mục "PnL Hợp đồng tương lai") để lập kế hoạch dài hạn.
 *  ky = 'ngay'     : lãi/lỗ một ngày Binance (ngày chốt 07:00 giờ VN). Ghi đè nhật ký lệnh của ngày đó.
 *  ky = 'thang'    : tổng một tháng (ngay = ngày 1). Ghi đè tổng theo ngày của tháng đó.
 *  ky = 'tron_doi' : mốc "PnL trọn đời" tính đến hết ngày `ngay`. Trọn đời = mốc + các ngày sau mốc.
 * loai: usdm (USDⓈ-M) | coinm (COIN-M). Đơn vị USD như Binance hiển thị.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('futures_pnl_truoc')) return;
        Schema::create('futures_pnl_truoc', function (Blueprint $t) {
            $t->id();
            $t->string('loai', 6);
            $t->string('ky', 9);
            $t->date('ngay');
            $t->decimal('so_tien', 18, 4);
            $t->string('ghi_chu', 200)->nullable();
            $t->timestamps();
            $t->unique(['loai', 'ky', 'ngay']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('futures_pnl_truoc');
    }
};
