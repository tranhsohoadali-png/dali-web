<?php

namespace Tests\Feature;

use App\Services\FuturesAiCham;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * AI chấm lệnh (/admin/futures/ai-cham): máy chủ ghép phiếu lệnh từ trình duyệt với quy tắc + lịch sử thật,
 * hỏi Claude qua SDK Anthropic (HTTP được thay bằng MockHandler, không gọi mạng thật).
 * Chạy: php artisan test --filter=FuturesAiTest
 */
class FuturesAiTest extends TestCase
{
    use RefreshDatabase;

    private array $daGui = [];

    private function admin(): static
    {
        return $this->withSession(['admin_logged_in' => true]);
    }

    private function coKhoa(): void
    {
        DB::table('admin_settings')->updateOrInsert(['key' => 'anthropic_key'], ['value' => 'sk-ant-test', 'updated_at' => now()]);
    }

    /** Thay HTTP của SDK bằng các phản hồi định sẵn, ghi lại request đã gửi. */
    private function giaLap(Response ...$tra): void
    {
        $stack = HandlerStack::create(new MockHandler($tra));
        $stack->push(Middleware::history($this->daGui));
        $this->app->instance(FuturesAiCham::HTTP, new GuzzleClient(['handler' => $stack]));
    }

    private function traLoi(array $json, string $stop = 'end_turn'): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], json_encode([
            'id' => 'msg_1', 'type' => 'message', 'role' => 'assistant', 'model' => 'claude-opus-5-5',
            'content' => [['type' => 'text', 'text' => json_encode($json, JSON_UNESCAPED_UNICODE)]],
            'stop_reason' => $stop, 'stop_sequence' => null,
            'usage' => ['input_tokens' => 3000, 'output_tokens' => 1000],
        ]));
    }

    private function phieu(array $doi = []): array
    {
        return array_merge([
            'symbol' => 'BTCUSDT', 'huong' => 'long', 'gia_vao' => 50000, 'gia_hien_tai' => 50000, 'don_bay' => 5,
            'so_luong' => 0.004, 'sl' => 49550, 'tp' => 51100,
            'chi_so' => ['gia_thanh_ly' => null, 'rr' => 2.5, 'rui_ro_pct_von' => 0.82, 'ly_do_giam_rui_ro' => 'thua 3 lệnh liên tiếp', 'Bad-Key' => 1, 'mang' => [1, 2]],
            'app' => ['diem' => 100, 'nhan' => 'Lệnh tốt', 'ly' => ['Tốt: Rủi ro 0,82% vốn']],
            'nen' => ['khung' => '15m', 'ohlc' => [[1700000000000, 49900, 50100, 49800, 50000], [1700000900000, 50000, 50200, 49950, 50050]]],
            'phuong_an' => [
                ['ten' => 'Vào ngay', 'kieu' => 'ngay', 'gia_vao' => 50000, 'sl' => 49550, 'tp' => 51100, 'rr' => 2.44, 'kha_nang_khop_24h' => 1, 'ky_vong_usdt' => 0.8, 'de_xuat' => false, 'mo_ta' => 'SL sau vùng đỡ 49.600'],
                ['ten' => 'Chờ hồi về vùng đỡ', 'kieu' => 'hoi', 'gia_vao' => 49650, 'sl' => 49450, 'tp' => 51100, 'rr' => 7.2, 'kha_nang_khop_24h' => 0.62, 'ky_vong_usdt' => null, 'de_xuat' => true, 'mo_ta' => 'Limit ở mép vùng đỡ'],
            ],
            'muc_gia' => ['duoi_gia' => [[49600, 3]], 'tren_gia' => [[51200, 2]], 'vi_tri_bien_30_nen_pct' => 72.5, 'day_30_nen' => 49500, 'dinh_30_nen' => 50300],
        ], $doi);
    }

    public function test_chua_co_khoa_thi_bao_noi_dien(): void
    {
        $this->admin()->get('/admin/futures')->assertOk()->assertSee('AI chấm lệnh');
        $this->assertFalse($this->admin()->getJson('/admin/futures/du-lieu')->json('ai'));
        $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu())
            ->assertStatus(422)->assertJson(['ok' => false, 'thieu_khoa' => true])
            ->assertJsonPath('error', 'Chưa có khóa API Anthropic — điền ở Cài đặt › Trí tuệ nhân tạo (Claude).');
    }

    public function test_cham_lenh_gui_dung_yeu_cau_va_tra_ket_qua(): void
    {
        $this->coKhoa();
        $this->giaLap($this->traLoi([
            'diem' => 140, 'ket_luan' => 'chinh', 'tom_tat' => 'Rủi ro ổn nhưng TP sát kháng cự.', 'cau_truc' => 'Giá đi ngang 49.800–50.200.',
            'diem_manh' => ['SL dưới đáy', 'Rủi ro 0,82%', 'R:R 2,5', 'thừa'], 'rui_ro' => ['TP sát kháng cự 51.000'],
            'nen_lam' => ['Hạ TP về 50.950'], 'dieu_kien_huy' => 'Đóng nến 15m dưới 49.550.',
            'diem_vao' => ['kieu' => 'limit', 'gia_vao' => 49650, 'sl' => 49450, 'tp' => 50950, 'ly_do' => 'Chờ hồi về vùng đỡ 49.600 đã chạm 3 lần.'],
        ]));
        $this->assertTrue($this->admin()->getJson('/admin/futures/du-lieu')->json('ai'));
        $r = $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu())->assertOk();
        $r->assertJsonPath('ok', true)->assertJsonPath('kq.diem', 100)->assertJsonPath('kq.ket_luan', 'chinh')
          ->assertJsonPath('kq.nen_lam.0', 'Hạ TP về 50.950')->assertJsonPath('model', 'claude-opus-5-5');
        $this->assertCount(3, $r->json('kq.diem_manh'));
        $this->assertEquals(['kieu' => 'limit', 'gia_vao' => 49650, 'sl' => 49450, 'tp' => 50950, 'ly_do' => 'Chờ hồi về vùng đỡ 49.600 đã chạm 3 lần.'], $r->json('kq.diem_vao'));
        $this->assertEqualsWithDelta(0.032, $r->json('chi_phi'), 1e-9); // 3000 × $4/M + 1000 × $20/M

        $this->assertCount(1, $this->daGui);
        $req = $this->daGui[0]['request'];
        $this->assertSame('Bearer sk-ant-test', $req->getHeaderLine('Authorization')); // SDK 1.x gửi khóa API dạng Bearer
        $this->assertStringContainsString('server-side-fallback-2026-07-01', $req->getHeaderLine('anthropic-beta'));
        $b = json_decode((string) $req->getBody(), true);
        $this->assertSame('claude-opus-5-5', $b['model']);
        $this->assertSame('default', $b['fallbacks']);
        $this->assertSame('json_schema', $b['output_config']['format']['type']);
        $this->assertSame('medium', $b['output_config']['effort']);
        $noi = json_decode(substr($b['messages'][0]['content'], strpos($b['messages'][0]['content'], '{')), true);
        $this->assertSame('BTCUSDT', $noi['phieu_lenh']['symbol']);
        $this->assertSame(['gia_thanh_ly' => null, 'rr' => 2.5, 'rui_ro_pct_von' => 0.82, 'ly_do_giam_rui_ro' => 'thua 3 lệnh liên tiếp'], $noi['phieu_lenh']['chi_so']);
        $this->assertSame([], $noi['vi_pham_quy_tac_neu_vao_that']); // lệnh trong quy tắc mặc định
        $this->assertArrayHasKey('cung_cap_va_huong', $noi['lich_su']);
        $this->assertSame(1, $noi['quy_tac']['rui_ro_lenh']);
        // Phương án điểm vào + vùng giá được chuyển cho AI, schema bắt buộc trả diem_vao
        $this->assertCount(2, $noi['phieu_lenh']['phuong_an_vao']);
        $this->assertSame('chờ hồi (Limit)', $noi['phieu_lenh']['phuong_an_vao'][1]['kieu']);
        $this->assertTrue($noi['phieu_lenh']['phuong_an_vao'][1]['app_de_xuat']);
        $this->assertSame([[49600, 3]], $noi['phieu_lenh']['muc_gia']['duoi_gia']);
        $this->assertContains('diem_vao', $b['output_config']['format']['schema']['required']);
        $this->assertStringContainsString('đề xuất điểm vào', $b['messages'][0]['content']);
    }

    public function test_diem_vao_sai_phia_hoac_qua_xa_thi_bo_so(): void
    {
        $long = ['huong' => 'long', 'gia_vao' => 50000, 'gia_hien_tai' => 50000];
        $ly = 'lý do';
        // Hợp lệ
        $this->assertSame(49650.0, FuturesAiCham::lamSachVao(['kieu' => 'limit', 'gia_vao' => 49650, 'sl' => 49450, 'tp' => 50950, 'ly_do' => $ly], $long)['gia_vao']);
        // SL phía trên giá vào của lệnh Long, TP dưới giá vào, giá vào cách > 15%: bỏ số, giữ lý do
        foreach ([['gia_vao' => 49650, 'sl' => 49800, 'tp' => 50950], ['gia_vao' => 49650, 'sl' => 49450, 'tp' => 49000], ['gia_vao' => 40000, 'sl' => 39000, 'tp' => 45000]] as $x) {
            $this->assertSame(['kieu' => 'limit', 'gia_vao' => null, 'sl' => null, 'tp' => null, 'ly_do' => $ly], FuturesAiCham::lamSachVao(['kieu' => 'limit', 'ly_do' => $ly] + $x, $long));
        }
        // Short: SL trên, TP dưới
        $this->assertNotNull(FuturesAiCham::lamSachVao(['kieu' => 'thi_truong', 'gia_vao' => 50000, 'sl' => 50400, 'tp' => 49000, 'ly_do' => $ly], ['huong' => 'short'] + $long)['sl']);
        $this->assertNull(FuturesAiCham::lamSachVao(['kieu' => 'thi_truong', 'gia_vao' => 50000, 'sl' => 49600, 'tp' => 49000, 'ly_do' => $ly], ['huong' => 'short'] + $long)['sl']);
        // Không vào: không có số; kiểu lạ → bỏ
        $this->assertSame(['kieu' => 'khong_vao', 'gia_vao' => null, 'sl' => null, 'tp' => null, 'ly_do' => $ly], FuturesAiCham::lamSachVao(['kieu' => 'khong_vao', 'gia_vao' => 0, 'sl' => 0, 'tp' => 0, 'ly_do' => $ly], $long));
        $this->assertNull(FuturesAiCham::lamSachVao(['kieu' => 'stop'], $long));
        $this->assertNull(FuturesAiCham::lamSachVao(null, $long));
    }

    public function test_loi_tu_ai_duoc_dich_sang_tieng_viet(): void
    {
        $this->coKhoa();
        $this->giaLap(
            new Response(401, ['Content-Type' => 'application/json'], json_encode(['type' => 'error', 'error' => ['type' => 'authentication_error', 'message' => 'invalid x-api-key']])),
            $this->traLoi([], 'refusal'),
            new Response(400, ['Content-Type' => 'application/json'], json_encode(['type' => 'error', 'error' => ['type' => 'invalid_request_error', 'message' => 'Your credit balance is too low']])),
        );
        $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu())->assertStatus(422)
            ->assertJson(['ok' => false, 'thieu_khoa' => true])->assertJsonPath('error', 'Khóa API Anthropic sai — kiểm tra ở Cài đặt › Trí tuệ nhân tạo (Claude).');
        $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu())->assertStatus(422)->assertJsonPath('error', 'AI từ chối phân tích lệnh này.');
        $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu())->assertStatus(422)
            ->assertJsonPath('error', 'Hết tín dụng API Anthropic — nạp thêm ở console.anthropic.com (Plans & Billing).');
    }

    public function test_kiem_phieu_va_dang_nhap(): void
    {
        $this->postJson('/admin/futures/ai-cham', $this->phieu())->assertRedirect(route('admin.login'));
        $this->coKhoa();
        $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu(['symbol' => 'btc usdt', 'don_bay' => 500]))
            ->assertStatus(422)->assertJsonValidationErrors(['symbol', 'don_bay']);
        $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu(['nen' => ['khung' => '15m', 'ohlc' => [[1, 2, 3]]]]))
            ->assertStatus(422)->assertJsonValidationErrors(['nen.ohlc.0']);
        $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu(['phuong_an' => [['ten' => 'x', 'kieu' => 'breakout', 'gia_vao' => 1, 'sl' => 1, 'tp' => 1]], 'muc_gia' => ['duoi_gia' => [[1]]]]))
            ->assertStatus(422)->assertJsonValidationErrors(['phuong_an.0.kieu', 'muc_gia.duoi_gia.0']);
        $this->assertCount(0, $this->daGui);
    }

    public function test_thanh_khoan_long_short_va_vung_thanh_ly_gui_cho_ai(): void
    {
        $this->coKhoa();
        $this->giaLap($this->traLoi([
            'diem' => 70, 'ket_luan' => 'chinh', 'tom_tat' => 'SL sát cụm thanh lý ước tính.', 'cau_truc' => 'Đi ngang.',
            'diem_manh' => [], 'rui_ro' => [], 'nen_lam' => [], 'dieu_kien_huy' => '',
            'diem_vao' => ['kieu' => 'thi_truong', 'gia_vao' => 50000, 'sl' => 49300, 'tp' => 51100, 'ly_do' => 'x'],
        ]));
        $tk = ['long_pct_tai_khoan' => 66.5, 'ty_le_ls_top_trader_vi_the' => 0.88, 'oi_doi_24h_pct' => 3.2, 'mua_ban_chu_dong_1h' => null,
            'Bad-Key' => 1, 'chu' => 'bỏ', 'mang' => [1], 'vung_thanh_ly_tren' => [[51200, 12500000]], 'vung_thanh_ly_duoi' => [[49500, 8000000], [48800, 3000000]]];
        $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu(['thanh_khoan' => $tk]))->assertOk();
        $b = json_decode((string) $this->daGui[0]['request']->getBody(), true);
        $noi = json_decode(substr($b['messages'][0]['content'], strpos($b['messages'][0]['content'], '{')), true);
        $t = $noi['phieu_lenh']['thanh_khoan'];
        $this->assertSame(66.5, $t['long_pct_tai_khoan']);
        $this->assertSame(0.88, $t['ty_le_ls_top_trader_vi_the']);
        $this->assertArrayHasKey('mua_ban_chu_dong_1h', $t);
        $this->assertArrayNotHasKey('Bad-Key', $t);
        $this->assertArrayNotHasKey('chu', $t);
        $this->assertArrayNotHasKey('mang', $t);
        $this->assertSame([[51200, 12500000]], $t['vung_thanh_ly_tren']);
        $this->assertCount(2, $t['vung_thanh_ly_duoi']);
        $this->assertStringContainsString('ƯỚC TÍNH', $t['ghi_chu']);
        $this->assertStringContainsString('vùng thanh lý', $b['system'][0]['text'] ?? json_encode($b['system'], JSON_UNESCAPED_UNICODE));
        // Không gửi thì không có khóa thanh_khoan; sai dạng thì 422
        $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu(['thanh_khoan' => ['vung_thanh_ly_tren' => [[1]]]]))
            ->assertStatus(422)->assertJsonValidationErrors(['thanh_khoan.vung_thanh_ly_tren.0']);
    }
}
