<?php

use App\Models\FuturesLenh;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Chuẩn hoá tên cặp các lệnh đã ghi: lệnh cũ gõ tay "XAU", "XAG/USDT"… thành XAUUSDT, XAGUSDT để
 * thống kê theo cặp không tách một tài sản thành nhiều dòng.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('futures_lenh')->distinct()->pluck('symbol') as $cu) {
            $moi = FuturesLenh::chuanCap($cu);
            if ($moi !== '' && $moi !== $cu) DB::table('futures_lenh')->where('symbol', $cu)->update(['symbol' => $moi]);
        }
    }

    public function down(): void
    {
        // Không khôi phục tên gõ tay cũ.
    }
};
