@include('admin.pod._dau', ['tieuDe' => 'Sản phẩm chờ in' . ($seller ? ' · ' . $seller->ten : '')])
@php
  $giu = array_filter(['seller' => $seller?->id]);
  $tabs = ['chua_xong' => 'Chưa xong (' . (($dem['cho_in'] ?? 0) + ($dem['dang_in'] ?? 0)) . ' đơn)', 'cho_in' => 'Chờ in (' . ($dem['cho_in'] ?? 0) . ')', 'dang_in' => 'Đang in (' . ($dem['dang_in'] ?? 0) . ')'];
@endphp
<style>
.sp-bang{table-layout:fixed;width:100%;min-width:760px}
.sp-bang .btn-sm{white-space:nowrap}
.sp-sl{font-size:20px;font-weight:900;color:var(--gd);text-align:center;white-space:nowrap}
.sp-don{display:inline-flex;gap:4px;align-items:baseline;border:1px solid var(--bd);border-radius:8px;padding:2px 7px;margin:2px 4px 2px 0;font-size:12px;background:#fff;white-space:nowrap}
.sp-don a{color:var(--gd);font-weight:800;text-decoration:none}
.sp-don .chu{color:#B45309;font-weight:700;white-space:normal}
@media print{
  .sidebar,aside,.topbar,.podnav,.khong-in,form,.btn,.btn-sm{display:none!important}
  .card{break-inside:avoid;box-shadow:none;border:1px solid #999}
  body,.cnt{background:#fff!important}
}
</style>
<div class="card khong-in"><div class="pad acts">
  <form method="GET" action="{{ route('admin.pod.don.sanpham') }}" class="acts">
    <input type="hidden" name="tt" value="{{ $tt }}">
    <select name="seller" onchange="this.form.submit()" style="min-width:220px;border:1.5px solid var(--bd);border-radius:9px;padding:7px 10px;font-size:13px;background:var(--gll)">
      <option value="">Mọi seller</option>
      @foreach($sellers as $x)<option value="{{ $x->id }}" @selected($seller && $seller->id === $x->id)>{{ $x->ten }} ({{ $x->ma }})</option>@endforeach
    </select>
  </form>
  @foreach($tabs as $k => $ten)<a class="btn-sm {{ $tt === $k ? 'btn-warn' : '' }}" href="{{ route('admin.pod.don.sanpham', ['tt' => $k] + $giu) }}">{{ $ten }}</a>@endforeach
  <button type="button" class="btn-sm" onclick="window.print()" style="margin-left:auto">In danh sách</button>
  @php $moiDon = $nhom->flatten(2)->pluck('don_id')->unique()->values(); @endphp
  @if($moiDon->isNotEmpty())<a class="btn-sm" href="{{ route('admin.pod.don.tem', ['ids' => $moiDon->all()]) }}" target="_blank">In tem {{ $moiDon->count() }} đơn</a>@endif
  <a class="btn-sm" href="{{ route('admin.pod.don.index', $giu) }}">Về danh sách đơn</a>
</div></div>

<div class="card">
  <div class="card-h"><div class="card-t">{{ number_format($tong['chiec'], 0, ',', '.') }} chiếc cần in · {{ $tong['phan_loai'] }} phân loại · {{ $tong['don'] }} đơn{{ $seller ? ' · ' . $seller->ten : '' }}</div>
    <div class="card-hint">Gom các dòng của đơn {{ $tt === 'cho_in' ? 'Chờ in' : ($tt === 'dang_in' ? 'Đang in' : 'Chờ in + Đang in') }}; đơn đã giao, đã huỷ, chờ nạp tiền không tính. In {{ now()->format('d/m/Y H:i') }}.</div></div>
  @if($nhom->isEmpty())<div class="empty">Không còn sản phẩm nào chờ in.</div>@endif
</div>

@foreach($nhom as $mauId => $ds)
@php
  $m = $mau->get($mauId);
  $tatCa = $ds->flatten(1);
  $tep = $m ? $m->tepIn() : [];
@endphp
<div class="card">
  <div class="card-h"><div class="card-t">{{ $tatCa->first()->ten_mau }}@if($tatCa->first()->mau_ngoai) <span class="badge b-cho_nap">Mẫu ngoài POD</span>@endif</div>
    <div class="card-hint">{{ number_format($tatCa->sum('so_luong'), 0, ',', '.') }} chiếc · {{ $ds->count() }} phân loại · {{ $tatCa->pluck('don_id')->unique()->count() }} đơn</div></div>
  <div class="pl-cuon"><table class="sp-bang">
    <tr><th style="width:17%">Phân loại</th><th style="width:16%">Nhựa · màu</th><th style="width:64px;text-align:center">Chiếc</th><th>Đơn</th><th class="khong-in" style="width:15%">File in</th><th class="khong-in" style="width:158px"></th></tr>
    @foreach($ds as $g)
    @php
      $x0 = $g->first();
      $choIn = $g->filter(fn ($x) => $x->don && $x->don->trang_thai === 'cho_in')->pluck('don_id')->unique()->values();
      $tepNhom = $m ? $m->tepInCho($fileIn[$x0->bien_the_id] ?? null, $tep) : [];
    @endphp
    <tr>
      <td><b>{{ $x0->ten_bien_the }}</b></td>
      <td>{{ $x0->chat_lieu ?: '—' }}@if($x0->mau_sac) · <b>{{ $x0->mau_sac }}</b>@endif</td>
      <td class="sp-sl">{{ number_format($g->sum('so_luong'), 0, ',', '.') }}</td>
      <td>
        @foreach($g as $x)
          <span class="sp-don"><a href="{{ route('admin.pod.don.show', $x->don_id) }}">{{ $x->don->ma ?? '#' . $x->don_id }}</a> ×{{ $x->so_luong }}
            @if($x->chu_ca_nhan)<span class="chu">"{{ $x->chu_ca_nhan }}"@if($x->font) · {{ $x->font }}@endif</span>@endif
            @if(($x->don->trang_thai ?? '') === 'dang_in')<span class="badge b-dang_in">Đang in</span>@endif
            @if(!$seller && $x->don?->seller)<span class="muted">{{ $x->don->seller->ma }}</span>@endif
            @if($x->don?->ma_don_san)<span class="muted">{{ $x->don->ma_don_san }}</span>@endif
          </span>
        @endforeach
      </td>
      <td class="khong-in">
        @foreach($tepNhom as $t)<a class="btn-sm" href="{{ route('admin.pod.mau.filein', [$m, $t['ten']]) }}" download style="margin:2px 0">{{ $t['ten'] }}</a>@endforeach
        @if(!$tepNhom)<span class="muted">—</span>@endif
      </td>
      <td class="khong-in">
        <a class="btn-sm" href="{{ route('admin.pod.don.tem', ['ids' => $g->pluck('don_id')->unique()->values()->all()]) }}" target="_blank" style="margin-bottom:4px">In tem ({{ $g->pluck('don_id')->unique()->count() }})</a>
        @if($choIn->isNotEmpty())
        <form method="POST" action="{{ route('admin.pod.don.hangloat') }}">
          @csrf<input type="hidden" name="hanh_dong" value="dang_in">
          @foreach($choIn as $id)<input type="hidden" name="ids[]" value="{{ $id }}">@endforeach
          <button class="btn-sm" title="Chuyển các đơn Chờ in của phân loại này sang Đang in (đơn nhiều dòng chuyển cả đơn)">Bắt đầu in ({{ $choIn->count() }} đơn)</button>
        </form>
        @endif
      </td>
    </tr>
    @endforeach
  </table></div>
</div>
@endforeach
@include('admin.pod._cuoi')
