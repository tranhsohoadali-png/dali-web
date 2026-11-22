@php
  use App\Services\TemPod;
  /* Tem đơn POD khổ phần mềm IN TEM DALI: 35×22 mm, 2 tem/hàng (giấy 72 mm). In thẳng qua server của phần mềm (localhost:8080) hoặc hộp thoại. */
  $trang = TemPod::trang($don, !empty($anSeller));
  $W = TemPod::rongTrang();
  $H = TemPod::CAO;
@endphp
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex">
<title>In tem {{ $don->count() }} đơn POD</title>
<style>
@page{size:{{ $W }}mm {{ $H }}mm;margin:0}
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{font-family:Arial,Helvetica,sans-serif;color:#000;background:#fff;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.trang{width:{{ $W }}mm;height:{{ $H }}mm;overflow:hidden;break-after:page;page-break-after:always}
.trang:last-of-type{break-after:auto;page-break-after:auto}
.trang svg{display:block;width:{{ $W }}mm;height:{{ $H }}mm}
.thanh{display:none}
@media screen{
  body{background:#E5E7EB;padding:14px 16px 40px}
  .thanh{display:flex;flex-wrap:wrap;gap:10px;align-items:center;max-width:780px;margin:0 auto 16px;background:#fff;border-radius:12px;padding:12px 14px;font-size:13px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
  .thanh .dau{font-size:15px;font-weight:800}
  .thanh button,.thanh a{border:0;border-radius:9px;padding:9px 14px;font-size:14px;font-weight:800;cursor:pointer;text-decoration:none;font-family:inherit}
  .thanh .chinh{background:#3E7A0A;color:#fff}
  .thanh .chinh:disabled{opacity:.5;cursor:default}
  .thanh .phu{background:#F3F4F6;color:#111}
  .thanh select{border:1.5px solid #C8E89A;border-radius:9px;padding:8px 10px;font-size:13px;background:#F4FDE8;font-family:inherit}
  .thanh .hang{display:flex;flex-wrap:wrap;gap:8px;align-items:center;flex-basis:100%}
  .tt{flex-basis:100%;font-size:12px;color:#3E7A0A;font-weight:700}
  .tt.loi{color:#B45309}
  .goi-y{flex-basis:100%;color:#4B5563;font-size:12px;line-height:1.5}
  .trang{background:#fff;margin:0 auto 12px;box-shadow:0 0 0 1px #9CA3AF;zoom:2}
}
@media print{.thanh{display:none!important}}
</style>
</head>
<body>
<div class="thanh">
  <span class="dau">{{ $don->count() }} tem · {{ count($trang) }} hàng · tem {{ TemPod::RONG }}×{{ $H }} mm, {{ TemPod::MOI_HANG }} tem/hàng</span>
  <a class="phu" href="{{ $quayLai }}" style="margin-left:auto">Quay lại</a>
  <div class="hang" id="thang" style="display:none">
    <label>Máy in <select id="may"></select></label>
    <label>Xoay <select id="xoay"><option value="0">0°</option><option value="90">90°</option><option value="180">180°</option><option value="270">270°</option></select></label>
    <button type="button" class="chinh" id="nutThang" disabled>In thẳng ra máy ({{ $don->count() }} tem)</button>
  </div>
  <div class="hang">
    <button type="button" class="phu" id="nutLai">Kết nối lại IN TEM DALI</button>
    <button type="button" class="phu" onclick="window.print()">In qua hộp thoại</button>
  </div>
  <div class="tt" id="trangThai">Đang tìm phần mềm IN TEM DALI trên máy này…</div>
  <div class="goi-y"><b>In thẳng</b> (không hộp thoại) dùng phần mềm <b>IN TEM DALI</b> đang mở trên máy này — trình duyệt có thể hỏi quyền truy cập thiết bị mạng nội bộ, bấm <b>Cho phép</b>. In ra bị xoay thì đổi ô Xoay.
    <b>In qua hộp thoại</b>: khổ giấy {{ $W }} × {{ $H }} mm · Lề: Không · Tỉ lệ 100% · bỏ tích Đầu trang và chân trang.
    Mã vạch là <b>mã quét</b> của đơn — quét vào ô tìm ở trang Đơn POD là mở thẳng đơn.</div>
</div>
@foreach($trang as $svg)
<div class="trang">{!! $svg !!}</div>
@endforeach
<script>
/* In thẳng qua server của phần mềm IN TEM DALI (localhost:8080): GET /printers, POST /print {printer, wmm, hmm, copies, pages[base64 PNG]}. */
(function () {
  var MAY = 'http://localhost:8080', W = {{ $W }}, H = {{ $H }}, PX = 16, N = {{ $don->count() }};
  var $ = function (id) { return document.getElementById(id); };
  var luu = {};
  try { luu = JSON.parse(localStorage.getItem('podTemMay') || '{}') || {}; } catch (e) {}
  function ghi() { try { localStorage.setItem('podTemMay', JSON.stringify({ may: $('may').value, xoay: $('xoay').value })); } catch (e) {} }
  function bao(t, loi) { var b = $('trangThai'); b.textContent = t; b.className = loi ? 'tt loi' : 'tt'; }

  async function napMay() {
    bao('Đang tìm phần mềm IN TEM DALI trên máy này…');
    try {
      var r = await fetch(MAY + '/printers', { cache: 'no-store' });
      var j = await r.json(), ds = j.printers || [], sel = $('may');
      sel.innerHTML = '';
      ds.forEach(function (p) { var o = document.createElement('option'); o.value = p; o.textContent = p; sel.appendChild(o); });
      var chon = (luu.may && ds.indexOf(luu.may) >= 0) ? luu.may : (ds.find(function (p) { return /sp46/i.test(p); }) || j.default || '');
      if (chon) sel.value = chon;
      if (luu.xoay) $('xoay').value = luu.xoay;
      $('thang').style.display = '';
      $('nutThang').disabled = !sel.value;
      bao(ds.length ? 'Đã kết nối IN TEM DALI · máy in: ' + sel.value : 'IN TEM DALI không thấy máy in nào.', !ds.length);
    } catch (e) {
      $('thang').style.display = 'none';
      bao('Chưa kết nối được IN TEM DALI (cổng 8080). Mở phần mềm IN TEM DALI trên máy này rồi bấm Kết nối lại — hoặc In qua hộp thoại.', true);
    }
  }

  function anh(svg, xoay) {
    return new Promise(function (ok, hong) {
      var url = URL.createObjectURL(new Blob([svg], { type: 'image/svg+xml;charset=utf-8' })), img = new Image();
      img.onload = function () {
        var pw = Math.round(W * PX), ph = Math.round(H * PX), cw = pw, ch = ph, ow = W, oh = H;
        if (xoay === 90 || xoay === 270) { cw = ph; ch = pw; ow = H; oh = W; }
        var cv = document.createElement('canvas'); cv.width = cw; cv.height = ch;
        var c = cv.getContext('2d'); c.fillStyle = '#fff'; c.fillRect(0, 0, cw, ch);
        if (xoay === 90) { c.translate(cw, 0); c.rotate(Math.PI / 2); }
        else if (xoay === 180) { c.translate(cw, ch); c.rotate(Math.PI); }
        else if (xoay === 270) { c.translate(0, ch); c.rotate(-Math.PI / 2); }
        c.drawImage(img, 0, 0, pw, ph);
        URL.revokeObjectURL(url);
        ok({ b64: cv.toDataURL('image/png').split(',')[1], w: ow, h: oh });
      };
      img.onerror = function () { URL.revokeObjectURL(url); hong(new Error('Không tạo được ảnh tem.')); };
      img.src = url;
    });
  }

  async function inThang() {
    var may = $('may').value, xoay = +$('xoay').value || 0, nut = $('nutThang');
    if (!may) return;
    ghi();
    nut.disabled = true;
    var svgs = Array.prototype.map.call(document.querySelectorAll('.trang svg'), function (s) { return s.outerHTML; });
    try {
      var trang = [], w = W, h = H;
      bao('Đang tạo ảnh ' + svgs.length + ' hàng tem…');
      for (var i = 0; i < svgs.length; i++) { var a = await anh(svgs[i], xoay); trang.push(a.b64); w = a.w; h = a.h; }
      for (var k = 0; k < trang.length; k += 10) {
        bao('Đang gửi in hàng ' + (k + 1) + '–' + Math.min(k + 10, trang.length) + ' / ' + trang.length + ' tới ' + may + '…');
        var r = await fetch(MAY + '/print', { method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ printer: may, wmm: w, hmm: h, copies: 1, pages: trang.slice(k, k + 10) }) });
        var j = null;
        try { j = await r.json(); } catch (e) {}
        if (!r.ok || !j || !j.ok) throw new Error((j && j.error) || ('máy chủ in trả lỗi HTTP ' + r.status));
      }
      bao('✓ Đã gửi in ' + N + ' tem (' + trang.length + ' hàng) tới ' + may + '.');
    } catch (e) {
      bao('✗ In thẳng lỗi: ' + (e.message || e) + ' — bấm Kết nối lại hoặc In qua hộp thoại.', true);
    } finally {
      nut.disabled = false;
    }
  }

  $('nutThang').addEventListener('click', inThang);
  $('nutLai').addEventListener('click', napMay);
  $('may').addEventListener('change', ghi);
  $('xoay').addEventListener('change', ghi);
  napMay();
})();
</script>
</body>
</html>
