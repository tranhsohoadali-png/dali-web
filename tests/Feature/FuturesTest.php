<?php

namespace Tests\Feature;

use App\Models\FuturesLenh;
use App\Models\FuturesPnlTruoc;
use App\Services\FuturesKyLuat;
use Carbon\Carbon;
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

        $this->travelTo(now()->addDay()->startOfDay()->addHours(8));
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

        $this->travelTo(now()->addDay()->startOfDay()->addHours(8));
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

    /** Đóng 1 lệnh nhật ký (USDⓈ-M) trong khoảng giờ cho trước, lãi $pnl. */
    public function test_von_hien_tai_khop_so_du_vi_binance(): void
    {
        $this->lenhCu(25); // đã chốt +25
        // Lệnh đang mở 0,052 BTC @ 50.141,5: Binance đã trừ phí mở 0,05% = 1,303579 USDT vào ví
        $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan(['gia_vao' => 50141.5, 'sl' => null, 'tp' => 56000, 'so_luong' => 0.052, 'don_bay' => 50, 'chap_nhan' => true]))->assertCreated();
        $tt = $this->admin()->getJson('/admin/futures/du-lieu')->json('tt');
        $this->assertEqualsWithDelta(1.303679, $tt['phi_mo'], 1e-6);
        $this->assertEqualsWithDelta(1000 + 25 - 1.303679, $tt['von_hien_tai'], 1e-6);

        // Số dư ví 48,12 -> vốn gốc = 48,12 − 25 + 1,303579 (âm cũng được nếu đã rút cả lãi)
        $von = round(48.12 - 25 + 1.303679, 2);
        $tt = $this->admin()->postJson('/admin/futures/quy-tac', array_merge(FuturesKyLuat::MAC_DINH, ['von' => $von]))->assertOk()->json('tt');
        $this->assertEqualsWithDelta(48.12, $tt['von_hien_tai'], 0.01);

        $tt = $this->admin()->postJson('/admin/futures/quy-tac', array_merge(FuturesKyLuat::MAC_DINH, ['von' => -10]))->assertOk()->json('tt');
        $this->assertEqualsWithDelta(-10 + 25 - 1.303679, $tt['von_hien_tai'], 1e-6);

        $this->admin()->postJson('/admin/futures/quy-tac', array_merge(FuturesKyLuat::MAC_DINH, ['von' => -30]))
            ->assertStatus(422)->assertJsonValidationErrors('von');
    }

    public function test_gia_thanh_ly_cross_khop_binance(): void
    {
        // Lệnh thật: Long 0,052 BTC @ 50.141,5, cross, số dư ví 48,12 -> Binance báo thanh lý 49.413,73
        $this->assertEqualsWithDelta(49413.73, FuturesKyLuat::giaThanhLy(true, 50141.5, 0.052, FuturesKyLuat::mmr('BTCUSDT'), 48.12), 0.05);
        $this->assertNull(FuturesKyLuat::giaThanhLy(true, 50141.5, 0.001, 0.004, 1000)); // ví đủ gánh
        $this->assertGreaterThan(50141.5, FuturesKyLuat::giaThanhLy(false, 50141.5, 0.052, 0.004, 48.12));

        // Vốn hiện tại 49,4237 (chưa có lệnh mở): sau phí mở 1,3037 còn 48,12 gánh lệnh
        $this->admin()->postJson('/admin/futures/quy-tac', array_merge(FuturesKyLuat::MAC_DINH, ['von' => 49.4237, 'don_bay_max' => 125]))->assertOk();
        $vp = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan(['gia_vao' => 50141.5, 'sl' => 49300, 'tp' => 56000, 'so_luong' => 0.052, 'don_bay' => 50]))
            ->assertStatus(422)->json('vi_pham');
        $this->assertContains('Stop Loss nằm sau giá thanh lý ước tính', $vp);
        $this->assertContains('Ký quỹ 53,45 USDT vượt số dư khả dụng 49,42 USDT', $vp);

        // SL 49.500 nằm trước thanh lý -> không còn lỗi thanh lý
        $vp = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan(['gia_vao' => 50141.5, 'sl' => 49500, 'tp' => 56000, 'so_luong' => 0.052, 'don_bay' => 50]))
            ->assertStatus(422)->json('vi_pham');
        $this->assertNotContains('Stop Loss nằm sau giá thanh lý ước tính', $vp);

        // Isolated: chỉ ký quỹ 52,15 gánh -> thanh lý 49.335,4, SL 49.400 vẫn an toàn, 49.300 thì không
        $this->admin()->postJson('/admin/futures/quy-tac', array_merge(FuturesKyLuat::MAC_DINH, ['von' => 1000, 'ky_quy' => 'isolated', 'don_bay_max' => 125]))->assertOk();
        $this->assertSame('isolated', app(FuturesKyLuat::class)->quyTac()['qt']['ky_quy']);
        $vp = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan(['gia_vao' => 50141.5, 'sl' => 49300, 'tp' => 56000, 'so_luong' => 0.052, 'don_bay' => 50]))
            ->assertStatus(422)->json('vi_pham');
        $this->assertContains('Stop Loss nằm sau giá thanh lý ước tính', $vp);
    }

    public function test_nap_rut_von(): void
    {
        $this->lenhCu(-30); // vốn 1.000, lỗ 30 hôm nay -> chạm lỗ ngày 3%
        $tt = $this->admin()->postJson('/admin/futures/nap-rut', ['loai' => 'nap', 'so_tien' => 1000, 'ghi_chu' => 'Chuyển từ Spot'])->assertOk()->json('tt');
        $this->assertEqualsWithDelta(1970, $tt['von_hien_tai'], 1e-6);
        $this->assertEqualsWithDelta(2000, $tt['von_goc'], 1e-6);
        $this->assertEqualsWithDelta(1000, $tt['nap_hom_nay'], 1e-6);
        // Nạp giữa ngày không nới hạn mức lỗ hôm nay, vẫn khóa
        $this->assertEqualsWithDelta(30, $tt['gioi_han_lo'], 1e-6);
        $this->assertSame('lo_ngay', $tt['khoa'][0]['ma'] ?? null);

        $this->admin()->postJson('/admin/futures/nap-rut', ['loai' => 'rut', 'so_tien' => 5000])->assertStatus(422)->assertJsonValidationErrors('so_tien');
        $this->admin()->postJson('/admin/futures/nap-rut', ['loai' => 'nap', 'so_tien' => 5, 'luc' => now()->addDay()->toIso8601String()])->assertStatus(422)->assertJsonValidationErrors('luc');
        $this->admin()->postJson('/admin/futures/nap-rut', ['loai' => 'nap', 'so_tien' => 0])->assertStatus(422);

        $r = $this->admin()->postJson('/admin/futures/nap-rut', ['loai' => 'rut', 'so_tien' => 470])->assertOk();
        $this->assertEqualsWithDelta(1500, $r->json('tt.von_hien_tai'), 1e-6);
        $this->assertCount(2, $r->json('nap_rut'));

        // Ngày giao dịch sau: vốn đầu ngày gồm tiền nạp/rút hôm trước
        $this->travelTo(now()->addDay()->startOfDay()->addHours(8));
        $tt = $this->admin()->getJson('/admin/futures/du-lieu')->json('tt');
        $this->assertEqualsWithDelta(45, $tt['gioi_han_lo'], 1e-6); // 3% × 1.500
        $this->assertNotContains('lo_ngay', array_column($tt['khoa'], 'ma'));

        // Xóa lần rút -> vốn tính lại
        $id = collect($r->json('nap_rut'))->firstWhere('loai', 'rut')['id'];
        $this->admin()->deleteJson('/admin/futures/nap-rut/' . $id)->assertOk();
        $this->assertEqualsWithDelta(1970, $this->admin()->getJson('/admin/futures/du-lieu')->json('tt.von_hien_tai'), 1e-6);

        // Khớp số dư khi đã có tiền nạp: vốn ban đầu = số dư − nạp ròng − lãi/lỗ đã chốt
        $tt = $this->admin()->postJson('/admin/futures/quy-tac', array_merge(FuturesKyLuat::MAC_DINH, ['von' => -1000]))->assertStatus(422);
        $tt = $this->admin()->postJson('/admin/futures/quy-tac', array_merge(FuturesKyLuat::MAC_DINH, ['von' => 1048.12 - 1000 + 30]))->assertOk()->json('tt');
        $this->assertEqualsWithDelta(1048.12, $tt['von_hien_tai'], 1e-6);
    }

    private function lenhTrongGio(string $mo, string $dong, float $pnl): void
    {
        $this->admin()->postJson('/admin/futures/lenh', [
            'lich_su' => true, 'symbol' => 'BTCUSDT', 'huong' => 'long', 'gia_vao' => 100, 'sl' => 90,
            'so_luong' => 1, 'don_bay' => 5, 'gia_ra' => 100 + $pnl, 'phi' => 0, 'mo_luc' => $mo, 'dong_luc' => $dong,
        ])->assertCreated();
    }

    /** Số liệu chép từ màn "PnL Hợp đồng tương lai" của Binance lúc 00:37 ngày 10/12 (giờ VN). */
    public function test_lai_lo_truoc_do_gop_voi_nhat_ky_khong_dem_trung(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 00:37:00'));
        $muc = [
            ['loai' => 'usdm',  'ky' => 'tron_doi', 'ngay' => '2026-12-08', 'so_tien' => -49412.94],
            ['loai' => 'coinm', 'ky' => 'tron_doi', 'ngay' => '2026-12-08', 'so_tien' => -3755.05],
            ['loai' => 'usdm',  'ky' => 'ngay', 'ngay' => '2026-12-01', 'so_tien' => 321.92],
            ['loai' => 'usdm',  'ky' => 'ngay', 'ngay' => '2026-12-02', 'so_tien' => -1120],
            ['loai' => 'usdm',  'ky' => 'ngay', 'ngay' => '2026-12-08', 'so_tien' => 6.2],
            ['loai' => 'usdm',  'ky' => 'ngay', 'ngay' => '2026-12-09', 'so_tien' => 4.56],
            ['loai' => 'coinm', 'ky' => 'thang', 'ngay' => '2026-11-15', 'so_tien' => 82.56],
        ];
        $r = $this->admin()->postJson('/admin/futures/pnl-truoc', ['muc' => $muc, 'ghi_chu' => 'Binance'])->assertOk();
        $this->assertEqualsWithDelta(-49408.38, $r->json('dai_han.tron_doi.usdm'), 1e-6);   // mốc + ngày 9/12
        $this->assertEqualsWithDelta(-3755.05, $r->json('dai_han.tron_doi.coinm'), 1e-6);
        $this->assertEqualsWithDelta(-53163.43, $r->json('dai_han.tron_doi.tong'), 1e-6);
        $this->assertEqualsWithDelta(-787.32, $r->json('dai_han.thang.2026-12.usdm.v'), 1e-6);
        $this->assertEqualsWithDelta(82.56, $r->json('dai_han.thang.2026-11.coinm.v'), 1e-6);
        $this->assertTrue(FuturesPnlTruoc::where('ky', 'thang')->whereDate('ngay', '2026-11-01')->exists());

        // 00:30 ngày 10/12 giờ VN vẫn là ngày Binance 9/12, đóng trước lúc chép số (00:37) -> đã nằm trong số Binance, không cộng trùng
        $this->lenhTrongGio('2026-12-10T00:20:00+07:00', '2026-12-10T00:30:00+07:00', 10);
        $dh = $this->admin()->getJson('/admin/futures/du-lieu')->json('dai_han');
        $this->assertEqualsWithDelta(-49408.38, $dh['tron_doi']['usdm'], 1e-6);

        // Đóng sau lúc chép (00:45, vẫn ngày Binance 9/12) -> cộng thêm vào số Binance của ngày đó
        $this->travelTo(Carbon::parse('2026-12-10 00:50:00'));
        $this->lenhTrongGio('2026-12-10T00:42:00+07:00', '2026-12-10T00:45:00+07:00', 7);
        $dh = $this->admin()->getJson('/admin/futures/du-lieu')->json('dai_han');
        $this->assertEqualsWithDelta(-49401.38, $dh['tron_doi']['usdm'], 1e-6);
        $this->assertEqualsWithDelta(11.56, $dh['ngay']['2026-12-09']['usdm']['v'], 1e-6);
        $this->assertEqualsWithDelta(7, $dh['ngay']['2026-12-09']['usdm']['sau'], 1e-6);

        // 08:30 ngày 10/12 là ngày Binance 10/12 (chưa có số Binance) -> lấy từ nhật ký
        $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));
        $this->lenhTrongGio('2026-12-10T08:00:00+07:00', '2026-12-10T08:30:00+07:00', 5);
        $dh = $this->admin()->getJson('/admin/futures/du-lieu')->json('dai_han');
        $this->assertEqualsWithDelta(-49396.38, $dh['tron_doi']['usdm'], 1e-6);
        $this->assertSame('nhat_ky', $dh['ngay']['2026-12-10']['usdm']['n']);

        // Nhập lại cùng ngày thì ghi đè (sửa -1.12K thành số chính xác)
        $this->admin()->postJson('/admin/futures/pnl-truoc', ['muc' => [['loai' => 'usdm', 'ky' => 'ngay', 'ngay' => '2026-12-02', 'so_tien' => -1123.45]]])->assertOk();
        $this->assertSame(1, FuturesPnlTruoc::where('ky', 'ngay')->whereDate('ngay', '2026-12-02')->count());
    }

    public function test_cham_lo_thang_thi_khoa_toi_thang_sau(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 12:00:00'));
        $this->admin()->postJson('/admin/futures/pnl-truoc', ['muc' => [['loai' => 'usdm', 'ky' => 'ngay', 'ngay' => '2026-12-14', 'so_tien' => -120]]])->assertOk();
        $tt = $this->admin()->getJson('/admin/futures/du-lieu')->json('tt');
        $this->assertEqualsWithDelta(-120, $tt['pnl_thang'], 1e-6);
        // Vốn đầu tháng = vốn bây giờ (1000) − lãi/lỗ tháng (−120) = 1120 -> hạn mức 10% = 112
        $this->assertEqualsWithDelta(1120, $tt['von_dau_thang'], 1e-6);
        $this->assertEqualsWithDelta(112, $tt['gioi_han_thang'], 1e-6);
        $this->assertContains('lo_thang', array_column($tt['khoa'], 'ma'));

        $vp = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan())->assertStatus(422)->json('vi_pham');
        $this->assertContains('Đã chạm lỗ tối đa tháng (10% vốn) — nghỉ tới tháng sau', $vp);

        $this->travelTo(Carbon::parse('2027-01-01 08:00:00'));
        $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan())->assertCreated();
    }

    /** Funding lệnh mở trừ thẳng vào vốn (như số dư ví Binance), đóng lệnh tự dùng số đã cộng dồn; nhập được lãi/lỗ thực tế. */
    public function test_funding_lenh_mo_va_lai_lo_thuc_te(): void
    {
        $this->travelTo(Carbon::parse('2026-12-12 10:00:00'));
        $id = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan())->assertCreated()->json('id');
        $this->assertEqualsWithDelta(999.55, $this->admin()->getJson('/admin/futures/du-lieu')->json('tt.von_hien_tai'), 1e-6); // phí mở 0,45

        $tt = $this->admin()->putJson("/admin/futures/lenh/{$id}/funding", ['funding' => -0.36])->assertOk()->json('tt');
        $this->assertEqualsWithDelta(-0.36, $tt['funding_mo'], 1e-6);
        $this->assertEqualsWithDelta(999.19, $tt['von_hien_tai'], 1e-6);
        $this->admin()->putJson("/admin/futures/lenh/{$id}/funding", ['funding' => 'abc'])->assertStatus(422);

        // Đóng không gửi funding -> dùng -0,36 đã lưu: 9 − phí 0,9045 − 0,36
        $l = $this->admin()->postJson("/admin/futures/lenh/{$id}/dong", ['gia_ra' => 101000])->assertOk()->json('lenh.0');
        $this->assertEqualsWithDelta(-0.36, $l['funding'], 1e-6);
        $this->assertEqualsWithDelta(7.7355, $l['pnl'], 1e-6);
        $this->admin()->putJson("/admin/futures/lenh/{$id}/funding", ['funding' => -1])->assertStatus(422);

        // Lãi/lỗ ròng chép từ Binance: giữ đúng số, chênh lệch dồn vào phí
        $sua = $this->lenhChuan(['gia_ra' => 101000, 'funding' => -0.36]);
        $l = $this->admin()->putJson("/admin/futures/lenh/{$id}", $sua + ['pnl_thuc' => 7.5])->assertOk()->json('lenh.0');
        $this->assertEqualsWithDelta(7.5, $l['pnl'], 1e-6);
        $this->assertEqualsWithDelta(1.14, $l['phi'], 1e-6);
        $this->assertEqualsWithDelta(7.5 / FuturesLenh::find($id)->rui_ro, $l['r'], 1e-3);
        // Số thực tế cao hơn lãi giá + funding: phí 0, phần dư vào funding
        $l = $this->admin()->putJson("/admin/futures/lenh/{$id}", $sua + ['pnl_thuc' => 9.2])->assertOk()->json('lenh.0');
        $this->assertEqualsWithDelta(9.2, $l['pnl'], 1e-6);
        $this->assertEqualsWithDelta(0, $l['phi'], 1e-6);
        $this->assertEqualsWithDelta(0.2, $l['funding'], 1e-6);
        // Lưu lại không gửi số thực tế: tính từ phí/funding đã lưu -> giữ nguyên 9,2
        $l = $this->admin()->putJson("/admin/futures/lenh/{$id}", $this->lenhChuan(['gia_ra' => 101000, 'phi' => 0, 'funding' => 0.2]))->assertOk()->json('lenh.0');
        $this->assertEqualsWithDelta(9.2, $l['pnl'], 1e-6);
    }

    /** Chạm "Lãi/lỗ hôm nay" để dùng số PNL hôm nay của Binance: là ảnh chụp lúc nhập, lệnh đóng sau đó cộng thêm. */
    public function test_so_binance_hom_nay_la_anh_chup(): void
    {
        $this->travelTo(Carbon::parse('2026-12-12 10:00:00'));
        $this->lenhCu(9.2);
        $tt = $this->admin()->postJson('/admin/futures/pnl-truoc', ['muc' => [['loai' => 'usdm', 'ky' => 'ngay', 'ngay' => '2026-12-12', 'so_tien' => 8]]])->assertOk()->json('tt');
        $this->assertEqualsWithDelta(8, $tt['pnl_hom_nay'], 1e-6);
        $this->assertEqualsWithDelta(8, $tt['pnl_thang'], 1e-6);
        $this->assertEqualsWithDelta(1009.2 - 8, $tt['von_dau_ngay'], 1e-6);

        $this->travelTo(Carbon::parse('2026-12-12 10:01:00'));
        $this->lenhCu(-3);
        $tt = $this->admin()->getJson('/admin/futures/du-lieu')->json('tt');
        $this->assertEqualsWithDelta(5, $tt['pnl_hom_nay'], 1e-6);
        $this->assertEqualsWithDelta(5, $tt['pnl_thang'], 1e-6);

        // Chép lại cùng số lúc 10:02 -> mốc mới, lệnh 10:01 coi như đã nằm trong số Binance
        $this->travelTo(Carbon::parse('2026-12-12 10:02:00'));
        $tt = $this->admin()->postJson('/admin/futures/pnl-truoc', ['muc' => [['loai' => 'usdm', 'ky' => 'ngay', 'ngay' => '2026-12-12', 'so_tien' => 8]]])->assertOk()->json('tt');
        $this->assertEqualsWithDelta(8, $tt['pnl_hom_nay'], 1e-6);

        // Bỏ số Binance -> quay về nhật ký
        $tt = $this->admin()->deleteJson('/admin/futures/pnl-truoc/' . FuturesPnlTruoc::first()->id)->assertOk()->json('tt');
        $this->assertEqualsWithDelta(6.2, $tt['pnl_hom_nay'], 1e-6);

        // Số tháng của Binance cũng là ảnh chụp
        $tt = $this->admin()->postJson('/admin/futures/pnl-truoc', ['muc' => [['loai' => 'usdm', 'ky' => 'thang', 'ngay' => '2026-12-01', 'so_tien' => -20]]])->assertOk()->json('tt');
        $this->assertEqualsWithDelta(-20, $tt['pnl_thang'], 1e-6);
        $this->travelTo(Carbon::parse('2026-12-12 10:03:00'));
        $this->lenhCu(2);
        $this->assertEqualsWithDelta(-18, $this->admin()->getJson('/admin/futures/du-lieu')->json('tt.pnl_thang'), 1e-6);
    }

    public function test_ke_hoach_va_doi_gio_chot_la_noi_long(): void
    {
        $r = $this->admin()->postJson('/admin/futures/ke-hoach', ['bat_dau' => '2026-12', 'so_thang' => 24, 'muc_tieu_tong' => 53163.43])->assertOk();
        $this->assertSame(['bat_dau' => '2026-12', 'so_thang' => 24, 'muc_tieu_tong' => 53163.43], $r->json('kh'));
        $this->admin()->postJson('/admin/futures/ke-hoach', ['bat_dau' => '12/2026', 'so_thang' => 0, 'muc_tieu_tong' => -1])->assertStatus(422);

        $r = $this->admin()->postJson('/admin/futures/quy-tac', array_merge(FuturesKyLuat::MAC_DINH, ['gio_chot' => 0, 'lo_thang' => 5]))->assertOk();
        $this->assertSame(7, $r->json('qt.gio_chot'));            // đổi giờ chốt: chờ ngày giao dịch sau
        $this->assertSame(0, $r->json('cho.gia_tri.gio_chot'));
        $this->assertEquals(5, $r->json('qt.lo_thang'));            // siết lỗ tháng: áp dụng ngay
    }

    /** Ô giờ trên điện thoại chỉ tới phút: mở 10:15:40, đóng nhập "10:15" vẫn hợp lệ; "10:14" thì không. */
    public function test_dong_lenh_cung_phut_voi_luc_mo(): void
    {
        $this->travelTo(Carbon::parse('2026-12-11 10:15:40', config('app.timezone')));
        $id = $this->admin()->postJson('/admin/futures/lenh', $this->lenhChuan())->assertCreated()->json('id');
        $this->travel(5)->seconds();
        $this->admin()->postJson("/admin/futures/lenh/$id/dong", ['gia_ra' => 100500, 'dong_luc' => '2026-12-11T10:14:00+07:00'])
            ->assertStatus(422)->assertJsonValidationErrors('dong_luc');
        $this->admin()->postJson("/admin/futures/lenh/$id/dong", ['gia_ra' => 100500, 'dong_luc' => '2026-12-11T10:15:00+07:00'])->assertOk();
        $l = FuturesLenh::findOrFail($id);
        $this->assertSame('dong', $l->trang_thai);
        $this->assertTrue($l->dong_luc->gte($l->mo_luc));
    }

    /** Bảng giá đã lưu (ví dụ chỉ còn BTC, ETH, BNB) được thêm vàng + bạc, không trùng, giữ thứ tự cũ. */
    public function test_them_vang_bac_vao_bang_gia_da_luu(): void
    {
        $this->admin()->postJson('/admin/futures/quy-tac', array_merge(FuturesKyLuat::MAC_DINH, ['watchlist' => ['BTCUSDT', 'ETHUSDT', 'BNBUSDT', 'XAGUSDT']]))->assertOk();
        $m = require database_path('migrations/2026_12_10_000002_futures_them_vang_bac_vao_bang_gia.php');
        $m->up();
        $m->up();
        $this->assertSame(['BTCUSDT', 'ETHUSDT', 'BNBUSDT', 'XAGUSDT', 'XAUUSDT'], app(FuturesKyLuat::class)->quyTac()['qt']['watchlist']);
        $this->admin()->get('/admin/futures')->assertOk()->assertSee('XAUUSDT');
    }
}
