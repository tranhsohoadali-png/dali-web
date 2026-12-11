<?php

namespace Tests\Feature;

use App\Models\FuturesLenh;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Tên cặp chuẩn hoá: lệnh ghi tay "XAU", "xag/usdt"… phải về cùng cặp XAUUSDT, XAGUSDT với lệnh vào
 * từ bảng giá, để thống kê theo cặp không tách một tài sản thành nhiều dòng.
 * Chạy: php artisan test --filter=FuturesCapTest
 */
class FuturesCapTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): static
    {
        return $this->withSession(['admin_logged_in' => true]);
    }

    public function test_chuan_hoa_ten_cap(): void
    {
        foreach ([
            'XAU' => 'XAUUSDT', 'xau' => 'XAUUSDT', 'XAU/USDT' => 'XAUUSDT', 'xag usdt' => 'XAGUSDT', 'XAUUSD' => 'XAUUSDT',
            'BTCUSDT' => 'BTCUSDT', 'btcusdc' => 'BTCUSDC', '1000PEPE' => '1000PEPEUSDT', 'ETHUSDT_PERP' => 'ETHUSDT', ' sol ' => 'SOLUSDT', '' => '',
        ] as $vao => $ra) {
            $this->assertSame($ra, FuturesLenh::chuanCap($vao), $vao);
        }
    }

    public function test_ghi_lenh_cu_go_tay_ve_dung_cap(): void
    {
        $this->admin()->postJson('/admin/futures/lenh', [
            'lich_su' => true, 'symbol' => 'xau', 'huong' => 'long', 'gia_vao' => 2600, 'sl' => 2580,
            'so_luong' => 0.1, 'don_bay' => 10, 'gia_ra' => 2610, 'phi' => 0,
        ])->assertCreated();
        $l = FuturesLenh::first();
        $this->assertSame('XAUUSDT', $l->symbol);
        // Sửa lại cặp bằng tên gõ tay khác vẫn ra cùng cặp chuẩn
        $this->admin()->putJson('/admin/futures/lenh/' . $l->id, [
            'symbol' => 'XAG/USDT', 'huong' => 'long', 'gia_vao' => 30, 'sl' => 29, 'so_luong' => 1, 'don_bay' => 5, 'gia_ra' => 31,
        ])->assertOk();
        $this->assertSame('XAGUSDT', $l->fresh()->symbol);
    }

    public function test_migration_gop_lenh_cu_ve_cap_chuan(): void
    {
        $chung = ['huong' => 'long', 'gia_vao' => 1, 'so_luong' => 1, 'don_bay' => 1, 'trang_thai' => 'dong', 'mo_luc' => now(), 'created_at' => now(), 'updated_at' => now()];
        foreach (['XAU', 'XAUUSDT', 'XAG', 'BTCUSDT'] as $s) DB::table('futures_lenh')->insert(['symbol' => $s] + $chung);
        (require database_path('migrations/2026_12_11_000002_futures_chuan_hoa_ten_cap.php'))->up();
        $this->assertSame(['BTCUSDT' => 1, 'XAGUSDT' => 1, 'XAUUSDT' => 2], DB::table('futures_lenh')->groupBy('symbol')->orderBy('symbol')->selectRaw('symbol, count(*) n')->pluck('n', 'symbol')->map(fn ($n) => (int) $n)->all());
    }
}
