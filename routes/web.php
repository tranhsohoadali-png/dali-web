<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\AffiliateController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\WithdrawalController;
use App\Http\Controllers\CtvController;
use App\Http\Controllers\WebhookController;

// ─── WEBHOOK (ngoài, không CSRF) ────────────────
Route::post('/webhook/viettelpost', [WebhookController::class, 'viettelpost'])->name('webhook.vtp');

// ─── TÊN MIỀN POD (pod.tranhdali.vn): web riêng cho seller. Trang công khai cho Google lập chỉ mục;
//     cổng sau đăng nhập /cong (gọi /api/pod/*) và /tho-in thì noindex.
//     Phải đăng ký TRƯỚC route "/" của web tranh để thắng khi Host là tên miền POD.
Route::domain(config('pod.domain'))->group(function () {
    Route::get('/',              [\App\Http\Controllers\PodSiteController::class, 'trangChu'])->name('pod.trang-chu');
    Route::get('bang-gia',       [\App\Http\Controllers\PodSiteController::class, 'bangGia'])->name('pod.site.bang-gia');
    Route::get('kho-mau',        [\App\Http\Controllers\PodSiteController::class, 'khoMau'])->name('pod.site.kho-mau');
    Route::get('kho-mau/{ma}',   [\App\Http\Controllers\PodSiteController::class, 'mau'])->name('pod.site.mau');
    Route::get('anh-mau/{ma}/{i}', [\App\Http\Controllers\PodSiteController::class, 'anh'])->whereNumber('i')->name('pod.site.anh');   // chỉ ảnh mẫu Kho chung
    Route::get('anh-kt/{ma}/{mat}/{kieu?}', [\App\Http\Controllers\PodSiteController::class, 'anhKt'])->whereIn('mat', ['truoc', 'ben', 'bia'])
        ->where('kieu', '[a-z0-9_-]+')->name('pod.site.anh-kt'); // hình chiếu ảnh kích thước + ảnh bìa từng kiểu (mẫu khối)
    Route::get('dang-ky',        [\App\Http\Controllers\PodSiteController::class, 'dangKyForm'])->name('pod.site.dang-ky');
    Route::post('dang-ky',       [\App\Http\Controllers\PodSiteController::class, 'dangKy'])->middleware('throttle:10,1')->name('pod.site.dang-ky.post');
    Route::get('robots.txt',     [\App\Http\Controllers\PodSiteController::class, 'robots']);
    Route::get('sitemap.xml',    [\App\Http\Controllers\PodSiteController::class, 'sitemap']);
    Route::get('cong', fn () => response()->view('pod.cong')->header('X-Robots-Tag', 'noindex, nofollow'))->name('pod.cong-seller');
});

// ─── FRONTEND ───────────────────────────────────
Route::get('/',                  [WebsiteController::class, 'index'])->name('home');
Route::get('/trang-chu-moi',     [WebsiteController::class, 'indexV2'])->name('home.v2');  // xem thu giao dien trang chu moi
Route::get('/san-pham',          [WebsiteController::class, 'products'])->name('products');
Route::get('/chu-de/{category:slug}', [WebsiteController::class, 'categoryCombo'])->name('category');
Route::get('/san-pham/{product:slug}', [WebsiteController::class, 'product'])->name('product');
Route::get('/tra-cuu-don-hang',  [WebsiteController::class, 'trackOrder'])->name('track-order');
Route::get('/huong-dan-to-tranh',[WebsiteController::class, 'guide'])->name('guide');

// ── TRANG PHÁP LÝ / TIN CẬY (bắt buộc cho AdSense) ──
Route::get('/gioi-thieu',         [WebsiteController::class, 'about'])->name('about');
Route::get('/lien-he',            [WebsiteController::class, 'contact'])->name('contact');
Route::get('/chinh-sach-bao-mat', [WebsiteController::class, 'privacy'])->name('privacy');
Route::get('/dieu-khoan',         [WebsiteController::class, 'terms'])->name('terms');
Route::get('/chinh-sach-doi-tra', [WebsiteController::class, 'returnPolicy'])->name('return-policy');

Route::post('/dat-hang',         [WebsiteController::class, 'placeOrder'])->name('place-order');
// ── CART ──
Route::get('/gio-hang',                    [WebsiteController::class, 'cart'])->name('cart');
Route::post('/gio-hang/them',              [WebsiteController::class, 'addToCart'])->name('cart.add');
Route::post('/gio-hang/cap-nhat',          [WebsiteController::class, 'updateCart'])->name('cart.update');
Route::post('/gio-hang/xoa',               [WebsiteController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/gio-hang/so-luong',           [WebsiteController::class, 'cartCount'])->name('cart.count');
Route::post('/gio-hang/dat-hang',          [WebsiteController::class, 'checkoutFromCart'])->name('cart.checkout');
Route::post('/phi-van-chuyen',             [WebsiteController::class, 'calcShip'])->name('calc-ship');

// ── THIẾT KẾ THEO YÊU CẦU (gọi phần mềm màu) ──
Route::get('/thiet-ke',          [\App\Http\Controllers\ThietKeController::class, 'index'])->name('thiet-ke');
Route::get('/thiet-ke/luot',     [\App\Http\Controllers\ThietKeController::class, 'quota'])->name('thiet-ke.quota');
Route::post('/thiet-ke/tao',     [\App\Http\Controllers\ThietKeController::class, 'generate'])->name('thiet-ke.generate');
Route::get('/thiet-ke/trang-thai',[\App\Http\Controllers\ThietKeController::class, 'status'])->name('thiet-ke.status');
Route::post('/thiet-ke/dat-hang',[\App\Http\Controllers\ThietKeController::class, 'order'])->name('thiet-ke.order');
Route::post('/thiet-ke/luu-sdt', [\App\Http\Controllers\ThietKeController::class, 'lead'])->name('thiet-ke.lead');
Route::post('/thiet-ke/luu-anh', [\App\Http\Controllers\ThietKeController::class, 'saveImage'])->name('thiet-ke.save-image');

// ── BLOG ──
Route::get('/blog',                        [WebsiteController::class, 'blog'])->name('blog');
Route::get('/blog/{post:slug}',            [WebsiteController::class, 'blogPost'])->name('blog.post');

// ── AFFILIATE TRACKING ──
Route::get('/ref/{code}',                  [WebsiteController::class, 'trackAffiliate'])->name('affiliate.track');

Route::post('/kiem-tra-ma-giam-gia', [WebsiteController::class, 'checkCoupon'])->name('check-coupon');
Route::post('/danh-gia',               [WebsiteController::class, 'submitReview'])->name('submit-review');
Route::get('/sitemap.xml',             [WebsiteController::class, 'sitemap'])->name('sitemap');
Route::post('/dat-hang/confirm',  [WebsiteController::class, 'confirmPayment'])->name('place-order.confirm');

// ─── CỔNG SELLER POD: chạy ở tên miền riêng (config/pod.php); link cũ tranhdali.vn/pod chuyển 301 sang đó ───
Route::get('/pod', fn () => redirect()->away(config('pod.url'), 301))->name('pod.cong');

// ─── THỢ IN: chỉ hàng đợi in POD; tài khoản riêng, KHÔNG vào được admin ───
Route::prefix('tho-in')->name('tho-in.')->group(function () {
    Route::get('dang-nhap',             [\App\Http\Controllers\ThoInController::class, 'dangNhapForm'])->name('dang-nhap');
    Route::post('dang-nhap',            [\App\Http\Controllers\ThoInController::class, 'dangNhap'])->middleware('throttle:10,1')->name('dang-nhap.post');
    Route::middleware('tho.in')->group(function () {
        Route::post('dang-xuat',            [\App\Http\Controllers\ThoInController::class, 'dangXuat'])->name('dang-xuat');
        Route::get('/',                     [\App\Http\Controllers\ThoInController::class, 'hangDoi'])->name('hang-doi');
        Route::get('tem',                   [\App\Http\Controllers\ThoInController::class, 'tem'])->name('tem');    // in tem mã vạch 72×22
        Route::get('don/{don}',             [\App\Http\Controllers\ThoInController::class, 'don'])->name('don');
        Route::post('don/{don}/trang-thai', [\App\Http\Controllers\ThoInController::class, 'trangThai'])->name('trang-thai');
        Route::get('don/{don}/nhan',        [\App\Http\Controllers\ThoInController::class, 'nhan'])->name('nhan');
    });
});

// ─── CỔNG CỘNG TÁC VIÊN (CTV) ───────────────────
Route::prefix('ctv')->name('ctv.')->group(function () {
    Route::get('dang-nhap',  [CtvController::class, 'showLogin'])->name('login');
    Route::post('dang-nhap', [CtvController::class, 'login'])->name('login.post');
    Route::get('dang-xuat',  [CtvController::class, 'logout'])->name('logout');

    Route::middleware('ctv.auth')->group(function () {
        Route::get('/',           [CtvController::class, 'dashboard'])->name('dashboard');
        Route::get('don-hang',    [CtvController::class, 'orders'])->name('orders');
        Route::get('len-don',     [CtvController::class, 'createOrder'])->name('order.create');
        Route::post('len-don',    [CtvController::class, 'storeOrder'])->name('order.store');
        Route::get('don/{code}/dat-coc', [CtvController::class, 'orderDeposit'])->name('order.deposit');
        Route::get('rut-tien',    [CtvController::class, 'withdrawPage'])->name('withdraw.page');
        Route::post('rut-tien',   [CtvController::class, 'withdraw'])->name('withdraw');
        Route::get('ho-so',       [CtvController::class, 'profile'])->name('profile');
        Route::post('ho-so',      [CtvController::class, 'updateProfile'])->name('profile.update');
        Route::get('san-pham',    [CtvController::class, 'products'])->name('products');
    });
});

// ─── ADMIN AUTH ─────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
});

// ─── Cổng kiểm đăng nhập cho nginx auth_request (app Thay tên mẫu in 3D) ───
// NGOÀI admin.auth: admin.auth trả 302, còn auth_request cần 204/401.
// Gỡ StartSession (+ 2 middleware cần phiên): controller tự đọc phiên, KHÔNG ghi lại,
// vì app gọi mỗi 0,7-5 giây -> tránh ghi SQLite liên tục và làm mất flash ở tab admin khác.
Route::get('admin/3d/thay-ten/kiem', [\App\Http\Controllers\Admin\ThayTenController::class, 'kiem'])
    ->withoutMiddleware([
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ])
    ->name('admin.thayten.kiem');

// ─── ADMIN (protected) ──────────────────────────
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/',         [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard', [DashboardController::class, 'index']);

    // Hero
    Route::get('hero',          [HeroSectionController::class, 'edit'])->name('hero.edit');
    Route::post('hero/update',  [HeroSectionController::class, 'update'])->name('hero.update');

    // Danh mục
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Sản phẩm
    Route::resource('products', ProductController::class)->except(['show']);

    // ─── Cổng seller POD (bảng pod_*, KHÔNG dùng sp_3d) ───
    Route::prefix('3d/pod')->name('pod.')->group(function () {
        Route::get('seller',                 [\App\Http\Controllers\Admin\PodSellerController::class, 'index'])->name('seller.index');
        Route::post('seller',                [\App\Http\Controllers\Admin\PodSellerController::class, 'store'])->name('seller.store');
        Route::put('seller/{seller}',        [\App\Http\Controllers\Admin\PodSellerController::class, 'update'])->name('seller.update');
        Route::post('seller/{seller}/khoa',  [\App\Http\Controllers\Admin\PodSellerController::class, 'khoa'])->name('seller.khoa');
        Route::post('seller/{seller}/duyet', [\App\Http\Controllers\Admin\PodSellerController::class, 'duyet'])->name('seller.duyet');
        Route::post('seller/{seller}/tu-choi', [\App\Http\Controllers\Admin\PodSellerController::class, 'tuChoi'])->name('seller.tuchoi');
        Route::post('seller/{seller}/nap',   [\App\Http\Controllers\Admin\PodSellerController::class, 'nap'])->name('seller.nap');
        Route::post('seller/{seller}/tra-sau', [\App\Http\Controllers\Admin\PodSellerController::class, 'traSau'])->name('seller.trasau');
        Route::get('seller/{seller}/vi',     [\App\Http\Controllers\Admin\PodSellerController::class, 'vi'])->name('seller.vi');
        Route::get('mau',                    [\App\Http\Controllers\Admin\PodMauController::class, 'index'])->name('mau.index');
        Route::get('mau/them',               [\App\Http\Controllers\Admin\PodMauController::class, 'create'])->name('mau.create');
        Route::post('mau',                   [\App\Http\Controllers\Admin\PodMauController::class, 'store'])->name('mau.store');
        Route::get('mau/{mau}/sua',          [\App\Http\Controllers\Admin\PodMauController::class, 'edit'])->name('mau.edit');
        Route::put('mau/{mau}',              [\App\Http\Controllers\Admin\PodMauController::class, 'update'])->name('mau.update');
        Route::get('mau/{mau}/anh/{i}',      [\App\Http\Controllers\Admin\PodMauController::class, 'anh'])->whereNumber('i')->name('mau.anh');
        Route::get('mau/{mau}/file-in/{ten}', [\App\Http\Controllers\Admin\PodMauController::class, 'fileIn'])->name('mau.filein');
        Route::post('gia-gram',              [\App\Http\Controllers\Admin\PodMauController::class, 'giaGram'])->name('giagram');
        Route::get('nhat-ky',                [\App\Http\Controllers\Admin\PodMauController::class, 'nhatKy'])->name('nhatky');
        Route::get('don',                    [\App\Http\Controllers\Admin\PodDonController::class, 'index'])->name('don.index');
        Route::get('don/tao',                [\App\Http\Controllers\Admin\PodDonController::class, 'tao'])->name('don.tao');      // trước don/{don}
        Route::post('don/tao',               [\App\Http\Controllers\Admin\PodDonController::class, 'taoLuu'])->name('don.taoluu');
        Route::get('don/nhap',               [\App\Http\Controllers\Admin\PodDonController::class, 'nhap'])->name('don.nhap');     // nhập đơn từ file seller
        Route::post('don/nhap',              [\App\Http\Controllers\Admin\PodDonController::class, 'nhapDoc'])->name('don.nhapdoc');
        Route::post('don/nhap/tao',          [\App\Http\Controllers\Admin\PodDonController::class, 'nhapTao'])->name('don.nhaptao');
        Route::post('don/hang-loat',         [\App\Http\Controllers\Admin\PodDonController::class, 'hangLoat'])->name('don.hangloat');  // đổi trạng thái nhiều đơn
        Route::get('don/san-pham',           [\App\Http\Controllers\Admin\PodDonController::class, 'sanPham'])->name('don.sanpham');    // sản phẩm chờ in gom theo phân loại
        Route::get('don/tem',                [\App\Http\Controllers\Admin\PodDonController::class, 'tem'])->name('don.tem');            // in tem mã vạch 72×22
        Route::get('don/{don}',              [\App\Http\Controllers\Admin\PodDonController::class, 'show'])->name('don.show');
        Route::post('don/{don}/thong-tin',   [\App\Http\Controllers\Admin\PodDonController::class, 'thongTin'])->name('don.thongtin');
        Route::get('don/{don}/sua',          [\App\Http\Controllers\Admin\PodDonController::class, 'sua'])->name('don.sua');            // sửa dòng đơn (chưa in)
        Route::post('don/{don}/sua',         [\App\Http\Controllers\Admin\PodDonController::class, 'suaLuu'])->name('don.sualuu');
        Route::post('don/{don}/trang-thai',  [\App\Http\Controllers\Admin\PodDonController::class, 'trangThai'])->name('don.status');
        Route::post('don/{don}/huy',         [\App\Http\Controllers\Admin\PodDonController::class, 'huy'])->name('don.huy');
        Route::get('don/{don}/nhan',         [\App\Http\Controllers\Admin\PodDonController::class, 'nhan'])->name('don.nhan');
        Route::get('don/{don}/file-in/{dong}', [\App\Http\Controllers\Admin\PodDonController::class, 'taiFileIn'])->whereNumber('dong')->name('don.filein');
        Route::get('tho-in',                 [\App\Http\Controllers\Admin\PodThoInController::class, 'index'])->name('thoin.index');
        Route::post('tho-in',                [\App\Http\Controllers\Admin\PodThoInController::class, 'store'])->name('thoin.store');
        Route::put('tho-in/{tho}',           [\App\Http\Controllers\Admin\PodThoInController::class, 'update'])->name('thoin.update');
        Route::post('tho-in/{tho}/khoa',     [\App\Http\Controllers\Admin\PodThoInController::class, 'khoa'])->name('thoin.khoa');
    });

    // ─── Xưởng in 3D (khu riêng, bảng sp_3d) ───
    Route::prefix('3d')->group(function () {
        Route::get('/',                       [\App\Http\Controllers\Admin\Dashboard3dController::class, 'index'])->name('tongquan3d');
        Route::get('san-pham',                [\App\Http\Controllers\Admin\Sp3dController::class, 'index'])->name('sp3d.index');
        Route::get('san-pham/them',           [\App\Http\Controllers\Admin\Sp3dController::class, 'create'])->name('sp3d.create');
        Route::post('san-pham',               [\App\Http\Controllers\Admin\Sp3dController::class, 'store'])->name('sp3d.store');
        Route::get('san-pham/{san_pham}/sua', [\App\Http\Controllers\Admin\Sp3dController::class, 'edit'])->name('sp3d.edit');
        Route::put('san-pham/{san_pham}',     [\App\Http\Controllers\Admin\Sp3dController::class, 'update'])->name('sp3d.update');
        Route::delete('san-pham/{san_pham}',  [\App\Http\Controllers\Admin\Sp3dController::class, 'destroy'])->name('sp3d.destroy');
        Route::post('san-pham-mota-ai',       [\App\Http\Controllers\Admin\Sp3dController::class, 'motaAi'])->name('sp3d.motaAi');
    });

    // ─── Đại lý (xem giá sỉ trên web 3D) ───
    Route::prefix('3d/dai-ly')->name('daily.')->group(function () {
        Route::get('/',                [\App\Http\Controllers\Admin\DaiLyController::class, 'index'])->name('index');
        Route::post('/',               [\App\Http\Controllers\Admin\DaiLyController::class, 'store'])->name('store');
        Route::put('{dai_ly}',         [\App\Http\Controllers\Admin\DaiLyController::class, 'update'])->name('update');
        Route::post('{dai_ly}/toggle', [\App\Http\Controllers\Admin\DaiLyController::class, 'toggle'])->name('toggle');
        Route::post('{dai_ly}/dang-xuat-het', [\App\Http\Controllers\Admin\DaiLyController::class, 'dangXuatHet'])->name('dangxuathet');
        Route::delete('{dai_ly}',      [\App\Http\Controllers\Admin\DaiLyController::class, 'destroy'])->name('destroy');
    });

    // ─── Thay tên mẫu in 3D: iframe tới app FastAPI (nginx proxy /admin/3d/thay-ten/app/) ───
    // Cổng kiểm đăng nhập admin.thayten.kiem nằm NGOÀI nhóm này (xem trên).
    Route::get('3d/thay-ten', [\App\Http\Controllers\Admin\ThayTenController::class, 'index'])->name('thayten');

    // ─── Đơn hàng khu Xưởng in 3D ───
    Route::prefix('3d')->group(function () {
        Route::get('don-hang',                  [\App\Http\Controllers\Admin\Don3dController::class, 'index'])->name('don3d.index');
        Route::get('don-hang/{don}',            [\App\Http\Controllers\Admin\Don3dController::class, 'show'])->name('don3d.show');
        Route::put('don-hang/{don}/trang-thai', [\App\Http\Controllers\Admin\Don3dController::class, 'updateStatus'])->name('don3d.status');
        Route::post('don-hang/{don}/da-coc',    [\App\Http\Controllers\Admin\Don3dController::class, 'markPaid'])->name('don3d.paid');
        Route::delete('don-hang/{don}',         [\App\Http\Controllers\Admin\Don3dController::class, 'destroy'])->name('don3d.destroy');

        // Đơn đi hộ (đại lý bán trên sàn TMĐT)
        Route::get('di-ho',                  [\App\Http\Controllers\Admin\DonDiHoController::class, 'index'])->name('diho.index');
        Route::get('doi-soat',               [\App\Http\Controllers\Admin\DonDiHoController::class, 'doiSoat'])->name('diho.doisoat');
        Route::post('doi-soat/dai-ly',       [\App\Http\Controllers\Admin\DonDiHoController::class, 'danhDauDaiLy'])->name('diho.doisoat.daily');
        Route::post('doi-soat/thu-mot-phan', [\App\Http\Controllers\Admin\DonDiHoController::class, 'thuMotPhan'])->name('diho.doisoat.thu');
        Route::post('doi-soat/huy-thu/{phieu}', [\App\Http\Controllers\Admin\DonDiHoController::class, 'huyThuTien'])->name('diho.doisoat.huythu');
        Route::post('di-ho/{don}/thanh-toan',[\App\Http\Controllers\Admin\DonDiHoController::class, 'danhDauTt'])->name('diho.tt');
        Route::get('di-ho/{don}',            [\App\Http\Controllers\Admin\DonDiHoController::class, 'show'])->name('diho.show');
        Route::get('di-ho/{don}/nhan',       [\App\Http\Controllers\Admin\DonDiHoController::class, 'taiNhan'])->name('diho.nhan');
        Route::get('di-ho/{don}/anh/{idx}',  [\App\Http\Controllers\Admin\DonDiHoController::class, 'taiAnhMon'])->whereNumber('idx')->name('diho.anhmon');
        Route::post('di-ho/{don}/doc-mon/{idx}', [\App\Http\Controllers\Admin\DonDiHoController::class, 'docMonAi'])->whereNumber('idx')->name('diho.docmon');
        Route::post('di-ho/{don}/doc-nhan-vc', [\App\Http\Controllers\Admin\DonDiHoController::class, 'docNhanVc'])->name('diho.docnhanvc');
        Route::post('di-ho/{don}/tao-ten/{idx}', [\App\Http\Controllers\Admin\DonDiHoController::class, 'taoTenIn'])->whereNumber('idx')->name('diho.taoten');
        Route::get('di-ho/{don}/ten-file/{idx}', [\App\Http\Controllers\Admin\DonDiHoController::class, 'taiTenFile'])->whereNumber('idx')->name('diho.taiten');
        Route::post('di-ho/{don}/thu-them',   [\App\Http\Controllers\Admin\DonDiHoController::class, 'capNhatThuThem'])->name('diho.thuthem');
        Route::post('di-ho/{don}/tinh-lai-gia',[\App\Http\Controllers\Admin\DonDiHoController::class, 'tinhLaiGia'])->name('diho.tinhlaigia');
        Route::post('di-ho/{don}/luu-soan',   [\App\Http\Controllers\Admin\DonDiHoController::class, 'luuSoan'])->name('diho.luusoan');
        Route::get('di-ho/{don}/soan',        [\App\Http\Controllers\Admin\DonDiHoController::class, 'soan'])->name('diho.soan');
        Route::post('di-ho/{don}/tick-soan',  [\App\Http\Controllers\Admin\DonDiHoController::class, 'tickSoan'])->name('diho.ticksoan');
        Route::post('di-ho/{don}/du-phong',   [\App\Http\Controllers\Admin\DonDiHoController::class, 'congDuPhong'])->name('diho.duphong');
        Route::put('di-ho/{don}/trang-thai', [\App\Http\Controllers\Admin\DonDiHoController::class, 'updateStatus'])->name('diho.status');
        Route::post('di-ho-trang-thai-hang-loat', [\App\Http\Controllers\Admin\DonDiHoController::class, 'capNhatTrangThaiHangLoat'])->name('diho.statushangloat');
        Route::delete('di-ho/{don}',         [\App\Http\Controllers\Admin\DonDiHoController::class, 'destroy'])->name('diho.destroy');
    });

    // Cài đặt Xưởng in 3D đã bỏ (19/08/2026): ngân hàng dùng chung admin_settings,
    // đã ngưng bán phiếu môn nên không cần trang GIA/MON riêng.

    // ─── Danh mục 3D: Nhóm -> Danh mục ───
    Route::prefix('3d/danh-muc')->name('danhmuc3d.')->group(function () {
        Route::get('/',                [\App\Http\Controllers\Admin\DanhMuc3dController::class, 'index'])->name('index');
        Route::post('nhom',            [\App\Http\Controllers\Admin\DanhMuc3dController::class, 'storeNhom'])->name('nhom.store');
        Route::put('nhom/{nhom}',      [\App\Http\Controllers\Admin\DanhMuc3dController::class, 'updateNhom'])->name('nhom.update');
        Route::delete('nhom/{nhom}',   [\App\Http\Controllers\Admin\DanhMuc3dController::class, 'destroyNhom'])->name('nhom.destroy');
        Route::post('muc',             [\App\Http\Controllers\Admin\DanhMuc3dController::class, 'storeDanhMuc'])->name('muc.store');
        Route::put('muc/{muc}',        [\App\Http\Controllers\Admin\DanhMuc3dController::class, 'updateDanhMuc'])->name('muc.update');
        Route::delete('muc/{muc}',     [\App\Http\Controllers\Admin\DanhMuc3dController::class, 'destroyDanhMuc'])->name('muc.destroy');
    });

    // Đơn hàng
    Route::get('orders',                       [OrderController::class, 'index'])->name('orders.index');
    Route::get('thiet-ke-cho-xu-ly',           [OrderController::class, 'designQueue'])->name('thietke.queue');
    Route::get('orders/export',                [OrderController::class, 'export'])->name('orders.export');
    Route::get('orders/new-count',             [OrderController::class, 'newCount'])->name('orders.new-count');
    Route::get('orders/{order}',               [OrderController::class, 'show'])->name('orders.show');
    Route::get('orders/{order}/export-csv',    [OrderController::class, 'exportCsv'])->name('orders.export-csv');
    Route::get('orders/{order}/print',         [OrderController::class, 'printOrder'])->name('orders.print');
    Route::post('orders/{order}/status',       [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('orders/{order}/deposit-paid', [OrderController::class, 'markDepositPaid'])->name('orders.deposit-paid');
    Route::post('orders/{order}/design-delivered', [OrderController::class, 'markDesignDelivered'])->name('orders.design-delivered');
    Route::post('orders/{order}/vtp-create',   [OrderController::class, 'vtpCreate'])->name('orders.vtp.create');
    Route::post('orders/{order}/vtp-cancel',   [OrderController::class, 'vtpCancel'])->name('orders.vtp.cancel');
    Route::get('orders/{order}/vtp-print',     [OrderController::class, 'vtpPrint'])->name('orders.vtp.print');
    Route::delete('orders/{order}',            [OrderController::class, 'destroy'])->name('orders.destroy');

    // Cài đặt

    // Blog
    Route::resource('posts', PostController::class)->except(['show']);

    // CTV / Affiliate
    Route::resource('affiliates', AffiliateController::class)->except(['show']);
    Route::get('affiliates/{affiliate}/detail',   [AffiliateController::class, 'show'])->name('affiliates.show');
    Route::post('affiliates/{affiliate}/paid',    [AffiliateController::class, 'markPaid'])->name('affiliates.paid');

    // Yêu cầu rút tiền
    Route::get('withdrawals',                       [WithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('withdrawals/{withdrawal}/approve', [WithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::post('withdrawals/{withdrawal}/reject',  [WithdrawalController::class, 'reject'])->name('withdrawals.reject');

    // Mã giảm giá
    Route::resource('coupons', CouponController::class)->except(['show']);

    // Đánh giá sản phẩm
    Route::get('reviews',                  [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{review}/approve',[ReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('reviews/{review}',      [ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('settings',   [SettingsController::class, 'index'])->name('settings');
    Route::post('settings',  [SettingsController::class, 'update'])->name('settings.update');
    // Bảng giá trang Thiết kế theo yêu cầu (/thiet-ke)
    Route::get('thiet-ke-gia',  [\App\Http\Controllers\Admin\ThietKePricingController::class, 'index'])->name('thietke.pricing');
    Route::post('thiet-ke-gia', [\App\Http\Controllers\Admin\ThietKePricingController::class, 'save'])->name('thietke.pricing.save');
    // Khách thiết kế: SĐT khách lưu bản thiết kế (kèm xuất CSV ?xuat=csv)
    Route::get('thiet-ke-khach', [\App\Http\Controllers\Admin\ThietKeLeadController::class, 'index'])->name('thietke.leads');

    Route::post('settings/sizes', [SettingsController::class, 'updateSizes'])->name('settings.sizes');
    Route::post('settings/sizes/add', [SettingsController::class, 'addSize'])->name('settings.sizes.add');
    Route::delete('settings/sizes/{size}', [SettingsController::class, 'deleteSize'])->name('settings.sizes.delete');

    // ─── Kỷ luật Futures: bảng giá Binance trực tiếp + nhật ký lệnh + khóa theo quy tắc ───
    Route::prefix('futures')->name('futures.')->controller(\App\Http\Controllers\Admin\FuturesController::class)->group(function () {
        Route::get('/',                'index')->name('index');
        Route::get('du-lieu',          'duLieu')->name('du-lieu');
        Route::post('quy-tac',         'luuQuyTac')->name('quy-tac');
        Route::post('lenh',            'taoLenh')->name('lenh.tao');
        Route::post('lenh/{lenh}/dong', 'dongLenh')->name('lenh.dong');
        Route::put('lenh/{lenh}',      'suaLenh')->name('lenh.sua');
        Route::put('lenh/{lenh}/funding', 'luuFunding')->name('lenh.funding');
        Route::delete('lenh/{lenh}',   'xoaLenh')->name('lenh.xoa');
        Route::post('pnl-truoc',       'luuTruoc')->name('truoc.luu');
        Route::delete('pnl-truoc/{truoc}', 'xoaTruoc')->name('truoc.xoa');
        Route::post('ke-hoach',        'luuKeHoach')->name('ke-hoach');
        Route::post('nap-rut',         'napRut')->name('nap-rut.luu');
        Route::delete('nap-rut/{napRut}', 'xoaNapRut')->name('nap-rut.xoa');
        Route::post('ai-cham',         'aiCham')->name('ai-cham')->middleware('throttle:12,1');
        Route::post('binance',         'bnKetNoi')->name('bn.ket-noi')->middleware('throttle:10,1');
        Route::post('binance/dong-bo', 'bnDongBo')->name('bn.dong-bo')->middleware('throttle:20,1');
        Route::delete('binance',       'bnNgat')->name('bn.ngat');
        Route::get('binance/ip',       'bnIp')->name('bn.ip');
    });
});
