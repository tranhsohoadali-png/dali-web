<?php

namespace Tests\Feature;

use App\Models\FuturesLenh;
use App\Services\FuturesDongBo;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Đồng bộ Binance bằng khóa chỉ đọc (API giả bằng Http::fake).
 * Chạy: php artisan test --filter=FuturesDongBoTest
 */
class FuturesDongBoTest extends TestCase
{
    use RefreshDatabase;

    private const KEY = 'AbCdEfGhIjKlMnOpQrStUvWxYz0123456789AbCdEfGhIjKlMnOpQrStUvWx9z1K';
    private const SECRET = 'SeCrEtSeCrEtSeCrEt0123456789SeCrEtSeCrEtSeCrEt0123456789ZzYyXxWw';

    private int $now;
    private array $quyen = ['ipRestrict' => true, 'enableReading' => true, 'enableFutures' => false, 'enableWithdrawals' => false];
    private array $trades = [];
    private array $income = [];
    private array $viThe = [];
    private array $algo = [];
    private ?int $chan = null; // trả mã HTTP này cho mọi lệnh gọi fapi

    protected function setUp(): void
    {
        parent::setUp();
        $this->now = (int) floor(microtime(true) * 1000);
        $d = 86400000;
        $h = 3600000;
        $T1 = $this->now - 20 * $d;
        $T2 = $this->now - 10 * $d;
        $T3 = $this->now - 3 * $d;
        $this->trades = [
            // BTC chu kỳ 1 (long, đã đóng) — có lệnh ghi tay tương ứng
            ['symbol' => 'BTCUSDT', 'id' => 101, 'side' => 'BUY', 'price' => '50000', 'qty' => '0.01', 'realizedPnl' => '0', 'commission' => '0.25', 'commissionAsset' => 'USDT', 'positionSide' => 'BOTH', 'time' => $T1],
            ['symbol' => 'BTCUSDT', 'id' => 102, 'side' => 'SELL', 'price' => '51000', 'qty' => '0.01', 'realizedPnl' => '10', 'commission' => '0.255', 'commissionAsset' => 'USDT', 'positionSide' => 'BOTH', 'time' => $T1 + 2 * $h],
            // BTC: short 0.02 rồi một lần MUA 0.03 vừa đóng short vừa mở long 0.01, sau đó đóng long — vào thẳng trên sàn
            ['symbol' => 'BTCUSDT', 'id' => 201, 'side' => 'SELL', 'price' => '52000', 'qty' => '0.02', 'realizedPnl' => '0', 'commission' => '0.52', 'commissionAsset' => 'USDT', 'positionSide' => 'BOTH', 'time' => $T2],
            ['symbol' => 'BTCUSDT', 'id' => 202, 'side' => 'BUY', 'price' => '51000', 'qty' => '0.03', 'realizedPnl' => '20', 'commission' => '0.765', 'commissionAsset' => 'USDT', 'positionSide' => 'BOTH', 'time' => $T2 + $h],
            ['symbol' => 'BTCUSDT', 'id' => 203, 'side' => 'SELL', 'price' => '51500', 'qty' => '0.01', 'realizedPnl' => '5', 'commission' => '0.2575', 'commissionAsset' => 'USDT', 'positionSide' => 'BOTH', 'time' => $T2 + 2 * $h],
            // ETH đang mở long 0.5 — có lệnh mở trong app với SL kế hoạch 2950, trên sàn SL dời xuống 2900
            ['symbol' => 'ETHUSDT', 'id' => 301, 'side' => 'BUY', 'price' => '3000', 'qty' => '0.5', 'realizedPnl' => '0', 'commission' => '0.75', 'commissionAsset' => 'USDT', 'positionSide' => 'BOTH', 'time' => $T3],
            // SOL mở từ 40 ngày trước (trước ngày bắt đầu đồng bộ) và vẫn đang mở
            ['symbol' => 'SOLUSDT', 'id' => 401, 'side' => 'BUY', 'price' => '100', 'qty' => '10', 'realizedPnl' => '0', 'commission' => '0.5', 'commissionAsset' => 'USDT', 'positionSide' => 'BOTH', 'time' => $this->now - 40 * $d],
        ];
        foreach ($this->trades as $t) {
            $this->income[] = ['symbol' => $t['symbol'], 'incomeType' => 'COMMISSION', 'income' => '-' . $t['commission'], 'asset' => 'USDT', 'time' => $t['time'], 'tranId' => 9000 + $t['id']];
            if ((float) $t['realizedPnl'] != 0) $this->income[] = ['symbol' => $t['symbol'], 'incomeType' => 'REALIZED_PNL', 'income' => $t['realizedPnl'], 'asset' => 'USDT', 'time' => $t['time'], 'tranId' => 8000 + $t['id']];
        }
        $this->income[] = ['symbol' => 'BTCUSDT', 'incomeType' => 'FUNDING_FEE', 'income' => '-0.1', 'asset' => 'USDT', 'time' => $T1 + $h, 'tranId' => 7001];
        $this->income[] = ['symbol' => 'ETHUSDT', 'incomeType' => 'FUNDING_FEE', 'income' => '-0.3', 'asset' => 'USDT', 'time' => $T3 + 8 * $h, 'tranId' => 7002];
        $this->income[] = ['symbol' => 'SOLUSDT', 'incomeType' => 'FUNDING_FEE', 'income' => '0.2', 'asset' => 'USDT', 'time' => $this->now - 35 * $d, 'tranId' => 7003];
        $this->income[] = ['symbol' => 'SOLUSDT', 'incomeType' => 'FUNDING_FEE', 'income' => '0.1', 'asset' => 'USDT', 'time' => $this->now - 2 * $d, 'tranId' => 7004];
        $this->viThe = [
            ['symbol' => 'ETHUSDT', 'positionSide' => 'BOTH', 'positionAmt' => '0.5', 'entryPrice' => '3000', 'markPrice' => '3010'],
            ['symbol' => 'SOLUSDT', 'positionSide' => 'BOTH', 'positionAmt' => '10', 'entryPrice' => '100', 'markPrice' => '101'],
        ];
        $this->algo = [
            ['algoId' => 1, 'algoType' => 'CONDITIONAL', 'orderType' => 'STOP_MARKET', 'symbol' => 'ETHUSDT', 'side' => 'SELL', 'positionSide' => 'BOTH', 'triggerPrice' => '2900', 'closePosition' => true, 'algoStatus' => 'NEW'],
            ['algoId' => 2, 'algoType' => 'CONDITIONAL', 'orderType' => 'TAKE_PROFIT_MARKET', 'symbol' => 'SOLUSDT', 'side' => 'SELL', 'positionSide' => 'BOTH', 'triggerPrice' => '120', 'closePosition' => true, 'algoStatus' => 'NEW'],
        ];
        Http::fake(fn (Request $r) => $this->traLoi($r));
        DB::table('admin_settings')->insert(['key' => 'futures_quy_tac', 'value' => json_encode(['qt' => ['von' => 1000, 'don_bay_max' => 10, 'lenh_mo_max' => 3, 'lenh_ngay' => 10]]), 'created_at' => now(), 'updated_at' => now()]);
    }

    private function traLoi(Request $r)
    {
        $u = parse_url($r->url());
        parse_str($u['query'] ?? '', $q);
        $p = $u['path'];
        if ($this->chan && str_contains($u['host'], 'fapi')) return Http::response(['code' => 0, 'msg' => 'Service unavailable from a restricted location'], $this->chan);
        if ($p === '/fapi/v1/time') return Http::response(['serverTime' => $this->now]);
        if ($p === '/fapi/v1/ticker/price') return Http::response(['symbol' => $q['symbol'], 'price' => '600']);
        if (!isset($q['signature'], $q['timestamp']) || $r->header('X-MBX-APIKEY')[0] !== self::KEY) return Http::response(['code' => -2015, 'msg' => 'Invalid API-key, IP, or permissions for action.'], 401);
        $trong = fn ($t) => (!isset($q['startTime']) || $t >= (int) $q['startTime']) && (!isset($q['endTime']) || $t <= (int) $q['endTime']);
        return match ($p) {
            '/sapi/v1/account/apiRestrictions' => Http::response($this->quyen),
            '/fapi/v3/balance' => Http::response([['asset' => 'USDT', 'balance' => '1234.5', 'crossWalletBalance' => '1234.5', 'availableBalance' => '1000']]),
            '/fapi/v3/positionRisk' => Http::response($this->viThe),
            '/fapi/v1/symbolConfig' => Http::response([['symbol' => 'BTCUSDT', 'marginType' => 'CROSSED', 'leverage' => 20], ['symbol' => 'ETHUSDT', 'marginType' => 'CROSSED', 'leverage' => 5], ['symbol' => 'SOLUSDT', 'marginType' => 'CROSSED', 'leverage' => 3]]),
            '/fapi/v1/openOrders' => Http::response([]),
            '/fapi/v1/openAlgoOrders' => Http::response($this->algo),
            '/fapi/v1/income' => Http::response(array_values(array_filter($this->income, fn ($x) => $trong($x['time'])
                && (!isset($q['symbol']) || $x['symbol'] === $q['symbol']) && (!isset($q['incomeType']) || $x['incomeType'] === $q['incomeType'])))),
            '/fapi/v1/userTrades' => (function () use ($q, $trong) {
                $this->assertLessThanOrEqual(7 * 86400000, (int) $q['endTime'] - (int) $q['startTime'], 'cửa sổ userTrades quá 7 ngày');
                return Http::response(array_values(array_filter($this->trades, fn ($t) => $t['symbol'] === $q['symbol'] && $trong($t['time']))));
            })(),
            default => Http::response(['code' => -1, 'msg' => 'unknown ' . $p], 404),
        };
    }

    private function admin(): static
    {
        return $this->withSession(['admin_logged_in' => true]);
    }

    private function lenhTay(): array
    {
        $T1 = Carbon::createFromTimestampMs($this->now - 20 * 86400000);
        $btc = FuturesLenh::create(['symbol' => 'BTCUSDT', 'huong' => 'long', 'trang_thai' => 'dong', 'gia_vao' => 50010, 'sl' => 49500, 'so_luong' => 0.01,
            'don_bay' => 10, 'gia_ra' => 51000, 'phi' => 0.5, 'funding' => 0, 'pnl' => 9.4, 'setup' => 'Breakout H4', 'vi_pham' => [],
            'mo_luc' => $T1->copy()->addMinutes(10), 'dong_luc' => $T1->copy()->addHours(2)]);
        $eth = FuturesLenh::create(['symbol' => 'ETHUSDT', 'huong' => 'long', 'trang_thai' => 'mo', 'gia_vao' => 3001, 'sl' => 2950, 'tp' => 3200, 'so_luong' => 0.5,
            'don_bay' => 5, 'setup' => 'Theo trend', 'vi_pham' => [], 'mo_luc' => Carbon::createFromTimestampMs($this->now - 3 * 86400000)->subMinutes(3)]);
        $xau = FuturesLenh::create(['symbol' => 'XAUUSDT', 'huong' => 'long', 'trang_thai' => 'mo', 'gia_vao' => 2600, 'sl' => 2580, 'so_luong' => 0.1,
            'don_bay' => 10, 'setup' => 'Thử', 'vi_pham' => [], 'mo_luc' => now()->subHours(5)]);
        return [$btc, $eth, $xau];
    }

    private function ketNoi()
    {
        return $this->admin()->postJson('/admin/futures/binance', ['api_key' => self::KEY, 'api_secret' => ' ' . self::SECRET . ' ', 'tu' => now()->subDays(30)->toDateString()]);
    }

    public function test_ket_noi_chi_xem_truoc_khong_ghi_gi(): void
    {
        $this->lenhTay();
        $truoc = FuturesLenh::orderBy('id')->get()->toArray();
        $r = $this->ketNoi()->assertOk();
        $r->assertJsonPath('bn.co', true)->assertJsonPath('bn.xac_nhan', false)->assertJsonPath('bn.duoi', substr(self::KEY, -4))
            ->assertJsonPath('dong_bo.ap_dung', false);
        $this->assertCount(3, $r->json('dong_bo.them'), 'BTC short + BTC long (đảo chiều) + SOL mở từ trước');
        $this->assertCount(2, $r->json('dong_bo.cap_nhat'), 'BTC ghi tay + ETH đang mở');
        $this->assertSame(['XAUUSDT'], array_column($r->json('dong_bo.khong_thay'), 'symbol'));
        $this->assertEquals(1234.5, $r->json('dong_bo.so_du'));
        $this->assertSame($truoc, FuturesLenh::orderBy('id')->get()->toArray(), 'xem trước không được ghi');
        // Không lộ khóa
        $this->assertStringNotContainsString(self::SECRET, $r->getContent());
        $this->assertStringNotContainsString(self::KEY, $r->getContent());
        $luu = DB::table('admin_settings')->where('key', FuturesDongBo::KHOA)->value('value');
        $this->assertStringNotContainsString(self::SECRET, $luu, 'secret phải được mã hóa');
        $this->assertStringNotContainsString(self::KEY, $luu);
        Http::assertSent(fn (Request $q) => str_contains($q->url(), 'apiRestrictions') && str_contains($q->url(), 'signature=') && $q->hasHeader('X-MBX-APIKEY', self::KEY));
        Http::assertNotSent(fn (Request $q) => $q->method() !== 'GET');
    }

    public function test_ap_dung_dung_so_lieu_va_khong_tao_trung(): void
    {
        [$btc, $eth, $xau] = $this->lenhTay();
        $this->ketNoi()->assertOk();
        $r = $this->admin()->postJson('/admin/futures/binance/dong-bo', ['ap_dung' => true])->assertOk();
        $r->assertJsonPath('bn.xac_nhan', true);

        // Lệnh ghi tay BTC: số theo Binance, giữ setup + SL kế hoạch
        $btc->refresh();
        $this->assertSame('BTCUSDT:BOTH:101', $btc->bn_ma);
        $this->assertSame('app', $btc->nguon);
        $this->assertEqualsWithDelta(50000, $btc->gia_vao, 1e-9);
        $this->assertEqualsWithDelta(51000, $btc->gia_ra, 1e-9);
        $this->assertEqualsWithDelta(10 - 0.505 - 0.1, $btc->pnl, 1e-6, 'lãi/lỗ ròng = realizedPnl − phí + funding');
        $this->assertEqualsWithDelta(-0.1, $btc->funding, 1e-9);
        $this->assertEqualsWithDelta(0.505, $btc->phi, 1e-6);
        $this->assertSame('Breakout H4', $btc->setup);
        $this->assertEquals(49500, $btc->sl);
        $this->assertEqualsWithDelta($btc->pnl / $btc->rui_ro, $btc->r, 1e-3);

        // Đảo chiều trong một lần khớp: short 0.02 đóng + long 0.01 mở rồi đóng
        $short = FuturesLenh::where('bn_ma', 'BTCUSDT:BOTH:201')->firstOrFail();
        $long = FuturesLenh::where('bn_ma', 'BTCUSDT:BOTH:202b')->firstOrFail();
        $this->assertSame(['short', 'binance', 'dong'], [$short->huong, $short->nguon, $short->trang_thai]);
        $this->assertEqualsWithDelta(0.02, $short->so_luong, 1e-12);
        $this->assertEqualsWithDelta(20 - 0.52 - 0.765 * 2 / 3, $short->pnl, 1e-6);
        $this->assertEqualsWithDelta(5 - 0.765 / 3 - 0.2575, $long->pnl, 1e-6);
        $this->assertEqualsWithDelta(51000, $long->gia_vao, 1e-9);
        $this->assertEqualsWithDelta(51500, $long->gia_ra, 1e-9);
        $this->assertContains(FuturesDongBo::NGOAI_APP, $short->vi_pham);
        $this->assertContains('Đòn bẩy 20x vượt giới hạn 10x', $short->vi_pham);
        $this->assertSame(20, $short->don_bay);

        // ETH đang mở: ghép lệnh mở trong app, giữ SL kế hoạch, phát hiện SL trên sàn bị dời xa hơn
        $eth->refresh();
        $this->assertSame(['mo', 'ETHUSDT:BOTH:301'], [$eth->trang_thai, $eth->bn_ma]);
        $this->assertEqualsWithDelta(3000, $eth->gia_vao, 1e-9);
        $this->assertEqualsWithDelta(-0.3, $eth->funding, 1e-9);
        $this->assertEquals(2950, $eth->sl);
        $this->assertContains(FuturesDongBo::DOI_SL, $eth->vi_pham);

        // SOL mở từ 40 ngày trước: lùi cửa sổ tìm được lệnh mở, lấy SL/TP đang treo, funding đủ cả 2 kỳ
        $sol = FuturesLenh::where('symbol', 'SOLUSDT')->firstOrFail();
        $this->assertSame(['mo', 'binance', 'SOLUSDT:BOTH:401'], [$sol->trang_thai, $sol->nguon, $sol->bn_ma]);
        $this->assertEqualsWithDelta(0.3, $sol->funding, 1e-9);
        $this->assertNull($sol->sl);
        $this->assertEquals(120, $sol->tp);
        $this->assertContains('Chưa đặt Stop Loss', $sol->vi_pham);

        // XAU: không có trên sàn → giữ nguyên, chỉ báo
        $this->assertSame('mo', $xau->refresh()->trang_thai);
        $this->assertNull($xau->bn_ma);

        $dem = FuturesLenh::count();
        $snap = FuturesLenh::orderBy('id')->get(['id', 'gia_vao', 'pnl', 'funding', 'vi_pham'])->toArray();
        $r2 = $this->admin()->postJson('/admin/futures/binance/dong-bo')->assertOk();
        $this->assertSame($dem, FuturesLenh::count(), 'chạy lại không tạo trùng');
        $this->assertSame([], $r2->json('dong_bo.them'));
        $this->assertSame($snap, FuturesLenh::orderBy('id')->get(['id', 'gia_vao', 'pnl', 'funding', 'vi_pham'])->toArray());
        // Vốn "đã chốt" của app = tổng lãi/lỗ ròng theo Binance của các lệnh đã đóng
        $this->assertEqualsWithDelta((10 - 0.505 - 0.1) + (20 - 0.52 - 0.51) + (5 - 0.255 - 0.2575), $r2->json('tt.tong_pnl'), 1e-6);

        // Xóa một lệnh lấy từ Binance → lần sau không thêm lại
        $this->admin()->deleteJson('/admin/futures/lenh/' . $long->id)->assertOk();
        $this->admin()->postJson('/admin/futures/binance/dong-bo')->assertOk();
        $this->assertNull(FuturesLenh::where('bn_ma', 'BTCUSDT:BOTH:202b')->first());

    }

    public function test_dong_lenh_tren_san_thi_app_dong_theo(): void
    {
        [, $eth] = $this->lenhTay();
        $this->ketNoi()->assertOk();
        $this->admin()->postJson('/admin/futures/binance/dong-bo', ['ap_dung' => true])->assertOk();
        // ETH đóng trên sàn ở 3100
        $this->trades[] = ['symbol' => 'ETHUSDT', 'id' => 302, 'side' => 'SELL', 'price' => '3100', 'qty' => '0.5', 'realizedPnl' => '50', 'commission' => '0.775', 'commissionAsset' => 'USDT', 'positionSide' => 'BOTH', 'time' => $this->now - 60000];
        $this->income[] = ['symbol' => 'ETHUSDT', 'incomeType' => 'REALIZED_PNL', 'income' => '50', 'asset' => 'USDT', 'time' => $this->now - 60000, 'tranId' => 8302];
        $this->viThe = array_values(array_filter($this->viThe, fn ($v) => $v['symbol'] !== 'ETHUSDT'));
        $r = $this->admin()->postJson('/admin/futures/binance/dong-bo')->assertOk();
        $eth->refresh();
        $this->assertSame('dong', $eth->trang_thai);
        $this->assertEqualsWithDelta(3100, $eth->gia_ra, 1e-9);
        $this->assertEqualsWithDelta(50 - 0.75 - 0.775 - 0.3, $eth->pnl, 1e-6);
        $this->assertContains('Đã đóng trên Binance', $r->json('dong_bo.cap_nhat.0.thay'));
        $this->assertSame('Theo trend', $eth->setup);
    }

    public function test_tu_choi_khoa_co_quyen_giao_dich(): void
    {
        $this->quyen['enableFutures'] = true;
        $this->quyen['enableWithdrawals'] = true;
        $r = $this->ketNoi()->assertStatus(422);
        $this->assertStringContainsString('Giao dịch Futures', $r->json('message'));
        $this->assertStringContainsString('Rút tiền', $r->json('message'));
        $this->assertNull(DB::table('admin_settings')->where('key', FuturesDongBo::KHOA)->value('value'));
    }

    public function test_may_chu_bi_binance_chan(): void
    {
        $this->chan = 451;
        $r = $this->ketNoi()->assertStatus(422);
        $this->assertStringContainsString('khu vực bị Binance hạn chế', $r->json('message'));
    }

    public function test_khoa_sai_dinh_dang_va_ngat_ket_noi(): void
    {
        $this->admin()->postJson('/admin/futures/binance', ['api_key' => "-----BEGIN PRIVATE KEY-----", 'api_secret' => 'x', 'tu' => now()->toDateString()])
            ->assertStatus(422)->assertJsonValidationErrors(['api_key', 'api_secret']);
        $this->ketNoi()->assertOk();
        $this->admin()->deleteJson('/admin/futures/binance')->assertOk()->assertJsonPath('bn.co', false);
        $this->admin()->postJson('/admin/futures/binance/dong-bo')->assertStatus(422);
    }

    public function test_che_do_hedge_phi_bnb_va_lenh_ghi_tay_sai_gio(): void
    {
        $d = 86400000;
        $t = fn ($n) => $this->now - (int) ($n * $d);
        $this->trades = [
            ['symbol' => 'BTCUSDT', 'id' => 501, 'side' => 'BUY', 'price' => '50000', 'qty' => '0.01', 'realizedPnl' => '0', 'commission' => '0.001', 'commissionAsset' => 'BNB', 'positionSide' => 'LONG', 'time' => $t(5)],
            ['symbol' => 'BTCUSDT', 'id' => 502, 'side' => 'SELL', 'price' => '50500', 'qty' => '0.03', 'realizedPnl' => '0', 'commission' => '0.75', 'commissionAsset' => 'USDT', 'positionSide' => 'SHORT', 'time' => $t(4)],
            ['symbol' => 'BTCUSDT', 'id' => 503, 'side' => 'SELL', 'price' => '51000', 'qty' => '0.01', 'realizedPnl' => '10', 'commission' => '0.001', 'commissionAsset' => 'BNB', 'positionSide' => 'LONG', 'time' => $t(3)],
        ];
        $this->income = [
            ['symbol' => 'BTCUSDT', 'incomeType' => 'COMMISSION', 'income' => '-0.001', 'asset' => 'BNB', 'time' => $t(5), 'tranId' => 1],
            ['symbol' => 'BTCUSDT', 'incomeType' => 'FUNDING_FEE', 'income' => '-0.4', 'asset' => 'USDT', 'time' => $t(3.5), 'tranId' => 2],
            ['symbol' => 'BTCUSDT', 'incomeType' => 'REALIZED_PNL', 'income' => '10', 'asset' => 'USDT', 'time' => $t(3), 'tranId' => 3],
        ];
        $this->viThe = [['symbol' => 'BTCUSDT', 'positionSide' => 'SHORT', 'positionAmt' => '-0.03', 'entryPrice' => '50500', 'markPrice' => '50400']];
        $this->algo = [];
        // Ghi tay lệnh long nhưng nhập sai ngày (lệch 4 ngày), giá + khối lượng đúng
        $tay = FuturesLenh::create(['symbol' => 'BTCUSDT', 'huong' => 'long', 'trang_thai' => 'dong', 'gia_vao' => 50000, 'gia_ra' => 51000, 'so_luong' => 0.01,
            'don_bay' => 10, 'phi' => 1, 'funding' => 0, 'pnl' => 9, 'setup' => 'Ghi tay', 'vi_pham' => [],
            'mo_luc' => Carbon::createFromTimestampMs($t(1)), 'dong_luc' => Carbon::createFromTimestampMs($t(0.9))]);
        $this->ketNoi()->assertOk();
        $this->admin()->postJson('/admin/futures/binance/dong-bo', ['ap_dung' => true])->assertOk();

        $tay->refresh();
        $this->assertSame('BTCUSDT:LONG:501', $tay->bn_ma, 'ghép được dù ghi sai giờ');
        $this->assertSame('Ghi tay', $tay->setup);
        // Phí BNB quy ra USDT (giá BNB giả 600): 2 × 0,001 × 600 = 1,2; funding chia theo khối lượng: long 0,01/0,04
        $this->assertEqualsWithDelta(10 - 1.2 - 0.1, $tay->pnl, 1e-6);
        $this->assertEqualsWithDelta(-0.1, $tay->funding, 1e-9);
        $short = FuturesLenh::where('bn_ma', 'BTCUSDT:SHORT:502')->firstOrFail();
        $this->assertSame(['short', 'mo', 'binance'], [$short->huong, $short->trang_thai, $short->nguon]);
        $this->assertEqualsWithDelta(0.03, $short->so_luong, 1e-12);
        $this->assertEqualsWithDelta(-0.3, $short->funding, 1e-9);
        $this->assertSame(2, FuturesLenh::count());
    }
    public function test_nhap_lich_su_vi_the_chep_tu_binance(): void
    {
        $vn = fn ($t) => Carbon::parse($t, 'Asia/Ho_Chi_Minh');
        // Ghi tay đúng giờ (lệch 23 giây) và ghi tay sai giờ 4 tiếng: đều là lệnh đã có, không nhập lại
        $eth = FuturesLenh::create(['symbol' => 'ETHUSDT', 'huong' => 'long', 'trang_thai' => 'dong', 'gia_vao' => 1468, 'so_luong' => 5.4, 'don_bay' => 25,
            'gia_ra' => 1452.5, 'phi' => 8, 'funding' => 0, 'pnl' => -97, 'setup' => 'Bắt đáy', 'vi_pham' => [], 'mo_luc' => $vn('2026-12-13 06:00:00'), 'dong_luc' => $vn('2026-12-13 06:18:00')]);
        $bnb = FuturesLenh::create(['symbol' => 'BNBUSDT', 'huong' => 'long', 'trang_thai' => 'dong', 'gia_vao' => 441.5, 'so_luong' => 25, 'don_bay' => 50,
            'gia_ra' => 450.5, 'phi' => 11, 'funding' => 0, 'pnl' => 230, 'vi_pham' => [], 'mo_luc' => $vn('2026-12-11 20:00:00'), 'dong_luc' => $vn('2026-12-13 06:10:00')]);
        $truoc = FuturesLenh::orderBy('id')->get()->toArray();
        $k = ['symbol', 'huong', 'don_bay', 'gia_vao', 'gia_ra', 'so_luong', 'pnl', 'mo_luc', 'dong_luc'];
        $ds = array_map(fn ($r) => array_combine($k, $r), [
            ['BTCUSDT', 'long', 150, 47934.29, 47450.10, 0.220, -116.95, '2026-12-13 20:38:47', '2026-12-13 23:39:10'],
            ['ETHUSDT', 'long', 25, 1468.61, 1452.10, 5.418, -97.36, '2026-12-13 05:59:37', '2026-12-13 06:18:08'],
            ['BNBUSDT', 'long', 50, 441.014, 450.660, 25.76, 237.01, '2026-12-11 15:36:27', '2026-12-13 06:10:04'],
            ['ETHUSDT', 'short', 50, 1480.01, 1475.92, 1.569, 4.09, '2026-12-13 17:24:38', '2026-12-13 17:30:29'],
            ['BTCUSDT', 'long', 150, 47934.29, 47450.10, 0.220, -116.95, '2026-12-13 20:38:47', '2026-12-13 23:39:10'], // ảnh chụp chồng nhau
            ['SOLUSDT', 'long', 5, 100, 101, 1, 1.2, '2026-12-12 09:00:00', '2026-12-12 10:00:00'], // lãi ròng > chênh giá: phần dư là funding
        ]);
        $kq = app(FuturesDongBo::class)->nhapLichSu($ds);
        $this->assertCount(3, $kq['them']);
        $this->assertEqualsCanonicalizing([$eth->id, $bnb->id, $kq['them'][0]['id']], array_column($kq['trung'], 'id'));
        $this->assertSame($truoc, FuturesLenh::whereIn('id', [$eth->id, $bnb->id])->orderBy('id')->get()->toArray(), 'lệnh có sẵn không bị sửa');

        $btc = FuturesLenh::where('symbol', 'BTCUSDT')->sole();
        $this->assertSame(['binance', null, 'dong', 'long', 150], [$btc->nguon, $btc->bn_ma, $btc->trang_thai, $btc->huong, $btc->don_bay]);
        $this->assertEqualsWithDelta(-116.95, $btc->pnl, 1e-9);
        $this->assertEqualsWithDelta((47450.10 - 47934.29) * 0.22 + 116.95, $btc->phi, 1e-6, 'phí = chênh giá − lãi lỗ ròng');
        $this->assertEqualsWithDelta(0, $btc->funding, 1e-9);
        $this->assertNull($btc->r);
        $this->assertSame('2026-12-13 20:38:47', $btc->mo_luc->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s'));
        $this->assertSame('2026-12-13 23:39:10', $btc->dong_luc->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s'));
        $this->assertContains(FuturesDongBo::NGOAI_APP, $btc->vi_pham);
        $this->assertContains('Đòn bẩy 150x vượt giới hạn 10x', $btc->vi_pham);

        $short = FuturesLenh::where('symbol', 'ETHUSDT')->where('huong', 'short')->sole();
        $this->assertEqualsWithDelta(4.09, $short->pnl, 1e-9);
        $this->assertEqualsWithDelta((1480.01 - 1475.92) * 1.569 - 4.09, $short->phi, 1e-6);
        $sol = FuturesLenh::where('symbol', 'SOLUSDT')->sole();
        $this->assertSame([0.0, 0.2], [round($sol->phi, 6), round($sol->funding, 6)]);
        $this->assertEqualsWithDelta(1.2, $sol->pnl, 1e-9);
        $this->assertNotContains('Đòn bẩy 5x vượt giới hạn 10x', $sol->vi_pham);

        // Chạy lại: không thêm gì
        $this->assertCount(0, app(FuturesDongBo::class)->nhapLichSu($ds)['them']);
        $this->assertSame(5, FuturesLenh::count());

        // Dòng sai thì dừng cả lô, không ghi nửa chừng
        $sai = $ds[3]; $sai['mo_luc'] = '2026-12-10 08:00:00'; $sai['gia_ra'] = 0;
        try { app(FuturesDongBo::class)->nhapLichSu([array_merge($ds[5], ['mo_luc' => '2026-12-01 01:00:00', 'dong_luc' => '2026-12-01 02:00:00']), $sai]); $this->fail('phải báo lỗi'); }
        catch (\InvalidArgumentException $e) { $this->assertStringContainsString('không hợp lệ', $e->getMessage()); }
        $this->assertSame(5, FuturesLenh::count());
    }

    public function test_dong_bo_ghep_vao_lenh_nhap_tu_lich_su_khong_tao_trung(): void
    {
        $T1 = $this->now - 20 * 86400000;
        $gio = fn ($ms) => Carbon::createFromTimestampMs($ms)->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');
        $kq = app(FuturesDongBo::class)->nhapLichSu([['symbol' => 'BTCUSDT', 'huong' => 'long', 'don_bay' => 20, 'gia_vao' => 50000, 'gia_ra' => 51000,
            'so_luong' => 0.01, 'pnl' => 9.395, 'mo_luc' => $gio($T1), 'dong_luc' => $gio($T1 + 7200000)]]);
        $id = $kq['them'][0]['id'];
        $this->ketNoi()->assertOk();
        $this->admin()->postJson('/admin/futures/binance/dong-bo', ['ap_dung' => true])->assertOk();
        $l = FuturesLenh::findOrFail($id);
        $this->assertSame('BTCUSDT:BOTH:101', $l->bn_ma, 'đồng bộ ghép chu kỳ vào lệnh đã nhập');
        $this->assertEqualsWithDelta(9.395, $l->pnl, 1e-6);
        $this->assertSame(1, FuturesLenh::where('symbol', 'BTCUSDT')->where('huong', 'long')->where('gia_vao', 50000)->count());
    }
}
