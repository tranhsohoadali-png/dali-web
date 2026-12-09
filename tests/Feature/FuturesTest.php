<?php

namespace Tests\Feature;

use App\Models\FuturesLenh;
use App\Services\FuturesKyLuat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kỷ luật Futures (/admin/futures): máy chủ là nơi chốt cuối — lệnh phá quy tắc bị chặn (422)
 * trừ khi người dùng xác nhận, khi đó lệnh mang dấu vi phạm. Quy tắc mặc định: vốn 1.000 USDT,
 * rủi ro 1%/lệnh, lỗ ngày 3%, 5 lệnh/ngày, 2 lệnh mở, đòn bẩy 10x, R:R 1,5, thua 2 lệnh nghỉ 60 phút.
 * Chạy: php artisan test --filter=FuturesTest
 */
class FuturesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): static
    {
        return $this->withSession(['admin_logged_in' => true]);
    }

    /** Long BTC 100.000, SL 99.000, TP 102.000, 0,009 BTC: rủi ro 9,8955 USDT (gồm phí) < 10 USDT. */
    private function lenhChuan(array $doi = []): array
    {
        return array_merge([
            'symbol' => 'btcusdt', 'huong' => 'long', 'gia_vao' => 100000, 'sl' => 99000, 'tp' => 102000,
            'so_luong' => 0.009, 'don_bay' => 10, 'setup' => 'Breakout H4',
            'checklist' => FuturesKyLuat::MAC_DINH['checklist'],
        ], $doi);
    }

    /** Lệnh cũ đã đóng ngay bây giờ với lãi/lỗ $pnl (không phí). */
    private function lenhCu(float $pnl): void
    {
        $this->admin()->postJson('/admin/futures/lenh', [
            'lich_su' => true, 'symbol' => 'ETHUSDT', 'huong' => 'long', 'gia_vao' => 100, 'sl' => 90,
            'so_luong' => 1, 'don_bay' => 5, 'gia_ra' => 100 + $pnl, 'phi' => 0,
        ])->assertCreated();
    }

    public function test_phai_dang_nhap(): void
    {
        $this->get('/admin/futures')->assertRedirect(route('admin.login'));
        $this->postJson('/admin/futures/lenh', $this->lenhChuan())->assertRedirect(route('admin.login'));
    }

    public function test_trang_hien_thi(): void
    {
        $this->admin()->get('/admin/futures')->assertOk()->assertSee('Kỷ luật Futures')->assertSee('BTCUSDT');
    }

    public function test_lenh_dung_quy_tac_duoc_ghi_va_dong_tinh_dung_lai_lo(): void
    {
        $r = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan())->assertCreated();
        $l = FuturesLenh::findOrFail($r->json('id'));
        $this->assertSame('BTCUSDT', $l->symbol);
        $this->assertSame([], $l->vi_pham);
        $this->assertEqualsWithDelta(9.8955, $l->rui_ro, 1e-6);

        // Đóng 102.000, phí tự tính: (100.000 + 102.000) × 0,009 × 0,05% = 0,909
        $this->admin()->postJson("/admin/futures/lenh/{$l->id}/dong", ['gia_ra' => 102000])->assertOk();
        $l->refresh();
        $this->assertSame('dong', $l->trang_thai);
        $this->assertEqualsWithDelta(0.909, $l->phi, 1e-6);
        $this->assertEqualsWithDelta(17.091, $l->pnl, 1e-6);
        $this->assertEqualsWithDelta(17.091 / 9.8955, $l->r, 1e-4);

        $this->admin()->postJson("/admin/futures/lenh/{$l->id}/dong", ['gia_ra' => 102000])->assertStatus(422);
    }

    public function test_lenh_pha_ky_luat_bi_chan_tru_khi_xac_nhan(): void
    {
        $bad = $this->lenhChuan(['sl' => null, 'don_bay' => 20, 'checklist' => []]);
        $r = $this->admin()->postJson('/admin/futures/lenh', $bad)->assertStatus(422);
        $vp = $r->json('vi_pham');
        $this->assertContains('Chưa đặt Stop Loss', $vp);
        $this->assertContains('Đòn bẩy 20x vượt giới hạn 10x', $vp);
        $this->assertTrue(collect($vp)->contains(fn ($x) => str_starts_with($x, 'Checklist chưa đủ')));
        $this->assertSame(0, FuturesLenh::count());

        $r = $this->admin()->postJson('/admin/futures/lenh', $bad + ['chap_nhan' => true])->assertCreated();
        $this->assertContains('Chưa đặt Stop Loss', FuturesLenh::find($r->json('id'))->vi_pham);
    }

    public function test_rui_ro_va_rr_vuot_muc(): void
    {
        $vp = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan(['so_luong' => 0.02, 'tp' => 101000]))
            ->assertStatus(422)->json('vi_pham');
        $this->assertContains('Rủi ro 21,99 USDT vượt mức 10 USDT (1% vốn)', $vp);
        $this->assertContains('R:R 1,00 thấp hơn tối thiểu 1,5', $vp);
    }

    public function test_cham_lo_ngay_thi_khoa_toi_mai(): void
    {
        $this->lenhCu(-30);
        $tt = $this->admin()->getJson('/admin/futures/du-lieu')->json('tt');
        $this->assertSame('lo_ngay', $tt['khoa'][0]['ma'] ?? null);
        $this->assertEqualsWithDelta(970, $tt['von_hien_tai'], 1e-6);

        $vp = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan(['so_luong' => 0.0088]))->assertStatus(422)->json('vi_pham');
        $this->assertTrue(collect($vp)->contains(fn ($x) => str_starts_with($x, 'Đã chạm lỗ tối đa ngày')));

        $this->travelTo(now()->addDay()->startOfDay()->addHour());
        $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan(['so_luong' => 0.0088]))->assertCreated();
    }

    public function test_thua_lien_tiep_thi_phai_nghi(): void
    {
        $this->lenhCu(-1);
        $this->lenhCu(-1);
        $vp = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan())->assertStatus(422)->json('vi_pham');
        $this->assertContains('Thua 2 lệnh liên tiếp — nghỉ 60 phút', $vp);

        $this->travel(61)->minutes();
        $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan())->assertCreated();
    }

    public function test_du_so_lenh_trong_ngay(): void
    {
        foreach (range(1, 5) as $i) $this->lenhCu(1);
        $vp = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan())->assertStatus(422)->json('vi_pham');
        $this->assertContains('Đã đủ 5 lệnh hôm nay', $vp);
    }

    public function test_noi_long_quy_tac_cho_toi_mai_siet_chat_ap_dung_ngay(): void
    {
        $qt = FuturesKyLuat::MAC_DINH;
        $r = $this->admin()->postJson('/admin/futures/quy-tac', array_merge($qt, ['rui_ro_lenh' => 2, 'lo_ngay' => 2]))->assertOk();
        $this->assertEquals(1, $r->json('qt.rui_ro_lenh'));   // nới lỏng: chưa áp dụng
        $this->assertEquals(2, $r->json('qt.lo_ngay'));       // siết chặt: áp dụng ngay
        $this->assertEquals(2, $r->json('cho.gia_tri.rui_ro_lenh'));

        $this->travelTo(now()->addDay()->startOfDay()->addMinute());
        $r = $this->admin()->getJson('/admin/futures/du-lieu')->assertOk();
        $this->assertEquals(2, $r->json('qt.rui_ro_lenh'));
        $this->assertNull($r->json('cho'));
    }

    public function test_sua_lenh_tinh_lai_va_giu_vi_pham_cu(): void
    {
        $id = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan(['setup' => '']) + ['chap_nhan' => true])->json('id');
        $this->admin()->postJson("/admin/futures/lenh/$id/dong", ['gia_ra' => 99000, 'phi' => 1])->assertOk();
        $this->admin()->putJson("/admin/futures/lenh/$id", $this->lenhChuan(['gia_ra' => 98000, 'phi' => 1, 'vi_pham_dong' => ['Gồng lỗ quá SL']]))->assertOk();
        $l = FuturesLenh::find($id);
        $this->assertEqualsWithDelta(-19, $l->pnl, 1e-6);   // (98.000 − 100.000) × 0,009 − 1
        $this->assertContains('Chưa ghi lý do / setup vào lệnh', $l->vi_pham);
        $this->assertContains('Gồng lỗ quá SL', $l->vi_pham);

        $this->admin()->deleteJson("/admin/futures/lenh/$id")->assertOk();
        $this->assertSame(0, FuturesLenh::count());
    }
}
