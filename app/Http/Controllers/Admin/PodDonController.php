<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PodAnhXa;
use App\Models\PodBienThe;
use App\Models\PodDon;
use App\Models\PodMau;
use App\Models\PodNoiGiao;
use App\Models\PodSeller;
use App\Services\PodNhapDon;
use App\Services\PodSo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Cổng POD: hàng đợi in + đơn seller. Mặc định chỉ hiện đơn cần làm (Chờ in, Đang in). */
class PodDonController extends Controller
{
    /**
     * Xưởng tạo đơn hộ seller (seller gửi đơn qua Zalo...). Chỉ chọn được mẫu seller đó thấy (PodMau::hienCho — giữ kín
     * mẫu riêng người khác); chữ/màu/font kiểm như seller tự đặt (PodSo::tinhDong); tiền trừ ví seller, thiếu thì Chờ nạp tiền.
     */
    public function tao(Request $request)
    {
        $sellers = PodSeller::where('cho_duyet', false)->orderBy('ten')->get();
        $s = $request->filled('seller') ? $sellers->firstWhere('id', (int) $request->query('seller')) : null;
        [$mau, $bt] = $s ? $this->mauCuaSeller($s) : [collect(), []];
        $noiGiao = $s ? PodNoiGiao::where('seller_id', $s->id)->orderBy('id')->get() : collect();
        return view('admin.pod.don-tao', compact('sellers', 's', 'mau', 'noiGiao', 'bt'));
    }

    /** Mẫu seller này thấy (hienCho) + thông tin từng phân loại cho JS (giá, màu, font, gợi ý chữ). Bỏ phân loại cũ. */
    private function mauCuaSeller(PodSeller $s): array
    {
        $mau = PodMau::hienCho($s->id)->with('bienThe')->orderBy('ten')->get();
        $bangGia = PodSo::bangGia();
        $bt = [];
        foreach ($mau as $m) {
            foreach ($m->bienThe as $b) {
                if ($b->laCu()) continue;
                $toiDa = $m->tenToiDa($b->kieu);
                $bt[$b->id] = [
                    'gia'   => PodSo::giaBienThe($m, $b, $bangGia),
                    'phi'   => (int) $m->phi_ca_nhan,
                    'mau'   => $b->dsMau(),
                    'font'  => $m->dsFont(),
                    'chu'   => $toiDa > 0,
                    'goi_y' => ($toiDa <= 0 ? 'Chữ cá nhân hoá (không bắt buộc)'
                        : ($m->laDai() ? 'Bắt buộc: TÊN / NĂM' : ($m->laGiaDinh() ? 'Bắt buộc: Tên 1 / Tên 2 / …' : 'Bắt buộc: tên in, tối đa ' . $toiDa . ' ký tự')))
                        . ($m->phi_ca_nhan ? ' · +' . number_format($m->phi_ca_nhan, 0, ',', '.') . 'đ' : ''),
                ];
            }
        }
        return [$mau, $bt];
    }

    /**
     * Nơi giao từ form: nơi giao đã lưu của seller, "moi" + nhập tay, hoặc "khong" = chưa có địa chỉ (bổ sung sau).
     * Trả mảng nơi giao, null (chưa có địa chỉ), hoặc chuỗi lỗi.
     */
    private function noiGiaoTuForm(PodSeller $s, array $v): array|string|null
    {
        $chon = (string) ($v['noi_giao_id'] ?? '');
        if ($chon === 'khong') return null;
        if ($chon !== '' && $chon !== 'moi') {
            $ng = PodNoiGiao::where('seller_id', $s->id)->whereKey((int) $chon)->first();
            if (!$ng) return 'Nơi giao không thuộc seller này.';
            return ['ten' => $ng->ten, 'dia_chi' => $ng->dia_chi, 'sdt' => $ng->sdt, 'ghi_chu' => $ng->ghi_chu];
        }
        $ten = trim((string) ($v['ng_ten'] ?? ''));
        $diaChi = trim((string) ($v['ng_dia_chi'] ?? ''));
        if ($ten === '' || $diaChi === '') return 'Nhập tên + địa chỉ nơi giao mới, hoặc chọn "Chưa có địa chỉ — bổ sung sau".';
        return ['ten' => $ten, 'dia_chi' => $diaChi, 'sdt' => trim((string) ($v['ng_sdt'] ?? '')) ?: null, 'ghi_chu' => trim((string) ($v['ng_ghi_chu'] ?? '')) ?: null];
    }

    private const LUAT_NOI_GIAO = [
        'noi_giao_id' => 'nullable|string|max:20',
        'ng_ten'      => 'nullable|string|max:120',
        'ng_dia_chi'  => 'nullable|string|max:500',
        'ng_sdt'      => 'nullable|string|max:30',
        'ng_ghi_chu'  => 'nullable|string|max:300',
    ];

    /** POST don/nhap — đọc file đơn seller gửi (.xlsx/.csv), giữ tạm trong phiên, sang trang khớp phân loại. */
    public function nhapDoc(Request $request)
    {
        $request->validate(['seller_id' => 'required|integer', 'file' => 'required|file|max:5120']);
        $s = PodSeller::where('cho_duyet', false)->find((int) $request->input('seller_id'));
        if (!$s) return back()->withErrors(['file' => 'Chọn seller trước khi nhập file.']);
        try {
            $kq = PodNhapDon::doc($request->file('file'));
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }
        $k = Str::random(16);
        session(["pod_nhap.$k" => ['seller_id' => $s->id, 'ten_file' => mb_substr($request->file('file')->getClientOriginalName(), 0, 120)] + $kq]);
        return redirect()->route('admin.pod.don.nhap', ['k' => $k]);
    }

    /** GET don/nhap?k= — khớp "tên sản phẩm + kích thước" trong file với phân loại (nhớ theo seller), xem trước các đơn. */
    public function nhap(Request $request)
    {
        $k = (string) $request->query('k');
        $nh = session("pod_nhap.$k");
        if (!$nh) return redirect()->route('admin.pod.don.tao')->withErrors(['file' => 'Phiên nhập file đã hết, tải file lại.']);
        $s = PodSeller::findOrFail($nh['seller_id']);
        [$mau, $bt] = $this->mauCuaSeller($s);
        $dong = collect($nh['dong']);
        $nhom = $dong->groupBy(fn ($d) => PodNhapDon::khoa($d['ten'], $d['co']));
        $nho = PodAnhXa::where('seller_id', $s->id)->whereIn('khoa', $nhom->keys()->all())->get()->keyBy('khoa');
        $daCo = PodDon::where('seller_id', $s->id)->whereIn('ma_don_san', $dong->pluck('ma')->filter()->unique()->values()->all())
            ->where('trang_thai', '!=', 'da_huy')->pluck('ma', 'ma_don_san');
        $noiGiao = PodNoiGiao::where('seller_id', $s->id)->orderBy('id')->get();
        return view('admin.pod.don-nhap', compact('k', 'nh', 's', 'mau', 'bt', 'dong', 'nhom', 'nho', 'daCo', 'noiGiao'));
    }

    /**
     * POST don/nhap/tao — tạo đơn hộ hàng loạt: mỗi mã đơn trong file một đơn (dòng cùng mã gộp chung), hoặc gộp tất cả.
     * Mã đơn đã có đơn (chưa huỷ) thì bỏ qua. Lỗi của một đơn (chữ thiếu, màu sai...) không chặn các đơn khác.
     */
    public function nhapTao(Request $request)
    {
        $request->merge(['ngoai' => array_map(fn ($n) => is_array($n) ? ['gia' => preg_replace('/\D/', '', (string) ($n['gia'] ?? ''))] + $n : $n, (array) $request->input('ngoai', []))]);
        $v = $request->validate([
            'k'        => 'required|string|max:40',
            'khop'     => 'required|array',
            'khop.*'   => ['nullable', 'regex:/^(\d{1,10}|ngoai)$/'],   // id phân loại, hoặc "ngoai" = mẫu ngoài POD
            'mau'      => 'nullable|array',
            'mau.*'    => 'nullable|string|max:60',
            'ngoai'              => 'nullable|array',
            'ngoai.*.ten'        => 'nullable|string|max:160',
            'ngoai.*.phan_loai'  => 'nullable|string|max:120',
            'ngoai.*.chat_lieu'  => 'nullable|in:PETG,PLA',
            'ngoai.*.gia'        => 'nullable|integer|min:0|max:100000000',
            'gop'      => 'nullable|in:0,1',
        ] + self::LUAT_NOI_GIAO);
        $nh = session("pod_nhap.{$v['k']}");
        if (!$nh) return redirect()->route('admin.pod.don.tao')->withErrors(['file' => 'Phiên nhập file đã hết, tải file lại.']);
        $s = PodSeller::findOrFail($nh['seller_id']);
        if (!$s->hien) return back()->withErrors(['seller_id' => 'Seller "' . $s->ten . '" đang bị khoá.'])->withInput();
        $noiGiao = $this->noiGiaoTuForm($s, $v);
        if (is_string($noiGiao)) return back()->withErrors(['noi_giao_id' => $noiGiao])->withInput();

        // khoá gửi lên là chuỗi base64 của khoá thật (khoá có dấu cách, "|", chữ có dấu)
        $khop = $mauMd = $ngoai = [];
        foreach ((array) $v['khop'] as $kb => $id) $khop[(string) base64_decode((string) $kb)] = $id === 'ngoai' ? 'ngoai' : (int) $id;
        foreach ((array) ($v['mau'] ?? []) as $kb => $m) $mauMd[(string) base64_decode((string) $kb)] = trim((string) $m);
        foreach ((array) ($v['ngoai'] ?? []) as $kb => $n) $ngoai[(string) base64_decode((string) $kb)] = (array) $n;
        $dong = collect($nh['dong'])->map(fn ($d) => $d + ['khoa' => PodNhapDon::khoa($d['ten'], $d['co'])]);
        $tenFile = fn ($kh) => $dong->firstWhere('khoa', $kh)['ten'] ?? $kh;
        $thieu = $dong->pluck('khoa')->unique()->filter(fn ($kh) => empty($khop[$kh]));
        if ($thieu->isNotEmpty()) {
            return back()->withErrors(['khop' => 'Chọn phân loại cho: ' . $dong->whereIn('khoa', $thieu->all())->map(fn ($d) => $d['ten'] . ($d['co'] !== '' ? ' (' . $d['co'] . ')' : ''))->unique()->implode('; ')])->withInput();
        }
        $thieuNgoai = $dong->pluck('khoa')->unique()->filter(fn ($kh) => $khop[$kh] === 'ngoai'
            && (trim((string) ($ngoai[$kh]['ten'] ?? '')) === '' || (string) ($ngoai[$kh]['gia'] ?? '') === ''));
        if ($thieuNgoai->isNotEmpty()) {
            return back()->withErrors(['khop' => 'Mẫu ngoài POD cần tên + giá 1 chiếc: ' . $thieuNgoai->map($tenFile)->implode('; ')])->withInput();
        }
        foreach ($khop as $kh => $id) {
            if ($id !== 'ngoai' && $dong->contains('khoa', $kh)) {
                PodAnhXa::updateOrCreate(['seller_id' => $s->id, 'khoa' => $kh], ['bien_the_id' => $id, 'mau_sac' => ($mauMd[$kh] ?? '') ?: null]);
            }
        }

        $gop = ($v['gop'] ?? '0') === '1';
        $nhom = $gop ? collect(['' => $dong]) : $dong->groupBy(fn ($d) => $d['ma'] !== '' ? 'ma:' . $d['ma'] : 'dong:' . $d['so']);
        $tao = $bo = $loi = [];
        foreach ($nhom as $ds) {
            $ma = $gop ? null : (($ds->first()['ma'] ?? '') ?: null);
            $nhan = $ma ?? 'dòng ' . $ds->pluck('so')->implode(', ');
            if ($ma && ($cu = PodDon::where('seller_id', $s->id)->where('ma_don_san', $ma)->where('trang_thai', '!=', 'da_huy')->value('ma'))) {
                $bo[] = "$ma (đã có đơn $cu)";
                continue;
            }
            $lines = $ds->map(fn ($d) => ($khop[$d['khoa']] === 'ngoai'
                ? ['ngoai' => ['ten' => $ngoai[$d['khoa']]['ten'], 'phan_loai' => $ngoai[$d['khoa']]['phan_loai'] ?? '',
                    'chat_lieu' => $ngoai[$d['khoa']]['chat_lieu'] ?? '', 'gia' => (string) $ngoai[$d['khoa']]['gia']]]
                : ['bien_the_id' => $khop[$d['khoa']], 'font' => ''])
                + ['so_luong' => max(1, (int) $d['sl']), 'chu' => $d['chu'], 'mau_sac' => $d['mau'] !== '' ? $d['mau'] : ($mauMd[$d['khoa']] ?? '')])->values()->all();
            $ghi = 'Nhập từ file "' . $nh['ten_file'] . '"' . ($gop ? ' · mã: ' . $ds->pluck('ma')->filter()->unique()->implode(', ') : '')
                . (($n = $ds->pluck('ghi_chu')->filter()->unique()->implode(' · ')) !== '' ? ' · ' . $n : '');
            try {
                $tao[] = PodSo::datDon($s, $lines, $noiGiao, $ma, mb_substr($ghi, 0, 1000), null, null, true);
            } catch (ValidationException $e) {
                $loi[] = $nhan . ': ' . collect($e->errors())->flatten()->first();
            }
        }
        session()->forget("pod_nhap.{$v['k']}");
        $tien = fn ($x) => number_format($x, 0, ',', '.') . 'đ';
        $cl = collect($tao);
        $bao = 'Nhập file cho ' . $s->ten . ': tạo ' . $cl->count() . ' đơn · ' . $tien($cl->sum('tong_tien'))
            . ($cl->count() ? ' (' . $cl->where('trang_thai', 'cho_in')->count() . ' Chờ in, ' . $cl->where('trang_thai', 'cho_nap')->count() . ' Chờ nạp tiền)' : '') . '.'
            . ($bo ? ' Bỏ qua ' . count($bo) . ' mã đã có đơn: ' . implode('; ', $bo) . '.' : '');
        $r = redirect()->route('admin.pod.don.index', ['tt' => 'tat_ca'])->with('ok', $bao);
        return $loi ? $r->withErrors(['nhap' => 'Không tạo được ' . count($loi) . ' đơn — ' . implode(' | ', $loi)]) : $r;
    }

    /**
     * POST don/{don}/thong-tin — sửa nơi giao / mã đơn sàn / ghi chú (đơn đã giao: thêm mã vận đơn) ở mọi trạng thái trừ Đã huỷ.
     * Tuỳ chọn: áp nơi giao mới cho mọi đơn chưa giao khác của seller đang ghi CÙNG nơi giao cũ (vd 12 đơn "chờ địa chỉ"),
     * và lưu vào sổ nơi giao của seller.
     */
    public function thongTin(Request $request, PodDon $don)
    {
        if (!$don->suaDuoc()) return back()->withErrors(['thong_tin' => 'Đơn đã huỷ, không sửa được.']);
        $v = $request->validate(self::LUAT_NOI_GIAO + [
            'ma_van_don' => 'nullable|string|max:60',
            'ma_don_san' => 'nullable|string|max:60',
            'ghi_chu'    => 'nullable|string|max:1000',
            'ap_cung'    => 'nullable|boolean',
            'luu_so'     => 'nullable|boolean',
        ]);
        $s = PodSeller::findOrFail($don->seller_id);
        $moi = $this->noiGiaoTuForm($s, $v);
        if ($moi === null) $moi = 'Chọn hoặc nhập nơi giao.';
        if (is_string($moi)) return back()->withErrors(['thong_tin' => $moi])->withInput();
        $cu = (array) $don->noi_giao;
        $giong = fn ($d) => trim((string) (($d->noi_giao['ten'] ?? ''))) === trim((string) ($cu['ten'] ?? '')) && trim((string) ($d->noi_giao['dia_chi'] ?? '')) === trim((string) ($cu['dia_chi'] ?? ''));
        $n = 0;
        DB::transaction(function () use ($don, $v, $moi, $s, $giong, $request, &$n) {
            $don->update(['noi_giao' => $moi, 'ma_don_san' => trim((string) ($v['ma_don_san'] ?? '')) ?: null, 'ghi_chu' => trim((string) ($v['ghi_chu'] ?? '')) ?: null]
                + ($don->trang_thai === 'da_giao' && $request->has('ma_van_don') ? ['ma_van_don' => trim((string) ($v['ma_van_don'] ?? '')) ?: null] : []));
            if ($request->boolean('ap_cung')) {
                foreach (PodDon::where('seller_id', $s->id)->whereKeyNot($don->id)->whereIn('trang_thai', ['cho_nap', 'cho_in', 'dang_in'])->get()->filter($giong) as $d) {
                    $d->update(['noi_giao' => $moi]);
                    $n++;
                }
            }
            if ($request->boolean('luu_so') && !PodNoiGiao::where('seller_id', $s->id)->where('ten', $moi['ten'])->where('dia_chi', $moi['dia_chi'])->exists()) {
                PodNoiGiao::create(['seller_id' => $s->id] + $moi);
            }
        });
        return back()->with('ok', 'Đã cập nhật thông tin giao đơn ' . $don->ma . '.' . ($n ? " Áp cùng nơi giao mới cho $n đơn khác của " . $s->ten . '.' : '')
            . ($request->boolean('luu_so') ? ' Đã lưu vào sổ nơi giao của seller.' : ''));
    }

    public function taoLuu(Request $request)
    {
        // giá mẫu ngoài gõ có dấu chấm nghìn (48.960) → bỏ dấu trước khi kiểm
        $request->merge(['ngoai' => array_map(fn ($n) => is_array($n) ? ['gia' => preg_replace('/\D/', '', (string) ($n['gia'] ?? ''))] + $n : $n, (array) $request->input('ngoai', []))]);
        $v = $request->validate([
            'ngoai'              => 'nullable|array|max:20',
            'ngoai.*.ten'        => 'nullable|string|max:160',
            'ngoai.*.phan_loai'  => 'nullable|string|max:120',
            'ngoai.*.chat_lieu'  => 'nullable|in:PETG,PLA',
            'ngoai.*.mau_sac'    => 'nullable|string|max:60',
            'ngoai.*.chu'        => 'nullable|string|max:300',
            'ngoai.*.so_luong'   => 'nullable|integer|min:1|max:' . PodSo::SL_TOI_DA,
            'ngoai.*.gia'        => 'nullable|integer|min:0|max:100000000',
            'seller_id'          => 'required|integer',
            'dong'               => 'nullable|array|max:50',
            'dong.*.bien_the_id' => 'nullable|integer',
            'dong.*.so_luong'    => 'nullable|integer|min:1|max:' . PodSo::SL_TOI_DA,
            'dong.*.mau_sac'     => 'nullable|string|max:60',
            'dong.*.chu'         => 'nullable|string|max:300',
            'dong.*.font'        => 'nullable|string|max:80',
            'noi_giao_id'        => 'nullable|string|max:20',
            'ng_ten'             => 'nullable|string|max:120',
            'ng_dia_chi'         => 'nullable|string|max:500',
            'ng_sdt'             => 'nullable|string|max:30',
            'ng_ghi_chu'         => 'nullable|string|max:300',
            'ma_don_san'         => 'nullable|string|max:60',
            'ghi_chu'            => 'nullable|string|max:1000',
            'nhan'               => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
        ]);
        $s = PodSeller::where('cho_duyet', false)->find((int) $v['seller_id']);
        if (!$s) return back()->withErrors(['seller_id' => 'Chọn seller.'])->withInput();
        if (!$s->hien) return back()->withErrors(['seller_id' => 'Seller "' . $s->ten . '" đang bị khoá, mở khoá trước khi tạo đơn.'])->withInput();
        // bỏ dòng trống, đánh lại số dòng theo thứ tự điền
        $dong = array_values(array_map(fn ($d) => ['so_luong' => (int) ($d['so_luong'] ?? 0) ?: 1] + $d,
            array_filter($v['dong'] ?? [], fn ($d) => !empty($d['bien_the_id']))));
        // mẫu ngoài POD: dòng có tên thì phải có giá 1 chiếc
        foreach (array_filter($v['ngoai'] ?? [], fn ($n) => trim((string) ($n['ten'] ?? '')) !== '') as $n) {
            if (($n['gia'] ?? '') === '' || $n['gia'] === null) {
                return back()->withErrors(['ngoai' => 'Mẫu ngoài "' . trim($n['ten']) . '": nhập giá 1 chiếc.'])->withInput();
            }
            $dong[] = ['so_luong' => (int) ($n['so_luong'] ?? 0) ?: 1, 'mau_sac' => $n['mau_sac'] ?? '', 'chu' => $n['chu'] ?? '',
                'ngoai' => ['ten' => $n['ten'], 'phan_loai' => $n['phan_loai'] ?? '', 'chat_lieu' => $n['chat_lieu'] ?? '', 'gia' => (string) $n['gia']]];
        }
        if (!$dong) return back()->withErrors(['dong' => 'Chọn phân loại cho ít nhất một dòng, hoặc thêm một mẫu ngoài POD.'])->withInput();

        $noiGiao = $this->noiGiaoTuForm($s, $v);
        if (is_string($noiGiao)) return back()->withErrors(['noi_giao_id' => $noiGiao])->withInput();

        $don = PodSo::datDon($s, $dong, $noiGiao, trim((string) ($v['ma_don_san'] ?? '')) ?: null,
            trim((string) ($v['ghi_chu'] ?? '')) ?: null, $request->file('nhan'), null, true);
        $tien = fn ($x) => number_format($x, 0, ',', '.') . 'đ';
        return redirect()->route('admin.pod.don.show', $don)->with('ok', 'Đã tạo đơn ' . $don->ma . ' hộ ' . $s->ten . ' · ' . $tien($don->tong_tien) . '. '
            . ($don->trang_thai === 'cho_in'
                ? 'Đã trừ ví, đơn vào hàng đợi in.' . (($du = $s->soDu()) < 0 ? ' Seller trả sau, đang nợ ' . $tien(-$du) . '.' : '')
                : 'Ví seller chưa đủ (số dư ' . $tien($s->soDu()) . '): đơn Chờ nạp tiền, tự vào sản xuất khi seller nạp đủ.'));
    }

    /**
     * Danh sách đơn: tab trạng thái + lọc seller / tháng / tìm (mã đơn, mã sàn, tên mẫu, chữ khắc).
     * Chọn một seller = xem lịch sử đơn của seller đó (mặc định tab Tất cả) kèm thẻ tổng hợp.
     */
    public function index(Request $request)
    {
        $seller = $request->filled('seller') ? PodSeller::find((int) $request->query('seller')) : null;
        $thang = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->query('thang')) ? (string) $request->query('thang') : '';
        $tim = mb_substr(trim((string) $request->query('q', '')), 0, 60);
        // quét mã vạch trên tem (mã quét 8 số) hoặc gõ đúng mã đơn → mở thẳng đơn
        $idQuet = \App\Services\TemPod::idTuMaQuet($tim);
        if ($tim !== '' && ($trung = $idQuet ? PodDon::find($idQuet) : PodDon::whereIn('ma', array_unique([$tim, mb_strtoupper($tim)]))->first())) {
            return redirect()->route('admin.pod.don.show', $trung);
        }
        // có lọc (seller / tháng / tìm) thì mặc định xem Tất cả, không thì hàng đợi Cần làm
        $tt = (string) $request->query('tt', $seller || $thang !== '' || $tim !== '' ? 'tat_ca' : 'can_lam');
        $loc = function ($q) use ($seller, $thang, $tim) {
            if ($seller) $q->where('seller_id', $seller->id);
            if ($thang !== '') {
                $dau = \Illuminate\Support\Carbon::parse($thang . '-01')->startOfMonth();
                $q->whereBetween('created_at', [$dau, $dau->copy()->endOfMonth()]);
            }
            if ($tim !== '') {
                $q->where(fn ($w) => $w->where('ma', 'like', "%$tim%")->orWhere('ma_don_san', 'like', "%$tim%")
                    ->orWhereHas('dong', fn ($d) => $d->where('ten_mau', 'like', "%$tim%")->orWhere('chu_ca_nhan', 'like', "%$tim%")));
            }
            return $q;
        };
        $q = $loc(PodDon::with(['dong', 'seller']))->orderBy('id');
        if ($tt === 'can_lam') $q->whereIn('trang_thai', ['cho_in', 'dang_in']);
        elseif (isset(PodDon::TRANG_THAI[$tt])) $q->where('trang_thai', $tt)->reorder()->orderByDesc('id');
        else $q->reorder()->orderByDesc('id');
        $items = $q->paginate(100)->withQueryString();
        $dem = $loc(PodDon::query())->selectRaw('trang_thai, count(*) n')->groupBy('trang_thai')->pluck('n', 'trang_thai');
        $cacThang = PodDon::query()->when($seller, fn ($w) => $w->where('seller_id', $seller->id))
            ->selectRaw("strftime('%Y-%m', created_at) t")->distinct()->orderByDesc('t')->limit(36)->pluck('t')->filter()->values();
        $sellers = PodSeller::where('cho_duyet', false)->orderBy('ten')->get(['id', 'ten', 'ma']);
        $tong = null;
        if ($seller) {
            // lịch sử của seller (theo bộ lọc tháng / tìm, không tính đơn đã huỷ)
            $con = $loc(PodDon::query())->where('trang_thai', '!=', 'da_huy');
            $ids = (clone $con)->pluck('id');
            $canGiao = (clone $con)->whereIn('trang_thai', ['cho_in', 'dang_in'])->pluck('id');   // hàng cần giao: đã trả, chưa giao
            $tong = [
                'don'     => $ids->count(),
                'tien'    => (int) (clone $con)->sum('tong_tien'),
                'chiec'   => (int) \App\Models\PodDonDong::whereIn('don_id', $ids)->sum('so_luong'),
                'da_giao' => (int) (clone $con)->where('trang_thai', 'da_giao')->count(),
                'dau'     => (clone $con)->min('created_at'),
                'cuoi'    => (clone $con)->max('created_at'),
                'so_du'   => $seller->soDu(),
                'mau'     => \App\Models\PodDonDong::whereIn('don_id', $canGiao)->selectRaw('ten_mau, sum(so_luong) sl, sum(thanh_tien) tien, count(distinct don_id) so_don')
                    ->groupBy('ten_mau')->orderByDesc('sl')->get(),
                'can_giao' => $canGiao->count(),
                'cho_nap'  => (int) (clone $con)->where('trang_thai', 'cho_nap')->count(),
            ];
        }
        return view('admin.pod.don-index', compact('items', 'tt', 'dem', 'seller', 'thang', 'tim', 'cacThang', 'sellers', 'tong'));
    }

    /**
     * GET don/san-pham — sản phẩm cần in: gom mọi dòng của đơn CHƯA XONG (Chờ in, Đang in) theo mẫu → phân loại · nhựa · màu,
     * tổng số chiếc + các đơn (chữ khắc, trạng thái) + file in. Đơn đã giao / đã huỷ / chờ nạp tiền không hiện.
     */
    public function sanPham(Request $request)
    {
        $seller = $request->filled('seller') ? PodSeller::find((int) $request->query('seller')) : null;
        $tt = in_array($request->query('tt'), ['cho_in', 'dang_in'], true) ? (string) $request->query('tt') : 'chua_xong';
        $trangThai = $tt === 'chua_xong' ? ['cho_in', 'dang_in'] : [$tt];
        $dong = \App\Models\PodDonDong::with('don.seller')
            ->whereHas('don', fn ($q) => $q->whereIn('trang_thai', $trangThai)->when($seller, fn ($w) => $w->where('seller_id', $seller->id)))
            ->orderBy('don_id')->get();
        $mau = PodMau::with('bienThe')->whereIn('id', $dong->pluck('mau_id')->unique())->get()->keyBy('id');
        $fileIn = PodBienThe::whereIn('id', $dong->pluck('bien_the_id')->filter()->unique())->pluck('file_in', 'id');
        // mẫu (theo tên) -> phân loại · nhựa · màu (theo tên phân loại)
        // mẫu ngoài POD (mau_id 0) gom theo tên + phân loại ghi tay, không dồn chung một nhóm "mẫu 0"
        $nhom = $dong->groupBy(fn ($x) => $x->mau_ngoai ? 'ngoai:' . mb_strtolower($x->ten_mau) : (string) $x->mau_id)
            ->sortBy(fn ($ds) => mb_strtolower($ds->first()->ten_mau))
            ->map(fn ($ds) => $ds->groupBy(fn ($x) => ($x->mau_ngoai ? mb_strtolower($x->ten_bien_the) : $x->bien_the_id) . '|' . $x->chat_lieu . '|' . $x->mau_sac)
                ->sortBy(fn ($g) => mb_strtolower($g->first()->ten_bien_the . ' ' . $g->first()->chat_lieu . ' ' . $g->first()->mau_sac)));
        $tong = ['chiec' => (int) $dong->sum('so_luong'), 'don' => $dong->pluck('don_id')->unique()->count(), 'phan_loai' => $nhom->sum(fn ($g) => $g->count())];
        $dem = PodDon::whereIn('trang_thai', ['cho_in', 'dang_in'])->when($seller, fn ($w) => $w->where('seller_id', $seller->id))
            ->selectRaw('trang_thai, count(*) n')->groupBy('trang_thai')->pluck('n', 'trang_thai');
        $sellers = PodSeller::where('cho_duyet', false)->orderBy('ten')->get(['id', 'ten', 'ma']);
        return view('admin.pod.don-san-pham', compact('nhom', 'mau', 'fileIn', 'tong', 'dem', 'tt', 'seller', 'sellers'));
    }

    /** In tem mã vạch 72×22 mm: mỗi đơn 1 tem (mã vạch = mã đơn, kèm sản phẩm + chữ khắc). ?ids[]=…&ids[]=… */
    public function tem(Request $request)
    {
        $v = $request->validate(['ids' => 'required|array|min:1|max:500', 'ids.*' => 'integer'], ['ids.required' => 'Chưa chọn đơn nào để in tem.']);
        $ids = array_values(array_unique(array_map('intval', $v['ids'])));
        $don = PodDon::with(['dong', 'seller'])->whereIn('id', $ids)->get()->sortBy(fn ($d) => array_search($d->id, $ids))->values();
        abort_if($don->isEmpty(), 404);
        return view('admin.pod.don-tem', ['don' => $don, 'quayLai' => url()->previous(route('admin.pod.don.index'))]);
    }

    /** GET don/{don}/sua — sửa dòng đơn (SL, phân loại, màu, chữ, mẫu ngoài; thêm / bớt dòng) ở mọi trạng thái trừ Đã huỷ. */
    public function sua(PodDon $don)
    {
        if (!$don->suaDuoc()) return redirect()->route('admin.pod.don.show', $don)->withErrors(['dong' => 'Đơn đã huỷ, không sửa được.']);
        $don->load(['dong', 'seller']);
        $s = $don->seller;
        [$mau, $bt] = $this->mauCuaSeller($s);
        return view('admin.pod.don-sua', compact('don', 's', 'mau', 'bt'));
    }

    /** POST don/{don}/sua — dòng kho dong[i][id, bien_the_id, so_luong, mau_sac, chu, font] + mẫu ngoài ngoai[i][id, ten, ...]. */
    public function suaLuu(Request $request, PodDon $don)
    {
        $request->merge(['ngoai' => array_map(fn ($n) => is_array($n) ? ['gia' => preg_replace('/\D/', '', (string) ($n['gia'] ?? ''))] + $n : $n, (array) $request->input('ngoai', []))]);
        $v = $request->validate([
            'dong'               => 'nullable|array|max:50',
            'dong.*.id'          => 'nullable|integer',
            'dong.*.bien_the_id' => 'nullable|integer',
            'dong.*.so_luong'    => 'nullable|integer|min:1|max:' . PodSo::SL_TOI_DA,
            'dong.*.mau_sac'     => 'nullable|string|max:60',
            'dong.*.chu'         => 'nullable|string|max:300',
            'dong.*.font'        => 'nullable|string|max:80',
            'ngoai'              => 'nullable|array|max:20',
            'ngoai.*.id'         => 'nullable|integer',
            'ngoai.*.ten'        => 'nullable|string|max:160',
            'ngoai.*.phan_loai'  => 'nullable|string|max:120',
            'ngoai.*.chat_lieu'  => 'nullable|in:PETG,PLA',
            'ngoai.*.mau_sac'    => 'nullable|string|max:60',
            'ngoai.*.chu'        => 'nullable|string|max:300',
            'ngoai.*.so_luong'   => 'nullable|integer|min:1|max:' . PodSo::SL_TOI_DA,
            'ngoai.*.gia'        => 'nullable|integer|min:0|max:100000000',
        ]);
        $dong = array_values(array_map(fn ($d) => ['so_luong' => (int) ($d['so_luong'] ?? 0) ?: 1] + $d,
            array_filter($v['dong'] ?? [], fn ($d) => !empty($d['bien_the_id']))));
        foreach (array_filter($v['ngoai'] ?? [], fn ($n) => trim((string) ($n['ten'] ?? '')) !== '') as $n) {
            if (($n['gia'] ?? null) === null || $n['gia'] === '') {
                return back()->withErrors(['ngoai' => 'Mẫu ngoài "' . trim($n['ten']) . '": nhập giá 1 chiếc.'])->withInput();
            }
            $dong[] = ['id' => $n['id'] ?? null, 'so_luong' => (int) ($n['so_luong'] ?? 0) ?: 1, 'mau_sac' => $n['mau_sac'] ?? '', 'chu' => $n['chu'] ?? '',
                'ngoai' => ['ten' => $n['ten'], 'phan_loai' => $n['phan_loai'] ?? '', 'chat_lieu' => $n['chat_lieu'] ?? '', 'gia' => (string) $n['gia']]];
        }
        [$moi, $tongCu, $chenh] = PodSo::suaDon($don, $dong);
        $tien = fn ($x) => number_format($x, 0, ',', '.') . 'đ';
        return redirect()->route('admin.pod.don.show', $moi)->with('ok', 'Đã sửa đơn ' . $moi->ma . ': tổng ' . $tien($tongCu) . ' → ' . $tien($moi->tong_tien) . '. '
            . ($chenh === 0 ? 'Không đổi tiền.' : ($don->da_tru
                ? ($chenh > 0 ? 'Trừ thêm ví seller ' . $tien($chenh) . '.' : 'Hoàn vào ví seller ' . $tien(-$chenh) . '.')
                : 'Đơn chưa trừ ví: ' . ($moi->trang_thai === 'cho_in' ? 'đã đủ tiền, vào hàng đợi in.' : 'vẫn Chờ nạp tiền.'))));
    }

    public function show(PodDon $don)
    {
        $don->load(['dong', 'seller']);
        $fileIn = PodBienThe::whereIn('id', $don->dong->pluck('bien_the_id'))->pluck('file_in', 'id');
        $coNhan = (bool) PodSo::duongNhan($don);
        $mau = \App\Models\PodMau::with('bienThe')->whereIn('id', $don->dong->pluck('mau_id'))->get()->keyBy('id');
        $taoFile = $don->dong->mapWithKeys(fn ($x) => [$x->id => $mau->get($x->mau_id)?->thamSoFileIn($x->ten_bien_the, $x->chu_ca_nhan, $x->mau_sac, $x->chat_lieu)])->filter()->all();
        $tepIn = $don->dong->mapWithKeys(fn ($x) => [$x->id => $mau->get($x->mau_id)?->tepInCho($fileIn[$x->bien_the_id] ?? null) ?? []])->filter()->all();
        $noiGiaoSeller = PodNoiGiao::where('seller_id', $don->seller_id)->orderBy('id')->get();
        $ng = (array) $don->noi_giao;
        $soCung = PodDon::where('seller_id', $don->seller_id)->whereKeyNot($don->id)->whereIn('trang_thai', ['cho_nap', 'cho_in', 'dang_in'])->get()
            ->filter(fn ($d) => trim((string) ($d->noi_giao['ten'] ?? '')) === trim((string) ($ng['ten'] ?? '')) && trim((string) ($d->noi_giao['dia_chi'] ?? '')) === trim((string) ($ng['dia_chi'] ?? '')))->count();
        return view('admin.pod.don-show', compact('don', 'fileIn', 'coNhan', 'taoFile', 'tepIn', 'noiGiaoSeller', 'soCung'));
    }

    /**
     * Tải file in của một dòng đơn, tự chọn đúng file theo phân loại (PodMau::tepInCho):
     * 1 file -> tải thẳng; nhiều file (vd thân + đế) -> gói .zip một lần bấm.
     */
    public function taiFileIn(PodDon $don, int $dong)
    {
        $x = $don->dong()->whereKey($dong)->firstOrFail();
        $m = \App\Models\PodMau::with('bienThe')->find($x->mau_id);
        $tep = $m ? $m->tepInCho(PodBienThe::whereKey($x->bien_the_id)->value('file_in')) : [];
        if (!$tep) abort(404);
        if ($m->laRieng()) \App\Models\PodNhatKy::ghi($m->id, 'tai_file_in', 'Đơn ' . $don->ma . ': ' . implode(', ', array_column($tep, 'ten')));
        $d = Storage::disk('local');
        if (count($tep) === 1) return $d->download($tep[0]['rel'], $tep[0]['ten']);
        $ten = trim(preg_replace('/[^\p{L}\p{N} ._()+\-]+/u', '_', $don->ma . ' - ' . $x->ten_mau . ' - ' . $x->ten_bien_the), ' .') . '.zip';
        $tam = tempnam(sys_get_temp_dir(), 'podin');
        $zip = new \ZipArchive();
        $zip->open($tam, \ZipArchive::OVERWRITE);
        foreach ($tep as $t) {
            $zip->addFile($d->path($t['rel']), $t['ten']);
            $zip->setCompressionName($t['ten'], \ZipArchive::CM_STORE); // 3MF đã nén sẵn
        }
        $zip->close();
        return response()->download($tam, $ten, ['Content-Type' => 'application/zip'])->deleteFileAfterSend();
    }

    /** Chờ in -> Đang in -> Đã giao (kèm mã vận đơn). Không lùi trạng thái; huỷ dùng nút riêng. */
    public function trangThai(Request $request, PodDon $don)
    {
        $v = $request->validate([
            'trang_thai' => 'required|in:dang_in,da_giao',
            'ma_van_don' => 'nullable|string|max:60',
        ]);
        $loi = PodSo::chuyenTrangThai($don, $v['trang_thai'], $v['ma_van_don'] ?? null, 'Admin');
        if ($loi) return back()->withErrors(['trang_thai' => $loi]);
        return back()->with('ok', 'Đơn ' . $don->ma . ': ' . $don->tenTrangThai() . '.');
    }

    public function huy(PodDon $don)
    {
        if (!PodSo::huyDon($don, 'admin')) return back()->withErrors(['trang_thai' => 'Đơn đã giao hoặc đã huỷ.']);
        return back()->with('ok', 'Đã huỷ đơn ' . $don->ma . ($don->da_tru ? ', đã hoàn tiền vào ví seller.' : '.'));
    }

    /**
     * POST don/hang-loat — đổi trạng thái nhiều đơn một lần từ danh sách: Bắt đầu in (Chờ in -> Đang in),
     * Đã giao (Chờ in / Đang in -> Đã giao, mã vận đơn chung nếu nhập), Huỷ (hoàn tiền nếu đã trừ, phải tích chắc chắn).
     * Đơn không đúng bước thì bỏ qua và báo lý do — dùng đúng luật như đổi từng đơn (PodSo::chuyenTrangThai / huyDon).
     */
    public function hangLoat(Request $request)
    {
        $v = $request->validate([
            'ids'        => 'required|array|min:1|max:500',
            'ids.*'      => 'integer',
            'hanh_dong'  => 'required|in:dang_in,da_giao,huy',
            'ma_van_don' => 'nullable|string|max:60',
            'chac'       => 'nullable|boolean',
        ], ['ids.required' => 'Chưa chọn đơn nào.', 'hanh_dong.required' => 'Chọn việc cần làm.']);
        if ($v['hanh_dong'] === 'huy' && !$request->boolean('chac')) {
            return back()->withErrors(['hang_loat' => 'Huỷ hàng loạt cần tích "Chắc chắn huỷ".']);
        }
        $ten = ['dang_in' => 'Đang in', 'da_giao' => 'Đã giao', 'huy' => 'Đã huỷ'][$v['hanh_dong']];
        $xong = $hoan = 0;
        $bo = [];
        foreach (PodDon::whereIn('id', array_unique($v['ids']))->orderBy('id')->get() as $don) {
            if ($v['hanh_dong'] === 'huy') {
                $daTru = $don->da_tru;
                if (PodSo::huyDon($don, 'admin')) { $xong++; if ($daTru) $hoan++; }
                else $bo[] = $don->ma . ' (đang "' . $don->tenTrangThai() . '")';
                continue;
            }
            $loi = PodSo::chuyenTrangThai($don, $v['hanh_dong'], $v['ma_van_don'] ?? null, 'Admin');
            if ($loi) $bo[] = $don->ma . ' (đang "' . $don->tenTrangThai() . '")';
            else $xong++;
        }
        $bao = "Đã chuyển $xong đơn sang \"$ten\"." . ($hoan ? " Hoàn tiền vào ví cho $hoan đơn." : '')
            . ($bo ? ' Bỏ qua ' . count($bo) . ' đơn không đúng bước: ' . implode(', ', array_slice($bo, 0, 15)) . (count($bo) > 15 ? '…' : '') . '.' : '');
        return back()->with('ok', $bao);
    }

    public function nhan(PodDon $don)
    {
        $rel = PodSo::duongNhan($don);
        if (!$rel) abort(404);
        return Storage::disk('local')->download($rel, 'nhan-' . $don->ma . '.' . pathinfo($rel, PATHINFO_EXTENSION));
    }
}
