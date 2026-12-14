<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FuturesLenh;
use App\Models\FuturesNapRut;
use App\Models\FuturesPnlTruoc;
use App\Services\BinanceLoi;
use App\Services\FuturesAiCham;
use App\Services\FuturesDongBo;
use App\Services\FuturesKyLuat;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Trang "Kỷ luật Futures" (/admin/futures). Giá chạy trực tiếp ở trình duyệt (WebSocket Binance),
 * máy chủ chỉ giữ nhật ký lệnh + quy tắc và là nơi chốt cuối: lệnh phá quy tắc bị trả 422
 * kèm danh sách vi phạm, trừ khi người dùng xác nhận ghi lại (chap_nhan=1) — khi đó lệnh mang dấu vi phạm.
 */
class FuturesController extends Controller
{
    public function __construct(private FuturesKyLuat $kl, private FuturesDongBo $dongBo) {}

    public function index()
    {
        return response()->view('admin.futures.index', ['duLieu' => $this->goi()])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function duLieu(): JsonResponse
    {
        return response()->json($this->goi());
    }

    public function luuQuyTac(Request $req): JsonResponse
    {
        $d = $req->validate([
            // Vốn gốc = tiền nạp ròng; có thể âm nếu đã rút nhiều hơn số nạp (rút cả lãi)
            'von'            => 'required|numeric|between:-1000000000,1000000000',
            'rui_ro_lenh'    => 'required|numeric|min:0.05|max:100',
            'lo_ngay'        => 'required|numeric|min:0.1|max:100',
            'lenh_ngay'      => 'required|integer|min:1|max:200',
            'lenh_mo_max'    => 'required|integer|min:1|max:50',
            'don_bay_max'    => 'required|integer|min:1|max:150',
            'rr_min'         => 'required|numeric|min:0|max:20',
            'thua_lien_tiep' => 'required|integer|min:1|max:20',
            'nghi_phut'      => 'required|integer|min:0|max:1440',
            'muc_tieu_ngay'  => 'required|numeric|min:0|max:1000',
            'lo_thang'       => 'required|numeric|min:0|max:100',
            'gio_chot'       => 'required|integer|min:0|max:23',
            'phi_taker'      => 'required|numeric|min:0|max:1',
            'ky_quy'         => 'sometimes|in:cross,isolated',
            'checklist'      => 'present|array|max:12',
            'checklist.*'    => 'required|string|max:120',
            'watchlist'      => 'required|array|min:1|max:20',
            'watchlist.*'    => ['required', 'string', 'regex:/^[A-Z0-9]{2,25}$/'],
        ]);
        foreach (['lenh_ngay', 'lenh_mo_max', 'don_bay_max', 'thua_lien_tiep', 'nghi_phut', 'gio_chot'] as $k) $d[$k] = (int) $d[$k];
        foreach (['von', 'rui_ro_lenh', 'lo_ngay', 'rr_min', 'muc_tieu_ngay', 'lo_thang', 'phi_taker'] as $k) $d[$k] = (float) $d[$k];
        $d['checklist'] = array_values(array_unique(array_map('trim', $d['checklist'])));
        $d['watchlist'] = array_values(array_unique($d['watchlist']));
        if ($this->kl->trangThai(array_merge($this->kl->quyTac()['qt'], ['von' => $d['von']]))['von_hien_tai'] <= 0) {
            throw ValidationException::withMessages(['von' => 'Vốn hiện tại (vốn gốc + lãi/lỗ đã chốt) phải lớn hơn 0']);
        }
        $this->kl->luu($d);
        return response()->json($this->goi());
    }

    public function taoLenh(Request $req): JsonResponse
    {
        $req->merge(['symbol' => FuturesLenh::chuanCap($req->input('symbol'))]);
        $lichSu = $req->boolean('lich_su');
        $d = $req->validate($this->luatLenh() + [
            'checklist'      => 'nullable|array',
            'checklist.*'    => 'string',
            'chap_nhan'      => 'nullable|boolean',
            'lich_su'        => 'nullable|boolean',
            'gia_ra'         => [Rule::requiredIf($lichSu), 'nullable', 'numeric', 'gt:0'],
            'phi'            => 'nullable|numeric|min:0',
            'funding'        => 'nullable|numeric',
            'pnl_thuc'       => 'nullable|numeric|between:-1000000000,1000000000',
            'dong_luc'       => 'nullable|date',
            'vi_pham_dong'   => 'nullable|array',
            'vi_pham_dong.*' => [Rule::in(FuturesKyLuat::VI_PHAM_DONG)],
        ]);
        $qt = $this->kl->quyTac()['qt'];

        $viPham = [];
        if (!$lichSu) {
            $viPham = $this->kl->kiemLenh($qt, $this->kl->trangThai($qt), $d);
            if ($viPham && !$req->boolean('chap_nhan')) {
                return response()->json(['message' => 'Lệnh phá kỷ luật', 'vi_pham' => $viPham], 422);
            }
        }

        $l = new FuturesLenh();
        $this->ganLenh($l, $d, $qt);
        $l->vi_pham    = $viPham;
        $l->mo_luc     = $lichSu && !empty($d['mo_luc']) ? $this->gio($d['mo_luc']) : now();
        $l->trang_thai = 'mo';
        if ($lichSu) $this->chot($l, $d, $qt);
        $l->save();

        return response()->json($this->goi() + ['id' => $l->id], 201);
    }

    public function dongLenh(Request $req, FuturesLenh $lenh): JsonResponse
    {
        if ($lenh->trang_thai !== 'mo') return response()->json(['message' => 'Lệnh đã đóng trước đó'], 422);
        $d = $req->validate([
            'gia_ra'         => 'required|numeric|gt:0',
            'phi'            => 'nullable|numeric|min:0',
            'funding'        => 'nullable|numeric',
            'pnl_thuc'       => 'nullable|numeric|between:-1000000000,1000000000',
            'dong_luc'       => 'nullable|date',
            'cam_xuc'        => 'nullable|string|max:30',
            'ghi_chu'        => 'nullable|string|max:2000',
            'vi_pham_dong'   => 'nullable|array',
            'vi_pham_dong.*' => [Rule::in(FuturesKyLuat::VI_PHAM_DONG)],
        ]);
        foreach (['cam_xuc', 'ghi_chu'] as $k) if (array_key_exists($k, $d)) $lenh->$k = $d[$k];
        $this->chot($lenh, $d, $this->kl->quyTac()['qt']);
        $lenh->save();
        return response()->json($this->goi());
    }

    /** Sửa lỗi nhập liệu. Vi phạm lúc vào giữ nguyên (chỉ được khai thêm). */
    public function suaLenh(Request $req, FuturesLenh $lenh): JsonResponse
    {
        $req->merge(['symbol' => FuturesLenh::chuanCap($req->input('symbol'))]);
        $d = $req->validate($this->luatLenh() + [
            'gia_ra'         => [Rule::requiredIf($lenh->trang_thai === 'dong'), 'nullable', 'numeric', 'gt:0'],
            'phi'            => 'nullable|numeric|min:0',
            'funding'        => 'nullable|numeric',
            'pnl_thuc'       => 'nullable|numeric|between:-1000000000,1000000000',
            'dong_luc'       => 'nullable|date',
            'vi_pham_dong'   => 'nullable|array',
            'vi_pham_dong.*' => [Rule::in(FuturesKyLuat::VI_PHAM_DONG)],
        ]);
        $qt = $this->kl->quyTac()['qt'];
        $this->ganLenh($lenh, $d, $qt);
        if (!empty($d['mo_luc'])) $lenh->mo_luc = $this->gio($d['mo_luc']);
        if ($lenh->trang_thai === 'dong') {
            $d['dong_luc'] ??= $lenh->dong_luc;
            $this->chot($lenh, $d, $qt);
        }
        $lenh->save();
        return response()->json($this->goi());
    }

    /**
     * Funding đã nhận/trả của lệnh đang mở (trang tự tính từ lịch sử funding Binance mỗi kỳ, hoặc nhập tay).
     * Binance trừ/cộng funding thẳng vào số dư ví, nên Vốn hiện tại tính cả khoản này.
     */
    public function luuFunding(Request $req, FuturesLenh $lenh): JsonResponse
    {
        if ($lenh->trang_thai !== 'mo') return response()->json(['message' => 'Lệnh đã đóng: sửa funding trong mục Sửa lệnh'], 422);
        $d = $req->validate(['funding' => 'required|numeric|between:-1000000000,1000000000']);
        $lenh->funding = round((float) $d['funding'], 6);
        $lenh->save();
        return response()->json($this->goi());
    }

    public function xoaLenh(FuturesLenh $lenh): JsonResponse
    {
        // Lệnh lấy từ Binance: nhớ mã để lần đồng bộ sau không thêm lại
        if ($lenh->bn_ma) $this->dongBo->boQua($lenh->bn_ma);
        $lenh->delete();
        return response()->json($this->goi());
    }

    /** Ghi lãi/lỗ trước đó chép từ Binance (nhiều dòng một lần). Trùng tài khoản + kiểu + ngày thì ghi đè. */
    public function luuTruoc(Request $req): JsonResponse
    {
        $d = $req->validate([
            'muc'           => 'required|array|min:1|max:400',
            'muc.*.loai'    => 'required|in:usdm,coinm',
            'muc.*.ky'      => 'required|in:ngay,thang,tron_doi',
            'muc.*.ngay'    => 'required|date_format:Y-m-d',
            'muc.*.so_tien' => 'required|numeric|between:-1000000000,1000000000',
            'ghi_chu'       => 'nullable|string|max:200',
        ]);
        foreach ($d['muc'] as $m) {
            $ngay = $m['ky'] === 'thang' ? substr($m['ngay'], 0, 7) . '-01' : $m['ngay'];
            $r = FuturesPnlTruoc::updateOrCreate(
                ['loai' => $m['loai'], 'ky' => $m['ky'], 'ngay' => $ngay],
                ['so_tien' => round((float) $m['so_tien'], 4), 'ghi_chu' => $d['ghi_chu'] ?? null]
            );
            // Lúc chép là mốc: lệnh đóng sau mốc mới được cộng thêm vào số Binance
            if (!$r->wasRecentlyCreated && !$r->wasChanged()) $r->touch();
        }
        return response()->json($this->goi());
    }

    public function xoaTruoc(FuturesPnlTruoc $truoc): JsonResponse
    {
        $truoc->delete();
        return response()->json($this->goi());
    }

    public function napRut(Request $req): JsonResponse
    {
        $d = $req->validate([
            'loai'    => 'required|in:nap,rut',
            'so_tien' => 'required|numeric|gt:0|max:1000000000',
            'luc'     => 'nullable|date',
            'ghi_chu' => 'nullable|string|max:200',
        ]);
        $luc = !empty($d['luc']) ? $this->gio($d['luc']) : now();
        if ($luc > now()->addMinutes(2)) {
            throw ValidationException::withMessages(['luc' => 'Thời điểm nạp/rút không được ở tương lai']);
        }
        if ($luc > now()) $luc = now();
        if ($d['loai'] === 'rut') {
            $con = $this->kl->trangThai($this->kl->quyTac()['qt'])['von_hien_tai'];
            if ((float) $d['so_tien'] > $con + 1e-9) {
                throw ValidationException::withMessages(['so_tien' => 'Số rút lớn hơn vốn hiện tại (' . FuturesKyLuat::so($con) . ' USDT)']);
            }
        }
        FuturesNapRut::create([
            'loai'    => $d['loai'],
            'so_tien' => round((float) $d['so_tien'], 6),
            'luc'     => $luc,
            'ghi_chu' => $d['ghi_chu'] ?? null,
        ]);
        return response()->json($this->goi());
    }

    public function xoaNapRut(FuturesNapRut $napRut): JsonResponse
    {
        $napRut->delete();
        return response()->json($this->goi());
    }

    public function luuKeHoach(Request $req): JsonResponse
    {
        $d = $req->validate([
            'bat_dau'       => 'required|date_format:Y-m',
            'so_thang'      => 'required|integer|min:1|max:120',
            'muc_tieu_tong' => 'required|numeric|min:0|max:1000000000',
        ]);
        $this->kl->luuKeHoach(['bat_dau' => $d['bat_dau'], 'so_thang' => (int) $d['so_thang'], 'muc_tieu_tong' => (float) $d['muc_tieu_tong']]);
        return response()->json($this->goi());
    }

    /** AI (Claude) nhận định lệnh đang mô phỏng. Lỗi từ AI trả 422 kèm câu giải thích. */
    /** Các số Long/Short, OI, thanh lý thật trình duyệt gửi kèm khi nhờ AI chấm lệnh. */
    private const TK_SO = ['long_pct_tai_khoan', 'ty_le_ls_tai_khoan', 'ty_le_ls_tai_khoan_24h_truoc', 'ty_le_ls_top_trader_vi_the', 'mua_ban_chu_dong_1h',
        'oi_usdt', 'oi_doi_4h_pct', 'oi_doi_24h_pct', 'gia_doi_24h_pct', 'thanh_ly_that_long_usdt', 'thanh_ly_that_short_usdt', 'thanh_ly_that_so_phut'];

    public function aiCham(Request $req, FuturesAiCham $ai): JsonResponse
    {
        $d = $req->validate([
            'symbol'       => ['required', 'string', 'regex:/^[A-Z0-9]{2,25}$/'],
            'huong'        => 'required|in:long,short',
            'gia_vao'      => 'required|numeric|gt:0',
            'gia_hien_tai' => 'nullable|numeric|gt:0',
            'cho_khop'     => 'sometimes|boolean',
            'don_bay'      => 'required|integer|min:1|max:150',
            'so_luong'     => 'required|numeric|gt:0',
            'sl'           => 'nullable|numeric|gt:0',
            'tp'           => 'nullable|numeric|gt:0',
            'chi_so'       => 'sometimes|array|max:60',
            'app'          => 'sometimes|array',
            'app.diem'     => 'nullable|integer|min:0|max:100',
            'app.nhan'     => 'nullable|string|max:80',
            'app.ly'       => 'sometimes|array|max:20',
            'app.ly.*'     => 'string|max:400',
            'nen'          => 'sometimes|array',
            'nen.khung'    => 'nullable|in:5m,15m,1h,4h,1d',
            'nen.ohlc'     => 'sometimes|array|max:120',
            'nen.ohlc.*'   => 'array|size:5',
            'nen.ohlc.*.*' => 'numeric',
            // Các phương án điểm vào app đã tính + vùng giá đã chạm nhiều lần
            'phuong_an'                      => 'sometimes|array|max:5',
            'phuong_an.*.ten'                => 'required|string|max:40',
            'phuong_an.*.kieu'               => 'required|in:ngay,hoi',
            'phuong_an.*.gia_vao'            => 'required|numeric|gt:0',
            'phuong_an.*.sl'                 => 'required|numeric|gt:0',
            'phuong_an.*.tp'                 => 'required|numeric|gt:0',
            'phuong_an.*.rr'                 => 'nullable|numeric',
            'phuong_an.*.kha_nang_khop_24h'  => 'nullable|numeric|between:0,1',
            'phuong_an.*.ky_vong_usdt'       => 'nullable|numeric',
            'phuong_an.*.de_xuat'            => 'sometimes|boolean',
            'phuong_an.*.mo_ta'              => 'nullable|string|max:300',
            'muc_gia'                        => 'nullable|array',
            'muc_gia.duoi_gia'               => 'sometimes|array|max:6',
            'muc_gia.tren_gia'               => 'sometimes|array|max:6',
            'muc_gia.duoi_gia.*'             => 'array|size:2',
            'muc_gia.tren_gia.*'             => 'array|size:2',
            'muc_gia.duoi_gia.*.*'           => 'numeric',
            'muc_gia.tren_gia.*.*'           => 'numeric',
            'muc_gia.vi_tri_bien_30_nen_pct' => 'nullable|numeric',
            'muc_gia.day_30_nen'             => 'nullable|numeric',
            'muc_gia.dinh_30_nen'            => 'nullable|numeric',
            // Long/Short, OI (số Binance) + vùng thanh lý ước tính [giá, USDT] do trình duyệt tính
            'thanh_khoan'                        => 'nullable|array|max:30',
            'thanh_khoan.vung_thanh_ly_tren'     => 'sometimes|array|max:5',
            'thanh_khoan.vung_thanh_ly_duoi'     => 'sometimes|array|max:5',
            'thanh_khoan.vung_thanh_ly_tren.*'   => 'array|size:2',
            'thanh_khoan.vung_thanh_ly_duoi.*'   => 'array|size:2',
            'thanh_khoan.vung_thanh_ly_tren.*.*' => 'numeric',
            'thanh_khoan.vung_thanh_ly_duoi.*.*' => 'numeric',
        ] + array_fill_keys(array_map(fn ($k) => 'thanh_khoan.' . $k, self::TK_SO), 'nullable|numeric'));
        // Chỉ số tự do từ trình duyệt: giữ khóa gọn + giá trị đơn (số, đúng/sai, chữ ngắn)
        $chiSo = [];
        foreach ((array) ($d['chi_so'] ?? []) as $k => $v) {
            if (!is_string($k) || !preg_match('/^[a-z0-9_]{1,40}$/', $k)) continue;
            if (is_int($v) || is_float($v) || is_bool($v) || $v === null) $chiSo[$k] = $v;
            elseif (is_string($v)) $chiSo[$k] = mb_substr($v, 0, 200);
        }
        $phieu = [
            'symbol' => $d['symbol'], 'huong' => $d['huong'], 'gia_vao' => (float) $d['gia_vao'],
            'gia_hien_tai' => isset($d['gia_hien_tai']) ? (float) $d['gia_hien_tai'] : null, 'cho_khop' => (bool) ($d['cho_khop'] ?? false),
            'don_bay' => (int) $d['don_bay'], 'so_luong' => (float) $d['so_luong'],
            'sl' => isset($d['sl']) ? (float) $d['sl'] : null, 'tp' => isset($d['tp']) ? (float) $d['tp'] : null,
            'chi_so' => $chiSo,
            'app_cham' => ['diem' => $d['app']['diem'] ?? null, 'nhan' => $d['app']['nhan'] ?? null, 'ly' => array_values($d['app']['ly'] ?? [])],
            'nen' => ['khung' => $d['nen']['khung'] ?? null, 'cot' => 'mở cửa (ms), mở, cao, thấp, đóng', 'ohlc' => array_values($d['nen']['ohlc'] ?? [])],
            'phuong_an_vao' => array_map(fn ($o) => [
                'ten' => $o['ten'], 'kieu' => $o['kieu'] === 'ngay' ? 'vào ngay (thị trường)' : 'chờ hồi (Limit)',
                'gia_vao' => (float) $o['gia_vao'], 'sl' => (float) $o['sl'], 'tp' => (float) $o['tp'],
                'rr' => isset($o['rr']) ? (float) $o['rr'] : null, 'kha_nang_khop_24h' => isset($o['kha_nang_khop_24h']) ? (float) $o['kha_nang_khop_24h'] : null,
                'ky_vong_usdt' => isset($o['ky_vong_usdt']) ? (float) $o['ky_vong_usdt'] : null, 'app_de_xuat' => (bool) ($o['de_xuat'] ?? false), 'mo_ta' => $o['mo_ta'] ?? null,
            ], array_values($d['phuong_an'] ?? [])),
            'muc_gia' => empty($d['muc_gia']) ? null : [
                'cot' => '[giá, số lần chạm]',
                'duoi_gia' => array_values($d['muc_gia']['duoi_gia'] ?? []), 'tren_gia' => array_values($d['muc_gia']['tren_gia'] ?? []),
                'vi_tri_bien_30_nen_pct' => $d['muc_gia']['vi_tri_bien_30_nen_pct'] ?? null,
                'day_30_nen' => $d['muc_gia']['day_30_nen'] ?? null, 'dinh_30_nen' => $d['muc_gia']['dinh_30_nen'] ?? null,
            ],
        ];
        if (!empty($d['thanh_khoan'])) {
            $tk = ['ghi_chu' => 'long_pct/ty_le_ls_*/mua_ban_chu_dong_1h/oi_*: số thật của Binance. vung_thanh_ly_tren/duoi: ƯỚC TÍNH từ Open Interest tăng × đòn bẩy giả định 10/25/50/100x, dạng [giá, USDT] — trên giá là Short sẽ bị thanh lý, dưới giá là Long sẽ bị thanh lý. thanh_ly_that_*: lệnh thanh lý thật trong thanh_ly_that_so_phut phút qua (Binance chỉ gửi lệnh lớn nhất mỗi giây nên thấp hơn thực tế).'];
            foreach (self::TK_SO as $k) if (array_key_exists($k, $d['thanh_khoan'])) $tk[$k] = $d['thanh_khoan'][$k] === null ? null : (float) $d['thanh_khoan'][$k];
            $tk['vung_thanh_ly_tren'] = array_values($d['thanh_khoan']['vung_thanh_ly_tren'] ?? []);
            $tk['vung_thanh_ly_duoi'] = array_values($d['thanh_khoan']['vung_thanh_ly_duoi'] ?? []);
            $phieu['thanh_khoan'] = $tk;
        }
        $kq = $ai->cham($phieu);
        return response()->json($kq, $kq['ok'] ? 200 : 422);
    }

    // ─── Đồng bộ Binance (khóa API chỉ đọc) ───

    /** Lưu khóa (kiểm chỉ có quyền đọc) rồi chạy XEM TRƯỚC — chưa ghi lệnh nào cho tới khi bấm Áp dụng. */
    public function bnKetNoi(Request $req): JsonResponse
    {
        $d = $req->validate([
            'api_key'    => ['required', 'string', 'regex:/^\s*[A-Za-z0-9]{16,128}\s*$/'],
            'api_secret' => ['required', 'string', 'regex:/^\s*[A-Za-z0-9]{16,128}\s*$/'],
            'tu'         => 'required|date',
        ], [
            'api_key.regex'    => 'API Key chỉ gồm chữ và số — chép đủ cả chuỗi. Khi tạo khóa chọn loại "Do hệ thống tạo" (System generated).',
            'api_secret.regex' => 'Secret Key chỉ gồm chữ và số — chép đủ cả chuỗi. Khi tạo khóa chọn loại "Do hệ thống tạo" (System generated).',
        ]);
        $tu = $this->gio($d['tu'])->startOfDay();
        $min = now()->subDays(89)->startOfDay();
        if ($tu < $min) $tu = $min;
        if ($tu > now()) $tu = now()->startOfDay();
        try {
            $canh = $this->dongBo->ketNoi(trim($d['api_key']), trim($d['api_secret']), $tu);
        } catch (BinanceLoi $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
        try {
            $xem = $this->dongBo->chay(false);
        } catch (BinanceLoi $e) {
            return response()->json($this->goi() + ['canh_bao_khoa' => $canh, 'loi_dong_bo' => $e->getMessage()]);
        }
        return response()->json($this->goi() + ['canh_bao_khoa' => $canh, 'dong_bo' => $xem + ['ap_dung' => false]]);
    }

    /** ap_dung=0: xem trước; mặc định ghi luôn (sau khi đã xác nhận lần đầu). */
    public function bnDongBo(Request $req): JsonResponse
    {
        $apDung = $req->boolean('ap_dung', true);
        try {
            $kq = $this->dongBo->chay($apDung);
        } catch (BinanceLoi $e) {
            return response()->json(['message' => $e->getMessage(), 'bn' => $this->dongBo->trangThai()], 422);
        }
        return response()->json($this->goi() + ['dong_bo' => $kq + ['ap_dung' => $apDung]]);
    }

    /** Xóa khóa khỏi máy chủ. Lệnh đã lấy về vẫn giữ. */
    public function bnNgat(): JsonResponse
    {
        $this->dongBo->ngat();
        return response()->json($this->goi());
    }

    /** IP công khai của máy chủ, để thêm vào danh sách IP tin cậy của khóa. */
    public function bnIp(): JsonResponse
    {
        return response()->json(['ip' => FuturesDongBo::ipMayChu()]);
    }

    // ───────────────────────────────────────────────

    private function luatLenh(): array
    {
        return [
            'symbol'   => ['required', 'string', 'regex:/^[A-Z0-9]{2,25}$/'],
            'huong'    => 'required|in:long,short',
            'gia_vao'  => 'required|numeric|gt:0',
            'sl'       => 'nullable|numeric|gt:0',
            'tp'       => 'nullable|numeric|gt:0',
            'so_luong' => 'required|numeric|gt:0',
            'don_bay'  => 'required|integer|min:1|max:150',
            'setup'    => 'nullable|string|max:160',
            'cam_xuc'  => 'nullable|string|max:30',
            'ghi_chu'  => 'nullable|string|max:2000',
            'mo_luc'   => 'nullable|date',
        ];
    }

    private function ganLenh(FuturesLenh $l, array $d, array $qt): void
    {
        $l->fill([
            'symbol'   => $d['symbol'],
            'huong'    => $d['huong'],
            'gia_vao'  => (float) $d['gia_vao'],
            'sl'       => isset($d['sl']) ? (float) $d['sl'] : null,
            'tp'       => isset($d['tp']) ? (float) $d['tp'] : null,
            'so_luong' => (float) $d['so_luong'],
            'don_bay'  => (int) $d['don_bay'],
        ]);
        foreach (['setup', 'cam_xuc', 'ghi_chu'] as $k) if (array_key_exists($k, $d)) $l->$k = $d[$k];
        $long = $l->huong === 'long';
        $slDung = $l->sl !== null && ($long ? $l->sl < $l->gia_vao : $l->sl > $l->gia_vao);
        $l->rui_ro = $slDung ? round(FuturesKyLuat::ruiRo($l->gia_vao, $l->sl, $l->so_luong, $qt['phi_taker']), 6) : null;
    }

    /** Đóng lệnh: phí bỏ trống thì tự tính theo phí taker 2 chiều. */
    private function chot(FuturesLenh $l, array $d, array $qt): void
    {
        $ra   = (float) $d['gia_ra'];
        $phi  = isset($d['phi']) && $d['phi'] !== '' ? (float) $d['phi'] : FuturesKyLuat::phi($l->gia_vao, $ra, $l->so_luong, $qt['phi_taker']);
        // Không gửi funding: dùng số đã cộng dồn khi lệnh còn mở
        $fund = isset($d['funding']) && $d['funding'] !== '' ? (float) $d['funding'] : (float) ($l->funding ?? 0);
        $pnl  = FuturesKyLuat::pnl($l->huong, $l->gia_vao, $ra, $l->so_luong, $phi, $fund);
        if (isset($d['pnl_thuc']) && $d['pnl_thuc'] !== '') {
            // Lãi/lỗ ròng chép từ Binance: giữ đúng số đó, phần chênh dồn vào phí (không âm), còn lại vào funding
            $thuc = (float) $d['pnl_thuc'];
            $phi  = $pnl + $phi - $thuc;
            if ($phi < 0) { $fund -= $phi; $phi = 0.0; }
            $pnl  = $thuc;
        }
        $dong = !empty($d['dong_luc']) ? $this->gio($d['dong_luc']) : now();
        if ($l->mo_luc && $dong < $l->mo_luc) {
            // Ô giờ trên trình duyệt chỉ chính xác tới phút: đóng cùng phút với lúc mở là hợp lệ
            if ($dong < $l->mo_luc->copy()->startOfMinute()) {
                throw ValidationException::withMessages(['dong_luc' => 'Giờ đóng phải sau giờ mở lệnh']);
            }
            $dong = now()->between($l->mo_luc, $l->mo_luc->copy()->startOfMinute()->addMinute()) ? now() : $l->mo_luc->copy();
        }
        $l->fill([
            'trang_thai' => 'dong',
            'gia_ra'     => $ra,
            'phi'        => round($phi, 6),
            'funding'    => round($fund, 6),
            'pnl'        => round($pnl, 6),
            'r'          => $l->rui_ro > 0 ? round($pnl / $l->rui_ro, 4) : null,
            'dong_luc'   => $dong,
            'vi_pham'    => array_values(array_unique(array_merge($l->vi_pham ?? [], $d['vi_pham_dong'] ?? []))),
        ]);
    }

    /** Giờ từ trình duyệt (ISO có múi giờ, hoặc giờ trơn = giờ Việt Nam) -> giờ app để so sánh/lưu đúng. */
    private function gio($v): Carbon
    {
        return Carbon::parse($v, config('app.timezone'))->setTimezone(config('app.timezone'));
    }

    private function goi(): array
    {
        ['qt' => $qt, 'cho' => $cho] = $this->kl->quyTac();
        return [
            'qt'           => $qt,
            'cho'          => $cho,
            'tt'           => $this->kl->trangThai($qt),
            'lenh'         => FuturesLenh::orderByDesc('mo_luc')->orderByDesc('id')->get(),
            'truoc'        => FuturesPnlTruoc::orderByDesc('ngay')->orderBy('loai')->get(['id', 'loai', 'ky', 'ngay', 'so_tien', 'ghi_chu', 'updated_at']),
            'dai_han'      => $this->kl->daiHan($qt),
            'kh'           => $this->kl->keHoach(),
            'vi_pham_dong' => FuturesKyLuat::VI_PHAM_DONG,
            'mmr'          => FuturesKyLuat::MMR,
            'mmr_rieng'    => FuturesKyLuat::MMR_RIENG,
            'nap_rut'      => FuturesNapRut::orderByDesc('luc')->orderByDesc('id')->get(['id', 'loai', 'so_tien', 'luc', 'ghi_chu']),
            'ai'           => FuturesAiCham::coKhoa(),
            'bn'           => $this->dongBo->trangThai(),
        ];
    }
}
