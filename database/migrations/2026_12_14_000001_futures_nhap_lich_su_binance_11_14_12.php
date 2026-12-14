<?php

use App\Services\FuturesDongBo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Nạp 13 vị thế đã đóng 11–14/12/2026, chép từ ảnh "Lịch sử vị thế" Binance người dùng gửi (giờ Việt Nam).
 * pnl = "Lãi lỗ ghi nhận" (ròng, đã trừ phí + funding). Lệnh đã có trong nhật ký thì bỏ qua (xem
 * FuturesDongBo::nhapLichSu), nên chạy lại hay sau này đồng bộ bằng khóa API cũng không tạo trùng.
 * Môi trường test bỏ qua để dữ liệu thật không lọt vào bài kiểm thử.
 */
return new class extends Migration
{
    private const DS = [
        // symbol, huong, đòn bẩy, giá vào, giá đóng TB, khối lượng, lãi lỗ ghi nhận, mở, đóng
        ['BTCUSDT', 'long', 50, 47705.40, 47256.40, 0.240, -119.18, '2026-12-14 06:34:02', '2026-12-14 08:49:54'],
        ['BTCUSDT', 'long', 150, 47934.29, 47450.10, 0.220, -116.95, '2026-12-13 20:38:47', '2026-12-13 23:39:10'],
        ['BNBUSDT', 'long', 25, 449.780, 448.165, 24.27, -50.08, '2026-12-13 19:13:27', '2026-12-13 23:39:10'],
        ['ETHUSDT', 'long', 150, 1471.31, 1464.54, 5.165, -42.77, '2026-12-13 19:18:22', '2026-12-13 23:39:10'],
        ['BNBUSDT', 'long', 75, 455.108, 450.000, 21.93, -121.95, '2026-12-13 10:20:33', '2026-12-13 19:04:02'],
        ['BTCUSDT', 'long', 50, 48290.58, 47555.80, 0.258, -201.92, '2026-12-13 13:12:37', '2026-12-13 19:04:02'],
        ['ETHUSDT', 'short', 50, 1480.01, 1475.92, 1.569, 4.09, '2026-12-13 17:24:38', '2026-12-13 17:30:29'],
        ['ETHUSDT', 'long', 25, 1463.50, 1483.49, 7.936, 146.86, '2026-12-13 07:46:00', '2026-12-13 16:01:24'],
        ['ETHUSDT', 'short', 25, 1454.79, 1463.58, 4.889, -50.00, '2026-12-13 06:20:09', '2026-12-13 07:18:50'],
        ['ETHUSDT', 'long', 25, 1468.61, 1452.10, 5.418, -97.36, '2026-12-13 05:59:37', '2026-12-13 06:18:08'],
        ['BNBUSDT', 'long', 50, 441.014, 450.660, 25.76, 237.01, '2026-12-11 15:36:27', '2026-12-13 06:10:04'],
        ['BTCUSDT', 'long', 25, 46805.80, 47701.50, 0.164, 138.87, '2026-12-11 10:32:53', '2026-12-13 01:24:35'],
        ['ETHUSDT', 'long', 25, 1442.66, 1458.40, 2.598, 37.03, '2026-12-11 23:18:55', '2026-12-13 01:18:04'],
    ];

    public function up(): void
    {
        if (app()->environment('testing') || !Schema::hasTable('futures_lenh') || !Schema::hasColumn('futures_lenh', 'bn_ma')) return;
        $k = ['symbol', 'huong', 'don_bay', 'gia_vao', 'gia_ra', 'so_luong', 'pnl', 'mo_luc', 'dong_luc'];
        $kq = app(FuturesDongBo::class)->nhapLichSu(array_map(fn ($r) => array_combine($k, $r), self::DS));
        Log::info('Futures: nạp lịch sử Binance 11–14/12', ['them' => count($kq['them']), 'trung' => array_column($kq['trung'], 'id')]);
    }

    public function down(): void
    {
        // Không xóa: người dùng có thể đã thêm setup/ghi chú cho các lệnh này.
    }
};
