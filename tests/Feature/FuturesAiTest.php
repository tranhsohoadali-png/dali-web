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
        ]));
        $this->assertTrue($this->admin()->getJson('/admin/futures/du-lieu')->json('ai'));
        $r = $this->admin()->postJson('/admin/futures/ai-cham', $this->phieu())->assertOk();
        $r->assertJsonPath('ok', true)->assertJsonPath('kq.diem', 100)->assertJsonPath('kq.ket_luan', 'chinh')
          ->assertJsonPath('kq.nen_lam.0', 'Hạ TP về 50.950')->assertJsonPath('model', 'claude-opus-5-5');
        $this->assertCount(3, $r->json('kq.diem_manh'));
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
        $this->assertCount(0, $this->daGui);
    }
}
