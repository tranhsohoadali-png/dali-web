<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Cổng seller | DALI POD</title>
<link rel="icon" href="/favicon.ico">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Pacifico&family=Lobster&family=Dancing+Script:wght@700&family=Baloo+2:wght@800&display=swap" rel="stylesheet">
<style>
:root{--g:#6BBF1F;--gd:#2F6B05;--gdd:#14320A;--ink:#16300A;--mu:#5B6B52;--bg:#F7FBF2;--gl:#EEF8E2;--gll:#F6FCEE;--bd:#DCEFC6;--pk:#B4235A;--pkl:#FDE6EE;--r:14px}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Be Vietnam Pro',system-ui,sans-serif;background:var(--bg);color:var(--ink);font-size:15px;line-height:1.5}
button,input,select,textarea{font:inherit;color:inherit}
a{color:var(--gd)}
.hide{display:none!important}
svg.ic{width:18px;height:18px;flex:none;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
/* đầu trang */
.dau{position:sticky;top:0;z-index:20;background:#fff;border-bottom:1px solid var(--bd);height:60px;display:flex;align-items:center;justify-content:space-between;padding:0 18px;gap:12px}
.logo{display:flex;align-items:center;gap:8px;text-decoration:none}
.logo img{height:28px;width:auto}
.logo span{font-size:11px;font-weight:800;letter-spacing:1.4px;color:#fff;background:var(--gd);border-radius:6px;padding:2px 6px}
.logo b{color:var(--mu);font-weight:600;font-size:14px;margin-left:4px}
.ai{display:flex;align-items:center;gap:10px;font-size:14px}
.vi{display:flex;align-items:center;gap:6px;background:var(--gl);color:var(--gd);border:none;border-radius:20px;padding:6px 12px;font-weight:700;cursor:pointer;white-space:nowrap}
.ten{color:var(--mu)}
@media(max-width:640px){.ten,.logo b{display:none}}
/* bố cục */
.khung{display:flex;min-height:calc(100vh - 60px)}
.ben{width:236px;flex:none;background:#fff;border-right:1px solid var(--bd);padding:16px 12px;display:flex;flex-direction:column;gap:4px;position:sticky;top:60px;height:calc(100vh - 60px)}
.ben a{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:11px;text-decoration:none;color:var(--ink);font-weight:600;font-size:14.5px}
.ben a:hover{background:var(--gll)}
.ben a.on{background:var(--gl);color:var(--gd)}
.ben a.rieng.on{background:var(--pkl);color:var(--pk)}
.ben .dem{margin-left:auto;background:var(--g);color:#fff;border-radius:20px;font-size:11px;font-weight:800;padding:1px 8px}
.ben .nhom{font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:#9AAE8C;padding:14px 12px 4px}
.ben .duoi{margin-top:auto;font-size:13px;color:var(--mu);padding:12px;border-top:1px solid var(--gl)}
main{flex:1;min-width:0;padding:26px 28px 70px;max-width:1100px}
.tabs{display:none}
@media(max-width:900px){
  .ben{display:none}
  .tabs{display:flex;gap:4px;overflow-x:auto;background:#fff;border-bottom:1px solid var(--bd);padding:0 10px;position:sticky;top:60px;z-index:15}
  .tabs a{padding:11px 12px;text-decoration:none;color:var(--mu);font-weight:600;font-size:14px;border-bottom:2px solid transparent;white-space:nowrap}
  .tabs a.on{color:var(--gd);border-bottom-color:var(--g)}
  main{padding:18px 16px 60px}
}
/* thành phần */
h2{font-size:22px;letter-spacing:-.2px;margin-bottom:4px}
.sub{color:var(--mu);font-size:14px;margin-bottom:18px}
.box{background:#fff;border:1px solid var(--bd);border-radius:var(--r);padding:18px;margin-bottom:14px}
.btn{background:var(--g);color:#fff;border:none;border-radius:11px;padding:11px 20px;font-weight:700;cursor:pointer}
.btn:hover{background:var(--gd)}
.btn:disabled{opacity:.5;cursor:default}
.btn2{background:#fff;color:var(--gd);border:1px solid var(--bd);border-radius:11px;padding:8px 14px;font-weight:600;cursor:pointer}
.btn-del{color:#B91C1C;border-color:#FECACA}
label.f{display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:var(--mu)}
label.f input,label.f select,label.f textarea{border:1.5px solid var(--bd);border-radius:11px;padding:10px 12px;font-size:15px;background:var(--gll);font-weight:400;color:var(--ink);outline:none}
label.f input:focus,label.f select:focus,label.f textarea:focus{border-color:var(--g);background:#fff}
.row{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(220px,1fr))}
.msg{border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:14px}
.msg.ok{background:var(--gll);color:var(--gd);border:1px solid var(--bd)}
.msg.err{background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA}
.timbox{position:relative;margin-bottom:16px}
.timbox input{width:100%;border:1.5px solid var(--bd);border-radius:12px;padding:11px 14px 11px 40px;background:#fff;font-size:15px;outline:none}
.timbox input:focus{border-color:var(--g)}
.timbox svg{position:absolute;left:13px;top:13px;color:var(--mu)}
.grid{display:grid;gap:16px;grid-template-columns:repeat(auto-fill,minmax(200px,1fr))}
.card{background:#fff;border:1px solid var(--bd);border-radius:var(--r);overflow:hidden;cursor:pointer;display:flex;flex-direction:column;transition:transform .12s,box-shadow .12s}
.card:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(20,50,10,.09)}
.card .img{aspect-ratio:1;background:var(--gll);display:flex;align-items:center;justify-content:center;color:var(--mu);font-size:12px;position:relative}
.card .img img{width:100%;height:100%;object-fit:cover}
.card .bd{padding:11px 13px}
.card b{display:block;font-size:14.5px;line-height:1.35}
.tag{display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:700;border-radius:20px;padding:2px 9px}
.t-rieng{background:var(--pkl);color:var(--pk)}.t-chung{background:#E0F2FE;color:#0369A1}
.card .img .tag{position:absolute;top:10px;left:10px}
.st{font-size:12px;font-weight:700;border-radius:20px;padding:3px 10px;white-space:nowrap}
.st-cho_nap{background:#FEF3C7;color:#B45309}.st-cho_in{background:#E0F2FE;color:#0369A1}.st-dang_in{background:#EDE9FE;color:#6D28D9}.st-da_giao{background:var(--gl);color:var(--gd)}.st-da_huy{background:#F3F4F6;color:var(--mu)}
.mu{color:var(--mu);font-size:13px}
.gia{font-weight:800;color:var(--gd)}
table{width:100%;border-collapse:collapse}
td,th{padding:9px 6px;border-bottom:1px solid var(--gll);text-align:left;font-size:14px;vertical-align:top}
th{font-size:11px;color:var(--mu);text-transform:uppercase;letter-spacing:.6px}
.num{text-align:right;white-space:nowrap}
.trong{text-align:center;padding:36px 20px;color:var(--mu)}
.trong b{display:block;color:var(--ink);font-size:16px;margin-bottom:6px}
.bang-rieng{background:linear-gradient(160deg,#FFF5F8,#fff 60%);border:1px solid #F7D3DF;border-radius:var(--r);padding:16px 18px;margin-bottom:18px;display:flex;gap:12px;align-items:flex-start}
.bang-rieng svg{color:var(--pk);margin-top:2px}
/* hộp chi tiết mẫu */
.modal{position:fixed;inset:0;background:rgba(20,40,10,.5);z-index:50;display:flex;align-items:flex-start;justify-content:center;overflow-y:auto;padding:24px 12px}
.mbox{background:#fff;border-radius:20px;max-width:820px;width:100%;padding:22px;position:relative}
.mx{position:absolute;top:10px;right:14px;border:none;background:none;font-size:26px;cursor:pointer;color:var(--mu);line-height:1}
.gal .main{width:100%;aspect-ratio:1;object-fit:contain;background:var(--gll);border-radius:14px}
.thumbs{display:flex;gap:6px;flex-wrap:wrap;margin-top:8px}.thumbs img{width:58px;height:58px;object-fit:cover;border-radius:9px;border:2px solid transparent;cursor:pointer}.thumbs img.on{border-color:var(--g)}
.two{display:grid;gap:22px;grid-template-columns:1fr}
@media(min-width:720px){.two{grid-template-columns:320px 1fr}}
.opt{display:flex;justify-content:space-between;gap:10px;border:1.5px solid var(--bd);border-radius:11px;padding:10px 13px;margin-bottom:7px;cursor:pointer}
.nhom-chon{margin-top:12px}.nhom-chon .tieu{font-weight:700;font-size:13px;margin-bottom:6px}
.chips{display:flex;flex-wrap:wrap;gap:7px}
.chon{display:inline-flex;align-items:center;gap:6px;border:1.5px solid var(--bd);background:#fff;border-radius:10px;padding:7px 12px;font-size:14px;font-weight:600;cursor:pointer}
.chon.on{border-color:var(--g);background:var(--gll);box-shadow:0 0 0 2px var(--gl)}
.chon .cham{width:16px;height:16px;border-radius:50%;border:1px solid rgba(0,0,0,.15);display:inline-block}
.gia-chon{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin-top:14px;padding:12px 14px;background:var(--gll);border-radius:12px}
.gia-chon b{font-size:24px;color:var(--gd)}
.opt.on{border-color:var(--g);background:var(--gll)}
/* ví */
.du{background:linear-gradient(130deg,var(--gd),var(--g));color:#fff;border-radius:18px;padding:22px 24px;margin-bottom:14px}
.du .so{font-size:34px;font-weight:800;line-height:1.1;margin-top:4px}
.qr{width:210px;max-width:100%;border:1px solid var(--bd);border-radius:14px;background:#fff}
.copy{display:flex;align-items:center;gap:8px;justify-content:space-between;border-bottom:1px solid var(--gll);padding:9px 0}
/* đăng nhập */
.vao{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px 16px;background:radial-gradient(900px 400px at 80% -10%,#E3F5CF,transparent 60%),var(--bg)}
.vao .box{width:100%;max-width:430px;padding:28px}
.vao .logo{margin-bottom:18px}
ol.cam{padding-left:20px;display:flex;flex-direction:column;gap:6px;font-size:14px}
/* tài khoản */
body.nv .chi-chu{display:none!important}
.t-md{background:var(--gl);color:var(--gd)}.t-nv{background:#EDE9FE;color:#6D28D9}.t-khoa{background:#F3F4F6;color:var(--mu)}
.hang{display:flex;justify-content:space-between;gap:12px;align-items:flex-start;flex-wrap:wrap}
.hang .nut{display:flex;gap:6px;flex-wrap:wrap}
.tk-so{display:grid;gap:10px;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));margin:12px 0 4px}
.tk-so div{background:var(--gll);border-radius:12px;padding:10px 12px}.tk-so b{display:block;font-size:17px}
dl.hs{display:grid;grid-template-columns:150px 1fr;gap:8px 14px;font-size:14px}dl.hs dt{color:var(--mu)}
@media(max-width:560px){dl.hs{grid-template-columns:1fr}dl.hs dt{margin-top:6px}}
</style>
</head>
<body>
<header class="dau hide" id="hdr">
  <a class="logo" href="/"><img src="/images/logo_dali.png" alt="DALI" width="62" height="28"><span>POD</span><b>Cổng seller</b></a>
  <div class="ai"><span class="ten" id="whoTen"></span><button class="vi" id="whoDu" onclick="go('vi')"></button><button class="btn2" onclick="dangXuat()">Đăng xuất</button></div>
</header>
<div class="khung hide" id="khung">
  <nav class="ben" id="ben" aria-label="Menu cổng seller">
    <div class="nhom">Kho mẫu</div>
    <a href="#chung" data-t="chung"><svg class="ic" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>Kho chung</a>
    <a href="#rieng" data-t="rieng" class="rieng"><svg class="ic" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>Mẫu độc quyền<span class="dem hide" id="riengN" style="background:var(--pk)"></span></a>
    <div class="nhom">Đơn hàng</div>
    <a href="#gio" data-t="gio"><svg class="ic" viewBox="0 0 24 24"><path d="M5 7h14l-1.5 9h-11z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>Đơn đang soạn<span class="dem hide" id="gioN"></span></a>
    <a href="#don" data-t="don"><svg class="ic" viewBox="0 0 24 24"><path d="M8 6h12M8 12h12M8 18h12"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/></svg>Đơn của tôi</a>
    <div class="nhom">Tài khoản</div>
    <a href="#vi" data-t="vi" class="chi-chu"><svg class="ic" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M16 12.5h2"/><path d="M3 10h18"/></svg>Ví</a>
    <a href="#noigiao" data-t="noigiao"><svg class="ic" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>Nơi giao</a>
    <a href="#hoso" data-t="hoso"><svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>Hồ sơ &amp; bảo mật</a>
    <a href="#nhanvien" data-t="nhanvien" class="chi-chu"><svg class="ic" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7"/><path d="M18 14.5a6.5 6.5 0 0 1 3.5 5.5"/></svg>Nhân viên</a>
    <div class="duoi">Cần hỗ trợ? Zalo <a href="https://zalo.me/0856911698" rel="nofollow">0856 911 698</a><br><a href="/" style="text-decoration:none">← Về trang DALI POD</a></div>
  </nav>
  <div style="flex:1;min-width:0">
    <nav class="tabs" id="tabs" aria-label="Menu cổng seller">
      <a href="#chung" data-t="chung">Kho chung</a><a href="#rieng" data-t="rieng">Mẫu độc quyền</a><a href="#gio" data-t="gio">Đơn đang soạn <span id="gioN2"></span></a><a href="#don" data-t="don">Đơn của tôi</a><a href="#vi" data-t="vi" class="chi-chu">Ví</a><a href="#noigiao" data-t="noigiao">Nơi giao</a><a href="#hoso" data-t="hoso">Hồ sơ</a><a href="#nhanvien" data-t="nhanvien" class="chi-chu">Nhân viên</a>
    </nav>
    <main id="main"></main>
  </div>
</div>
<div id="vao"></div>
<div class="modal hide" id="modal" onclick="if(event.target===this)dongModal()"><div class="mbox" id="mbox"></div></div>

@include('pod._ve_ten')
<script>
(function () {
  'use strict';
  var TOKEN_KEY = 'pod_token';
  var st = { me: null, mau: { chung: null, rieng: null }, mauLuc: {}, noiGiao: null, gio: [], tab: 'chung', msg: null, tim: '' };
  var IC_KHOA = '<svg class="ic" viewBox="0 0 24 24" style="width:12px;height:12px"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>';
  var IC_TIM = '<svg class="ic" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>';

  function lsGet(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function lsSet(k, v) { try { if (v === null) localStorage.removeItem(k); else localStorage.setItem(k, v); } catch (e) {} }
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function tien(n) { return (Number(n) || 0).toLocaleString('vi-VN') + 'đ'; }
  function giaNhua() { var g = (st.me && st.me.gia) || {}; return 'Giá in PETG ' + tien(g.PETG) + ', PLA ' + tien(g.PLA) + ' mỗi gram'; }
  function $(id) { return document.getElementById(id); }
  var main = $('main');

  async function api(path, opt) {
    opt = opt || {};
    var h = { 'Accept': 'application/json' };
    var tk = lsGet(TOKEN_KEY); if (tk) h['X-Pod-Token'] = tk;
    var body = opt.body;
    if (body && !(body instanceof FormData)) { h['Content-Type'] = 'application/json'; body = JSON.stringify(body); }
    var r = await fetch('/api/pod/' + path, { method: opt.method || (body ? 'POST' : 'GET'), headers: h, body: body });
    var j = {}; try { j = await r.json(); } catch (e) {}
    if (r.status === 401 && path !== 'dang-nhap') { lsSet(TOKEN_KEY, null); veDangNhap('Phiên đăng nhập đã hết, vui lòng đăng nhập lại.'); throw new Error('401'); }
    if (r.status === 403 && j.can_dong_y) { veDieuKhoan(); throw new Error('403'); }
    if (!r.ok) {
      var m = j.error || j.message || ('Lỗi ' + r.status);
      if (j.errors) { var k = Object.keys(j.errors)[0]; if (k) m = j.errors[k][0]; }
      var e = new Error(m); e.api = true; throw e;
    }
    return j;
  }
  function baoLoi(e) { if (e && e.api) { st.msg = { err: e.message }; ve(); } else if (e && e.message !== '401' && e.message !== '403') { st.msg = { err: 'Không kết nối được, thử lại.' }; ve(); } }

  /* ---------- Đơn đang soạn (giỏ, lưu trên máy) ---------- */
  function laNv() { return !!(st.me && st.me.vai_tro === 'nhan_vien'); }
  // giỏ lưu trên máy, tách theo NGƯỜI (chủ shop và từng nhân viên dùng chung máy không lẫn giỏ)
  function gioKey() { return 'pod_gio_' + (st.me ? st.me.ma + (st.me.nhan_vien ? '_nv' + st.me.nhan_vien.id : '') : ''); }
  function napGio() { try { st.gio = JSON.parse(lsGet(gioKey()) || '[]') || []; } catch (e) { st.gio = []; } }
  function luuGio() {
    lsSet(gioKey(), JSON.stringify(st.gio));
    var n = st.gio.length;
    $('gioN').textContent = n; $('gioN').classList.toggle('hide', !n);
    $('gioN2').textContent = n ? '(' + n + ')' : '';
  }
  function giaDong(d) { return d.gia * d.so_luong + (d.chu ? d.phi_ca_nhan : 0); }

  /* ---------- Đăng nhập + điều khoản ---------- */
  function anKhung() { $('hdr').classList.add('hide'); $('khung').classList.add('hide'); }
  var LOGO = '<a class="logo" href="/"><img src="/images/logo_dali.png" alt="DALI" width="62" height="28"><span>POD</span><b>Cổng seller</b></a>';
  function veDangNhap(loi) {
    anKhung();
    $('vao').innerHTML = '<div class="vao"><div class="box">' + LOGO + '<h2>Đăng nhập</h2><p class="sub">Dùng số điện thoại và mật khẩu của tài khoản seller.</p>' +
      (loi ? '<div class="msg err">' + esc(loi) + '</div>' : '') +
      '<form id="fDn"><label class="f">Số điện thoại<input name="sdt" required autocomplete="username" inputmode="tel"></label><br>' +
      '<label class="f">Mật khẩu<input name="matkhau" type="password" required autocomplete="current-password"></label><br>' +
      '<button class="btn" style="width:100%">Đăng nhập</button></form>' +
      '<p class="mu" style="margin-top:16px;text-align:center">Chưa có tài khoản? <a href="/dang-ky">Đăng ký seller</a></p>' +
      '<p class="mu" style="margin-top:6px;text-align:center"><a href="https://zalo.me/0856911698" target="_blank" rel="noopener nofollow">Quên mật khẩu? Nhắn xưởng qua Zalo 0856 911 698</a><br>Tài khoản nhân viên: nhờ chủ shop đặt lại mật khẩu trong mục Nhân viên.</p></div></div>';
    $('fDn').onsubmit = async function (ev) {
      ev.preventDefault();
      var fd = new FormData(ev.target);
      try {
        var j = await api('dang-nhap', { body: { sdt: fd.get('sdt'), matkhau: fd.get('matkhau') } });
        lsSet(TOKEN_KEY, j.token); khoiDong();
      } catch (e) { if (e.api) veDangNhap(e.message); }
    };
  }

  function veDieuKhoan() {
    anKhung();
    $('vao').innerHTML = '<div class="vao"><div class="box" style="max-width:640px">' + LOGO + '<h2>Điều khoản bảo mật thiết kế</h2><p class="sub">Đọc và đồng ý một lần trước khi dùng cổng.</p>' +
      '<b>Xưởng cam kết với seller</b><ol class="cam" style="margin:8px 0 14px">' +
      '<li>Không chia sẻ, bán lại hay đăng tải file thiết kế của seller (STL, 3MF, file gốc) cho bất kỳ bên thứ ba nào.</li>' +
      '<li>Không in và không bán sản phẩm từ thiết kế riêng của seller cho người khác.</li>' +
      '<li>Không dùng hình ảnh sản phẩm của seller để quảng cáo khi chưa được đồng ý.</li>' +
      '<li>Ảnh và thông tin seller gửi chỉ dùng để sản xuất đúng đơn hàng đó.</li>' +
      '<li>File chỉ được lưu lại để in lại cho chính seller. Cam kết giữ nguyên sau khi ngừng hợp tác.</li></ol>' +
      '<b>Seller đồng ý</b><ol class="cam" style="margin:8px 0 14px">' +
      '<li>Không cho người khác dùng chung tài khoản.</li>' +
      '<li>Giá in tính theo gram tại thời điểm đặt đơn, trừ thẳng vào ví (nạp trước, hoặc trả sau trong hạn mức xưởng cấp).</li>' +
      '<li>Đơn đã lên máy in thì không huỷ được.</li></ol>' +
      '<label style="display:flex;gap:8px;align-items:center;margin-bottom:14px"><input type="checkbox" id="cbDy"> Tôi đã đọc và đồng ý</label>' +
      '<button class="btn" id="bDy" disabled>Đồng ý và vào cổng</button> <button class="btn2" onclick="dangXuat()">Đăng xuất</button></div></div>';
    $('cbDy').onchange = function () { $('bDy').disabled = !this.checked; };
    $('bDy').onclick = async function () { try { await api('dong-y', { body: {} }); khoiDong(); } catch (e) { baoLoi(e); } };
  }

  /* ---------- Khung chính ---------- */
  async function khoiDong() {
    if (!lsGet(TOKEN_KEY)) return veDangNhap();
    try { st.me = await api('toi'); } catch (e) { return; }
    if (!st.me.dong_y) return veDieuKhoan();
    $('vao').innerHTML = '';
    $('hdr').classList.remove('hide'); $('khung').classList.remove('hide');
    document.body.classList.toggle('nv', laNv());   // nhân viên: ẩn Ví, Nhân viên
    $('whoTen').textContent = st.me.ten + ' · ' + st.me.ma + (laNv() ? ' · ' + st.me.nhan_vien.ten + ' (nhân viên)' : '');
    capNhatDu(st.me.so_du);
    napGio(); luuGio();
    go((location.hash || '#chung').slice(1), true);
    if (st.tab !== 'rieng') layMau('rieng').catch(function () {}); // số mẫu độc quyền trên menu
  }
  function capNhatDu(n) {
    if (n === null || n === undefined || laNv()) { $('whoDu').classList.add('hide'); return; }   // nhân viên không thấy tiền ví
    $('whoDu').classList.remove('hide');
    st.me.so_du = n; $('whoDu').innerHTML ='<svg class="ic" viewBox="0 0 24 24" style="width:15px;height:15px"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/></svg>' + tien(n); }

  window.go = function (t, khongDoiHash) {
    if (!['chung', 'rieng', 'gio', 'don', 'vi', 'noigiao', 'hoso', 'nhanvien'].includes(t)) t = 'chung';
    if (laNv() && (t === 'vi' || t === 'nhanvien')) t = 'chung';
    st.tab = t;
    if (!khongDoiHash && location.hash !== '#' + t) history.replaceState(null, '', '#' + t);
    document.querySelectorAll('#ben a[data-t], #tabs a').forEach(function (a) { a.classList.toggle('on', a.dataset.t === t); });
    window.scrollTo(0, 0);
    ve();
  };
  window.addEventListener('hashchange', function () { if (st.me) go(location.hash.slice(1), true); });

  function veMsg() {
    if (!st.msg) return '';
    var h = st.msg.ok ? '<div class="msg ok">' + st.msg.ok + '</div>' : '<div class="msg err">' + esc(st.msg.err) + '</div>';
    st.msg = null; return h;
  }

  async function ve() {
    var t = st.tab;
    try {
      if (t === 'chung' || t === 'rieng') await veKho(t);
      else if (t === 'gio') await veGio();
      else if (t === 'don') await veDon();
      else if (t === 'vi') await veVi();
      else if (t === 'noigiao') await veNoiGiao();
      else if (t === 'hoso') await veHoSo();
      else if (t === 'nhanvien') await veNhanVien();
    } catch (e) { baoLoi(e); }
  }

  /* ---------- Kho mẫu ---------- */
  async function layMau(kho) {
    // Link ảnh có hạn 10 phút: quá 8 phút thì lấy lại. Mốc thời gian RIÊNG từng kho, và gán sau khi
    // await xong (không thay cả st.mau) — hai kho tải song song không được giẫm lên nhau.
    if (!st.mau[kho] || Date.now() - (st.mauLuc[kho] || 0) > 8 * 60 * 1000) {
      var ds = (await api('mau?kho=' + kho)).mau;
      st.mau[kho] = ds; st.mauLuc[kho] = Date.now();
    }
    if (kho === 'rieng') { var n = st.mau.rieng.length; $('riengN').textContent = n; $('riengN').classList.toggle('hide', !n); }
    return st.mau[kho];
  }

  async function veKho(kho) {
    var rieng = kho === 'rieng';
    var tieuDe = rieng ? 'Mẫu độc quyền của bạn' : 'Kho chung';
    var mo = rieng ? 'Mẫu xưởng thiết kế riêng hoặc cấp riêng cho shop bạn.' : 'Mẫu xưởng làm sẵn, mọi seller dùng được. Ảnh mockup được dùng để đăng bán.';
    var thongBao = veMsg();
    main.innerHTML = thongBao + '<h2>' + tieuDe + '</h2><p class="sub">' + mo + '</p><p class="mu">Đang tải…</p>';
    var ds = await layMau(kho);
    var q = st.tim.trim().toLowerCase();
    var loc = ds.filter(function (m) { return !q || (m.ten + ' ' + (m.nhom || '')).toLowerCase().includes(q); });
    var html = thongBao + '<h2>' + tieuDe + '</h2><p class="sub">' + mo + ' ' + giaNhua() + '.</p>';
    var coChiaSe = ds.some(function (m) { return m.chia_se; }); // mẫu cấp cho nhiều seller thì không được hứa "chỉ bạn thấy"
    if (rieng) html += '<div class="bang-rieng"><svg class="ic" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg><div>' +
      (coChiaSe ? '<b>Chỉ tài khoản được xưởng cấp quyền thấy những mẫu này.</b><div class="mu">Mẫu ghi "Mẫu dùng chung" được cấp cho một số seller do xưởng chọn; mẫu ghi "Mẫu độc quyền" chỉ tài khoản của bạn thấy. Seller ngoài danh sách không biết mẫu tồn tại.</div>'
                : '<b>Chỉ tài khoản của bạn thấy những mẫu này.</b><div class="mu">Seller khác không biết mẫu tồn tại; xưởng không in mẫu này cho ai khác. Phí thiết kế được hoàn vào ví khi mẫu đạt 20 đơn.</div>') + '</div></div>';
    if (ds.length > 6) html += '<div class="timbox">' + IC_TIM + '<input id="tim" placeholder="Tìm mẫu theo tên hoặc nhóm" value="' + esc(st.tim) + '"></div>';
    if (!ds.length) {
      html += rieng
        ? '<div class="box trong"><b>Bạn chưa có mẫu độc quyền</b>Gửi ý tưởng hoặc ảnh mẫu cho xưởng qua Zalo <a href="https://zalo.me/0856911698" rel="nofollow">0856 911 698</a>. Xưởng báo phí thiết kế, làm xong mẫu sẽ nằm ở đây. <a href="/bang-gia#thiet-ke" target="_blank">Xem phí thiết kế</a></div>'
        : '<div class="box trong"><b>Kho chung chưa có mẫu</b>Xưởng đang cập nhật.</div>';
    } else {
      html += '<div class="grid">' + loc.map(function (m) {
        var re = m.bien_the.length ? Math.min.apply(null, m.bien_the.map(function (b) { return b.gia; })) : null;
        return '<div class="card" data-i="' + ds.indexOf(m) + '" role="button" tabindex="0"><div class="img">' + (m.anh[0] ? '<img src="' + esc(m.anh[0]) + '" alt="" loading="lazy">' : 'Chưa có ảnh') +
          (m.rieng ? '<span class="tag t-rieng">' + IC_KHOA + ' Độc quyền</span>' : '') + '</div>' +
          '<div class="bd"><b>' + esc(m.ten) + '</b><div class="mu">' + esc(m.nhom || '') + '</div>' +
          '<div style="margin-top:6px">' + (re !== null ? '<span class="gia">từ ' + tien(re) + '</span>' : '<span class="mu">chưa có giá</span>') + '</div></div></div>';
      }).join('') + '</div>';
      if (!loc.length) html += '<p class="mu">Không có mẫu khớp "' + esc(st.tim) + '".</p>';
    }
    main.innerHTML = html;
    var o = $('tim'); if (o) o.oninput = function () { st.tim = this.value; clearTimeout(o._t); o._t = setTimeout(function () { veKho(kho).then(function () { var x = $('tim'); if (x) { x.focus(); x.setSelectionRange(x.value.length, x.value.length); } }); }, 250); };
    main.querySelectorAll('.card').forEach(function (c) {
      c.onclick = function () { moMau(ds[+c.dataset.i]); };
      c.onkeydown = function (ev) { if (ev.key === 'Enter') moMau(ds[+c.dataset.i]); };
    });
  }

  async function moMau(m) {
    // Mẫu khắc tên: lấy dữ liệu khung xem trước (không có trong danh sách vì nặng)
    // + ảnh hình chiếu cho ảnh kích thước (link có chữ ký, chỉ có ở chi tiết)
    // + link tải hướng dẫn PDF (có chữ ký, chỉ có ở chi tiết)
    if ((m.co_xem_truoc && !m.xem_truoc) || (m.co_kich_thuoc && m.hinh_chieu == null) || (m.co_tai_lieu && m.tai_lieu == null)) {
      try { var ct = (await api('mau/' + encodeURIComponent(m.ma))).mau; m.xem_truoc = ct.xem_truoc; m.hinh_chieu = ct.hinh_chieu; m.anh = ct.anh; m.tai_lieu = ct.tai_lieu; } catch (e) { baoLoi(e); return; }
    }
    var xt = m.xem_truoc, bt0 = m.bien_the[0] || {};
    var fonts = (xt && xt.fonts) || [];
    var dai = !!(xt && xt.ve === 'dai'), hoa = dai || !!(xt && xt.hoa); // hoa: ô tên tự in hoa (đuôi đai, dấu bánh)
    var gd = !!(xt && xt.ve === 'gia_dinh'); // ornament gia đình: nhiều ô chữ, đơn ghi "A / B / ..." theo xt.o_nhap
    var sel = { kieu: bt0.kieu || null, ten: bt0.ten, cl: bt0.chat_lieu, mau: '', font: fonts[0] || '', chu: '', chu2: dai ? '2026' : '', sl: 1, gd: {} };
    if (gd) xt.o_nhap.forEach(function (o) { sel.gd[o.k] = o.mac_dinh || ''; });
    function chuGhep() {
      if (gd) { var s = PodVeTen.ghepGiaDinh(xt, sel.gd); return xt.o_nhap.some(function (o) { return sel.gd[o.k] && !o.mac_dinh; }) ? s : ''; }
      return dai ? (sel.chu ? PodVeTen.ghepDai(sel.chu, sel.chu2) : '') : sel.chu; // đuôi đai: "SOPHIA / 2026"
    }
    function giong(b, k) { return (!k.kieu || b.kieu === sel.kieu) && (!k.ten || b.ten === sel.ten) && (!k.cl || b.chat_lieu === sel.cl); }
    function duyNhat(ds) { return ds.filter(function (v, i) { return v !== null && v !== undefined && ds.indexOf(v) === i; }); }
    function bt() { return m.bien_the.find(function (b) { return giong(b, { kieu: 1, ten: 1, cl: 1 }); }); }
    function chuan() { // chọn lại cỡ/nhựa còn có sau khi đổi kiểu hoặc cỡ
      if (!m.bien_the.some(function (b) { return giong(b, { kieu: 1, ten: 1 }); })) { var a = m.bien_the.find(function (b) { return giong(b, { kieu: 1 }); }) || bt0; sel.ten = a.ten; }
      if (!bt()) { var c = m.bien_the.find(function (b) { return giong(b, { kieu: 1, ten: 1 }); }) || bt0; sel.cl = c.chat_lieu; }
      var b = bt(); if (b && b.mau_sac.length && b.mau_sac.indexOf(sel.mau) < 0) sel.mau = b.mau_sac[0];
    }
    function khungNay() { return xt ? PodVeTen.khung(xt, sel.kieu) : null; }
    function tenKieu(v) { return (xt && xt.kieu && xt.kieu[v] && xt.kieu[v].ten) || (m.ten_kieu && m.ten_kieu[v]) || v; }
    function biaKieu() { var h = m.hinh_chieu && m.hinh_chieu.kieu && m.hinh_chieu.kieu[sel.kieu]; return (h && h.bia) || ''; } // mẫu khối nhiều kiểu
    function toiDa() { var k = khungNay(); return (k && k.toi_da) || (xt && xt.toi_da) || m.ten_toi_da || 0; }
    function ktNay() { var b = bt(); return (b && b.kich_thuoc) || null; }
    function veXemTruoc() {
      var kt = ktNay();
      if ($('mKt')) PodVeTen.veKt($('mKt'), { kt: kt, hinh: m.hinh_chieu, xt: xt, kieu: sel.kieu, chu: chuGhep(), mau: sel.mau, font: sel.font });
      var cv = $('mCv'), k = khungNay(); if (!cv || !k) return;
      PodVeTen.datCao(cv, k);
      PodVeTen.choFont(sel.font).then(function () { PodVeTen.ve(cv, k, chuGhep() || 'Tên của bạn', sel.mau, sel.font, { ti: kt && kt.ti_le }); });
    }
    function nhom(tieuDe, khoa, ds, nhan) {
      if (ds.length < 2 && khoa !== 'mau' && khoa !== 'font') return '';
      if (!ds.length) return '';
      return '<div class="nhom-chon"><div class="tieu">' + tieuDe + '</div><div class="chips">' + ds.map(function (v) {
        return '<button type="button" class="chon' + (String(sel[khoa]) === String(v) ? ' on' : '') + '" data-k="' + khoa + '" data-v="' + esc(v) + '">' + nhan(v) + '</button>';
      }).join('') + '</div></div>';
    }
    function veM() {
      chuan();
      var b = bt(), td = toiDa();
      var kieuDs = duyNhat(m.bien_the.map(function (x) { return x.kieu; }));
      var coDs = duyNhat(m.bien_the.filter(function (x) { return !sel.kieu || x.kieu === sel.kieu; }).map(function (x) { return x.ten; }));
      var clDs = duyNhat(m.bien_the.filter(function (x) { return (!sel.kieu || x.kieu === sel.kieu) && x.ten === sel.ten; }).map(function (x) { return x.chat_lieu; }));
      var giaCl = function (cl) { var x = m.bien_the.find(function (y) { return (!sel.kieu || y.kieu === sel.kieu) && y.ten === sel.ten && y.chat_lieu === cl; }); return x ? ' <span class="mu">' + tien(x.gia) + '</span>' : ''; };
      var anhChinh = xt
        ? '<canvas class="main" id="mCv" width="900" height="1000" style="background:#F4EFE6;aspect-ratio:auto;height:auto"></canvas>' +
          '<button class="btn2" id="mTai" style="margin-top:8px;width:100%">Tải ảnh xem trước (PNG)</button>'
        : ((biaKieu() || m.anh[0]) ? '<img class="main" id="mMain" src="' + esc(biaKieu() || m.anh[0]) + '" alt="">' : '<div class="main" style="display:flex;align-items:center;justify-content:center;color:var(--mu)">Chưa có ảnh</div>');
      var h = '<button class="mx" onclick="dongModal()" aria-label="Đóng">×</button><div class="two"><div class="gal">' + anhChinh +
        (!xt && (m.anh.length > 1 || biaKieu()) ? '<div class="thumbs">' + (biaKieu() ? [biaKieu()] : []).concat(m.anh).map(function (u, i) { return '<img src="' + esc(u) + '" data-u="' + esc(u) + '" class="' + (i ? '' : 'on') + '">'; }).join('') + '</div>' : '') +
        (xt ? '<p class="mu" style="margin-top:8px">Ảnh vẽ từ file in thật; đổi kiểu, màu, font, tên là thấy ngay. Gửi ảnh này cho khách duyệt hoặc đăng bán.</p>'
            : (m.anh.length ? '<p class="mu" style="margin-top:8px">Bấm giữ hoặc chuột phải vào ảnh để lưu. ' + (m.chia_se ? 'Mẫu riêng, không đăng công khai.' : m.rieng ? 'Chỉ bạn thấy ảnh này.' : 'Ảnh được dùng để đăng bán.') + '</p>' : '')) +
        (m.co_kich_thuoc ? '<div class="nhom-chon"><div class="tieu">Ảnh kích thước · ' + esc(sel.ten || '') + '</div>' +
          '<canvas id="mKt" width="900" height="560" style="width:100%;height:auto;display:block;border:1px solid var(--bd);border-radius:12px;background:#fff"></canvas>' +
          '<button class="btn2" id="mTaiKt" style="margin-top:8px;width:100%">Tải ảnh kích thước (PNG)</button></div>' : '') +
        '</div><div>' + (m.rieng ? '<span class="tag t-rieng">' + IC_KHOA + (m.chia_se ? ' Mẫu dùng chung' : ' Mẫu độc quyền') + '</span>' : '<span class="tag t-chung">Kho chung</span>') + '<h2 style="margin-top:8px">' + esc(m.ten) + '</h2>' +
        (m.mo_ta ? '<p class="sub" style="white-space:pre-line">' + esc(m.mo_ta) + '</p>' : '') +
        (m.tai_lieu && m.tai_lieu.length ? '<div style="display:flex;flex-direction:column;gap:6px;margin:10px 0">' + m.tai_lieu.map(function (t) {
          return '<a class="btn2" href="' + esc(t.url) + '" download style="text-align:center;text-decoration:none">📄 Tải hướng dẫn: ' + esc(t.ten) +
            ' <small class="mu">(' + (t.kb >= 1024 ? (t.kb / 1024).toFixed(1).replace('.', ',') + ' MB' : t.kb + ' KB') + ')</small></a>';
        }).join('') + '</div>' : '');
      if (!m.bien_the.length) { h += '<p class="msg err">Mẫu chưa có phân loại, chưa đặt được.</p></div></div>'; $('mbox').innerHTML = h; return; }
      h += nhom(xt ? 'Kiểu' : 'Mẫu', 'kieu', kieuDs, function (v) { return esc(tenKieu(v)); }) +
        nhom('Kích thước', 'ten', coDs, esc) +
        nhom('Nhựa', 'cl', clDs, function (v) { return esc(v) + giaCl(v); }) +
        nhom('Màu nhựa', 'mau', b ? b.mau_sac : [], function (v) { return '<i class="cham" style="background:' + PodVeTen.nenChip(v) + '"></i>' + esc(v); }) +
        nhom('Font chữ', 'font', fonts, function (v) { return '<span style="font:' + PodVeTen.css(v, 18).replace(/"/g, "'") + '">' + esc(sel.chu || 'Emma') + '</span><small class="mu"> ' + esc(v) + '</small>'; });
      if (b) {
        h += (gd
          ? (xt.nhan1 ? '<p class="mu" style="margin-top:12px">' + esc(xt.nhan1) + '</p>' : '') + xt.o_nhap.map(function (o) {
              return '<label class="f" style="margin-top:10px">' + esc(o.nhan) + (o.ghi ? ' <small class="mu">' + esc(o.ghi) + '</small>' : '') +
                '<input data-gd="' + esc(o.k) + '" maxlength="' + (o.toi || 22) + '" value="' + esc(sel.gd[o.k] || '') + '" placeholder="Vd: ' + esc(o.goi_y || '') + '" autocomplete="off"></label>';
            }).join('')
          : '<label class="f" style="margin-top:12px">' + (td && xt && xt.nhan1 ? esc(xt.nhan1) + ' (tối đa ' + td + ' ký tự)' : td ? 'Tên in trên mẫu (tối đa ' + td + ' ký tự)' : 'Chữ cá nhân hoá') + (m.phi_ca_nhan ? ' (+' + tien(m.phi_ca_nhan) + '/dòng)' : '') +
          '<input id="mChu" maxlength="' + (td || 300) + '" value="' + esc(sel.chu) + '" placeholder="' + esc(dai ? 'Vd: SOPHIA' : (xt && xt.goi_y) || (td ? 'Vd: Emma' : 'Bỏ trống nếu không')) + '"' + (hoa ? ' style="text-transform:uppercase"' : '') + '></label>') +
          (dai ? '<label class="f" style="margin-top:10px">' + esc(xt.nhan2) + '<input id="mChu2" maxlength="' + td + '" value="' + esc(sel.chu2) + '" placeholder="Vd: 2026" style="text-transform:uppercase"></label>' : '') +
          '<div class="gia-chon"><div><div class="mu">Giá in 1 chiếc</div><b>' + tien(b.gia) + '</b></div>' +
          '<label class="f" style="width:110px">Số lượng<input id="mSl" type="number" min="1" max="500" value="' + sel.sl + '"></label></div>' +
          '<div class="msg err hide" id="mLoi" style="margin:10px 0 0"></div>' +
          '<button class="btn" id="mThem" style="margin-top:12px;width:100%">Thêm vào đơn đang soạn</button>';
      }
      h += '</div></div>';
      $('mbox').innerHTML = h;
      $('mbox').querySelectorAll('.chon').forEach(function (o) {
        o.onclick = function () { luuO(); sel[o.dataset.k] = o.dataset.v; veM(); };
      });
      $('mbox').querySelectorAll('.thumbs img').forEach(function (t) { t.onclick = function () { $('mMain').src = t.dataset.u; $('mbox').querySelectorAll('.thumbs img').forEach(function (x) { x.classList.toggle('on', x === t); }); }; });
      if ($('mChu2')) $('mChu2').oninput = function () { sel.chu2 = $('mChu2').value.trim(); baoDai(); veXemTruoc(); };
      function baoDai() { // chữ đuôi đai / dấu bánh: báo ngay khi gõ, chữ không in được thì chưa cho thêm vào đơn
        if (!$('mLoi')) return null;
        var loi = sel.chu ? PodVeTen.kiem(khungNay() || xt, chuGhep(), sel.ten) : null;   // số xếp tên của kiểu + cỡ đang chọn
        $('mLoi').textContent = loi || ''; $('mLoi').classList.toggle('hide', !loi);
        return loi;
      }
      if ($('mChu')) $('mChu').oninput = function () {
        sel.chu = $('mChu').value.trim(); if ($('mLoi')) $('mLoi').classList.add('hide'); baoDai();
        $('mbox').querySelectorAll('.chon[data-k="font"] span').forEach(function (s) { s.textContent = sel.chu || 'Emma'; });
        veXemTruoc();
      };
      $('mbox').querySelectorAll('[data-gd]').forEach(function (ip) {
        ip.oninput = function () {
          sel.gd[ip.dataset.gd] = ip.value; sel.chu = chuGhep();
          if ($('mLoi')) $('mLoi').classList.add('hide');
          baoDai(); veXemTruoc();
        };
      });
      if ($('mTaiKt')) $('mTaiKt').onclick = function () {
        PodVeTen.tai($('mKt'), [m.ten, 'kich thuoc', sel.kieu ? tenKieu(sel.kieu) : '', sel.ten].filter(Boolean).join('-').replace(/[\\/:*?"<>|]+/g, '') + '.png');
      };
      if ($('mTai')) $('mTai').onclick = function () {
        PodVeTen.tai($('mCv'), [m.ten, (khungNay() || {}).ten, sel.chu || 'mau', sel.mau].filter(Boolean).join('-').replace(/[\\/:*?"<>|]+/g, '') + '.png');
      };
      veXemTruoc();
      if (gd && sel.chu) baoDai(); // đổi cỡ: tên dài có thể không còn vừa cỡ nhỏ
      var nut = $('mThem');
      if (nut) nut.onclick = function () {
        luuO();
        var oDau = $('mChu') || $('mbox').querySelector('[data-gd]');
        if (td && !sel.chu) { $('mLoi').textContent = 'Nhập tên cần in trên mẫu.'; $('mLoi').classList.remove('hide'); oDau.focus(); return; }
        if (baoDai()) { oDau.focus(); return; }
        var tenK = sel.kieu ? tenKieu(sel.kieu) + ' · ' : '';
        st.gio.push({ bien_the_id: b.id, ten_mau: m.ten, ten_bt: tenK + b.ten, chat_lieu: b.chat_lieu, gia: b.gia, phi_ca_nhan: m.phi_ca_nhan,
          mau_sac: sel.mau || '', font: fonts.length ? sel.font : '', chu: chuGhep(), so_luong: sel.sl });
        luuGio(); dongModal();
        st.msg = { ok: 'Đã thêm "' + esc(m.ten) + '"' + (sel.chu ? ' tên "' + esc(chuGhep()) + '"' : '') + ' vào đơn đang soạn. <a href="#gio">Xem đơn</a>' }; ve();
      };
    }
    function luuO() { // giữ tên + số lượng khi vẽ lại hộp
      if ($('mChu')) sel.chu = $('mChu').value.trim();
      if ($('mChu2')) sel.chu2 = $('mChu2').value.trim();
      if (gd) { $('mbox').querySelectorAll('[data-gd]').forEach(function (ip) { sel.gd[ip.dataset.gd] = ip.value; }); sel.chu = chuGhep(); }
      if ($('mSl')) sel.sl = Math.max(1, Math.min(500, parseInt($('mSl').value, 10) || 1));
    }
    veM();
    $('modal').classList.remove('hide');
  }
  window.dongModal = function () { $('modal').classList.add('hide'); $('mbox').innerHTML = ''; };
  document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape' && !$('modal').classList.contains('hide')) dongModal(); });

  /* ---------- Đơn đang soạn ---------- */
  async function napNoiGiao() { var r = await api('noi-giao'); st.noiGiao = r.noi_giao; st.ngMd = r.mac_dinh; }
  async function veGio() {
    if (!st.noiGiao) await napNoiGiao();
    var tong = st.gio.reduce(function (s, d) { return s + giaDong(d); }, 0);
    var h = veMsg() + '<h2>Đơn đang soạn</h2><p class="sub">Một đơn giao tới một nơi. Giá chính thức do máy chủ tính lại khi gửi.</p>';
    if (!st.gio.length) { main.innerHTML = h + '<div class="box trong"><b>Chưa có dòng nào</b>Chọn mẫu ở <a href="#chung">Kho chung</a> hoặc <a href="#rieng">Mẫu độc quyền</a>.</div>'; return; }
    h += '<div class="box"><table><tr><th>Mẫu</th><th>SL</th><th class="num">Tạm tính</th><th></th></tr>' + st.gio.map(function (d, i) {
      return '<tr><td><b>' + esc(d.ten_mau) + '</b><div class="mu">' + esc(d.ten_bt) + (d.chat_lieu ? ' · ' + esc(d.chat_lieu) : '') + (d.mau_sac ? ' · ' + esc(d.mau_sac) : '') + (d.chu ? ' · "' + esc(d.chu) + '"' : '') + (d.font ? ' · ' + esc(d.font) : '') + '</div></td>' +
        '<td><input type="number" min="1" max="500" value="' + d.so_luong + '" data-sl="' + i + '" style="width:72px;border:1.5px solid var(--bd);border-radius:9px;padding:6px 8px"></td>' +
        '<td class="num">' + tien(giaDong(d)) + '</td><td class="num"><button class="btn2 btn-del" data-xoa="' + i + '">Bỏ</button></td></tr>';
    }).join('') + '<tr><td colspan="2" class="num"><b>Tổng tạm tính</b></td><td class="num gia">' + tien(tong) + '</td><td></td></tr></table></div>';
    h += '<div class="box"><div class="row">' +
      '<label class="f">Giao tới<select id="gNg">' + st.noiGiao.map(function (n) { return '<option value="' + n.id + '"' + (n.id === st.ngMd ? ' selected' : '') + '>' + esc(n.ten) + ' — ' + esc(n.dia_chi) + (n.id === st.ngMd ? ' (mặc định)' : '') + '</option>'; }).join('') +
        '<option value=""' + (st.noiGiao.length ? '' : ' selected') + '>Chưa có địa chỉ — bổ sung sau ở Đơn của tôi</option></select>' +
        (st.noiGiao.length ? '' : '<span class="mu" style="font-size:13px">Chưa có nơi giao trong sổ. <a href="#noigiao">Thêm nơi giao</a> hoặc gửi đơn trước, bổ sung địa chỉ sau.</span>') + '</label>' +
      '<label class="f">Mã đơn Etsy / Amazon (để đối chiếu)<input id="gSan" maxlength="60"></label></div>' +
      '<div class="row" style="margin-top:12px"><label class="f">Ghi chú cho xưởng<textarea id="gGc" rows="2" maxlength="1000"></textarea></label>' +
      '<label class="f">Nhãn line bay (nếu line yêu cầu dán từng kiện)<input id="gNhan" type="file" accept="image/*,application/pdf"></label></div>' +
      (laNv()
        ? '<p class="mu" style="margin-top:12px">Tiền đơn trừ vào ví của shop. Ví chưa đủ thì đơn chờ chủ shop nạp tiền, tự vào sản xuất khi đủ.</p>'
        : '<p class="mu" style="margin-top:12px">Ví hiện có ' + tien(st.me.so_du) + '. ' +
        (st.me.so_du >= tong ? 'Đủ tiền: đơn vào hàng đợi in ngay khi gửi.'
          : st.me.tra_sau ? 'Ví trả sau: đơn vào hàng đợi in ngay, ví âm thành nợ — chuyển khoản sau để trả.'
          : 'Chưa đủ: đơn sẽ chờ nạp tiền, tự vào sản xuất khi nạp đủ.') + '</p>') +
      '<button class="btn" id="gGui" style="margin-top:12px">Gửi đơn · ' + tien(tong) + '</button></div>';
    main.innerHTML = h;
    main.querySelectorAll('[data-sl]').forEach(function (inp) { inp.onchange = function () { st.gio[+inp.dataset.sl].so_luong = Math.max(1, Math.min(500, parseInt(inp.value, 10) || 1)); luuGio(); veGio(); }; });
    main.querySelectorAll('[data-xoa]').forEach(function (b) { b.onclick = function () { st.gio.splice(+b.dataset.xoa, 1); luuGio(); veGio(); }; });
    var gui = $('gGui');
    if (gui) gui.onclick = async function () {
      gui.disabled = true; gui.textContent = 'Đang gửi…';
      var fd = new FormData();
      fd.append('dong', JSON.stringify(st.gio.map(function (d) { return { bien_the_id: d.bien_the_id, so_luong: d.so_luong, mau_sac: d.mau_sac, chu: d.chu, font: d.font || '' }; })));
      if ($('gNg').value) fd.append('noi_giao_id', $('gNg').value);
      if ($('gSan').value.trim()) fd.append('ma_don_san', $('gSan').value.trim());
      if ($('gGc').value.trim()) fd.append('ghi_chu', $('gGc').value.trim());
      if ($('gNhan').files[0]) fd.append('nhan', $('gNhan').files[0]);
      try {
        var j = await api('don', { body: fd });
        st.gio = []; luuGio(); capNhatDu(j.so_du);
        st.msg = { ok: j.don.trang_thai === 'cho_in'
          ? 'Đơn <b>' + esc(j.don.ma) + '</b> đã vào hàng đợi in, đã trừ ' + tien(j.don.tong_tien) + '.' + (j.so_du < 0 ? ' Trả sau: đang nợ xưởng ' + tien(-j.so_du) + '.' : '')
          : 'Đơn <b>' + esc(j.don.ma) + '</b> đang chờ nạp tiền (' + tien(j.don.tong_tien) + '). ' + (laNv() ? 'Báo chủ shop nạp ví' : '<a href="#vi">Nạp tiền</a>') + ' — đơn tự vào sản xuất khi đủ.' };
        go('don');
      } catch (e) { gui.disabled = false; gui.textContent = 'Gửi đơn'; baoLoi(e); }
    };
  }

  /* ---------- Đơn của tôi ---------- */
  async function veDon() {
    var rd = await api('don'), ds = rd.don, coNv = rd.co_nhan_vien;
    if (!st.noiGiao) await napNoiGiao();
    var suaNg = function (d) { return !d.noi_giao && ['cho_nap', 'cho_in', 'dang_in'].indexOf(d.trang_thai) >= 0 && d.cua_toi !== false; };
    var h = veMsg() + '<h2>Đơn của tôi</h2><p class="sub">Đơn Chờ nạp tiền và Chờ in còn huỷ được; đơn đã lên máy in thì không.</p>';
    if (!ds.length) { main.innerHTML = h + '<div class="box trong"><b>Chưa có đơn nào</b>Chọn mẫu rồi gửi đơn ở mục Đơn đang soạn.</div>'; return; }
    h += ds.map(function (d) {
      return '<div class="box"><div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center"><div><b>' + esc(d.ma) + '</b> <span class="mu">· ' + esc(d.luc) + (d.ma_don_san ? ' · ' + esc(d.ma_don_san) : '') + (coNv || d.xuong_tao ? ' · Người đặt: ' + esc(d.nguoi_dat) : '') + '</span>' + (d.sua_luc ? ' <span class="mu" style="color:#B45309">· Xưởng đã sửa đơn ' + esc(d.sua_luc) + '</span>' : '') + '</div>' +
        '<span class="st st-' + d.trang_thai + '">' + esc(d.ten_tt) + '</span></div>' +
        '<table style="margin-top:8px">' + d.dong.map(function (x) {
          return '<tr><td>' + esc(x.ten_mau) + (x.mau_ngoai ? ' <span class="mu">(theo yêu cầu)</span>' : '') + ' <span class="mu">· ' + esc(x.ten_bien_the) + (x.chat_lieu ? ' · ' + esc(x.chat_lieu) : '') + (x.mau_sac ? ' · ' + esc(x.mau_sac) : '') + (x.chu ? ' · "' + esc(x.chu) + '"' : '') + (x.font ? ' · ' + esc(x.font) : '') + '</span></td><td class="num">× ' + x.so_luong + '</td><td class="num">' + tien(x.thanh_tien) + '</td></tr>';
        }).join('') + '<tr><td colspan="2" class="num"><b>Tổng</b></td><td class="num gia">' + tien(d.tong_tien) + '</td></tr></table>' +
        '<div class="mu" style="margin-top:6px">Giao tới: ' + (d.noi_giao ? esc(d.noi_giao.ten) : '<b style="color:#B45309">Chưa có địa chỉ</b>') + (d.ma_van_don ? ' · Mã vận đơn: <b>' + esc(d.ma_van_don) + '</b>' : '') + '</div>' +
        (suaNg(d) ? (st.noiGiao.length
          ? '<div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-top:8px"><select data-ng="' + esc(d.ma) + '" style="border:1.5px solid var(--bd);border-radius:9px;padding:6px 8px;max-width:100%">' + st.noiGiao.map(function (n) { return '<option value="' + n.id + '"' + (n.id === st.ngMd ? ' selected' : '') + '>' + esc(n.ten) + ' — ' + esc(n.dia_chi) + '</option>'; }).join('') + '</select><button class="btn2" data-luu-ng="' + esc(d.ma) + '">Lưu nơi giao</button></div>'
          : '<div class="mu" style="margin-top:6px"><a href="#noigiao">Thêm nơi giao</a> rồi quay lại chọn cho đơn này.</div>') : '') +
        ((d.trang_thai === 'cho_nap' || d.trang_thai === 'cho_in') && d.cua_toi !== false ? '<button class="btn2 btn-del" style="margin-top:10px" data-huy="' + esc(d.ma) + '">Huỷ đơn</button>' : '') + '</div>';
    }).join('');
    main.innerHTML = h;
    main.querySelectorAll('[data-luu-ng]').forEach(function (b) {
      b.onclick = async function () {
        var ma = b.dataset.luuNg, sel = main.querySelector('select[data-ng="' + ma + '"]');
        b.disabled = true;
        try { await api('don/' + encodeURIComponent(ma) + '/noi-giao', { body: { noi_giao_id: +sel.value } }); st.msg = { ok: 'Đã lưu nơi giao cho đơn ' + esc(ma) + '.' }; veDon(); }
        catch (e) { b.disabled = false; baoLoi(e); }
      };
    });
    main.querySelectorAll('[data-huy]').forEach(function (b) {
      b.onclick = async function () {
        if (!b.dataset.chac) { b.dataset.chac = '1'; b.textContent = 'Bấm lần nữa để huỷ'; return; }
        try { var j = await api('don/' + encodeURIComponent(b.dataset.huy) + '/huy', { body: {} }); capNhatDu(j.so_du); st.msg = { ok: 'Đã huỷ đơn ' + esc(b.dataset.huy) + '.' }; veDon(); } catch (e) { baoLoi(e); }
      };
    });
  }

  /* ---------- Ví ---------- */
  async function veVi() {
    var v = await api('vi' + (st.viThang ? '?thang=' + encodeURIComponent(st.viThang) : '')); st.me.tra_sau = v.tra_sau; capNhatDu(v.so_du);
    var n = v.nap, oNho = '<div style="margin-top:8px;background:rgba(255,255,255,.18);border-radius:10px;padding:8px 12px;font-size:14px">';
    var h = veMsg() + '<h2>Ví</h2><p class="sub">' + (v.tra_sau ? 'Ví trả sau: mọi đơn vào máy in ngay, ví âm thành nợ; chuyển khoản sau để trả nợ.' : 'Nạp trước, mỗi đơn trừ thẳng theo gram.') + ' ' + giaNhua() + '.</p>' +
      '<div class="du"><div style="opacity:.85;font-weight:600">' + (v.so_du < 0 ? 'Đang nợ xưởng' : 'Số dư') + '</div><div class="so">' + tien(v.so_du < 0 ? -v.so_du : v.so_du) + '</div>' +
      (v.tra_sau ? oNho + 'Ví <b>trả sau</b>' + (v.so_du < 0 ? ' · chuyển khoản <b>' + tien(-v.so_du) + '</b> để hết nợ.' : ': đơn không phải chờ nạp tiền.') + '</div>' : '') +
      (v.can_them > 0 ? oNho + 'Cần nạp thêm <b>' + tien(v.can_them) + '</b> để chạy các đơn đang chờ nạp tiền.</div>' : '') + '</div>' +
      '<div class="box"><b>Nạp tiền bằng chuyển khoản</b><div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:12px;align-items:flex-start">' +
      '<img class="qr" src="' + esc(n.qr) + '" alt="Mã QR chuyển khoản">' +
      '<div style="flex:1;min-width:220px">' + [['Ngân hàng', n.ngan_hang], ['Số tài khoản', n.stk], ['Chủ tài khoản', n.chu_tk], ['Nội dung (bắt buộc)', n.noi_dung]].map(function (r) {
        return '<div class="copy"><span><span class="mu">' + r[0] + '</span><br><b>' + esc(r[1]) + '</b></span><button class="btn2" data-copy="' + esc(r[1]) + '">Chép</button></div>';
      }).join('') +
      '<p class="mu" style="margin-top:10px">Xưởng xác nhận tiền về trong giờ làm việc (8h–20h, thứ 2 đến thứ 7). Đơn chờ nạp tiền tự vào hàng đợi in ngay khi xác nhận.</p></div></div></div>' +
      '<div class="box"><div class="hang" style="align-items:center"><b>Sổ ví</b><div class="nut">' +
        '<select id="viThang" style="border:1.5px solid var(--bd);border-radius:10px;padding:7px 10px;background:#fff">' +
          '<option value="">200 giao dịch gần nhất</option>' + (v.cac_thang || []).map(function (t) { var p = t.split('-'); return '<option value="' + t + '"' + (t === st.viThang ? ' selected' : '') + '>Tháng ' + (+p[1]) + '/' + p[0] + '</option>'; }).join('') +
        '</select>' + (v.lich_su.length ? '<button class="btn2" id="viCsv">Tải file CSV</button>' : '') + '</div></div>' +
      (v.thong_ke ? '<div class="tk-so">' + [['Đầu tháng', v.thong_ke.dau_ky], ['Tiền vào', v.thong_ke.tong_vao], ['Tiền ra', v.thong_ke.tong_ra], ['Cuối tháng', v.thong_ke.cuoi_ky]].map(function (r) {
          return '<div><span class="mu">' + r[0] + '</span><b>' + tien(r[1]) + '</b></div>'; }).join('') + '</div>' : '') +
      (v.lich_su.length ? '<table style="margin-top:8px"><tr><th>Lúc</th><th>Loại</th><th>Ghi chú</th><th class="num">Số tiền</th><th class="num">Số dư sau</th></tr>' + v.lich_su.map(function (x) {
        return '<tr><td class="mu">' + esc(x.luc) + '</td><td>' + esc(x.loai) + '</td><td>' + esc(x.ghi_chu || '') + '</td><td class="num" style="font-weight:700;color:' + (x.so_tien < 0 ? '#B91C1C' : 'var(--gd)') + '">' + (x.so_tien > 0 ? '+' : '') + tien(x.so_tien) + '</td><td class="num mu">' + tien(x.so_du_sau) + '</td></tr>';
      }).join('') + '</table>' : '<p class="mu" style="margin-top:6px">' + (st.viThang ? 'Tháng này không có giao dịch.' : 'Chưa có giao dịch.') + '</p>') + '</div>';
    main.innerHTML = h;
    $('viThang').onchange = function () { st.viThang = this.value; veVi().catch(baoLoi); };
    if ($('viCsv')) $('viCsv').onclick = function () {
      // file CSV đối soát (có BOM để Excel đọc đúng tiếng Việt)
      var o = function (s) { s = String(s == null ? '' : s); return /[",\n;]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s; };
      var dong = [['Lúc', 'Loại', 'Ghi chú', 'Số tiền', 'Số dư sau']].concat(v.lich_su.slice().reverse().map(function (x) { return [x.luc, x.loai, x.ghi_chu || '', x.so_tien, x.so_du_sau]; }));
      var blob = new Blob(['﻿' + dong.map(function (r) { return r.map(o).join(','); }).join('\r\n')], { type: 'text/csv;charset=utf-8' });
      var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'so-vi-' + st.me.ma + '-' + (st.viThang || 'gan-day') + '.csv';
      document.body.appendChild(a); a.click(); setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 500);
    };
    main.querySelectorAll('[data-copy]').forEach(function (b) {
      b.onclick = function () {
        var s = b.dataset.copy, ok = function () { b.textContent = 'Đã chép'; setTimeout(function () { b.textContent = 'Chép'; }, 1500); };
        if (navigator.clipboard) navigator.clipboard.writeText(s).then(ok, function () {}); else { var t = document.createElement('textarea'); t.value = s; document.body.appendChild(t); t.select(); try { document.execCommand('copy'); ok(); } catch (e) {} t.remove(); }
      };
    });
  }

  /* ---------- Nơi giao ---------- */
  async function veNoiGiao() {
    await napNoiGiao();
    var h = veMsg() + '<h2>Nơi giao</h2><p class="sub">Kho gom hoặc line bay xưởng giao hàng tới. Nơi giao mặc định được chọn sẵn khi soạn đơn; sửa nơi giao không đổi các đơn đã gửi.' + (laNv() ? ' Nhân viên thêm được nơi giao mới; sửa, xoá, đặt mặc định do chủ shop làm.' : '') + '</p>';
    h += st.noiGiao.length ? st.noiGiao.map(function (n, i) {
      var md = n.id === st.ngMd;
      return '<div class="box hang"><div><b>' + esc(n.ten) + '</b>' + (md ? ' <span class="tag t-md">Mặc định</span>' : '') + '<div>' + esc(n.dia_chi) + '</div><div class="mu">' + esc(n.sdt || '') + ' ' + esc(n.ghi_chu || '') + '</div></div>' +
        (laNv() ? '' : '<div class="nut">' + (md ? '' : '<button class="btn2" data-md="' + n.id + '">Đặt mặc định</button>') +
        '<button class="btn2" data-sua="' + i + '">Sửa</button><button class="btn2 btn-del" data-xng="' + n.id + '">Xoá</button></div>') + '</div>';
    }).join('') : '<div class="box trong"><b>Chưa có nơi giao nào</b>Thêm kho gom hoặc line bay bạn hay gửi ở dưới.</div>';
    h += '<div class="box" id="bNg"><b id="ngTieuDe">Thêm nơi giao</b><form id="fNg" style="margin-top:12px"><input type="hidden" name="id"><div class="row">' +
      '<label class="f">Tên (vd: Line bay ABC Tân Bình)<input name="ten" required maxlength="120"></label>' +
      '<label class="f">Số điện thoại<input name="sdt" maxlength="20"></label></div>' +
      '<label class="f" style="margin-top:12px">Địa chỉ<input name="dia_chi" required maxlength="300"></label>' +
      '<label class="f" style="margin-top:12px">Ghi chú<input name="ghi_chu" maxlength="300"></label>' +
      '<button class="btn" id="ngLuu" style="margin-top:14px">Lưu nơi giao</button> <button type="button" class="btn2 hide" id="ngHuy" style="margin-top:14px">Huỷ sửa</button></form></div>';
    main.innerHTML = h;
    var f = $('fNg');
    f.onsubmit = async function (ev) {
      ev.preventDefault(); var fd = new FormData(f), id = fd.get('id'); fd.delete('id');
      try { await api('noi-giao' + (id ? '/' + id : ''), { body: Object.fromEntries(fd.entries()) }); st.msg = { ok: id ? 'Đã sửa nơi giao.' : 'Đã lưu nơi giao.' }; veNoiGiao(); } catch (e) { baoLoi(e); }
    };
    $('ngHuy').onclick = function () { veNoiGiao().catch(baoLoi); };
    main.querySelectorAll('[data-sua]').forEach(function (b) {
      b.onclick = function () {
        var n = st.noiGiao[+b.dataset.sua];
        ['id', 'ten', 'sdt', 'dia_chi', 'ghi_chu'].forEach(function (k) { f.elements[k].value = n[k] == null ? '' : n[k]; });
        $('ngTieuDe').textContent = 'Sửa nơi giao: ' + n.ten; $('ngLuu').textContent = 'Lưu thay đổi'; $('ngHuy').classList.remove('hide');
        $('bNg').scrollIntoView({ behavior: 'smooth', block: 'center' }); f.elements.ten.focus();
      };
    });
    main.querySelectorAll('[data-md]').forEach(function (b) {
      b.onclick = async function () { try { await api('noi-giao/' + b.dataset.md + '/mac-dinh', { body: {} }); veNoiGiao(); } catch (e) { baoLoi(e); } };
    });
    main.querySelectorAll('[data-xng]').forEach(function (b) {
      b.onclick = async function () {
        if (!b.dataset.chac) { b.dataset.chac = '1'; b.textContent = 'Bấm lần nữa để xoá'; return; }
        try { await api('noi-giao/' + b.dataset.xng, { method: 'DELETE' }); veNoiGiao(); } catch (e) { baoLoi(e); }
      };
    });
  }

  /* ---------- Hồ sơ & bảo mật ---------- */
  async function veHoSo() {
    var r = await Promise.all([api('ho-so'), api('phien')]), p = r[0], ph = r[1].phien;
    var nv = p.vai_tro === 'nhan_vien';
    var h = veMsg() + '<h2>Hồ sơ &amp; bảo mật</h2><p class="sub">' + (nv ? 'Bạn đang dùng tài khoản nhân viên của shop. Thông tin shop do chủ shop quản lý.' : 'Thông tin shop, mật khẩu và các máy đang đăng nhập.') + '</p>';
    h += '<div class="box"><b>Thông tin shop</b><dl class="hs" style="margin-top:12px">' +
      '<dt>Mã seller</dt><dd><b>' + esc(p.ma) + '</b> <span class="mu">(nội dung chuyển khoản: NAP ' + esc(p.ma) + ')</span></dd>' +
      '<dt>Số điện thoại đăng nhập</dt><dd>' + esc(p.sdt) + ' <span class="mu">· đổi số: nhắn xưởng qua Zalo</span></dd>' +
      '<dt>Tham gia</dt><dd>' + esc(p.tham_gia || '') + ' · ' + p.so_don + ' đơn</dd>' +
      (nv ? '<dt>Tên shop</dt><dd>' + esc(p.ten) + '</dd><dt>Sàn bán</dt><dd>' + esc(p.san_ban || '—') + '</dd><dt>Link shop</dt><dd>' + (p.link_shop ? '<a href="' + esc(p.link_shop) + '" target="_blank" rel="noopener nofollow">' + esc(p.link_shop) + '</a>' : '—') + '</dd>' +
            '<dt>Bạn</dt><dd>' + esc(p.nhan_vien.ten) + ' · ' + esc(p.nhan_vien.sdt) + ' <span class="tag t-nv">Nhân viên</span></dd>' : '') +
      '</dl>' +
      (nv ? '' : '<form id="fHs" style="margin-top:16px"><div class="row">' +
        '<label class="f">Tên shop<input name="ten" required maxlength="120" value="' + esc(p.ten) + '"></label>' +
        '<label class="f">Sàn bán (Etsy, Amazon, TikTok Shop…)<input name="san_ban" maxlength="120" value="' + esc(p.san_ban || '') + '"></label></div>' +
        '<label class="f" style="margin-top:12px">Link shop<input name="link_shop" maxlength="300" placeholder="https://www.etsy.com/shop/…" value="' + esc(p.link_shop || '') + '"></label>' +
        '<button class="btn" style="margin-top:14px">Lưu thông tin shop</button></form>') + '</div>';
    h += '<div class="box"><b>Đổi mật khẩu</b>' + (p.doi_mk_luc ? ' <span class="mu">· đổi lần cuối ' + esc(p.doi_mk_luc) + '</span>' : '') +
      '<form id="fMk" style="margin-top:12px"><input name="username" autocomplete="username" value="' + esc(nv ? p.nhan_vien.sdt : p.sdt) + '" class="hide" aria-hidden="true">' +
      '<label class="f">Mật khẩu hiện tại<input name="cu" type="password" required autocomplete="current-password"></label>' +
      '<div class="row" style="margin-top:12px"><label class="f">Mật khẩu mới (ít nhất 6 ký tự)<input name="moi" type="password" required minlength="6" autocomplete="new-password"></label>' +
      '<label class="f">Nhập lại mật khẩu mới<input name="moi_confirmation" type="password" required minlength="6" autocomplete="new-password"></label></div>' +
      '<p class="mu" style="margin-top:10px">Đổi xong, các máy khác đang đăng nhập tài khoản này sẽ bị đăng xuất; máy này giữ nguyên.</p>' +
      '<button class="btn" style="margin-top:10px">Đổi mật khẩu</button></form></div>';
    h += '<div class="box"><div class="hang" style="align-items:center"><b>Máy đang đăng nhập (' + ph.length + ')</b>' +
      (ph.length > 1 ? '<button class="btn2 btn-del" id="dxKhac">Đăng xuất mọi máy khác</button>' : '') + '</div>' +
      '<table style="margin-top:8px"><tr><th>Thiết bị</th><th>Dùng lần cuối</th><th>IP</th><th></th></tr>' + ph.map(function (x) {
        return '<tr><td><b>' + esc(x.thiet_bi) + '</b>' + (x.hien_tai ? ' <span class="tag t-md">Máy này</span>' : '') + '<div class="mu">Đăng nhập từ ' + esc(x.tu_luc || '') + '</div></td><td>' + esc(x.dung_luc || '') + '</td><td class="mu">' + esc(x.ip || '') + '</td>' +
          '<td class="num">' + (x.hien_tai ? '' : '<button class="btn2 btn-del" data-dx="' + x.id + '">Đăng xuất</button>') + '</td></tr>';
      }).join('') + '</table><p class="mu" style="margin-top:8px">Thấy máy lạ: đăng xuất máy đó rồi đổi mật khẩu.' + (nv ? '' : ' Nhân viên đăng nhập bằng tài khoản riêng, không hiện ở đây: xem và khoá ở mục <a href="#nhanvien">Nhân viên</a>.') + '</p></div>';
    main.innerHTML = h;
    if ($('fHs')) $('fHs').onsubmit = async function (ev) {
      ev.preventDefault();
      try { var j = await api('ho-so', { body: Object.fromEntries(new FormData(ev.target).entries()) }); st.me.ten = j.ten; $('whoTen').textContent = st.me.ten + ' · ' + st.me.ma; st.msg = { ok: 'Đã lưu thông tin shop.' }; veHoSo(); } catch (e) { baoLoi(e); }
    };
    $('fMk').onsubmit = async function (ev) {
      ev.preventDefault(); var fd = new FormData(ev.target);
      if (fd.get('moi') !== fd.get('moi_confirmation')) { st.msg = { err: 'Hai lần nhập mật khẩu mới chưa giống nhau.' }; return veHoSo(); }
      try {
        var j = await api('doi-mat-khau', { body: { cu: fd.get('cu'), moi: fd.get('moi'), moi_confirmation: fd.get('moi_confirmation') } });
        st.msg = { ok: 'Đã đổi mật khẩu.' + (j.dang_xuat ? ' Đã đăng xuất ' + j.dang_xuat + ' máy khác.' : '') }; veHoSo();
      } catch (e) { baoLoi(e); }
    };
    if ($('dxKhac')) $('dxKhac').onclick = async function () {
      var b = this;
      if (!b.dataset.chac) { b.dataset.chac = '1'; b.textContent = 'Bấm lần nữa để đăng xuất'; return; }
      try { var j = await api('phien/dang-xuat-khac', { body: {} }); st.msg = { ok: 'Đã đăng xuất ' + j.dang_xuat + ' máy khác.' }; veHoSo(); } catch (e) { baoLoi(e); }
    };
    main.querySelectorAll('[data-dx]').forEach(function (b) {
      b.onclick = async function () { try { await api('phien/' + b.dataset.dx, { method: 'DELETE' }); st.msg = { ok: 'Đã đăng xuất máy đó.' }; veHoSo(); } catch (e) { baoLoi(e); } };
    });
  }

  /* ---------- Nhân viên (chỉ chủ shop) ---------- */
  async function veNhanVien() {
    var r = await api('nhan-vien'), ds = r.nhan_vien;
    var h = veMsg() + '<h2>Nhân viên</h2><p class="sub">Tài khoản riêng cho nhân viên/VA: xem kho mẫu, soạn và gửi đơn (trừ vào ví của shop), xem đơn và nơi giao. <b>Không</b> xem hay nạp ví, không sửa thông tin shop, không quản lý nhân viên. Mỗi nhân viên đăng nhập bằng số điện thoại riêng ở cùng trang đăng nhập.</p>';
    h += ds.length ? ds.map(function (n) {
      return '<div class="box hang"><div><b>' + esc(n.ten) + '</b> ' + (n.hien ? '<span class="tag t-nv">Đang dùng</span>' : '<span class="tag t-khoa">Đã khoá</span>') +
        '<div class="mu">Đăng nhập bằng ' + esc(n.sdt) + ' · ' + n.so_don + ' đơn · ' + (n.dang_nhap ? 'đăng nhập lần cuối ' + esc(n.dang_nhap) : 'chưa đăng nhập') + (n.so_may ? ' · ' + n.so_may + ' máy' : '') + '</div>' +
        '<div class="hide" data-mkbox="' + n.id + '" style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap"><input type="text" data-mkmoi placeholder="Mật khẩu mới cho nhân viên (≥ 6 ký tự)" minlength="6" autocomplete="off" style="border:1.5px solid var(--bd);border-radius:10px;padding:8px 10px">' +
          '<input type="password" data-mkchu placeholder="Mật khẩu của bạn để xác nhận" autocomplete="current-password" style="border:1.5px solid var(--bd);border-radius:10px;padding:8px 10px"><button class="btn2" data-mkluu="' + n.id + '">Lưu mật khẩu</button></div></div>' +
        '<div class="nut"><button class="btn2" data-mk="' + n.id + '">Đặt lại mật khẩu</button>' +
        '<button class="btn2" data-khoa="' + n.id + '" data-hien="' + (n.hien ? 0 : 1) + '">' + (n.hien ? 'Khoá' : 'Mở khoá') + '</button>' +
        '<button class="btn2 btn-del" data-xnv="' + n.id + '">Xoá</button></div></div>';
    }).join('') : '<div class="box trong"><b>Chưa có nhân viên nào</b>Thêm tài khoản cho nhân viên ở dưới.</div>';
    h += ds.length >= r.toi_da ? '<p class="mu">Đã đủ ' + r.toi_da + ' nhân viên.</p>' :
      '<div class="box"><b>Thêm nhân viên</b><form id="fNv" style="margin-top:12px" autocomplete="off"><div class="row">' +
      '<label class="f">Tên nhân viên<input name="ten" required maxlength="120"></label>' +
      '<label class="f">Số điện thoại (dùng để đăng nhập)<input name="sdt" required maxlength="20" inputmode="tel" autocomplete="off"></label>' +
      '<label class="f">Mật khẩu (ít nhất 6 ký tự)<input name="matkhau" type="text" required minlength="6" maxlength="100" autocomplete="off"></label></div>' +
      '<label class="f" style="margin-top:12px;max-width:340px">Mật khẩu của bạn (chủ shop) để xác nhận<input name="mk_chu" type="password" required autocomplete="current-password"></label>' +
      '<p class="mu" style="margin-top:10px">Gửi cho nhân viên link ' + esc(location.origin + location.pathname) + ', số điện thoại và mật khẩu này. Nhân viên tự đổi mật khẩu sau khi đăng nhập.</p>' +
      '<button class="btn" style="margin-top:10px">Tạo tài khoản nhân viên</button></form></div>';
    main.innerHTML = h;
    if ($('fNv')) $('fNv').onsubmit = async function (ev) {
      ev.preventDefault();
      try { await api('nhan-vien', { body: Object.fromEntries(new FormData(ev.target).entries()) }); st.msg = { ok: 'Đã tạo tài khoản nhân viên.' }; veNhanVien(); } catch (e) { baoLoi(e); }
    };
    main.querySelectorAll('[data-mk]').forEach(function (b) {
      b.onclick = function () { var o = main.querySelector('[data-mkbox="' + b.dataset.mk + '"]'); o.classList.toggle('hide'); if (!o.classList.contains('hide')) o.querySelector('input').focus(); };
    });
    main.querySelectorAll('[data-mkluu]').forEach(function (b) {
      b.onclick = async function () {
        var box = b.parentElement, v = box.querySelector('[data-mkmoi]').value, mkChu = box.querySelector('[data-mkchu]').value;
        if (v.length < 6) { st.msg = { err: 'Mật khẩu tối thiểu 6 ký tự.' }; return veNhanVien(); }
        try { await api('nhan-vien/' + b.dataset.mkluu, { body: { matkhau: v, mk_chu: mkChu } }); st.msg = { ok: 'Đã đặt lại mật khẩu, nhân viên đã bị đăng xuất khỏi mọi máy.' }; veNhanVien(); } catch (e) { baoLoi(e); }
      };
    });
    main.querySelectorAll('[data-khoa]').forEach(function (b) {
      b.onclick = async function () { try { await api('nhan-vien/' + b.dataset.khoa, { body: { hien: b.dataset.hien === '1' } }); veNhanVien(); } catch (e) { baoLoi(e); } };
    });
    main.querySelectorAll('[data-xnv]').forEach(function (b) {
      b.onclick = async function () {
        if (!b.dataset.chac) { b.dataset.chac = '1'; b.textContent = 'Bấm lần nữa để xoá'; return; }
        try { var j = await api('nhan-vien/' + b.dataset.xnv, { method: 'DELETE' }); st.msg = { ok: 'Đã xoá nhân viên' + (j.giu_ten ? ' (tên vẫn hiện trên các đơn nhân viên đó đã đặt).' : '.') }; veNhanVien(); } catch (e) { baoLoi(e); }
      };
    });
  }

  window.dangXuat = async function () {
    try { await api('dang-xuat', { body: {} }); } catch (e) {}
    lsSet(TOKEN_KEY, null); st.me = null; st.mau = { chung: null, rieng: null }; st.mauLuc = {}; st.noiGiao = null; st.ngMd = null; st.viThang = ''; document.body.classList.remove('nv'); veDangNhap();
  };

  khoiDong();
})();
</script>
</body>
</html>
