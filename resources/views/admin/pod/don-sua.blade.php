@include('admin.pod._dau', ['tieuDe' => 'Sửa đơn ' . $don->ma])
@php
  $tien = fn ($x) => number_format($x, 0, ',', '.') . 'đ';
  $kho = $don->dong->where('mau_ngoai', false)->values();
  $ngoaiCu = $don->dong->where('mau_ngoai', true)->values();
  $soKho = max($kho->count() + 2, count(old('dong', [])));
  $soNgoai = max($ngoaiCu->count() + 1, count(old('ngoai', [])));
  $du = $s->soDu();
@endphp
<div class="card">
  <div class="card-h"><div class="card-t">{{ $don->ma }} · <span class="badge b-{{ $don->trang_thai }}">{{ $don->tenTrangThai() }}</span> · {{ $s->ten }} ({{ $s->ma }})</div>
    <div class="card-hint">Tổng hiện tại <b>{{ $tien($don->tong_tien) }}</b>{{ $don->da_tru ? ' (đã trừ ví)' : ' (chưa trừ ví)' }} · ví seller <b style="{{ $du < 0 ? 'color:#B91C1C' : '' }}">{{ $tien($du) }}</b>@if($s->traSau()) · trả sau @endif
      @if($don->ma_don_san) · mã sàn {{ $don->ma_don_san }}@endif.
      Dòng giữ nguyên phân loại thì <b>giữ giá chốt lúc đặt</b>; dòng đổi phân loại hoặc thêm mới tính giá hiện hành. Bỏ một dòng: chọn "—" (mẫu ngoài: xoá tên).
      Chênh lệch tiền tự trừ thêm / hoàn vào ví seller và ghi sổ ví.</div></div>
  @if(in_array($don->trang_thai, ['dang_in', 'da_giao'], true))
  <div class="pad" style="padding-top:0"><div class="err" style="background:#FEF3C7;border-color:#FCD34D;color:#92400E">Đơn <b>{{ $don->tenTrangThai() }}</b>{{ $don->giao_luc ? ' ' . $don->giao_luc->format('d/m/Y') : '' }}: sửa để khớp đúng hàng đã {{ $don->trang_thai === 'da_giao' ? 'giao' : 'đang in' }} (thiếu, thừa, sai mẫu, đổi giá). Trạng thái giữ nguyên "{{ $don->tenTrangThai() }}"; tiền chênh vẫn trừ / hoàn ví seller, cổng seller ghi "Xưởng đã sửa đơn".</div></div>
  @endif
</div>
<form method="POST" action="{{ route('admin.pod.don.sualuu', $don) }}" id="fSua" data-tong-cu="{{ (int) $don->tong_tien }}" data-da-tru="{{ $don->da_tru ? 1 : 0 }}" data-so-du="{{ $du }}" data-tra-sau="{{ $s->traSau() ? 1 : 0 }}">
  @csrf
  <div class="card">
    <div class="card-h"><div class="card-t">Dòng mẫu trong kho</div><div class="card-hint">{{ $mau->count() }} mẫu seller này thấy.</div></div>
    <div class="pl-cuon"><table>
      <tr><th style="min-width:320px">Mẫu · phân loại</th><th style="width:80px">SL</th><th style="width:150px">Màu</th><th style="min-width:200px">Chữ khắc</th><th style="width:150px">Font</th><th class="num" style="width:110px">Thành tiền</th></tr>
      @for($i = 0; $i < $soKho; $i++)
      @php
        $x = $kho[$i] ?? null;
        $chon = (string) old("dong.$i.bien_the_id", $x->bien_the_id ?? '');
        $giaGoc = $x ? (int) round((float) $x->gram * (int) $x->don_gia_gram) : 0;
      @endphp
      <tr class="dong-tao" @if($x) data-bt-goc="{{ $x->bien_the_id }}" data-gia-goc="{{ $giaGoc }}" data-phi-goc="{{ (int) $x->phi_ca_nhan }}" @endif>
        <td>@if($x)<input type="hidden" name="dong[{{ $i }}][id]" value="{{ $x->id }}">@endif
          <select name="dong[{{ $i }}][bien_the_id]" class="d-bt">@include('admin.pod._chon_phan_loai', ['chon' => $chon])
            @if($x && !isset($bt[$x->bien_the_id]))<option value="{{ $x->bien_the_id }}" @selected($chon === (string) $x->bien_the_id)>{{ $x->ten_mau }} · {{ $x->ten_bien_the }} (phân loại đang dùng)</option>@endif
          </select>
          @if($x)<div class="muted" style="margin-top:3px">Lúc đặt: {{ $x->ten_mau }} · {{ $x->ten_bien_the }} · giá {{ $tien($giaGoc) }}/chiếc</div>@endif</td>
        <td><input name="dong[{{ $i }}][so_luong]" class="d-sl" type="number" style="min-width:64px" min="1" max="{{ \App\Services\PodSo::SL_TOI_DA }}" value="{{ old("dong.$i.so_luong", $x->so_luong ?? 1) }}"></td>
        <td><select name="dong[{{ $i }}][mau_sac]" class="d-mau" style="min-width:110px" data-old="{{ old("dong.$i.mau_sac", $x->mau_sac ?? '') }}"><option value="">—</option></select></td>
        <td><input name="dong[{{ $i }}][chu]" class="d-chu" maxlength="300" style="min-width:160px" value="{{ old("dong.$i.chu", $x->chu_ca_nhan ?? '') }}" placeholder="—"></td>
        <td><select name="dong[{{ $i }}][font]" class="d-font" style="min-width:100px" data-old="{{ old("dong.$i.font", $x->font ?? '') }}"><option value="">—</option></select></td>
        <td class="num d-tien muted">—</td>
      </tr>
      @endfor
    </table></div>
  </div>

  <div class="card">
    <div class="card-h"><div class="card-t">Mẫu ngoài POD</div><div class="card-hint">Sản phẩm không có trong kho: tên + giá 1 chiếc nhập tay. Xoá tên để bỏ dòng.</div></div>
    <div class="pl-cuon"><table>
      <tr><th style="min-width:220px">Tên sản phẩm *</th><th style="min-width:130px">Phân loại / cỡ</th><th style="width:90px">Nhựa</th><th style="width:120px">Màu</th><th style="min-width:150px">Chữ khắc</th><th style="width:70px">SL</th><th style="width:120px">Giá 1 chiếc *</th><th class="num" style="width:110px">Thành tiền</th></tr>
      @for($i = 0; $i < $soNgoai; $i++)
      @php $n = $ngoaiCu[$i] ?? null; @endphp
      <tr class="dong-ngoai">
        <td>@if($n)<input type="hidden" name="ngoai[{{ $i }}][id]" value="{{ $n->id }}">@endif
          <input name="ngoai[{{ $i }}][ten]" class="n-ten" maxlength="160" value="{{ old("ngoai.$i.ten", $n->ten_mau ?? '') }}" placeholder="Tên sản phẩm" style="min-width:210px"></td>
        <td><input name="ngoai[{{ $i }}][phan_loai]" maxlength="120" value="{{ old("ngoai.$i.phan_loai", $n->ten_bien_the ?? '') }}" placeholder="vd 4.5cm" style="min-width:110px"></td>
        <td><select name="ngoai[{{ $i }}][chat_lieu]" style="min-width:80px"><option value="">—</option>@foreach(['PETG', 'PLA'] as $c)<option value="{{ $c }}" @selected(old("ngoai.$i.chat_lieu", $n->chat_lieu ?? '') === $c)>{{ $c }}</option>@endforeach</select></td>
        <td><input name="ngoai[{{ $i }}][mau_sac]" maxlength="60" value="{{ old("ngoai.$i.mau_sac", $n->mau_sac ?? '') }}" placeholder="—" style="min-width:90px"></td>
        <td><input name="ngoai[{{ $i }}][chu]" maxlength="300" value="{{ old("ngoai.$i.chu", $n->chu_ca_nhan ?? '') }}" placeholder="—" style="min-width:140px"></td>
        <td><input name="ngoai[{{ $i }}][so_luong]" class="n-sl" type="number" min="1" max="{{ \App\Services\PodSo::SL_TOI_DA }}" value="{{ old("ngoai.$i.so_luong", $n->so_luong ?? 1) }}" style="min-width:64px"></td>
        <td><input name="ngoai[{{ $i }}][gia]" class="n-gia" type="text" inputmode="numeric" data-tien autocomplete="off" value="{{ old("ngoai.$i.gia", $n ? intdiv((int) $n->thanh_tien, max(1, (int) $n->so_luong)) : '') }}" placeholder="vd 48.960" style="min-width:110px"></td>
        <td class="num n-tien muted">—</td>
      </tr>
      @endfor
    </table></div>
    <div class="pad acts"><button type="button" class="btn-sm" id="nThem">+ Thêm dòng mẫu ngoài</button></div>
  </div>

  <div class="card"><div class="pad acts"><b>Tổng mới: <span id="tTong">—</span></b><span class="muted" id="tChenh"></span></div></div>
  <div class="acts"><button class="btn">Lưu sửa đơn</button><a class="btn-sm" href="{{ route('admin.pod.don.show', $don) }}">Huỷ, về trang đơn</a></div>
</form>
<script>
/* Tạm tính tổng mới: dòng giữ phân loại dùng giá chốt lúc đặt, dòng đổi/thêm dùng giá hiện hành, mẫu ngoài = giá nhập × SL (máy chủ tính lại khi lưu). */
(function () {
  var BT = @json((object) $bt), f = document.getElementById('fSua');
  if (!f) return;
  var tien = function (n) { return (Number(n) || 0).toLocaleString('vi-VN') + 'đ'; };
  var so = function (v) { return parseInt(String(v || '').replace(/\D/g, ''), 10); };
  function dien(sel, ds, cu, trong) {
    sel.innerHTML = '';
    if (!ds.length) {
      if (cu) { sel.add(new Option(cu, cu)); sel.disabled = false; sel.value = cu; return; }
      sel.add(new Option(trong, '')); sel.disabled = true; return;
    }
    sel.disabled = false;
    if (cu && ds.indexOf(cu) < 0) sel.add(new Option(cu + ' (đang dùng)', cu));
    ds.forEach(function (v) { sel.add(new Option(v, v)); });
    if (cu) sel.value = cu;
  }
  function tinh() {
    var tong = 0;
    f.querySelectorAll('.dong-tao').forEach(function (r) {
      var v = r.querySelector('.d-bt').value, b = BT[v], o = r.querySelector('.d-tien'), giu = r.dataset.btGoc && r.dataset.btGoc === v;
      if (!v || (!b && !giu)) { o.textContent = '—'; return; }
      var sl = Math.max(1, parseInt(r.querySelector('.d-sl').value, 10) || 1), coChu = !!r.querySelector('.d-chu').value.trim();
      var gia = giu ? +r.dataset.giaGoc : b.gia, phi = giu && +r.dataset.phiGoc ? +r.dataset.phiGoc : (b ? b.phi : 0);
      var t = gia * sl + (coChu ? phi : 0);
      o.textContent = tien(t) + (giu ? '' : ' (giá mới)'); tong += t;
    });
    f.querySelectorAll('.dong-ngoai').forEach(function (r) {
      var o = r.querySelector('.n-tien'), gia = so(r.querySelector('.n-gia').value);
      if (!r.querySelector('.n-ten').value.trim()) { o.textContent = '—'; return; }
      if (isNaN(gia)) { o.textContent = 'Nhập giá'; return; }
      var t = gia * Math.max(1, parseInt(r.querySelector('.n-sl').value, 10) || 1);
      o.textContent = tien(t); tong += t;
    });
    var cu = +f.dataset.tongCu, chenh = tong - cu;
    document.getElementById('tTong').textContent = tien(tong);
    document.getElementById('tChenh').textContent = 'cũ ' + tien(cu) + (chenh === 0 ? ' · không đổi tiền.' : ' · ' + (chenh > 0 ? 'tăng ' + tien(chenh) : 'giảm ' + tien(-chenh))
      + (f.dataset.daTru === '1' ? (chenh > 0 ? ': trừ thêm ví seller' + (f.dataset.traSau !== '1' && +f.dataset.soDu < chenh ? ' — VÍ KHÔNG ĐỦ, sẽ không lưu được' : '') : ': hoàn vào ví seller') : ': đơn chưa trừ ví') + '.');
  }
  function doi(r, giuCu) {
    var b = BT[r.querySelector('.d-bt').value], m = r.querySelector('.d-mau'), fo = r.querySelector('.d-font'), c = r.querySelector('.d-chu');
    dien(m, b ? b.mau : [], giuCu ? m.dataset.old : '', b ? 'Không chọn màu' : '—');
    dien(fo, b ? b.font : [], giuCu ? fo.dataset.old : '', b ? 'Mặc định' : '—');
    c.placeholder = b ? b.goi_y : '—';
  }
  f.querySelectorAll('.dong-tao').forEach(function (r) {
    doi(r, true);
    r.querySelector('.d-bt').addEventListener('change', function () { doi(r, false); tinh(); });
  });
  f.addEventListener('input', function (e) { if (e.target.closest('.dong-tao, .dong-ngoai')) tinh(); });
  document.getElementById('nThem').addEventListener('click', function () {
    var ds = f.querySelectorAll('.dong-ngoai'), cu = ds[ds.length - 1], moi = cu.cloneNode(true), n = ds.length;
    var an = moi.querySelector('input[type=hidden]');
    if (an) an.remove();
    moi.querySelectorAll('[name]').forEach(function (x) {
      x.name = x.name.replace(/^ngoai\[\d+\]/, 'ngoai[' + n + ']');
      x.value = x.classList.contains('n-sl') ? '1' : '';
    });
    moi.querySelector('.n-tien').textContent = '—';
    cu.parentNode.appendChild(moi);
    moi.querySelector('.n-ten').focus();
  });
  tinh();
})();
</script>
@include('admin.pod._cuoi')
