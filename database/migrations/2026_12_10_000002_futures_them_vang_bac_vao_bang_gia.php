<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Thêm vàng (XAUUSDT) và bạc (XAGUSDT) — hợp đồng TradFi vĩnh cửu của Binance — vào bảng giá
 * Kỷ luật Futures đã lưu. Chưa lưu quy tắc thì danh sách mặc định đã có sẵn hai cặp này.
 */
return new class extends Migration
{
    public function up(): void
    {
        $dong = DB::table('admin_settings')->where('key', 'futures_quy_tac')->first();
        if (!$dong) return;
        $raw = json_decode((string) $dong->value, true);
        if (!is_array($raw) || !is_array($raw['qt']['watchlist'] ?? null)) return;
        $ds = $raw['qt']['watchlist'];
        foreach (['XAUUSDT', 'XAGUSDT'] as $s) {
            if (!in_array($s, $ds, true) && count($ds) < 20) $ds[] = $s;
        }
        if ($ds === $raw['qt']['watchlist']) return;
        $raw['qt']['watchlist'] = $ds;
        DB::table('admin_settings')->where('key', 'futures_quy_tac')
            ->update(['value' => json_encode($raw, JSON_UNESCAPED_UNICODE), 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Giữ nguyên bảng giá của người dùng.
    }
};
