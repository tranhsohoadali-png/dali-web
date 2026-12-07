<?php
namespace App\Services;

use App\Models\PodBienThe;
use App\Models\PodDon;
use App\Models\PodDonDong;
use App\Models\PodMau;
use App\Models\PodSeller;
use App\Models\PodVi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Sổ tiền + đơn của cổng seller POD. Mọi chỗ đụng tới tiền đi qua đây
 * (API seller và admin dùng chung) để giá và số dư không bao giờ lệch nhau.
 *
 * Trừ ví theo kiểu "ghi trước, kiểm sau": thêm dòng trừ rồi mới xem số dư, âm thì huỷ.
 * SQLite giữ khoá ghi từ câu INSERT đầu tiên, nên hai đơn gửi cùng lúc không thể
 * cùng tiêu một khoản tiền.
 */
class PodSo
{
    /** Giá mặc định đ/gram theo chất liệu. PETG là nhựa chính của xưởng nên đứng đầu (mặc định). */
    public const CHAT_LIEU = ['PETG' => 900, 'PLA' => 1300];
    private const KHOA_GIA = ['PETG' => 'POD_GIA_GRAM_PETG', 'PLA' => 'POD_GIA_GRAM']; // POD_GIA_GRAM có từ trước = PLA
    public const SL_TOI_DA = 500;

    /** Chất liệu hợp lệ; lạ hoặc trống -> PETG. */
    public static function chatLieu(?string $c): string
    {
        $c = strtoupper(trim((string) $c));
        return isset(self::CHAT_LIEU[$c]) ? $c : 'PETG';
    }

    /** Đơn giá mỗi gram của một chất liệu (đổi ở admin, lưu cau_hinh_3d). */
    public static function giaGram(string $chatLieu = 'PETG'): int
    {
        $c = self::chatLieu($chatLieu);
        $v = DB::table('cau_hinh_3d')->where('khoa', self::KHOA_GIA[$c])->value('gia_tri');
        $n = $v === null ? null : json_decode($v, true);
        return is_numeric($n) && $n > 0 ? (int) $n : self::CHAT_LIEU[$c];
    }

    /** ['PETG' => 900, 'PLA' => 1300] theo đơn giá hiện hành. */
    public static function bangGia(): array
    {
        $kq = [];
        foreach (array_keys(self::CHAT_LIEU) as $c) $kq[$c] = self::giaGram($c);
        return $kq;
    }

    public static function datGiaGram(string $chatLieu, int $gia): void
    {
        DB::table('cau_hinh_3d')->updateOrInsert(
            ['khoa' => self::KHOA_GIA[self::chatLieu($chatLieu)]],
            ['gia_tri' => json_encode($gia), 'updated_at' => now(), 'created_at' => now()]
        );
    }

    /** Đơn giá mỗi gram của MỘT mẫu: đơn giá chung của nhựa, cộng phần tăng giá riêng của mẫu (pod_mau.tang_gia, %). */
    public static function donGia(PodMau $m, ?string $chatLieu, ?array $bangGia = null): int
    {
        // đơn giá riêng của mẫu (pod_mau.gia_gram, mọi nhựa) thay đơn giá chung, rồi cộng tăng giá %
        $goc = (int) $m->gia_gram > 0 ? (int) $m->gia_gram : ($bangGia ?? self::bangGia())[self::chatLieu($chatLieu)];
        return (int) round($goc * (100 + (int) $m->tang_gia) / 100);
    }

    /** Giá in 1 chiếc của một phân loại (chưa gồm phí cá nhân hoá). */
    public static function giaBienThe(PodMau $m, PodBienThe $b, ?array $bangGia = null): int
    {
        return self::giaDong((float) $b->gram, 1, self::donGia($m, $b->chat_lieu, $bangGia), 0, false);
    }

    /** Giá in 1 chiếc rẻ nhất của mẫu (theo đơn giá nhựa hiện hành), null nếu chưa có phân loại. Dùng cho chữ "từ …đ" trên thẻ. */
    public static function giaTu(PodMau $m, ?array $bangGia = null): ?int
    {
        $bangGia ??= self::bangGia();
        $ds = $m->bienThe->map(fn ($b) => self::giaBienThe($m, $b, $bangGia));
        return $ds->isEmpty() ? null : (int) $ds->min();
    }

    /**
     * Bảng phân loại gọn cho danh sách mẫu ở admin: gộp theo phân loại × nhựa (khoảng giá giữa các kiểu)
     * + chi tiết theo kiểu. Phân loại cũ (thu_tu 999) tách riêng, không tính vào khoảng giá.
     * @return array{so:int, so_kieu:int, chua_kieu:bool, trung:int, nhua:array<string,int>, gop:array, chi_tiet:array, gia:?array, cu:array}
     */
    public static function bangPhanLoai(PodMau $m, ?array $bangGia = null): array
    {
        $bangGia ??= self::bangGia();
        [$cu, $ban] = $m->bienThe->partition(fn ($b) => $b->laCu());
        $cl = fn ($b) => self::chatLieu($b->chat_lieu);
        $gia = fn ($b) => self::giaBienThe($m, $b, $bangGia);
        $kieu = fn ($b) => (string) $b->kieu;
        $nhua = array_values(array_intersect(array_keys(self::CHAT_LIEU), $ban->map($cl)->unique()->all())); // PETG trước

        $gop = [];
        foreach ($ban->groupBy('ten') as $ten => $g) {
            $o = [];
            foreach ($g->groupBy($cl) as $c => $x) {
                $gg = $x->map($gia);
                $o[$c] = ['min' => (int) $gg->min(), 'max' => (int) $gg->max(), 'so_kieu' => $x->map($kieu)->unique()->count()];
            }
            $gop[(string) $ten] = ['gram' => [(float) $g->min('gram'), (float) $g->max('gram')], 'o' => $o];
        }
        $chiTiet = [];
        foreach ($ban->groupBy($kieu) as $k => $ds) {
            $hang = [];
            foreach ($ds as $b) $hang[(string) $b->ten][$cl($b)] = ['gia' => $gia($b), 'gram' => (float) $b->gram];
            $chiTiet[(string) $k] = ['ten' => (string) $k === '' ? null : $m->tenKieu((string) $k), 'hang' => $hang];
        }
        $tatCa = $ban->map($gia);
        return [
            'so'        => $ban->count(),
            'so_kieu'   => count(array_filter(array_keys($chiTiet), fn ($k) => $k !== '')),
            'chua_kieu' => isset($chiTiet['']) && count($chiTiet) > 1,
            'trung'     => $ban->count() - $ban->unique(fn ($b) => $kieu($b) . '|' . $b->ten . '|' . $cl($b))->count(),
            'nhua'      => array_combine($nhua, array_map(fn ($c) => self::donGia($m, $c, $bangGia), $nhua)),
            'gop'       => $gop,
            'chi_tiet'  => $chiTiet,
            'gia'       => $tatCa->isEmpty() ? null : [(int) $tatCa->min(), (int) $tatCa->max()],
            'cu'        => $cu->map(fn ($b) => [
                'ten' => (($t = $m->tenKieu($b->kieu)) ? $t . ' · ' : '') . $b->ten, 'nhua' => $cl($b),
                'gram' => (float) $b->gram, 'gia' => $gia($b),
            ])->values()->all(),
        ];
    }

    /** Giá 1 dòng: gram × SL × đơn giá, cộng phí cá nhân hoá MỘT lần cho dòng có chữ riêng. */
    public static function giaDong(float $gram, int $soLuong, int $donGia, int $phiCaNhan, bool $coChu): int
    {
        return (int) round($gram * $soLuong * $donGia) + ($coChu ? $phiCaNhan : 0);
    }

    /**
     * Kiểm + tính các dòng seller gửi lên. Phân loại thuộc mẫu seller không được thấy
     * bị báo như KHÔNG TỒN TẠI (cùng câu với mã sai) — không lộ là mẫu có thật.
     *
     * $choNgoai = xưởng tạo hộ: nhận thêm dòng MẪU NGOÀI POD {ngoai: {ten, phan_loai?, chat_lieu?, gia}, so_luong, mau_sac?, chu?}
     * — sản phẩm không có trong kho mẫu, giá 1 chiếc xưởng nhập tay. Seller tự đặt thì dòng này bị báo "không tìm thấy mẫu".
     *
     * @param array<int, array{bien_the_id:mixed, so_luong:mixed, mau_sac?:mixed, chu?:mixed, ngoai?:mixed}> $dongIn
     */
    public static function tinhDong(PodSeller $s, array $dongIn, bool $choNgoai = false): array
    {
        if (!$dongIn) throw ValidationException::withMessages(['dong' => 'Đơn chưa có dòng nào.']);
        if (count($dongIn) > 50) throw ValidationException::withMessages(['dong' => 'Tối đa 50 dòng mỗi đơn.']);
        $bangGia = self::bangGia();
        $kq = [];
        foreach (array_values($dongIn) as $i => $d) {
            $so = $i + 1;
            if (!empty($d['ngoai'])) {
                if (!$choNgoai || !is_array($d['ngoai'])) throw ValidationException::withMessages(["dong.$i" => "Dòng $so: không tìm thấy mẫu."]);
                $kq[] = self::dongNgoai($d, $i);
                continue;
            }
            $bt = PodBienThe::whereKey((int) ($d['bien_the_id'] ?? 0))->first();
            $mau = $bt ? PodMau::hienCho($s->id)->whereKey($bt->mau_id)->first() : null;
            if (!$bt || !$mau) {
                throw ValidationException::withMessages(["dong.$i" => "Dòng $so: không tìm thấy mẫu."]);
            }
            $sl = (int) ($d['so_luong'] ?? 0);
            if ($sl < 1 || $sl > self::SL_TOI_DA) {
                throw ValidationException::withMessages(["dong.$i" => "Dòng $so: số lượng từ 1 đến " . self::SL_TOI_DA . '.']);
            }
            $mauSac = trim((string) ($d['mau_sac'] ?? ''));
            $dsMau = $bt->dsMau();
            if ($dsMau && !in_array($mauSac, $dsMau, true)) {
                throw ValidationException::withMessages(["dong.$i" => "Dòng $so: chọn một màu có sẵn."]);
            }
            $chu = mb_substr(trim((string) ($d['chu'] ?? '')), 0, 300);
            if ($toiDa = $mau->tenToiDa($bt->kieu)) { // mẫu khắc tên: bắt buộc có tên, không quá số ký tự ô tên chứa được
                if ($chu === '') throw ValidationException::withMessages(["dong.$i" => "Dòng $so: nhập tên cần in."]);
                if ($mau->laGiaDinh()) { // ornament gia đình: nhiều ô "A / B / ...", kiểm từng ô theo cỡ đặt như app Thay tên
                    try {
                        $chu = $mau->chuanGiaDinh($chu, $bt->ten);
                    } catch (\InvalidArgumentException $e) {
                        throw ValidationException::withMessages(["dong.$i" => "Dòng $so: " . $e->getMessage()]);
                    }
                } elseif ($mau->laDai()) { // chữ đuôi đai: chuẩn hoá thành "TÊN / NĂM", kiểm theo bề rộng thật
                    try {
                        $chu = $mau->chuanDai($chu);
                    } catch (\InvalidArgumentException $e) {
                        throw ValidationException::withMessages(["dong.$i" => "Dòng $so: " . $e->getMessage()]);
                    }
                } elseif ($mau->laDauBanh()) { // dấu bánh / lót ly: in hoa giữ dấu, kiểm bộ ký tự + độ dài cung (số của kiểu) như app Thay tên
                    try {
                        $chu = $mau->chuanDauBanh($chu, $bt->kieu);
                    } catch (\InvalidArgumentException $e) {
                        throw ValidationException::withMessages(["dong.$i" => "Dòng $so: " . $e->getMessage()]);
                    }
                } elseif ($mau->laThanh()) { // tên trên thanh (ornament Pilates): in hoa, chỉ chữ Anh/số, đếm không tính dấu cách như app
                    try {
                        $chu = $mau->chuanThanh($chu);
                    } catch (\InvalidArgumentException $e) {
                        throw ValidationException::withMessages(["dong.$i" => "Dòng $so: " . $e->getMessage()]);
                    }
                } elseif (mb_strlen($chu) > $toiDa) {
                    throw ValidationException::withMessages(["dong.$i" => "Dòng $so: tên tối đa $toiDa ký tự."]);
                }
            }
            $font = null;
            if ($dsFont = $mau->dsFont()) { // mẫu cho chọn font: phải là font trong danh sách, bỏ trống = font mặc định
                $font = trim((string) ($d['font'] ?? '')) ?: $dsFont[0];
                if (!in_array($font, $dsFont, true)) throw ValidationException::withMessages(["dong.$i" => "Dòng $so: chọn một font có sẵn."]);
            }
            $tenKieu = $mau->tenKieu($bt->kieu);
            $phi = (int) $mau->phi_ca_nhan;
            $chatLieu = self::chatLieu($bt->chat_lieu);
            $donGia = self::donGia($mau, $chatLieu, $bangGia); // đã gồm tăng giá riêng của mẫu: dòng đơn tự khớp gram × đơn giá
            $kq[] = [
                'mau_id'       => $mau->id,
                'bien_the_id'  => $bt->id,
                'ten_mau'      => $mau->ten,
                'ten_bien_the' => mb_substr(($tenKieu ? $tenKieu . ' · ' : '') . $bt->ten, 0, 120), // chụp cả kiểu: "Nơ + hoa · 3 inch"
                'font'         => $font,
                'mau_sac'      => $mauSac !== '' ? mb_substr($mauSac, 0, 60) : null,
                'so_luong'     => $sl,
                'gram'         => (float) $bt->gram,
                'chat_lieu'    => $chatLieu,
                'don_gia_gram' => $donGia,
                'chu_ca_nhan'  => $chu !== '' ? $chu : null,
                'phi_ca_nhan'  => $chu !== '' ? $phi : 0,
                'thanh_tien'   => self::giaDong((float) $bt->gram, $sl, $donGia, $phi, $chu !== ''),
            ];
        }
        return $kq;
    }

    /** Một dòng mẫu ngoài POD (đã biết là xưởng tạo hộ): kiểm tên, SL, giá 1 chiếc; thành tiền = giá × SL. */
    private static function dongNgoai(array $d, int $i): array
    {
        $so = $i + 1;
        $n = $d['ngoai'];
        $ten = mb_substr(trim(preg_replace('/\s+/u', ' ', (string) ($n['ten'] ?? ''))), 0, 160);
        if ($ten === '') throw ValidationException::withMessages(["dong.$i" => "Dòng $so: nhập tên sản phẩm mẫu ngoài."]);
        $gia = preg_replace('/\D/', '', (string) ($n['gia'] ?? ''));
        if ($gia === '' || strlen($gia) > 9) throw ValidationException::withMessages(["dong.$i" => "Dòng $so ($ten): nhập giá 1 chiếc (đ) cho mẫu ngoài."]);
        $sl = (int) ($d['so_luong'] ?? 0);
        if ($sl < 1 || $sl > self::SL_TOI_DA) throw ValidationException::withMessages(["dong.$i" => "Dòng $so: số lượng từ 1 đến " . self::SL_TOI_DA . '.']);
        $cl = strtoupper(trim((string) ($n['chat_lieu'] ?? '')));
        $mauSac = mb_substr(trim((string) ($d['mau_sac'] ?? '')), 0, 60);
        $chu = mb_substr(trim((string) ($d['chu'] ?? '')), 0, 300);
        return [
            'mau_id'       => 0,
            'bien_the_id'  => 0,
            'mau_ngoai'    => true,
            'ten_mau'      => $ten,
            'ten_bien_the' => mb_substr(trim((string) ($n['phan_loai'] ?? '')), 0, 120) ?: 'Theo yêu cầu',
            'font'         => null,
            'mau_sac'      => $mauSac !== '' ? $mauSac : null,
            'so_luong'     => $sl,
            'gram'         => 0,
            'chat_lieu'    => in_array($cl, ['PETG', 'PLA'], true) ? $cl : null,
            'don_gia_gram' => 0,
            'chu_ca_nhan'  => $chu !== '' ? $chu : null,
            'phi_ca_nhan'  => 0,
            'thanh_tien'   => (int) $gia * $sl,
        ];
    }

    /**
     * Tạo đơn rồi thử trừ ví ngay. Đủ tiền -> Chờ in; thiếu -> Chờ nạp tiền. $nhanVienId = nhân viên đặt (null = chủ shop).
     * $xuongTao = xưởng tạo hộ ở admin: cùng kiểm mẫu/chữ/màu và trừ ví như seller tự đặt.
     */
    public static function datDon(PodSeller $s, array $dongIn, ?array $noiGiao, ?string $maDonSan, ?string $ghiChu, ?UploadedFile $nhan, ?int $nhanVienId = null, bool $xuongTao = false): PodDon
    {
        $dong = self::tinhDong($s, $dongIn, $xuongTao);   // mẫu ngoài POD chỉ khi xưởng tạo hộ
        $don = DB::transaction(function () use ($s, $dong, $noiGiao, $maDonSan, $ghiChu, $nhanVienId, $xuongTao) {
            $don = PodDon::create([
                'ma'           => PodDon::taoMa(),
                'seller_id'    => $s->id,
                'nhan_vien_id' => $nhanVienId,
                'xuong_tao'    => $xuongTao,
                'noi_giao'   => $noiGiao,
                'ma_don_san' => $maDonSan,
                'ghi_chu'    => $ghiChu,
                'trang_thai' => 'cho_nap',
                'tong_tien'  => array_sum(array_column($dong, 'thanh_tien')),
            ]);
            foreach ($dong as $d) PodDonDong::create($d + ['don_id' => $don->id]);
            return $don;
        });
        if ($nhan) {
            $ext = strtolower($nhan->getClientOriginalExtension() ?: 'jpg');
            $rel = $nhan->storeAs('pod/nhan', $don->ma . '.' . $ext, 'local'); // đĩa PRIVATE: nhãn có địa chỉ khách cuối
            $don->update(['nhan' => $rel]);
        }
        if (self::thuTru($don)) $don->update(['trang_thai' => 'cho_in']);
        return $don->fresh();
    }

    /**
     * Xưởng sửa dòng đơn (đơn còn Chờ nạp tiền / Chờ in). $dongIn như tinhDong, thêm 'id' = dòng cũ:
     * - dòng cũ GIỮ phân loại: giữ giá chốt lúc đặt (gram × đơn giá cũ), chỉ đổi SL / màu / chữ / font (đổi chữ-màu-font thì kiểm lại như lúc đặt);
     * - dòng đổi phân loại hoặc dòng mới: tính giá hiện hành (tinhDong, cho phép mẫu ngoài POD);
     * - dòng cũ không gửi lên: xoá.
     * Đơn đã trừ ví: chênh lệch ghi thêm 1 dòng sổ ví (trừ thêm / hoàn); seller không trả sau mà ví không đủ trả thêm -> báo lỗi, không sửa.
     * Đơn Chờ nạp tiền: chỉ đổi tổng rồi thử đẩy vào sản xuất (xuLyChoNap). Trả [đơn mới, tổng cũ, chênh lệch].
     */
    public static function suaDon(PodDon $don, array $dongIn): array
    {
        if (!$don->suaDuoc()) {
            throw ValidationException::withMessages(['dong' => 'Đơn đang "' . $don->tenTrangThai() . '": chỉ sửa được đơn Chờ nạp tiền hoặc Chờ in.']);
        }
        if (!$dongIn) throw ValidationException::withMessages(['dong' => 'Đơn phải còn ít nhất một dòng — muốn bỏ hết thì huỷ đơn.']);
        if (count($dongIn) > 50) throw ValidationException::withMessages(['dong' => 'Tối đa 50 dòng mỗi đơn.']);
        $s = PodSeller::findOrFail($don->seller_id);
        $cu = $don->dong()->get()->keyBy('id');
        $kq = [];
        foreach (array_values($dongIn) as $i => $d) {
            $x = !empty($d['id']) ? $cu->get((int) $d['id']) : null;
            if ($x && !$x->mau_ngoai && empty($d['ngoai']) && (int) ($d['bien_the_id'] ?? 0) === (int) $x->bien_the_id) {
                $sl = (int) ($d['so_luong'] ?? 0);
                if ($sl < 1 || $sl > self::SL_TOI_DA) throw ValidationException::withMessages(["dong.$i" => 'Dòng ' . ($i + 1) . ': số lượng từ 1 đến ' . self::SL_TOI_DA . '.']);
                $r = ['so_luong' => $sl, 'mau_sac' => $x->mau_sac, 'chu_ca_nhan' => $x->chu_ca_nhan, 'font' => $x->font, 'phi_ca_nhan' => (int) $x->phi_ca_nhan];
                $chu = trim((string) ($d['chu'] ?? ''));
                $mau = trim((string) ($d['mau_sac'] ?? ''));
                $font = trim((string) ($d['font'] ?? ''));
                if ($chu !== (string) $x->chu_ca_nhan || $mau !== (string) $x->mau_sac || ($font !== '' && $font !== (string) $x->font)) {
                    $t = self::motDong($s, $d, $i);   // đổi chữ / màu / font: kiểm như lúc đặt, giá vẫn giữ giá cũ
                    $r = ['so_luong' => $sl, 'mau_sac' => $t['mau_sac'], 'chu_ca_nhan' => $t['chu_ca_nhan'], 'font' => $t['font'],
                        'phi_ca_nhan' => $t['chu_ca_nhan'] !== null ? ((int) $x->phi_ca_nhan ?: (int) $t['phi_ca_nhan']) : 0];
                }
                $r['thanh_tien'] = (int) round((float) $x->gram * $sl * (int) $x->don_gia_gram) + $r['phi_ca_nhan'];
                $kq[] = ['id' => $x->id, 'du_lieu' => $r];
            } else {
                $kq[] = ['id' => $x && $x->mau_ngoai && !empty($d['ngoai']) ? $x->id : null, 'du_lieu' => self::motDong($s, $d, $i)];
            }
        }
        $tongCu = (int) $don->tong_tien;
        $tongMoi = array_sum(array_map(fn ($k) => (int) $k['du_lieu']['thanh_tien'], $kq));
        $chenh = $tongMoi - $tongCu;
        try {
            DB::transaction(function () use ($don, $cu, $kq, $tongMoi, $chenh) {
                if ($don->da_tru && $chenh !== 0) {
                    PodVi::create([
                        'seller_id' => $don->seller_id, 'loai' => $chenh > 0 ? 'tru' : 'hoan', 'so_tien' => -$chenh, 'don_id' => $don->id,
                        'ghi_chu' => 'Sửa đơn ' . $don->ma . ($chenh > 0 ? ': trả thêm' : ': hoàn chênh lệch'), 'nguoi_tao' => 'admin',
                    ]);
                    if ($chenh > 0) {
                        $soDu = (int) DB::table('pod_vi')->where('seller_id', $don->seller_id)->sum('so_tien');
                        $traSau = (bool) DB::table('pod_seller')->where('id', $don->seller_id)->value('tra_sau');
                        if (!$traSau && $soDu < 0) throw new ThieuTien();
                    }
                }
                $giu = array_filter(array_column($kq, 'id'));
                PodDonDong::where('don_id', $don->id)->whereNotIn('id', $giu ?: [0])->delete();
                foreach ($kq as $k) {
                    if ($k['id']) PodDonDong::whereKey($k['id'])->update($k['du_lieu']);
                    else PodDonDong::create($k['du_lieu'] + ['don_id' => $don->id]);
                }
                $don->update(['tong_tien' => $tongMoi, 'sua_luc' => now()]);
            });
        } catch (ThieuTien) {
            $s = $s->fresh();
            throw ValidationException::withMessages(['dong' => 'Ví ' . $s->ten . ' chỉ còn ' . number_format($s->soDu(), 0, ',', '.') . 'đ, không đủ trả thêm '
                . number_format($chenh, 0, ',', '.') . 'đ. Nạp thêm cho seller (hoặc bật trả sau) rồi sửa lại.']);
        }
        if ($don->trang_thai === 'cho_nap') self::xuLyChoNap($s);
        return [$don->fresh(), $tongCu, $chenh];
    }

    /** Tính 1 dòng (cho phép mẫu ngoài) và đánh lại số dòng trong câu báo lỗi theo vị trí thật trong đơn. */
    private static function motDong(PodSeller $s, array $d, int $i): array
    {
        try {
            return self::tinhDong($s, [$d], true)[0];
        } catch (ValidationException $e) {
            $loi = (string) collect($e->errors())->flatten()->first();
            throw ValidationException::withMessages(["dong.$i" => preg_replace('/^Dòng 1\b/u', 'Dòng ' . ($i + 1), $loi)]);
        }
    }

    /** Thử trừ ví cho một đơn Chờ nạp tiền. Trả true nếu đã trừ. Seller trả sau (pod_seller.tra_sau): luôn trừ, ví âm không giới hạn. */
    public static function thuTru(PodDon $don): bool
    {
        if ($don->da_tru || $don->trang_thai !== 'cho_nap') return false;
        try {
            DB::transaction(function () use ($don) {
                PodVi::create([
                    'seller_id' => $don->seller_id, 'loai' => 'tru', 'so_tien' => -(int) $don->tong_tien,
                    'don_id' => $don->id, 'ghi_chu' => 'Đơn ' . $don->ma, 'nguoi_tao' => 'he_thong',
                ]);
                $soDu = (int) DB::table('pod_vi')->where('seller_id', $don->seller_id)->sum('so_tien');
                $traSau = (bool) DB::table('pod_seller')->where('id', $don->seller_id)->value('tra_sau');
                if (!$traSau && $soDu < 0) throw new ThieuTien();
                $don->update(['da_tru' => true]);
            });
            return true;
        } catch (ThieuTien) {
            return false;
        }
    }

    /** Nạp (hoặc điều chỉnh) ví, rồi đẩy các đơn Chờ nạp tiền vào sản xuất theo thứ tự đặt. */
    public static function napTien(PodSeller $s, int $soTien, string $loai, ?string $ghiChu): int
    {
        if (!in_array($loai, ['nap', 'dieu_chinh'], true)) throw new \InvalidArgumentException($loai);
        PodVi::create([
            'seller_id' => $s->id, 'loai' => $loai, 'so_tien' => $soTien,
            'ghi_chu' => $ghiChu, 'nguoi_tao' => 'admin',
        ]);
        return self::xuLyChoNap($s);
    }

    /** Đơn Chờ nạp tiền cũ nhất trước; gặp đơn chưa đủ tiền thì dừng (giữ đúng thứ tự). Trả số đơn đã vào sản xuất. */
    public static function xuLyChoNap(PodSeller $s): int
    {
        $n = 0;
        foreach (PodDon::where('seller_id', $s->id)->where('trang_thai', 'cho_nap')->orderBy('id')->get() as $don) {
            if (!self::thuTru($don)) break;
            $don->update(['trang_thai' => 'cho_in']);
            $n++;
        }
        return $n;
    }

    /** Huỷ đơn, hoàn tiền nếu đã trừ. Seller chỉ huỷ trước khi in; admin huỷ được cả lúc Đang in. */
    public static function huyDon(PodDon $don, string $boi): bool
    {
        $duoc = $boi === 'admin' ? ['cho_nap', 'cho_in', 'dang_in'] : ['cho_nap', 'cho_in'];
        if (!in_array($don->trang_thai, $duoc, true)) return false;
        DB::transaction(function () use ($don, $boi) {
            if ($don->da_tru) {
                PodVi::create([
                    'seller_id' => $don->seller_id, 'loai' => 'hoan', 'so_tien' => (int) $don->tong_tien,
                    'don_id' => $don->id, 'ghi_chu' => 'Huỷ đơn ' . $don->ma . ($boi === 'admin' ? ' (xưởng huỷ)' : ''),
                    'nguoi_tao' => $boi,
                ]);
            }
            $don->update(['trang_thai' => 'da_huy', 'huy_luc' => now()]);
        });
        return true;
    }

    /**
     * Chờ in -> Đang in -> Đã giao (kèm mã vận đơn). Không lùi trạng thái; huỷ đi đường huyDon().
     * Admin và thợ in dùng chung. Trả null nếu xong, hoặc câu báo lỗi.
     */
    public static function chuyenTrangThai(PodDon $don, string $tt, ?string $maVanDon, string $nguoi): ?string
    {
        $duoc = ['dang_in' => ['cho_in'], 'da_giao' => ['cho_in', 'dang_in']];
        if (!isset($duoc[$tt])) return 'Trạng thái không hợp lệ.';
        if (!in_array($don->trang_thai, $duoc[$tt], true)) {
            return 'Đơn đang ở "' . $don->tenTrangThai() . '", không chuyển được.';
        }
        $data = ['trang_thai' => $tt];
        if ($tt === 'dang_in') $data['nguoi_in'] = $nguoi;
        if ($tt === 'da_giao') {
            $data['giao_luc'] = now();
            $data['nguoi_giao'] = $nguoi;
            $data['ma_van_don'] = trim((string) $maVanDon) ?: $don->ma_van_don;
            if (!$don->nguoi_in) $data['nguoi_in'] = $nguoi;
        }
        $don->update($data);
        return null;
    }

    /** Đường dẫn file nhãn trên đĩa private (cho admin tải). */
    public static function duongNhan(PodDon $don): ?string
    {
        $rel = $don->getRawOriginal('nhan');
        return $rel && Storage::disk('local')->exists($rel) ? $rel : null;
    }
}
