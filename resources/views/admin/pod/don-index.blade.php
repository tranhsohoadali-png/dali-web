@include('admin.pod._dau', ['tieuDe' => $seller ? 'Đơn của ' . $seller->ten : 'Đơn POD'])
@php
  $tabs = ['can_lam' => 'Cần làm (' . (($dem['cho_in'] ?? 0) + ($dem['dang_in'] ?? 0)) . ')'];
  foreach (\App\Models\PodDon::TRANG_THAI as $k => $ten) $tabs[$k] = $ten . ' (' . ($dem[$k] ?? 0) . ')';
  $tabs['tat_ca'] = 'Tất cả (' . $dem->sum() . ')';
  $giu = array_filter(['seller' => $seller?->id, 'thang' => $thang, 'q' => $tim]);   // giữ bộ lọc khi đổi tab
  $tien = fn ($x) => number_format($x, 0, ',', '.') . 'đ';
@endphp
<div class="card"><div class="pad">
  <form method="GET" action="{{ route('admin.pod.don.index') }}" class="acts" style="margin-bottom:10px">
    <input type="hidden" name="tt" value="{{ $tt }}">
    <select name="seller" onchange="this.form.submit()" style="min-width:220px;border:1.5px solid var(--bd);border-radius:9px;padding:7px 10px;font-size:13px;background:var(--gll)">
      <option value="">Mọi seller</option>
      @foreach($sellers as $x)<option value="{{ $x->id }}" @selected($seller && $seller->id === $x->id)>{{ $x->ten }} ({{ $x->ma }})</option>@endforeach
    </select>
    <select name="thang" onchange="this.form.submit()" style="border:1.5px solid var(--bd);border-radius:9px;padding:7px 10px;font-size:13px;background:var(--gll)">
      <option value="">Mọi tháng</option>
      @foreach($cacThang as $t)<option value="{{ $t }}" @selected($thang === $t)>Tháng {{ substr($t, 5, 2) }}/{{ substr($t, 0, 4) }}</option>@endforeach
    </select>
    <input name="q" value="{{ $tim }}" maxlength="60" placeholder="Quét tem / tìm mã đơn, mã sàn, tên mẫu, chữ khắc" @if($tim === '') autofocus @endif style="min-width:240px;border:1.5px solid var(--bd);border-radius:9px;padding:7px 10px;font-size:13px;background:var(--gll)">
    <button class="btn-sm">Lọc</button>
    @if($giu)<a class="btn-sm" href="{{ route('admin.pod.don.index') }}">Bỏ lọc</a>@endif
    <a class="btn" href="{{ route('admin.pod.don.tao', $seller ? ['seller' => $seller->id] : []) }}" style="margin-left:auto">+ Tạo đơn hộ{{ $seller ? ' ' . $seller->ten : ' seller' }}</a>
  </form>
  <div class="acts">
    @foreach($tabs as $k => $ten)<a class="btn-sm {{ $tt === $k ? 'btn-warn' : '' }}" href="{{ route('admin.pod.don.index', ['tt' => $k] + $giu) }}">{{ $ten }}</a>@endforeach
    <a class="btn" href="{{ route('admin.pod.don.sanpham', $seller ? ['seller' => $seller->id] : []) }}" style="margin-left:auto">Sản phẩm chờ in{{ $seller ? ' · ' . $seller->ten : '' }}</a>
  </div>
</div></div>

@if($seller && $tong)
<div class="card">
  <div class="card-h"><div class="card-t">Lịch sử đơn · {{ $seller->ten }} ({{ $seller->ma }}){{ $thang ? ' · tháng ' . substr($thang, 5, 2) . '/' . substr($thang, 0, 4) : '' }}</div>
    <div class="card-hint">Không tính đơn đã huỷ.@if($tong['dau']) Đơn đầu {{ \Illuminate\Support\Carbon::parse($tong['dau'])->format('d/m/Y') }}, gần nhất {{ \Illuminate\Support\Carbon::parse($tong['cuoi'])->format('d/m/Y') }}.@endif
      <a href="{{ route('admin.pod.seller.vi', $seller) }}" style="color:var(--gd)">Sổ ví</a></div></div>
  <div class="pad grid" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr))">
    <div><div class="muted">Số đơn</div><b style="font-size:20px">{{ $tong['don'] }}</b><div class="muted">đã giao {{ $tong['da_giao'] }}</div></div>
    <div><div class="muted">Số chiếc</div><b style="font-size:20px">{{ number_format($tong['chiec'], 0, ',', '.') }}</b></div>
    <div><div class="muted">Tổng tiền đơn</div><b style="font-size:20px">{{ $tien($tong['tien']) }}</b></div>
    <div><div class="muted">Ví hiện tại</div><b style="font-size:20px;{{ $tong['so_du'] < 0 ? 'color:#B91C1C' : '' }}">{{ $tien($tong['so_du']) }}</b>
      <div class="muted">{{ $tong['so_du'] < 0 ? 'đang nợ' : '' }}{{ $seller->traSau() ? ($tong['so_du'] < 0 ? ' · ' : '') . 'trả sau' : '' }}</div></div>
  </div>
  <div class="pad" style="padding-top:0">
    @if($tong['mau']->isNotEmpty())
    <table class="pl-bang"><tr><th>Hàng cần giao ({{ $tong['can_giao'] }} đơn)</th><th class="num">Đơn</th><th class="num">Chiếc</th><th class="num">Tiền</th></tr>
      @foreach($tong['mau'] as $r)<tr><td>{{ $r->ten_mau }}</td><td class="num">{{ $r->so_don }}</td><td class="num">{{ number_format($r->sl, 0, ',', '.') }}</td><td class="num">{{ $tien($r->tien) }}</td></tr>@endforeach
      <tr><td><b>Tổng cần giao</b></td><td class="num"><b>{{ $tong['can_giao'] }}</b></td><td class="num"><b>{{ number_format($tong['mau']->sum('sl'), 0, ',', '.') }}</b></td><td class="num"><b>{{ $tien($tong['mau']->sum('tien')) }}</b></td></tr>
    </table>
    <div class="muted" style="margin-top:6px">Chỉ đơn Chờ in + Đang in; đơn đã giao, đã huỷ không tính.@if($tong['cho_nap']) {{ $tong['cho_nap'] }} đơn chờ nạp tiền chưa tính.@endif
      <a href="{{ route('admin.pod.don.sanpham', ['seller' => $seller->id]) }}" style="color:var(--gd);font-weight:700">Xem theo phân loại</a></div>
    @else
    <div class="muted"><b>Không còn hàng cần giao</b> — mọi đơn đã giao{{ $tong['cho_nap'] ? ' (còn ' . $tong['cho_nap'] . ' đơn chờ nạp tiền)' : '' }}.</div>
    @endif
  </div>
</div>
@endif

<div class="card">
  @if($tt === 'can_lam')<div class="card-h"><div class="card-hint">Hàng đợi in: đơn đã trừ ví, cũ nhất trước. Đơn Chờ nạp tiền chưa in (seller chưa đủ tiền).</div></div>@endif
  @if($items->isEmpty())
    <div class="empty">Không có đơn nào{{ $giu ? ' khớp bộ lọc' : '' }}.</div>
  @else
  @php $conLam = fn ($d) => in_array($d->trang_thai, ['cho_nap', 'cho_in', 'dang_in'], true); $coChon = $items->contains($conLam); @endphp
  <form method="POST" action="{{ route('admin.pod.don.hangloat') }}" id="fHL">
  @csrf
  @if($coChon)
  <div class="pad acts" style="border-bottom:1px solid var(--gl);position:sticky;top:0;background:#fff;z-index:2">
    <label style="display:flex;gap:6px;align-items:center;font-size:13px;font-weight:700"><input type="checkbox" id="hlTat" style="width:auto"> Chọn tất cả trang này</label>
    <span class="muted" id="hlDem">Chưa chọn đơn nào</span>
    <select name="hanh_dong" id="hlViec" style="border:1.5px solid var(--bd);border-radius:9px;padding:7px 10px;font-size:13px;background:var(--gll)">
      <option value="">— Đổi trạng thái —</option>
      <option value="dang_in">Bắt đầu in (Chờ in → Đang in)</option>
      <option value="da_giao">Đã giao (Chờ in / Đang in → Đã giao)</option>
      <option value="huy">Huỷ đơn (hoàn tiền nếu đã trừ)</option>
    </select>
    <input name="ma_van_don" id="hlVd" maxlength="60" placeholder="Mã vận đơn chung (không bắt buộc)" style="display:none;border:1.5px solid var(--bd);border-radius:9px;padding:7px 10px;font-size:13px;background:var(--gll)">
    <label id="hlChac" style="display:none;gap:6px;align-items:center;font-size:12px;color:#B91C1C"><input type="checkbox" name="chac" value="1" style="width:auto"> Chắc chắn huỷ các đơn đã chọn</label>
    <button class="btn-sm" id="hlNut" disabled>Áp dụng</button>
    <button type="button" class="btn-sm" id="hlTem" disabled data-url="{{ route('admin.pod.don.tem') }}" style="margin-left:auto">In tem</button>
  </div>
  @endif
  <div class="pl-cuon"><table>
    <tr>@if($coChon)<th style="width:28px"></th>@endif<th>Đơn</th>@if(!$seller)<th>Seller</th>@endif<th>Nội dung</th><th>Giao tới</th><th class="num">Tiền</th><th>Trạng thái</th><th></th></tr>
    @foreach($items as $d)
    <tr>
      @if($coChon)<td>@if($conLam($d))<input type="checkbox" name="ids[]" value="{{ $d->id }}" class="hl-o" style="width:auto">@endif</td>@endif
      <td><b>{{ $d->ma }}</b><div class="muted">{{ optional($d->created_at)->format('d/m/Y H:i') }}@if($d->ma_don_san) · {{ $d->ma_don_san }}@endif</div>@if($d->xuong_tao)<span class="badge b-chung" style="margin-top:4px">Xưởng tạo hộ</span>@endif</td>
      @if(!$seller)<td><a href="{{ route('admin.pod.don.index', ['seller' => $d->seller_id]) }}" style="color:var(--gd);font-weight:700">{{ optional($d->seller)->ten }}</a><div class="muted">{{ optional($d->seller)->ma }}</div></td>@endif
      <td>
        @foreach($d->dong as $x)
          <div>@if($x->mau_ngoai)<span class="badge b-cho_nap">Mẫu ngoài</span> @endif{{ $x->ten_mau }} · {{ $x->ten_bien_the }}@if($x->chat_lieu) · <b>{{ $x->chat_lieu }}</b>@endif @if($x->mau_sac) · {{ $x->mau_sac }}@endif × <b>{{ $x->so_luong }}</b>@if($x->chu_ca_nhan) <span class="muted">"{{ $x->chu_ca_nhan }}"@if($x->font) · {{ $x->font }}@endif</span>@endif</div>
        @endforeach
      </td>
      <td class="muted">{{ $d->noi_giao['ten'] ?? '—' }}@if($d->ma_van_don)<div>VĐ {{ $d->ma_van_don }}</div>@endif</td>
      <td class="num">{{ number_format($d->tong_tien, 0, ',', '.') }}đ</td>
      <td><span class="badge b-{{ $d->trang_thai }}">{{ $d->tenTrangThai() }}</span>@if($d->giao_luc)<div class="muted">{{ $d->giao_luc->format('d/m') }}</div>@endif @if(!$d->noi_giao && !in_array($d->trang_thai, ['da_giao', 'da_huy'], true))<div style="margin-top:4px"><span class="badge b-cho_nap">Chưa có địa chỉ</span></div>@endif</td>
      <td><a class="btn-sm" href="{{ route('admin.pod.don.show', $d) }}">Xem</a></td>
    </tr>
    @endforeach
  </table></div>
  </form>
  @if($items->hasPages())<div class="pad">{{ $items->links('pagination::simple-default') }}</div>@endif
  @endif
</div>
<script>
/* Đổi trạng thái hàng loạt: đếm đơn đã chọn, hiện ô mã vận đơn (Đã giao) / ô chắc chắn (Huỷ), chỉ bật nút khi đủ điều kiện. */
(function () {
  var f = document.getElementById('fHL'), tat = document.getElementById('hlTat');
  if (!f || !tat) return;
  var viec = document.getElementById('hlViec'), nut = document.getElementById('hlNut'), dem = document.getElementById('hlDem');
  var vd = document.getElementById('hlVd'), chac = document.getElementById('hlChac');
  var o = function () { return f.querySelectorAll('input.hl-o'); };
  function cap() {
    var n = Array.prototype.filter.call(o(), function (x) { return x.checked; }).length;
    dem.textContent = n ? 'Đã chọn ' + n + ' đơn' : 'Chưa chọn đơn nào';
    vd.style.display = viec.value === 'da_giao' ? '' : 'none';
    chac.style.display = viec.value === 'huy' ? 'flex' : 'none';
    nut.disabled = !n || !viec.value || (viec.value === 'huy' && !chac.querySelector('input').checked);
    nut.textContent = n && viec.value ? 'Áp dụng cho ' + n + ' đơn' : 'Áp dụng';
    tat.checked = n > 0 && n === o().length;
    tem.disabled = !n;
    tem.textContent = n ? 'In tem ' + n + ' đơn' : 'In tem';
  }
  var tem = document.getElementById('hlTem');
  tem.addEventListener('click', function () {
    var q = Array.prototype.filter.call(o(), function (x) { return x.checked; }).map(function (x) { return 'ids[]=' + encodeURIComponent(x.value); });
    if (q.length) window.open(tem.dataset.url + '?' + q.join('&'), '_blank');
  });
  tat.addEventListener('change', function () { o().forEach(function (x) { x.checked = tat.checked; }); cap(); });
  f.addEventListener('change', cap);
  cap();
})();
</script>
@include('admin.pod._cuoi')
