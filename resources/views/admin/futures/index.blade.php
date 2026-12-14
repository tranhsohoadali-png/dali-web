<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="robots" content="noindex,nofollow">
<title>Kỷ luật Futures | DALI Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* VOICE  công cụ làm việc: bàn giao dịch, gọn, số liệu thẳng
   IDEA   tủ cầu dao an toàn: mỗi quy tắc là một đồng hồ, chạm ngưỡng thì ngắt (khóa giao dịch)
   PICTURE dải đồng hồ kỷ luật trên nền màu (xanh = được giao dịch, đỏ = đã ngắt) + đường vốn ở phần tổng kết
   COLOUR nền #F3F7EF, mực #13200B, tăng #0A9B63, giảm #E0344A, nút xanh DALI #3E8E10
   TYPE   Be Vietnam Pro (giống admin), số tabular
   LAYOUT dải trạng thái full; bảng giá | lệnh mới; lệnh mở; tổng kết; nhật ký. Dưới 1100px xếp dọc */
:root{--bg:#F3F7EF;--card:#fff;--ink:#13200B;--ink2:#56634C;--ink3:#8A9680;--line:#E2E9DA;--up:#0A9B63;--dn:#E0344A;--br:#3E8E10;--brd:#2C6A08;--warn:#B45309}
*{box-sizing:border-box;margin:0;padding:0;min-width:0}
body{background:var(--bg);color:var(--ink);font:14px/1.5 'Be Vietnam Pro',system-ui,sans-serif}
button,input,select,textarea{font:inherit;color:inherit}
.num{font-variant-numeric:tabular-nums;white-space:nowrap}
.up{color:var(--up)}.dn{color:var(--dn)}.mu{color:var(--ink3)}
.wrap{display:flex;min-height:100vh}
.main{flex:1;display:flex;flex-direction:column;overflow:visible;overflow-x:clip}
/* Máy tính: thanh mục dính trên đầu, bấm để tới mục, phím 1–6 */
.dnav{position:sticky;top:8px;z-index:40;display:flex;align-items:center;gap:2px;padding:5px;background:#ffffffeb;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);border:1px solid var(--line);border-radius:13px;box-shadow:0 4px 14px #13200B0f}
.dnav button{border:none;background:none;padding:7px 12px;border-radius:9px;font-weight:600;font-size:13px;color:var(--ink2);cursor:pointer;display:flex;align-items:center;gap:7px;white-space:nowrap}
.dnav button:hover{background:var(--bg);color:var(--ink)}
.dnav button.on{background:var(--brd);color:#fff}
.dnav kbd{font:700 10.5px/16px 'Be Vietnam Pro',sans-serif;min-width:17px;height:17px;border-radius:5px;border:1px solid currentColor;opacity:.55;text-align:center;padding:0 3px}
.dnav .dn-g{margin-left:auto;font-size:12px;color:var(--ink3);padding-right:8px;white-space:nowrap}
.dnav em{font-style:normal;font-size:11px;font-weight:800;min-width:18px;height:18px;line-height:18px;border-radius:9px;background:var(--ink);color:#fff;text-align:center;padding:0 5px}
.dnav button.on em{background:#fff;color:var(--brd)}
.in>section,.in>div>section{scroll-margin-top:74px}
@media(max-width:1100px){.dnav .dn-g{display:none}}
.topbar{background:#fff;border-bottom:1px solid var(--line);min-height:60px;padding:8px 24px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.tb-bc{font-size:11px;color:var(--ink3)}
.tb-title{font-size:20px;font-weight:800;letter-spacing:-.01em}
.tb-r{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.conn{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--ink2);white-space:nowrap}
.conn i{width:9px;height:9px;border-radius:50%;background:#C9CFC3}
.conn.ws i{background:var(--up);box-shadow:0 0 0 3px #0A9B6326}.conn.rest i{background:#E8A317}.conn.loi i{background:var(--dn)}
.cnt{flex:1;padding:20px 24px 60px}
.in{max-width:1240px;margin:0 auto;display:grid;gap:18px}
.btn{border:none;border-radius:10px;padding:10px 16px;font-weight:700;cursor:pointer;background:var(--br);color:#fff;min-height:40px}
.btn:hover{background:var(--brd)}.btn:focus-visible,.ghost:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:2px solid var(--br);outline-offset:2px}
.btn[disabled]{opacity:.45;cursor:not-allowed}
.btn.red{background:#fff;color:var(--dn);border:1.5px solid var(--dn)}.btn.red:hover{background:#FFF1F3}
.btn.danger{background:var(--dn)}.btn.danger:hover{background:#B9233A}
.ghost{border:1px solid var(--line);background:#fff;border-radius:9px;padding:7px 12px;font-weight:600;font-size:13px;cursor:pointer;min-height:36px}
.ghost:hover{border-color:var(--br);color:var(--brd)}
.ghost.sm{padding:4px 9px;min-height:30px;font-size:12px}
.card{background:var(--card);border:1px solid var(--line);border-radius:14px}
.ch{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:14px 18px;border-bottom:1px solid var(--line)}
.ct{font-size:16px;font-weight:800}
.cs{font-size:12px;color:var(--ink3)}
.pad{padding:16px 18px}
/* ── Dải cầu dao ── */
.panel{border-radius:16px;color:#fff;background:#123D06;padding:18px 20px;display:grid;gap:16px;transition:background .4s}
.panel.khoa{background:#5E0B17}
.st{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.st-b{font-size:24px;font-weight:800;letter-spacing:-.01em;line-height:1.1}
.st-l{display:flex;flex-direction:column;gap:3px;font-size:13px;color:#ffffffd0}
.st-l b{color:#fff}
.cho{font-size:12px;background:#ffffff1f;border-radius:8px;padding:6px 10px;color:#fff}
.meters{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px}
.mt{background:#ffffff14;border-radius:12px;padding:12px 14px;display:grid;gap:6px}
.mt-k{font-size:12px;color:#ffffffb8}
.mt-v{font-size:22px;font-weight:800;line-height:1.1}
.mt-s{font-size:12px;color:#ffffffa8}
.bar{height:7px;border-radius:9px;background:#ffffff26;overflow:hidden}
.bar i{display:block;height:100%;border-radius:9px;background:#9BE15D;transition:width .3s}
.bar i.ho{background:#FFC24B}.bar i.ng{background:#FF6B7D}
.panel .up{color:#7DF0B4}.panel .dn{color:#FFB0BA}
/* ── Lưới chính ── */
.g2{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:18px;align-items:start}
table{width:100%;border-collapse:collapse}
th{font-size:12px;font-weight:600;color:var(--ink3);text-align:left;padding:8px 10px;border-bottom:1px solid var(--line);white-space:nowrap}
td{padding:9px 10px;border-bottom:1px solid #EEF2EA;vertical-align:middle}
th.r,td.r{text-align:right}
tbody tr:last-child td{border-bottom:none}
.scroll{overflow-x:auto}
.card table.fit{min-width:0}
.pg tbody tr{cursor:pointer}.pg tbody tr:hover{background:#F6FAF2}
.pg tr.chon{background:#EEF7E6}
.sym{font-weight:800}.sym small{font-weight:500;color:var(--ink3);margin-left:3px}
.px{font-weight:700;font-size:15px;transition:color .6s}
.f-up{animation:fu .7s}.f-dn{animation:fd .7s}
@keyframes fu{from{background:#0A9B6322}}@keyframes fd{from{background:#E0344A22}}
.x{border:none;background:none;color:var(--ink3);cursor:pointer;font-size:16px;width:28px;height:28px;border-radius:6px}.x:hover{background:#FFF1F3;color:var(--dn)}
.add{display:flex;gap:8px;padding:12px 18px;border-top:1px solid var(--line)}
input,select,textarea{border:1px solid #CFD9C6;border-radius:9px;padding:9px 11px;font-size:16px;background:#fff;width:100%;min-height:42px}
textarea{min-height:80px;resize:vertical}
label.f{display:grid;gap:4px;font-size:12px;font-weight:600;color:var(--ink2)}
.fg{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 12px;align-items:end}
.fg .full{grid-column:1/-1}
.seg{display:grid;grid-template-columns:1fr 1fr;border:1px solid #CFD9C6;border-radius:10px;overflow:hidden;min-height:42px}
.seg button{border:none;background:#fff;font-weight:800;cursor:pointer}
.seg button.on[data-h=long]{background:var(--up);color:#fff}.seg button.on[data-h=short]{background:var(--dn);color:#fff}
.seg button.on[data-l=nap]{background:var(--up);color:#fff}.seg button.on[data-l=rut]{background:var(--dn);color:#fff}
.inl{display:flex;gap:6px}.inl input{flex:1}
.kq{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1px;background:var(--line);border:1px solid var(--line);border-radius:12px;overflow:hidden;margin:14px 0}
.kq>div{background:#FAFCF8;padding:10px 12px;display:grid;gap:2px}
.kq .k{font-size:12px;color:var(--ink3)}.kq .v{font-size:16px;font-weight:800}
.kq .big{grid-column:1/-1;background:#fff}.kq .big .v{font-size:clamp(20px,6vw,28px);letter-spacing:-.01em;white-space:normal}
.ckl{display:grid;gap:6px;margin:12px 0}
.ck{display:flex;gap:10px;align-items:flex-start;font-size:14px;cursor:pointer;padding:6px 8px;border-radius:8px}
.ck:hover{background:#F6FAF2}
.ck input{width:18px;height:18px;min-height:0;margin-top:2px;flex:none;accent-color:var(--br)}
.gate{border-radius:10px;padding:10px 12px;font-size:13px;margin:12px 0;display:grid;gap:4px}
.atr{border:1px solid var(--line);border-radius:12px;padding:10px 12px;margin:0 0 12px;display:grid;gap:8px;background:#FAFCF8}
.atr-h,.atr-b{display:flex;align-items:center;gap:6px;flex-wrap:wrap}.atr-h>.k,.atr-b>.k{font-size:12px;color:var(--ink3);margin-right:auto}
.tabs.sm button{min-height:30px;padding:4px 11px;font-size:12px}
.atr-v{font-size:14px;line-height:1.45}.atr-v .dn{color:var(--dn);font-weight:700}
.atr .ghost.sm{min-height:32px;padding:4px 10px;font-size:12px}
.cb{display:grid;gap:6px;margin:0 0 12px}.cb-t{font-size:13px;font-weight:800}.cb-t .mu{font-weight:500}
.cb-i{font-size:13px;line-height:1.45;padding:8px 10px;border-radius:10px;border-left:4px solid}
.cb-i.do{background:#FFF0F2;border-color:var(--dn);color:#7A1424}.cb-i.vang{background:#FFF7E6;border-color:#F59E0B;color:#6B4205}.cb-i.xanh{background:#E7F6EE;border-color:var(--up);color:#064E33}
.pt{display:grid;gap:10px}
.pt-ket{border-radius:12px;padding:12px 14px;font-size:14px;line-height:1.5;border-left:4px solid}
.pt-ket.xanh{background:#E7F6EE;border-color:var(--up);color:#064E33}.pt-ket.do{background:#FFF0F2;border-color:var(--dn);color:#7A1424}.pt-ket.vang{background:#FFF7E6;border-color:#F59E0B;color:#6B4205}.pt-ket.xam{background:#F3F5F0;border-color:var(--ink3);color:var(--ink2)}
.kpis.pt3{grid-template-columns:repeat(3,minmax(0,1fr));margin-top:0}
.pt-r{display:grid;grid-template-columns:minmax(0,1fr) 3em 3.6em 4.8em 5.8em;gap:6px;align-items:center;font-size:13px;padding:7px 4px;border-bottom:1px solid var(--line)}
.pt-r>span:not(:first-child){text-align:right}.pt-h{font-size:11px;color:var(--ink3);font-weight:700}
.pt-r.it{color:var(--ink3)}.pt-r i{font-style:normal;font-size:11px;color:var(--ink3)}.pt-r.on{background:#F3F8EC;font-weight:700;border-radius:8px}
.pt-y{font-size:13px;color:var(--ink2);line-height:1.5}
/* Mô phỏng lệnh */
.lb{font-size:12px;font-weight:600;color:var(--ink2);margin-bottom:4px;display:block}
.kq .v small{display:block;font-size:11px;font-weight:600;color:var(--ink3);margin-top:1px;white-space:normal}.kq .rong{grid-column:1/-1}
.mp-r{display:grid;grid-template-columns:minmax(0,1fr) 6.4em 5.2em 4.2em 4.6em;gap:6px;align-items:center;font-size:13px;padding:7px 4px;border-bottom:1px solid var(--line)}
.mp-r>span:not(:first-child){text-align:right}.mp-r.tl{background:#FFF0F2;border-radius:8px}.mp-r.mk{font-weight:700}.mp-kb{margin:6px 0 4px}
.mp-foot{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-top:12px}.mp-foot .btn{min-height:44px}.mp-foot a.ghost{text-decoration:none;color:var(--ink);display:inline-flex;align-items:center}
.dm{display:grid;margin-top:6px;border-top:1px solid var(--line)}.dm>div{display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:10px;align-items:center;padding:9px 2px;border-bottom:1px solid var(--line);font-size:13px}
.dm small{display:block;color:var(--ink3);font-size:12px}.dm .num{text-align:right;font-weight:700}.dm .x{width:32px;height:32px}
.mp-cv{position:relative;border-bottom:1px solid var(--line)}#mpCv{display:block;width:100%;height:340px;cursor:crosshair}
.mp-ng{font-size:12px;font-weight:700;padding:6px 14px 0}.mp-ng:empty{display:none}.mp-ng span{white-space:nowrap}
.mp-cham{display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:8px 14px}.mp-cham .k{font-size:12px;color:var(--ink3);margin-right:auto}
.mp-gia{display:grid}.mp-gia .h,.mp-gia button{display:grid;grid-template-columns:minmax(0,1fr) 7.5em 5em 5.5em;gap:8px;align-items:center;padding:10px 16px;border:0;border-bottom:1px solid var(--line);background:#fff;text-align:left;font:inherit;font-size:14px;color:var(--ink)}
.mp-gia .h{font-size:11px;font-weight:700;color:var(--ink3);padding:8px 16px}.mp-gia button{cursor:pointer}.mp-gia button:hover{background:#F6FAF2}.mp-gia button.on{background:#EEF7E6}
.mp-gia span{text-align:right}.mp-gia .h span:first-child{text-align:left}.mp-gia b{font-weight:800}
.g-sim>#cSimGia{position:sticky;top:66px}
.mp-ac{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:12px}.mp-ac .cs{flex:1 1 220px;line-height:1.45}.mp-ac .btn{min-height:42px}
.dg{border:1px solid var(--line);border-radius:14px;padding:12px 14px;margin:14px 0 12px;display:grid;gap:10px;background:#FAFCF8}.dg:empty{display:none}
.dg-h{display:flex;align-items:center;gap:12px}.dg-h b{display:block;font-size:17px;font-weight:800}.dg-h span{font-size:12px;color:var(--ink3)}
.dg-d{width:52px;height:52px;border-radius:50%;display:grid;place-items:center;font:800 19px/1 'Be Vietnam Pro',sans-serif;color:#fff;background:var(--ink3);flex:none}
.dg-d.xanh{background:var(--up)}.dg-d.vang{background:#D97706}.dg-d.do{background:var(--dn)}
.dg ul{list-style:none;margin:0;padding:0;display:grid;gap:7px}
.dg li{display:flex;align-items:center;gap:6px 10px;flex-wrap:wrap;font-size:13px;line-height:1.45;padding-left:16px;position:relative}.dg li>span{flex:1 1 220px;min-width:0}
.dg li::before{content:'';position:absolute;left:3px;top:.55em;width:7px;height:7px;border-radius:50%;background:var(--ink3)}.dg li.do::before{background:var(--dn)}.dg li.vang::before{background:#F59E0B}.dg li.xanh::before{background:var(--up)}
.dg-gy{font-size:12px;color:var(--ink2);background:#EEF7E6;border-radius:10px;padding:8px 10px;line-height:1.5}
.mp-key{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1px;background:var(--line);border:1px solid var(--line);border-radius:12px;overflow:hidden;margin:0 0 12px}
.mp-key>div{background:#fff;padding:10px 12px;display:grid;gap:2px;align-content:start}.mp-key .k{font-size:12px;color:var(--ink3)}.mp-key .v{font-size:20px;font-weight:800;letter-spacing:-.01em;font-variant-numeric:tabular-nums}.mp-key .s{font-size:11.5px;color:var(--ink3);line-height:1.35}.mp-key .rong{grid-column:1/-1}
.dg.ai{background:#F5F7FF;border-color:#D9E0F7}.dg.ai.cu>*:not(.ai-cu){opacity:.55}.dg ol{margin:0;padding:0;list-style:none;display:grid;gap:7px;counter-reset:n}.dg ol li{padding-left:24px}.dg ol li::before{counter-increment:n;content:counter(n);width:17px;height:17px;left:0;top:.12em;background:#4F6BED;color:#fff;font:800 10px/17px 'Be Vietnam Pro',sans-serif;text-align:center}
.ai-t{font-weight:800;font-size:12px;color:var(--ink3);text-transform:uppercase;letter-spacing:.04em}.ai-p{font-size:13.5px;line-height:1.55;margin:0}.ai-ft{font-size:11.5px;color:var(--ink3);line-height:1.45}
.ai-cu{font-size:12.5px;font-weight:700;color:#B45309;background:#FFF7E6;border-radius:9px;padding:7px 10px;display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.ai-dang{display:flex;gap:10px;align-items:center;font-size:13px;color:var(--ink2)}.ai-quay{width:16px;height:16px;border:2px solid #D9E0F7;border-top-color:#4F6BED;border-radius:50%;animation:quay 1s linear infinite;flex:none}@keyframes quay{to{transform:rotate(360deg)}}
.ai-loi{font-size:13px;line-height:1.5;color:var(--dn)}.ai-loi a{font-weight:700}
.dg.vv{background:#F7FAFF;border-color:#D9E0F7}.vv-h b{display:block;font-size:16px;font-weight:800}.vv-h span{font-size:12.5px;color:var(--ink2);line-height:1.45;display:block;margin-top:2px}
.vv-bien{font-size:12.5px;color:var(--ink2);line-height:1.45}.vv-ds{display:grid;gap:7px}
.vv-r{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:2px 10px;padding:9px 11px;border:1px solid var(--line);border-radius:11px;background:#fff;font-size:12.5px;line-height:1.45}
.vv-r.on{border-color:#4F6BED;box-shadow:inset 0 0 0 1px #4F6BED}.vv-r>button{grid-column:2;grid-row:1/span 3;align-self:center}
.vv-t b{font-size:13.5px}.vv-t small{color:var(--ink3);margin-left:6px}.vv-tag{display:inline-block;background:#4F6BED;color:#fff;font-size:10.5px;font-weight:800;border-radius:6px;padding:1px 6px;margin-left:6px;vertical-align:1px}.vv-so{color:var(--ink2);font-variant-numeric:tabular-nums}.vv-so b{color:var(--ink)}.vv-so b.up{color:var(--up)}.vv-so b.dn{color:var(--dn)}
.ai-vao{background:#fff;border:1px solid #4F6BED;border-radius:11px;padding:9px 11px;display:grid;grid-template-columns:minmax(0,1fr) auto;gap:3px 10px;font-size:13px;line-height:1.45}.ai-vao>button{grid-column:2;grid-row:1/span 2;align-self:center}.ai-vao b{font-size:14px}
.mp-dt{border-top:1px solid var(--line);padding:8px 0}.mp-dt summary{cursor:pointer;font-weight:800;font-size:14px;padding:4px 0;list-style:none}.mp-dt summary::-webkit-details-marker{display:none}.mp-dt summary::after{content:' ▾';color:var(--ink3)}.mp-dt[open] summary::after{content:' ▴'}.mp-dt .kq{margin:8px 0 4px}
.lq-tom{display:flex;align-items:center;gap:10px;width:100%;padding:10px 16px;border:0;border-bottom:1px solid var(--line);background:#FBF9FF;font:inherit;font-size:13px;color:var(--ink2);cursor:pointer;text-align:left}.lq-tom b{font-weight:800;color:var(--ink);margin-right:auto}.lq-tom:hover{background:#F3EEFF}
#mpLq{padding:12px 16px 16px;display:grid;gap:12px}.lq-c1,.lq-c2{display:grid;gap:10px;align-content:start;min-width:0}.lq-cho{font-size:13px;color:var(--ink3);padding:2px 0 4px}
@media(min-width:900px){#mpLq{grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:14px 26px}.lq-ft{grid-column:1/-1}}
.lq-k{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1px;background:var(--line);border:1px solid var(--line);border-radius:12px;overflow:hidden}
.lq-k>div{background:#fff;padding:9px 11px;display:grid;gap:2px;align-content:start;min-width:0}.lq-k .k{font-size:11.5px;color:var(--ink3)}.lq-k .v{font-size:17px;font-weight:800;font-variant-numeric:tabular-nums}.lq-k .s{font-size:11.5px;color:var(--ink3);line-height:1.4}
.lq-bar{display:block;height:5px;border-radius:3px;background:var(--dn);overflow:hidden;margin:3px 0 4px}.lq-bar i{display:block;height:100%;background:var(--up)}.lq-sp{display:block;width:100%;height:22px;margin-top:4px}
.lq-doc{list-style:none;margin:0;padding:0;display:grid;gap:6px}.lq-doc li{font-size:12.5px;line-height:1.45;padding-left:15px;position:relative}.lq-doc li::before{content:'';position:absolute;left:2px;top:.5em;width:6px;height:6px;border-radius:50%;background:var(--ink3)}.lq-doc li.vang::before{background:#F59E0B}
.lq-t{font-weight:800;font-size:12px;color:var(--ink3);text-transform:uppercase;letter-spacing:.04em;margin-top:2px}.lq-t small{text-transform:none;letter-spacing:0;font-weight:600;margin-left:4px}
.lq-v{display:grid;grid-template-columns:1fr 1fr;gap:10px}.lq-vh{font-size:12px;font-weight:800;margin-bottom:4px}.lq-vh.tr,.lq-tr{color:#6D28D9}.lq-vh.du,.lq-du{color:#C2410C}
.lq-r{position:relative;display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:6px;align-items:center;font-size:12.5px;padding:5px 7px;border-radius:8px;overflow:hidden;font-variant-numeric:tabular-nums;margin-bottom:2px}
.lq-r>span{position:relative;z-index:1}.lq-r>i{position:absolute;left:0;top:0;bottom:0;border-radius:8px}.lq-r.tr>i{background:rgba(124,58,237,.13)}.lq-r.du>i{background:rgba(234,88,12,.14)}
.lq-0{font-size:12.5px}.lq-cg{font-size:12.5px;color:var(--ink2);line-height:1.5}
.lq-ds{display:grid;gap:3px}.lq-ds>div{display:grid;grid-template-columns:3.4em 3.4em minmax(0,1fr) auto;gap:8px;font-size:12.5px;font-variant-numeric:tabular-nums}
#mpLqBtn.on{background:#F3EEFF;border-color:#C4B5FD;color:#5B21B6}
@media(max-width:560px){.lq-v{grid-template-columns:1fr}}
@media(max-width:560px){.mp-key{grid-template-columns:repeat(2,minmax(0,1fr))}.mp-key .v{font-size:18px}}
@media(max-width:1100px){.g-sim>#cSimGia{order:-1;position:static}}
.qd ul{list-style:none;margin:8px 0 0;padding:0;display:grid;gap:6px}.qd li{font-size:13px;line-height:1.45;padding-left:16px;position:relative}
.qd li::before{content:'';position:absolute;left:3px;top:.5em;width:7px;height:7px;border-radius:50%;background:var(--ink3)}.qd li.do::before{background:var(--dn)}.qd li.vang::before{background:#F59E0B}.qd li.xanh::before{background:var(--up)}
.qd-h{display:flex;align-items:center;gap:8px 12px;flex-wrap:wrap}.qd-b{font-weight:800;font-size:12px;letter-spacing:.03em;text-transform:uppercase;padding:5px 11px;border-radius:20px;color:#fff;background:var(--ink3)}
.qd-b.xanh{background:var(--up)}.qd-b.vang{background:#D97706}.qd-b.do{background:var(--dn)}.qd-r{font-size:14px;color:var(--ink)}.qd-r b{font-size:17px}.qd-r .mu{font-size:12px}
.hd{display:grid;gap:8px}.hd-i{display:grid;grid-template-columns:24px minmax(0,1fr) auto;gap:10px;align-items:start;padding:10px 12px;border:1px solid var(--line);border-left:4px solid var(--ink3);border-radius:12px;background:#fff}
.hd-i.do{border-left-color:var(--dn)}.hd-i.vang{border-left-color:#F59E0B}.hd-i.xanh{border-left-color:var(--up)}
.hd-n{width:24px;height:24px;border-radius:50%;background:var(--ink);color:#fff;font:800 12px/24px 'Be Vietnam Pro',sans-serif;text-align:center}.hd-t{font-weight:800;font-size:14px}.hd-s{font-size:13px;color:var(--ink2);line-height:1.5;margin-top:2px}.hd-i>.ghost{white-space:nowrap}
.tien{height:6px;border-radius:4px;background:#00000014;overflow:hidden;margin:8px 0 3px}.tien i{display:block;height:100%;background:currentColor;opacity:.7}
@media(max-width:560px){.hd-i{grid-template-columns:24px minmax(0,1fr)}.hd-i>.ghost{grid-column:2;justify-self:start}}
.pt-r.mc{grid-template-columns:minmax(0,1fr) repeat(4,4.4em)}
.tabs.cuon{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;-webkit-overflow-scrolling:touch}.tabs.cuon::-webkit-scrollbar{display:none}.tabs.cuon button{flex:none}
.gate.ok{background:#E7F6EE;color:#075F3D;font-weight:700}
.gate.bad{background:#FFF0F2;color:#9F1B2E}
.gate.bad li{margin-left:18px}
.foot{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.tag{display:inline-block;font-size:11px;font-weight:700;padding:2px 7px;border-radius:20px;white-space:nowrap}
.tag.long{background:#E2F5EC;color:#07734A}.tag.short{background:#FDE7EA;color:#B21F35}
.tag.vp{background:#FFF3E0;color:var(--warn)}.tag.okk{background:#E7F6EE;color:#075F3D}
.empty{padding:26px;text-align:center;color:var(--ink3)}
/* ── Tổng kết ── */
.tabs{display:flex;gap:4px;flex-wrap:wrap}
.tabs button{border:1px solid var(--line);background:#fff;border-radius:20px;padding:6px 13px;font-size:13px;font-weight:600;cursor:pointer;min-height:34px}
.tabs button.on{background:var(--ink);color:#fff;border-color:var(--ink)}
.head{font-size:22px;font-weight:800;letter-spacing:-.01em;line-height:1.2;padding:16px 18px 0}
.kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1px;background:var(--line);border-block:1px solid var(--line);margin-top:14px}
.kpis>div{background:#fff;padding:12px 18px;display:grid;gap:2px}
.kpis .k{font-size:12px;color:var(--ink3)}.kpis .v{font-size:20px;font-weight:800}.kpis .s{font-size:12px;color:var(--ink2)}
.tk{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:0}
.tk>section{padding:16px 18px;display:grid;gap:10px;align-content:start}
.tk>section+section{border-left:1px solid var(--line)}
.h3{font-size:14px;font-weight:800}
.sym-k{margin-top:6px}.sym-k[hidden],.sx[hidden]{display:none!important}
/* Khối thu gọn được (nhớ trạng thái trên máy này) */
details.gp>summary{cursor:pointer;list-style:none;display:flex;align-items:center;gap:8px;user-select:none;-webkit-user-select:none}
details.gp>summary::-webkit-details-marker{display:none}
details.gp>summary::after{content:'';width:7px;height:7px;border-right:2px solid var(--ink3);border-bottom:2px solid var(--ink3);transform:rotate(45deg);margin-top:-4px;flex:none}
details.gp[open]>summary::after{transform:rotate(225deg);margin-top:3px}
details.gp>summary small{font-weight:600;color:var(--ink3);font-size:12px}
details.gp:not([open]){margin-bottom:4px}
/* Setup hay dùng */
.sx{display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin-top:-4px}.sx>span{font-size:12px;color:var(--ink3)}
.sx button{border:1px solid var(--line);background:#fff;border-radius:999px;padding:5px 11px;font-size:12.5px;font-weight:600;cursor:pointer;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.sx button:hover{border-color:var(--br)}.sx button small{font-weight:800;margin-left:6px}
/* Nhật ký: dòng ngày */
#tNk tr.nk-ng td{background:var(--bg);padding:7px 14px;font-size:12.5px;color:var(--ink2)}
.nk-ng-i{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap}.nk-ng-i>b{color:var(--ink);text-transform:capitalize}
.fig{position:relative;height:300px}
.fig svg{position:absolute;inset:0;width:100%;height:100%}
svg text{font:12px 'Be Vietnam Pro',sans-serif;fill:var(--ink3)}
.rows{display:grid;gap:6px}
.rw{display:grid;grid-template-columns:5.2em minmax(0,1fr) 6.5em;gap:8px;align-items:center;font-size:13px}
.rw .lb{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.zb{display:grid;grid-template-columns:1fr 1fr;height:14px}
.zb>span{display:flex}.zb>span:first-child{justify-content:flex-end;border-right:1px solid #C9D3BF}
.zb i{display:block;height:100%}.zb i.p{background:var(--up);border-radius:0 3px 3px 0}.zb i.n{background:var(--dn);border-radius:3px 0 0 3px}
.kl2{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.kl2>div{border-radius:12px;padding:12px;display:grid;gap:2px}
.kl2 .a{background:#E7F6EE}.kl2 .b{background:#FFF0F2}
.kl2 .v{font-size:18px;font-weight:800}
.note{font-size:13px;color:var(--ink2)}
.facts{list-style:none;display:grid;gap:8px}
.facts li{font-size:14px;padding-left:16px;position:relative}
.facts li::before{content:'';position:absolute;left:2px;top:.62em;width:6px;height:6px;border-radius:50%;background:var(--br)}
.facts li.canh::before{background:var(--dn)}
.lt-w{max-height:340px;overflow:auto;border:1px solid var(--line);border-radius:10px}
.lt th{position:sticky;top:0;background:#fff}
.lt td{font-size:13px;padding:7px 10px}
.lt tr.nay td{background:#EEF7E6;font-weight:700}
.lt tr.sau td{color:var(--ink3)}
details.ds>summary{cursor:pointer;font-weight:700;padding:14px 18px;border-top:1px solid var(--line);list-style-position:inside}
.err{color:var(--dn);font-size:13px}
/* ── Nhật ký ── */
.flt{display:flex;gap:8px;flex-wrap:wrap}
.flt input,.flt select{width:auto;min-height:36px;font-size:14px;padding:6px 10px}
.nk td{font-size:13px}
.more{padding:12px;text-align:center}
/* ── Hộp thoại ── */
dialog{border:none;border-radius:16px;padding:0;width:min(560px,calc(100vw - 24px));max-height:calc(100vh - 24px);box-shadow:0 20px 60px #0004}
dialog::backdrop{background:#0b140699}
dialog form{display:grid;gap:12px;padding:18px 20px}
.dh{display:flex;justify-content:space-between;align-items:center}
.dt{font-size:18px;font-weight:800}
.prev{background:#F6FAF2;border-radius:10px;padding:10px 12px;font-size:14px}
.nr{display:grid;grid-template-columns:6.5em minmax(0,1fr) auto;gap:8px;align-items:center;font-size:13px;padding:7px 0;border-bottom:1px solid var(--line)}
.nr .num{font-weight:800;font-size:14px}.nr .ghost.sm{min-height:32px;padding:4px 10px;font-size:12px}
#nDs{display:grid;gap:2px;margin-top:6px}
.prev b{font-size:20px}
.chk2{display:grid;gap:4px}
.toast{position:fixed;left:50%;bottom:24px;transform:translate(-50%,120px);visibility:hidden;background:var(--ink);color:#fff;padding:11px 18px;border-radius:30px;font-weight:600;font-size:13px;z-index:9999;transition:transform .25s;max-width:calc(100vw - 32px)}
.toast.on{transform:translate(-50%,0);visibility:visible}.toast.loi{background:var(--dn)}
.cd{font-size:30px;font-weight:800;text-align:center}
@media(max-width:1100px){.g2,.tk{grid-template-columns:minmax(0,1fr)}.tk>section+section{border-left:none;border-top:1px solid var(--line)}.meters{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:820px){.cnt{padding:14px 12px 60px}.kpis,.kpis.pt3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.meters{grid-template-columns:repeat(2,minmax(0,1fr))}.mt-v{font-size:18px}.kq{grid-template-columns:repeat(2,minmax(0,1fr))}td,th{padding:7px 6px}.hide-s{display:none}.st-b{font-size:20px}}
@media(max-width:360px){.fg{grid-template-columns:minmax(0,1fr)}}
.bnb{display:grid;gap:10px}.bnb ol{margin:0;padding-left:20px;display:grid;gap:6px;font-size:14px;color:var(--ink2)}.bnb ol b{color:var(--ink)}
.bn-tk{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}.bn-tk>div{background:#F6FAF2;border-radius:10px;padding:8px 10px;font-size:12px;color:var(--ink3)}.bn-tk b{display:block;font-size:20px;color:var(--ink)}
.bn-ds{display:grid;max-height:36vh;overflow:auto;border-top:1px solid var(--line)}.bn-ds>div{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:2px 10px;padding:8px 2px;border-bottom:1px solid var(--line);font-size:13px}.bn-ds .mu{font-size:12px;grid-column:1/-1}
.bn-h{font-size:13px;font-weight:800;margin-top:2px}details.bn-kt>summary{cursor:pointer;padding:4px 0}details.bn-kt[open]>summary{margin-bottom:6px}.bn-loi{background:#FDE7EA;color:#8A1C2B;border-radius:10px;padding:10px 12px;font-size:13px}.bn-ok{background:#E7F6EE;color:#075F3D;border-radius:10px;padding:10px 12px;font-size:13px}
.bn-tt{display:grid;gap:4px;font-size:14px}.bn-tt .mu{font-size:12px}.bn-ip{display:inline-flex;gap:6px;align-items:center;flex-wrap:wrap}.bn-ip code{font-weight:800;color:var(--ink);background:#F3F4F1;padding:2px 6px;border-radius:6px}
#bBn.loi{color:var(--dn);border-color:var(--dn)}.bn-chay{font-size:13px;color:var(--ink2)}.bn-chay[hidden]{display:none}
/* ── Điện thoại (≤820px): thanh trên đổi màu theo trạng thái, 5 tab dưới đáy, lệnh dạng thẻ, hộp thoại trượt từ dưới ── */
.mst,.bnav,.l-ngan{display:none}
@media(max-width:820px){.dnav{display:none}}
button,a,label,input,select,textarea,summary{touch-action:manipulation;-webkit-tap-highlight-color:transparent}
.inl .pm{flex:none;min-width:46px;font-size:17px;font-weight:800}
.klq{font-size:12px;font-weight:500;color:var(--ink3);min-height:1.2em}.klq b{color:var(--ink);font-weight:700}.klq b.dn{color:var(--dn)}
.lk{background:none;border:0;text-align:left;padding:6px 0 2px;font:inherit;font-weight:700;color:var(--brd);cursor:pointer;text-decoration:underline;text-underline-offset:2px}#meters .lk{color:#D9F99D}
.mt.bam{cursor:pointer;transition:background .15s}.mt.bam:hover{background:#ffffff22}.mt.bam:focus-visible{outline:2px solid #D9F99D;outline-offset:2px}.mt-k i{font-style:normal;color:#D9F99D;font-weight:800;margin-left:3px}
.bk{display:grid;gap:7px;margin:2px 0 12px}.bk>div{display:flex;justify-content:space-between;align-items:baseline;gap:12px;font-size:14px}.bk>div>span:first-child{color:var(--ink2);flex:1 1 0;min-width:0}.bk>div>:last-child{flex:none;text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}.bk .tong{border-top:1px solid var(--line);padding-top:8px;font-weight:800}.bk .tong>span:first-child{color:var(--ink)}.bk small{display:block;font-size:12px;color:var(--ink3);font-weight:500;white-space:normal}
td.a-pnl[data-lai]{cursor:pointer}td.a-pnl .fd{display:block;font-size:11px;color:var(--ink3);white-space:nowrap}td.a-pnl .xct{display:block;font-size:11px;font-weight:700;color:var(--brd)}
.pl{display:grid;margin:0 0 12px;max-height:44vh;overflow:auto;border-top:1px solid var(--line)}.pl>div{display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:10px;align-items:center;padding:8px 2px;border-bottom:1px solid var(--line);font-size:14px}.pl .mu{font-size:12px}.pl .bo{opacity:.55}
.pl[hidden]{display:none}.nguon{display:inline-block;font-size:11px;font-weight:700;padding:1px 7px;border-radius:20px;background:#EEF4E8;color:var(--ink2);margin-left:4px}.nguon.bn{background:#FEF3C7;color:#92400E}
.chi-the{display:none}.kl2d{display:block;font-size:12px;color:var(--ink3)}
@media(max-width:820px){
  :root{--nav:60px;--sb:env(safe-area-inset-bottom)}
  body:has(dialog[open]){overflow:hidden}
  .main{overflow:visible;overflow-x:clip}
  .main .topbar{position:sticky;top:0;z-index:60;background:#123D06;color:#fff;border:none;min-height:0;padding:calc(8px + env(safe-area-inset-top)) 12px 8px 60px!important;flex-wrap:nowrap!important;gap:8px;transition:background .4s}
  .main .topbar.khoa{background:#5E0B17}
  .tb-l{flex:1;min-width:0}
  .tb-bc{display:none}
  .tb-title{display:none}
  .mst{display:grid;line-height:1.3;cursor:pointer;min-height:40px;align-content:center}
  .mst i{font-style:normal}.mst b{font-size:15px;font-weight:800;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .mst span{font-size:12.5px;color:#ffffffc8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.mst .up{color:#7DF0B4}.mst .dn{color:#FFB0BA}
  .conn span{display:none}.conn i{width:11px;height:11px;box-shadow:0 0 0 2px #ffffff40!important}
  .topbar .ghost{background:#ffffff1c;border-color:#ffffff38;color:#fff;min-height:38px}
  .l-dai{display:none}.l-ngan{display:inline}
  #adminHamb{top:calc(9px + env(safe-area-inset-top))!important}
  .main .cnt{overflow:visible;padding:12px max(12px,env(safe-area-inset-right)) calc(var(--nav) + 28px + var(--sb)) max(12px,env(safe-area-inset-left))!important}
  .in{gap:12px}
  .g2{display:contents}
  #cMo{order:1}#panel{order:2}#cGia{order:3}
  #cMo.rong{display:none}#cLenh{order:4}#cTk{order:5}#cPt{order:5}#daiHan{order:6}#cNk{order:7}#cSimGia{order:8}#cSim{order:9}
  #mpCv{height:250px}
  .mp-gia{display:flex;gap:8px;overflow-x:auto;padding:10px 12px;scroll-snap-type:x proximity}.mp-gia .h{display:none}
  .mp-gia button{flex:none;grid-template-columns:auto;gap:1px;min-width:112px;padding:8px 11px;border:1px solid var(--line);border-radius:12px;scroll-snap-align:start}
  .mp-gia span{text-align:left;font-size:12px}.mp-gia span[data-k=c]{font-size:15px;font-weight:700}.mp-gia .mg-f{display:none}
  .mp-r{grid-template-columns:minmax(0,1fr) 5.6em 4.8em 3.8em 4.2em;font-size:12.5px;gap:4px}
  .mp-foot .btn{flex:1 1 100%}.mp-foot .ghost{flex:1;justify-content:center;min-height:44px}
  .v-an{display:none!important}
  /* Tab dưới đáy */
  .bnav{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));position:fixed;left:0;right:0;bottom:0;z-index:70;background:#fff;border-top:1px solid var(--line);padding:0 env(safe-area-inset-right) var(--sb) env(safe-area-inset-left);box-shadow:0 -6px 20px #13200B12}
  .bnav button{border:none;background:none;height:var(--nav);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;font-size:11px;font-weight:600;color:var(--ink3);position:relative;cursor:pointer;white-space:nowrap}
  .bnav svg{width:22px;height:22px}
  .bnav button.on{color:var(--brd);font-weight:800}
  .bnav button.on::before{content:'';position:absolute;top:0;left:26%;right:26%;height:3px;border-radius:0 0 3px 3px;background:var(--br)}
  .bnav em{position:absolute;top:5px;left:calc(50% + 5px);min-width:18px;height:18px;padding:0 5px;border-radius:9px;background:var(--ink);color:#fff;font:800 11px/18px 'Be Vietnam Pro',sans-serif;font-style:normal}
  .bnav .kd{position:absolute;top:8px;left:calc(50% + 8px);width:10px;height:10px;border-radius:50%;background:var(--dn);box-shadow:0 0 0 2px #fff}
  #dali-pwa-dock{display:none!important}
  .toast{top:calc(64px + env(safe-area-inset-top));bottom:auto;transform:translate(-50%,-160px)}.toast.on{transform:translate(-50%,0)}
  /* Dải cầu dao gọn */
  .panel{padding:14px;gap:12px;border-radius:14px}
  .st-b{display:none}.st-l{font-size:12.5px}
  .meters{grid-template-columns:repeat(auto-fit,minmax(104px,1fr));gap:8px}
  .mt{padding:9px 10px;gap:4px}.mt-k{font-size:11px}.mt-v{font-size:17px}.mt-s{font-size:11px;line-height:1.3}
  /* Chạm dễ hơn */
  .ch{padding:12px 14px}.pad{padding:14px}
  .pg td{padding-top:13px;padding-bottom:13px}
  .x{width:40px;height:40px;font-size:18px}
  .ghost{min-height:40px}.ghost.sm{min-height:38px;padding:6px 12px;font-size:13px}
  .inl .ghost{min-height:42px}
  .ck{padding:10px 8px}.ck input{width:22px;height:22px;margin-top:0}
  .flt{width:100%}.flt input{flex:1 1 150px;font-size:16px;min-height:40px}.flt select{font-size:16px;min-height:40px}
  #tabs{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:4px;width:100%}#tabs button{min-height:38px;padding:4px 2px;font-size:12.5px;white-space:nowrap}
  #cNk .flt{display:grid;grid-template-columns:1fr 1fr;gap:8px}#cNk .flt>*{width:100%}#nSym{grid-column:1/-1}
  .fig{height:230px}
  .head{font-size:19px;padding:14px 14px 0}
  .kpis>div{padding:10px 14px}.kpis .v{font-size:18px}
  .tk>section{padding:14px}
  details.ds>summary{padding:14px}
  /* Lệnh mới: nút ghi lệnh + tóm tắt dính đáy, ngay trên thanh tab */
  #cLenh{overflow:visible!important}
  #fFoot{position:sticky;bottom:calc(var(--nav) + var(--sb));z-index:5;background:#fff;margin:0 -14px -14px;padding:10px 14px;border-top:1px solid var(--line);border-radius:0 0 14px 14px;flex-wrap:nowrap;flex-direction:row-reverse;box-shadow:0 -6px 14px #13200B0d}
  #fFoot .btn{flex:none;min-height:48px;font-size:15px;max-width:58%}
  #fTom{flex:1;min-width:0;font-size:12px;line-height:1.35;color:var(--ink2)}
  /* Bảng -> thẻ */
  .card table.the,table.the tbody{display:block}
  table.the thead{display:none}
  table.the tr{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px 10px;padding:12px 14px;border-bottom:1px solid var(--line);align-items:start}
  table.the tbody tr:last-child{border-bottom:none}
  table.the td{display:block;padding:0;border:none;text-align:left;font-size:13px;max-width:none!important;white-space:normal}
  table.the td.hide-s{display:block}
  table.the td[data-l]::before{content:attr(data-l);display:block;font-size:11px;font-weight:600;color:var(--ink3);margin-bottom:1px;white-space:nowrap}
  table.the td.empty{grid-column:1/-1;text-align:center;padding:14px 0}
  table.the .a-cap{grid-area:cap;align-self:center}table.the .chi-the{display:block;font-size:12px;color:var(--ink3);margin-top:2px}table.the .a-pnl{grid-area:pnl;text-align:right}table.the .a-pnl b{font-size:18px}
  table.the .a-act{grid-area:act;display:flex;gap:8px;justify-content:flex-end;align-items:center}
  table.the .a-act .hide-s{display:block}
  table.the .a-vao{grid-area:vao}table.the .a-mark{grid-area:mark}table.the .a-sltp{grid-area:sltp}table.the .a-cach{grid-area:cach}
  table.the .a-luc{grid-area:luc}table.the .a-gia{grid-area:gia}table.the .a-r{grid-area:r}table.the .a-vp{grid-area:vp;align-self:center}table.the .a-set{grid-area:set;font-size:12px;color:var(--ink2)}
  table.the td.an-the,table.the td:empty{display:none}
  #tMo tr{grid-template-areas:"cap cap pnl pnl" "vao mark sltp cach" "act act act act"}
  #tMo .a-act>*{flex:1;min-height:46px!important}
  #tNk tr{grid-template-areas:"cap cap pnl pnl" "luc gia gia r" "vp vp act act" "set set set set"}
  #tNk tr.nk-ng{display:block;padding:0;border-bottom:1px solid var(--line)}#tNk tr.nk-ng td{display:block;padding:8px 14px}
  /* Hộp thoại = tấm trượt từ dưới lên */
  dialog{width:100%;max-width:100%;max-height:calc(100dvh - 16px - env(safe-area-inset-top));margin:auto 0 0;border-radius:18px 18px 0 0;overscroll-behavior:contain}
  dialog[open]{animation:len .22s ease-out}
  @keyframes len{from{transform:translateY(48px);opacity:.5}}
  dialog form{padding:0 16px;gap:12px}
  dialog .dh{position:sticky;top:0;z-index:3;background:#fff;margin:0 -16px;padding:12px 10px 10px 16px;border-bottom:1px solid var(--line)}
  dialog .dt{font-size:17px}
  dialog form>.foot:last-child{position:sticky;bottom:0;z-index:3;background:#fff;margin:0 -16px;padding:10px 16px calc(10px + var(--sb));border-top:1px solid var(--line);flex-wrap:nowrap}
  dialog form>.foot:last-child>*{flex:1;min-height:48px}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body>
<div class="wrap">
@include('admin.partials.sidebar')
<div class="main">
  <div class="topbar" id="topbar">
    <div class="tb-l"><div class="tb-bc">Admin › Cá nhân</div><div class="tb-title">Kỷ luật Futures</div><div class="mst" id="mst" role="button" tabindex="0"></div></div>
    <div class="tb-r">
      <span class="conn" id="conn"><i></i><span>Đang kết nối Binance…</span></span>
      <button class="ghost" type="button" id="bQuyTac"><span class="l-dai">Quy tắc kỷ luật</span><span class="l-ngan">Quy tắc</span></button>
    </div>
  </div>
  <div class="cnt"><div class="in">
    <nav class="dnav" id="dnav" aria-label="Đi tới mục">
      <button type="button" data-go="tq"><kbd>1</kbd>Tổng quan<em id="dnMo" hidden></em></button>
      <button type="button" data-go="lenh"><kbd>2</kbd>Vào lệnh</button>
      <button type="button" data-go="sim"><kbd>3</kbd>Mô phỏng</button>
      <button type="button" data-go="tk"><kbd>4</kbd>Tổng kết</button>
      <button type="button" data-go="dh"><kbd>5</kbd>Kế hoạch</button>
      <button type="button" data-go="nk"><kbd>6</kbd>Nhật ký</button>
      <span class="dn-g">Phím 1–6 để chuyển nhanh</span>
    </nav>

    <section class="panel" id="panel" data-v="tq" aria-live="polite">
      <div class="st"><div class="st-b" id="stB">Được phép giao dịch</div><div class="st-l" id="stL"></div></div>
      <div class="meters" id="meters"></div>
    </section>

    <div class="g2">
      <section class="card" id="cGia" data-v="tq">
        <div class="ch"><div><div class="ct">Bảng giá Futures</div><div class="cs">USDⓈ-M vĩnh cửu · bấm một dòng để đặt lệnh</div></div></div>
        <div class="scroll"><table class="pg fit">
          <thead><tr><th>Cặp</th><th class="r">Giá</th><th class="r">24h</th><th class="r hide-s">Funding</th><th class="r hide-s">KL 24h</th><th></th></tr></thead>
          <tbody id="tbGia"></tbody>
        </table></div>
        <form class="add" id="fThem"><input id="iThem" autocapitalize="characters" autocorrect="off" spellcheck="false" enterkeyhint="go" placeholder="Thêm cặp, ví dụ XAU, XAG, ADA" autocomplete="off" aria-label="Thêm cặp"><button class="ghost" type="submit">Thêm</button></form>
      </section>

      <section class="card" id="cLenh" data-v="lenh">
        <div class="ch"><div><div class="ct">Lệnh mới</div><div class="cs">Khối lượng tính từ rủi ro, đã gồm phí 2 chiều</div></div></div>
        <form class="pad" id="fLenh" autocomplete="off">
          <div class="fg">
            <label class="f">Cặp<select id="fSym"></select></label>
            <div class="f"><span style="font-size:12px;font-weight:600;color:var(--ink2);margin-bottom:4px;display:block">Hướng</span>
              <div class="seg" id="fHuong"><button type="button" data-h="long" class="on">Long</button><button type="button" data-h="short">Short</button></div></div>
            <label class="f">Giá vào · trống = thị trường<div class="inl"><input type="text" id="fVao" enterkeyhint="next" inputmode="decimal"><button class="ghost" type="button" id="bLayGia" title="Điền giá hiện tại">Giá</button></div></label>
            <label class="f">Đòn bẩy (x)<input id="fLev" enterkeyhint="next" type="number" min="1" max="150" value="5" inputmode="numeric"></label>
            <label class="f">Stop Loss<input type="text" id="fSl" enterkeyhint="next" inputmode="decimal"></label>
            <label class="f">Take Profit<input type="text" id="fTp" enterkeyhint="next" inputmode="decimal"></label>
            <label class="f">Rủi ro (% vốn)<input type="text" id="fRui" enterkeyhint="next" inputmode="decimal"></label>
            <label class="f">Ký quỹ / margin (USDT)<input type="text" id="fKl" enterkeyhint="next" inputmode="decimal" placeholder="Trống = theo đề xuất"></label>
            <label class="f full">Lý do / setup<input id="fSetup" maxlength="160" enterkeyhint="done" placeholder="Ví dụ: Breakout H4 + retest, volume tăng"></label>
            <div class="f full sx" id="fSetupGy" hidden></div>
          </div>
          <div class="kq" id="kq"></div>
          <div class="atr" id="atr">
            <div class="atr-h"><span class="k">Biến động thị trường (ATR 14)</span><span class="tabs sm" id="atrTf"><button type="button" data-tf="15m">15m</button><button type="button" data-tf="1h">1h</button><button type="button" data-tf="4h">4h</button></span></div>
            <div class="atr-v" id="atrV">Đang tải nến…</div>
            <div class="atr-b"><span class="k">Đặt SL theo biến động</span><button type="button" class="ghost sm" data-slatr="1">1 ATR</button><button type="button" class="ghost sm" data-slatr="1.5">1,5 ATR</button><button type="button" class="ghost sm" data-slatr="2">2 ATR</button></div>
          </div>
          <div id="canh"></div>
          <div class="h3">Checklist trước khi vào</div>
          <div class="ckl" id="ckl"></div>
          <div id="gate"></div>
          <div class="foot" id="fFoot"><button class="btn" type="submit" id="bVao">Ghi lệnh vào</button><span class="cs" id="fTom">Đặt lệnh thật trên Binance, rồi ghi lại ở đây.</span></div>
        </form>
      </section>
    </div>

    <section class="card" id="cMo" data-v="tq">
      <div class="ch"><div><div class="ct">Lệnh đang mở</div><div class="cs">Lãi/lỗ tạm tính theo giá mark, đã trừ phí ước tính</div></div></div>
      <div class="scroll"><table class="fit the" id="tMo">
        <thead><tr><th>Cặp</th><th class="r">Vào</th><th class="r">SL / TP</th><th class="r hide-s">KL</th><th class="r hide-s">Giá mark</th><th class="r">Lãi/lỗ tạm</th><th class="r hide-s">Cách SL / TL</th><th></th></tr></thead>
        <tbody id="tbMo"></tbody>
      </table></div>
    </section>

    <div class="g2 g-sim">
      <section class="card" id="cSim" data-v="sim">
        <div class="ch"><div><div class="ct">Mô phỏng lệnh</div><div class="cs">Lệnh demo, không gửi lên sàn · tính theo giá trực tiếp và ví hiện tại</div></div></div>
        <form class="pad" id="fSim" autocomplete="off">
          <div class="fg">
            <label class="f">Cặp<select id="mpSym"></select></label>
            <div class="f"><span class="lb">Hướng</span><div class="seg" id="mpHuong"><button type="button" data-h="long" class="on">Long</button><button type="button" data-h="short">Short</button></div></div>
            <label class="f">Giá vào · trống = thị trường<div class="inl"><input type="text" id="mpVao" inputmode="decimal" enterkeyhint="next"><button class="ghost" type="button" id="mpLayGia" title="Điền giá hiện tại">Giá</button></div></label>
            <label class="f">Đòn bẩy (x)<input id="mpLev" type="number" min="1" max="150" value="10" inputmode="numeric" enterkeyhint="next"></label>
            <label class="f">Ký quỹ / margin (USDT)<input type="text" id="mpKl" inputmode="decimal" enterkeyhint="next"></label>
            <div class="f"><span class="lb">Đòn bẩy nhanh</span><div class="tabs sm" id="mpLevQ"><button type="button" data-lev="5">5x</button><button type="button" data-lev="10">10x</button><button type="button" data-lev="20">20x</button><button type="button" data-lev="50">50x</button></div></div>
            <label class="f">Stop Loss<input type="text" id="mpSl" inputmode="decimal" enterkeyhint="next"></label>
            <label class="f">Take Profit<input type="text" id="mpTp" inputmode="decimal" enterkeyhint="done"></label>
          </div>
          <div class="mp-ac"><button type="button" class="btn" id="mpTu">Tự lập lệnh</button><button type="button" class="ghost" id="mpAiBtn">✦ AI chấm lệnh</button><span class="cs"><b>Tự lập:</b> giữ giá vào bạn chọn, SL sau đáy/đỉnh gần nhất theo ATR, TP theo tỷ lệ thắng của bạn, ký quỹ theo rủi ro đề xuất. <b>AI:</b> Claude đọc nến, lịch sử và quy tắc của bạn để nhận định và đề xuất điểm vào (tốn phí API).</span></div>
          <div class="dg vv" id="mpVv"></div>
          <div class="dg" id="mpDg"></div>
          <div id="mpAi"></div>
          <div class="mp-key" id="mpKey"></div>
          <div class="bk" id="mpXs"></div>
          <details class="mp-dt" id="mpDt1" open><summary>Chi tiết lệnh</summary><div class="kq" id="mpKq"></div></details>
          <details class="mp-dt" id="mpDt2"><summary>Nếu giá đi tới…</summary><div class="mp-kb" id="mpKb"></div></details>
          <div id="mpGate"></div>
          <div class="mp-foot"><button class="btn" type="button" id="mpDi">Đi lệnh thực tế →</button><button class="ghost" type="button" id="mpDemo">Vào lệnh demo</button><a class="ghost" id="mpBn" target="_blank" rel="noopener" href="https://www.binance.com/vi/futures">Mở trên Binance ↗</a></div>
          <div class="h3" style="margin-top:16px">Lệnh demo đang theo dõi <span class="mu" id="mpTk" style="font-weight:500;font-size:12px"></span></div>
          <div class="dm" id="mpDs"></div>
        </form>
      </section>
      <section class="card" id="cSimGia" data-v="sim">
        <div class="ch"><div><div class="ct" id="mpCt">Giá trực tiếp</div><div class="cs" id="mpCs">Binance USDⓈ-M</div></div><div class="tabs sm" id="mpTf"><button type="button" data-tf="5m">5m</button><button type="button" data-tf="15m">15m</button><button type="button" data-tf="1h">1h</button><button type="button" data-tf="4h">4h</button><button type="button" data-tf="1d">1D</button></div></div>
        <div class="mp-cv"><canvas id="mpCv" role="img" aria-label="Biểu đồ nến trực tiếp với giá vào, SL, TP và thanh lý"></canvas><div class="mp-ng" id="mpNgoai"></div>
          <div class="mp-cham"><span class="k">Chạm biểu đồ để đặt</span><div class="tabs sm" id="mpCham"><button type="button" data-c="sl" class="on">SL</button><button type="button" data-c="tp">TP</button><button type="button" data-c="vao">Giá vào</button></div><button type="button" class="ghost sm" id="mpLqBtn" aria-pressed="true" title="Hiện/ẩn vùng thanh lý ước tính trên biểu đồ">Vùng thanh lý</button></div></div>
        <button type="button" class="lq-tom" id="lqTomBtn"><span>Long/Short &amp; thanh lý</span><b id="lqTom">đang tải…</b><span class="mu">Chi tiết ↓</span></button>
        <div class="mp-gia" id="mpGia"></div>
      </section>
    </div>

    <section class="card" id="cLq" data-v="sim">
      <div class="ch"><div><div class="ct">Long/Short &amp; vùng thanh lý</div><div class="cs" id="lqCs">Binance USDⓈ-M · dữ liệu công khai</div></div></div>
      <div id="mpLq"></div>
    </section>

    <section class="card" id="cTk" data-v="tk">
      <div class="ch"><div class="ct">Tổng kết lợi nhuận</div>
        <div class="tabs" id="tabs"><button data-k="nay">Hôm nay</button><button data-k="7">7 ngày</button><button data-k="30" class="on">30 ngày</button><button data-k="thang">Tháng này</button><button data-k="all">Tất cả</button></div></div>
      <div class="head" id="tkHead"></div>
      <div class="kpis" id="kpis"></div>
      <div class="tk">
        <section><div class="h3">Đường vốn (lãi/lỗ cộng dồn sau phí)</div><div class="fig"><svg id="svgVon" role="img" aria-label="Đường vốn"></svg></div>
          <div class="note">Chấm đỏ: lệnh phá kỷ luật.</div>
          <details class="gp" data-gp="kl" open><summary class="h3" style="margin-top:6px">Kỷ luật đáng bao nhiêu tiền</summary><div class="kl2" id="kl2"></div><div class="note" id="klNote"></div></details>
          <details class="gp" data-gp="loi" open><summary class="h3">Lỗi hay mắc</summary><div class="rows" id="loi"></div></details></section>
        <section>
          <details class="gp" data-gp="ngay" open><summary class="h3">Lãi/lỗ theo ngày</summary><div class="rows" id="theoNgay"></div></details>
          <details class="gp" data-gp="cap" open><summary class="h3" style="margin-top:6px">Theo cặp</summary><div class="rows" id="theoCap"></div></details>
        </section>
      </div>
    </section>

    <section class="card" id="cPt" data-v="tk">
      <div class="ch"><div><div class="ct">Phân tích lợi thế &amp; ra quyết định</div><div class="cs" id="ptSub"></div></div></div>
      <div class="pad pt"><div class="pt-ket qd" id="ptQd"></div><div class="pt-ket" id="ptKet"></div></div>
      <div class="kpis pt3" id="ptKpi"></div>
      <div class="pad pt">
        <div class="h3">Việc nên làm <span class="mu" style="font-weight:500;font-size:12px">· xếp theo mức ảnh hưởng tới tiền của bạn</span></div>
        <div class="hd" id="ptHd"></div>
        <details class="gp" id="ptThW" data-gp="th" open><summary class="h3" style="margin:6px 0 8px">Chất lượng thực thi</summary><div class="bk" id="ptTh" style="margin:0 0 8px"></div></details>
        <details class="gp" data-gp="mc" open><summary class="h3" style="margin-top:6px">Mô phỏng 100 lệnh tới (Monte Carlo)</summary><div id="ptMc"></div></details>
        <details class="gp" data-gp="nhom" open><summary class="h3" style="margin-top:6px">Lợi thế theo nhóm <small>setup, cặp, giờ, hướng…</small></summary>
        <div class="tabs cuon" id="ptTabs"></div>
        <div id="ptNhom"></div>
        <div class="pt-y" id="ptY"></div></details>
      </div>
    </section>

    <section class="card" id="daiHan" data-v="dh">
      <div class="ch"><div><div class="ct">Kế hoạch dài hạn</div><div class="cs" id="dhSub">Lãi/lỗ trước đó từ Binance + nhật ký lệnh</div></div>
        <div class="flt"><button class="ghost" type="button" id="bTruoc">+ Lãi/lỗ trước đó</button><button class="ghost" type="button" id="bKh">Đặt kế hoạch</button></div></div>
      <div class="head" id="dhHead"></div>
      <div class="kpis" id="dhKpi"></div>
      <div class="tk">
        <section><div class="h3">Lãi/lỗ theo tháng (12 tháng)</div><div class="fig"><svg id="svgThang" role="img" aria-label="Lãi lỗ theo tháng"></svg></div>
          <div class="note">Đường xanh nét đứt: cần đạt mỗi tháng theo kế hoạch. Đường đỏ: mức lỗ tháng bị khóa.</div>
          <div class="h3" style="margin-top:6px">Tiến độ kế hoạch</div><div class="fig" style="height:240px"><svg id="svgKh" role="img" aria-label="Tiến độ kế hoạch"></svg></div></section>
        <section>
          <div class="h3">Kế hoạch so với thực tế</div><ul class="facts" id="khTxt"></ul>
          <div class="h3" style="margin-top:6px">Lỗ dồn vào vài ngày</div><ul class="facts" id="tapTrung"></ul>
          <div class="h3" style="margin-top:6px">Lộ trình từng tháng</div><div class="lt-w"><table class="lt fit" id="tbLt"></table></div>
        </section>
      </div>
      <details class="ds"><summary id="dsSum">Dữ liệu lãi/lỗ trước đó</summary>
        <div class="scroll"><table class="fit"><thead><tr><th>Tài khoản</th><th>Kiểu</th><th>Thời điểm</th><th class="r">Số tiền</th><th class="hide-s">Ghi chú</th><th></th></tr></thead><tbody id="tbTruoc"></tbody></table></div>
      </details>
    </section>

    <section class="card" id="cNk" data-v="nk">
      <div class="ch"><div class="ct">Nhật ký lệnh</div>
        <div class="flt">
          <input id="nSym" type="search" autocapitalize="characters" autocorrect="off" spellcheck="false" enterkeyhint="search" placeholder="Tìm cặp / setup" aria-label="Tìm">
          <select id="nTT" aria-label="Trạng thái"><option value="">Tất cả</option><option value="mo">Đang mở</option><option value="dong">Đã đóng</option></select>
          <select id="nVP" aria-label="Kỷ luật"><option value="">Mọi lệnh</option><option value="1">Phá kỷ luật</option><option value="0">Đúng kỷ luật</option></select>
          <button class="ghost" type="button" id="bNhapCu">+ Ghi lệnh cũ</button>
          <button class="ghost" type="button" id="bBn">Kết nối Binance</button>
          <button class="ghost" type="button" id="bCsv">Xuất CSV</button>
        </div></div>
      <div class="scroll"><table class="nk fit the" id="tNk">
        <thead><tr><th>Mở lúc</th><th>Cặp</th><th class="r">Vào → Ra</th><th class="r">KL</th><th class="r">Lãi/lỗ</th><th class="r">R</th><th>Kỷ luật</th><th class="hide-s">Setup / ghi chú</th><th></th></tr></thead>
        <tbody id="tbNk"></tbody>
      </table></div>
      <div class="more" id="nkMore"></div>
    </section>

  </div></div>
</div>
</div>

<nav class="bnav" id="bnav" aria-label="Chuyển mục"><button type="button" data-go="tq"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg>Tổng quan<em id="bdMo" hidden></em></button><button type="button" data-go="lenh"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>Vào lệnh<i class="kd" id="bdKhoa" hidden></i></button><button type="button" data-go="tk"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V11M10 20V5M16 20v-6M21 20H3"/></svg>Tổng kết</button><button type="button" data-go="dh"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 21V4h12l-2 4 2 4H5"/></svg>Kế hoạch</button><button type="button" data-go="sim"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="7"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4"/></svg>Mô phỏng</button><button type="button" data-go="nk"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/></svg>Nhật ký</button></nav>

<dialog id="dDong"><form method="dialog" id="fDong">
  <div class="dh"><div class="dt" id="dDongT">Đóng lệnh</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <div class="fg">
    <label class="f">Giá ra<div class="inl"><input type="text" id="dRa" required inputmode="decimal"><button class="ghost" type="button" id="dRaGia">Giá</button></div></label>
    <label class="f">Giờ đóng<input id="dLuc" type="datetime-local"></label>
    <label class="f" style="align-self:start">Phí (USDT, trống = tự tính)<input type="text" id="dPhi" inputmode="decimal"></label>
    <label class="f" style="align-self:start">Funding (USDT, âm = đã trả)<div class="inl"><input type="text" id="dFund" inputmode="decimal" value="0"><button class="ghost pm" type="button" data-pm="dFund" aria-label="Đổi dấu âm/dương">±</button><button class="ghost" type="button" data-fbn="d">Binance</button></div><span class="klq" id="dFundQ"></span></label>
    <label class="f" style="align-self:start">Lãi/lỗ ròng trên Binance<div class="inl"><input type="text" id="dThuc" inputmode="decimal" placeholder="Trống = app tự tính"><button class="ghost pm" type="button" data-pm="dThuc" aria-label="Đổi dấu âm/dương">±</button></div><span class="klq">Lịch sử vị thế → Lãi/lỗ đã thực hiện</span></label>
    <label class="f full">Cảm xúc lúc đóng<select id="dCx"><option value="">—</option><option>Bình tĩnh</option><option>Tự tin</option><option>Sợ hãi</option><option>Tham</option><option>FOMO</option><option>Muốn gỡ</option><option>Chán nản</option></select></label>
  </div>
  <div class="h3">Tự khai lỗi trong lệnh</div><div class="chk2" id="dVp"></div>
  <label class="f">Bài học / ghi chú<textarea id="dNote" maxlength="2000"></textarea></label>
  <div class="prev" id="dPrev"></div>
  <div class="foot"><button class="btn" value="ok" id="dDongOk">Đóng lệnh</button><button class="ghost" value="cancel" formnovalidate>Hủy</button></div>
</form></dialog>

<dialog id="dSua"><form method="dialog" id="fSua">
  <div class="dh"><div class="dt" id="dSuaT">Sửa lệnh</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <p class="note" id="sBnNote" hidden></p>
  <div class="fg">
    <label class="f">Cặp<select id="sSym" required></select><input id="sSymK" class="sym-k" hidden maxlength="25" autocapitalize="characters" autocorrect="off" spellcheck="false" placeholder="Ví dụ ADA, PEPE — tự thêm USDT" aria-label="Tên cặp khác"></label>
    <label class="f">Hướng<select id="sHuong"><option value="long">Long</option><option value="short">Short</option></select></label>
    <label class="f" style="align-self:start">Giá vào<input inputmode="decimal" type="text" id="sVao" required></label>
    <label class="f" style="align-self:start">Ký quỹ / margin (USDT)<input inputmode="decimal" type="text" id="sKl" required placeholder="Margin trên Binance"><span class="klq" id="sKlQ"></span></label>
    <label class="f">Stop Loss<input inputmode="decimal" type="text" id="sSl"></label>
    <label class="f">Take Profit<input inputmode="decimal" type="text" id="sTp"></label>
    <label class="f">Đòn bẩy<input inputmode="numeric" id="sLev" type="number" min="1" max="150" required></label>
    <label class="f">Mở lúc<input id="sMo" type="datetime-local"></label>
    <label class="f sDong">Giá ra<input inputmode="decimal" type="text" id="sRa"></label>
    <label class="f sDong">Đóng lúc<input id="sDongLuc" type="datetime-local"></label>
    <label class="f sDong" style="align-self:start">Phí (trống = tự tính)<input inputmode="decimal" type="text" id="sPhi"></label>
    <label class="f sDong" style="align-self:start">Funding<div class="inl"><input inputmode="decimal" type="text" id="sFund"><button class="ghost pm" type="button" data-pm="sFund" aria-label="Đổi dấu âm/dương">±</button><button class="ghost" type="button" data-fbn="s">Binance</button></div><span class="klq" id="sFundQ"></span></label>
    <label class="f sDong" style="align-self:start">Lãi/lỗ ròng trên Binance<div class="inl"><input inputmode="decimal" type="text" id="sThuc" placeholder="Trống = tính từ giá, phí"><button class="ghost pm" type="button" data-pm="sThuc" aria-label="Đổi dấu âm/dương">±</button></div><span class="klq" id="sThucQ"></span></label>
    <label class="f full">Setup<input id="sSetup" maxlength="160"></label>
    <label class="f full">Ghi chú<textarea id="sNote" maxlength="2000"></textarea></label>
  </div>
  <div class="h3 sDong">Lỗi trong lệnh</div><div class="chk2 sDong" id="sVp"></div>
  <div class="foot"><button class="btn" value="ok">Lưu</button><button class="ghost" value="cancel" formnovalidate>Hủy</button></div>
</form></dialog>

<dialog id="dPha"><form method="dialog" id="fPha">
  <div class="dh"><div class="dt" style="color:var(--dn)">Lệnh này phá kỷ luật</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <ul id="phaDs" style="margin-left:18px;display:grid;gap:4px"></ul>
  <p class="note">Dừng lại 10 giây. Nếu vẫn vào, lệnh được ghi kèm dấu phá kỷ luật và tính vào điểm tuân thủ.</p>
  <div class="cd" id="phaCd">10</div>
  <div class="foot"><button class="btn" value="cancel" formnovalidate>Không vào nữa</button><button class="btn danger" value="ok" id="phaOk" disabled>Vẫn ghi lệnh</button></div>
</form></dialog>

<dialog id="dQt"><form method="dialog" id="fQt">
  <div class="dh"><div class="dt">Quy tắc kỷ luật</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <p class="note">Siết chặt có hiệu lực ngay. Nới lỏng (tăng rủi ro, bớt checklist…) chỉ áp dụng từ 00:00 ngày mai.</p>
  <div class="fg">
    <label class="f" style="align-self:start">Số dư ví Binance (USDT)<input inputmode="decimal" type="text" id="qtVi" enterkeyhint="next" placeholder="Nhập để khớp vốn"><span class="klq">Tài sản → Futures → Số dư ví</span></label>
    <label class="f" style="align-self:start">Vốn ban đầu (USDT, tự tính)<input inputmode="decimal" type="text" name="von" required><span class="klq" id="qtVonQ"></span></label>
    <label class="f">Rủi ro tối đa mỗi lệnh (% vốn)<input inputmode="decimal" type="text" name="rui_ro_lenh" required></label>
    <label class="f">Lỗ tối đa trong ngày (% vốn)<input inputmode="decimal" type="text" name="lo_ngay" required></label>
    <label class="f">Mục tiêu lãi ngày (%, 0 = tắt)<input inputmode="decimal" type="text" name="muc_tieu_ngay" required></label>
    <label class="f">Lỗ tối đa trong tháng (% vốn, 0 = tắt)<input inputmode="decimal" type="text" name="lo_thang" required></label>
    <label class="f">Giờ chốt ngày (7 = giống Binance)<input inputmode="numeric" name="gio_chot" type="number" min="0" max="23" required></label>
    <label class="f">Số lệnh tối đa mỗi ngày<input inputmode="numeric" name="lenh_ngay" type="number" min="1" max="200" required></label>
    <label class="f">Số lệnh mở cùng lúc<input inputmode="numeric" name="lenh_mo_max" type="number" min="1" max="50" required></label>
    <label class="f">Đòn bẩy tối đa (x)<input inputmode="numeric" name="don_bay_max" type="number" min="1" max="150" required></label>
    <label class="f">R:R tối thiểu (0 = không bắt TP)<input inputmode="decimal" type="text" name="rr_min" required></label>
    <label class="f">Thua liên tiếp thì nghỉ (lệnh)<input inputmode="numeric" name="thua_lien_tiep" type="number" min="1" max="20" required></label>
    <label class="f">Thời gian nghỉ (phút)<input inputmode="numeric" name="nghi_phut" type="number" min="0" max="1440" required></label>
    <label class="f">Phí taker mỗi chiều (%)<input inputmode="decimal" type="text" name="phi_taker" required></label>
    <label class="f">Chế độ ký quỹ trên Binance<select name="ky_quy"><option value="cross">Cross — cả ví gánh lệnh</option><option value="isolated">Isolated — chỉ ký quỹ lệnh</option></select></label>
    <label class="f full">Checklist (mỗi dòng một mục)<textarea name="checklist" rows="5"></textarea></label>
  </div>
  <div class="foot"><button class="btn" value="ok">Lưu quy tắc</button><button class="ghost" value="cancel" formnovalidate>Hủy</button></div>
</form></dialog>

<dialog id="dNap"><form method="dialog" id="fNap">
  <div class="dh"><div class="dt">Nạp / rút vốn</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <div class="fg">
    <div class="f"><span style="font-size:12px;font-weight:600;color:var(--ink2);margin-bottom:4px;display:block">Loại</span>
      <div class="seg" id="nLoai"><button type="button" data-l="nap" class="on">Nạp vào</button><button type="button" data-l="rut">Rút ra</button></div></div>
    <label class="f">Số tiền (USDT)<input type="text" id="nTien" inputmode="decimal" enterkeyhint="next" placeholder="Ví dụ 100" autocomplete="off"></label>
    <label class="f">Thời điểm<input type="datetime-local" id="nLuc"></label>
    <label class="f">Ghi chú<input id="nNote" maxlength="200" enterkeyhint="done" placeholder="Ví dụ: chuyển từ ví Spot"></label>
  </div>
  <div class="prev" id="nPrev"></div>
  <div class="h3" style="margin-top:14px">Lịch sử nạp / rút</div>
  <div id="nDs"></div>
  <div class="foot"><button class="btn" value="ok" id="nOk">Ghi nạp vốn</button><button class="ghost" value="cancel" formnovalidate>Hủy</button></div>
</form></dialog>

<dialog id="dTruoc"><form method="dialog" id="fTruoc">
  <div class="dh"><div class="dt">Lãi/lỗ trước đó (từ Binance)</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <div class="fg">
    <label class="f">Kiểu<select id="tKy"><option value="ngay">Theo ngày (dán nhiều dòng)</option><option value="thang">Theo tháng (dán nhiều dòng)</option><option value="tron_doi">Mốc PnL trọn đời</option></select></label>
    <label class="f">Tài khoản<select id="tLoai"><option value="usdm">USDⓈ-M</option><option value="coinm">COIN-M</option></select></label>
    <label class="f tMoc">Tính đến hết ngày<input id="tNgay" type="date"></label>
    <label class="f tMoc">PnL trọn đời (USD)<div class="inl"><input id="tTien" inputmode="decimal" placeholder="-49,412.94"><button class="ghost pm" type="button" data-pm="tTien" aria-label="Đổi dấu âm/dương">±</button></div></label>
    <label class="f full tDan">Mỗi dòng một kỳ: thời điểm và số tiền<textarea id="tDan" rows="8" spellcheck="false"></textarea></label>
    <label class="f full">Ghi chú<input id="tNote" maxlength="200" placeholder="Chép từ Binance"></label>
  </div>
  <p class="note" id="tHd"></p>
  <div class="prev" id="tPrev"></div>
  <div class="foot"><button class="btn" value="ok" id="tOk">Lưu</button><button class="ghost" value="cancel" formnovalidate>Hủy</button></div>
</form></dialog>

<dialog id="dKh"><form method="dialog" id="fKh">
  <div class="dh"><div class="dt">Kế hoạch dài hạn</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <div class="fg">
    <label class="f">Tháng bắt đầu<input id="kBd" type="month" required></label>
    <label class="f">Số tháng<input inputmode="numeric" id="kSo" type="number" min="1" max="120" required></label>
    <label class="f full">Mục tiêu lãi cộng dồn (USDT)<input inputmode="decimal" type="text" id="kTong" required></label>
  </div>
  <div class="foot" id="kGoi"></div>
  <div class="prev" id="kPrev"></div>
  <div class="foot"><button class="btn" value="ok">Lưu kế hoạch</button><button class="ghost" value="cancel" formnovalidate>Hủy</button></div>
</form></dialog>

<dialog id="dLai"><form method="dialog" id="fLai">
  <div class="dh"><div class="dt" id="laiT">Lãi/lỗ lệnh đang mở</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <div class="bk" id="laiCt"></div>
  <div class="fg">
    <label class="f full">Funding đã nhận/trả từ lúc mở (USDT, âm = đã trả)<div class="inl"><input type="text" id="laiFund" inputmode="decimal" autocomplete="off"><button class="ghost pm" type="button" data-pm="laiFund" aria-label="Đổi dấu âm/dương">±</button><button class="ghost" type="button" id="laiFundBn">Lấy lại</button></div><span class="klq" id="laiFundQ"></span></label>
  </div>
  <div class="foot"><button class="btn" value="ok">Lưu funding</button><button class="ghost" type="button" id="laiSua">Sửa lệnh</button><button class="ghost" type="button" id="laiDong">Đóng lệnh</button></div>
</form></dialog>

<dialog id="dPnl"><form method="dialog" id="fPnl">
  <div class="dh"><div class="dt" id="pnlT">Lãi/lỗ</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <div class="bk" id="pnlCt"></div>
  <div class="h3" id="pnlH" style="margin-bottom:6px"></div>
  <div class="pl" id="pnlDs"></div>
  <div class="fg">
    <label class="f full"><span id="pnlLb">PnL trên Binance (USDT)</span><div class="inl"><input type="text" id="pnlBn" inputmode="decimal" autocomplete="off"><button class="ghost pm" type="button" data-pm="pnlBn" aria-label="Đổi dấu âm/dương">±</button></div><span class="klq" id="pnlQ"></span></label>
  </div>
  <p class="note" id="pnlHd"></p>
  <div class="foot"><button class="btn" value="ok" id="pnlOk">Dùng số Binance</button><button class="ghost" value="cancel" formnovalidate>Đóng</button></div>
</form></dialog>

<dialog id="dBn"><form method="dialog" id="fBn" autocomplete="off">
  <div class="dh"><div class="dt" id="bnT">Đồng bộ Binance</div><button class="x" type="button" data-close aria-label="Đóng">✕</button></div>
  <div class="bnb" id="bnNoi"></div>
  <p class="bn-chay" id="bnChay" hidden></p>
  <div class="foot" id="bnFoot"></div>
</form></dialog>

<div class="toast" id="toast"></div>

<script>
{
const S = @json($duLieu);
const P = {};
let SAN = {};
const URL0 = @json(url('admin/futures')), URL_AI = @json(route('admin.settings') . '#sec-ai');
const CSRF = document.querySelector('meta[name=csrf-token]').content;
const $ = id => document.getElementById(id);
const F = {};
const nf = d => F[d] ||= new Intl.NumberFormat('vi-VN', {maximumFractionDigits: d});
const so = (x, d = 2) => x == null || !isFinite(x) ? '—' : nf(d).format(x);
const so2 = x => isFinite(x) ? new Intl.NumberFormat('vi-VN', {minimumFractionDigits: 2, maximumFractionDigits: 2}).format(x) : '—';
const dau = (x, d = 2) => x == null || !isFinite(x) ? '—' : (x > 0 ? '+' : '') + so(x, d);
const cls = x => x > 0 ? 'up' : x < 0 ? 'dn' : '';
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]));
const num = v => {
  let s = String(v ?? '').trim().replace(/[\s_]/g, '').replace(/[−–]/g, '-'); if (!s) return null;
  const c = s.lastIndexOf(','), d = s.lastIndexOf('.');
  if (c >= 0 && d >= 0) s = c > d ? s.replace(/\./g, '').replace(',', '.') : s.replace(/,/g, '');
  else if (c >= 0) s = s.indexOf(',') !== c ? s.replace(/,/g, '') : s.replace(',', '.');
  else if (d >= 0 && s.indexOf('.') !== d) s = s.replace(/\./g, '');
  const x = Number(s); return isFinite(x) ? x : null;
};
const DT = matchMedia('(max-width: 820px)'), CHAM = matchMedia('(pointer: coarse)');
let tab = localStorage.getItem('fx_tab') || 'tq';
// Mục v có đang hiện không: máy tính hiện mọi mục, điện thoại chỉ hiện tab đang chọn
const xem = v => !DT.matches || tab === v;
const pDec = (s, x) => SAN[s] ? SAN[s][0] : (x >= 1000 ? 2 : x >= 10 ? 3 : x >= 1 ? 4 : x >= 0.01 ? 5 : 7);
const qDec = (s, x) => SAN[s] ? SAN[s][1] : (x >= 5000 ? 3 : x >= 100 ? 2 : x >= 1 ? 1 : 0);
// Kích thước USDT -> số coin, làm tròn theo bước khối lượng (BTC: 0,001)
const mmrOf = s => (S.mmr_rieng || {})[s] ?? S.mmr;
const laCross = () => (S.qt.ky_quy || 'cross') !== 'isolated';
// Giá thanh lý kiểu Binance (one-way, bậc 1): LP = (K − side·qty·vào) / (qty·MMR − side·qty). null = ví đủ gánh.
function giaTl(long, vao, qty, mmr, K) { if (!(qty > 0) || !(vao > 0)) return null; const lp = long ? (qty * vao - K) / (qty * (1 - mmr)) : (K + qty * vao) / (qty * (1 + mmr)); return lp > 0 ? lp : null; }
// Cross: số dư ví − ký quỹ duy trì + lãi/lỗ giá (theo mark) của các lệnh đang mở khác
function ganhCross(boQua) {
  let k = S.tt.von_hien_tai;
  mo().forEach(l => { if (l.id === boQua) return; const p = P[l.symbol] || {}, g = p.mark || p.c || l.gia_vao; k += (l.huong === 'long' ? g - l.gia_vao : l.gia_vao - g) * l.so_luong - g * l.so_luong * mmrOf(l.symbol); });
  return k;
}
const tlLenh = l => giaTl(l.huong === 'long', l.gia_vao, l.so_luong, mmrOf(l.symbol), laCross() ? ganhCross(l.id) : l.gia_vao * l.so_luong / l.don_bay);
const quyKl = (usdt, gia, s) => { if (!(usdt > 0) || !(gia > 0)) return null; const m = 10 ** qDec(s, gia), q = Math.round(usdt / gia * m) / m; return q > 0 ? q : null; };
const gia = (s, x) => x ? so(x, pDec(s, x)) : '—';
const ngan = s => s.replace(/USDT$|USDC$/, '');
// Tên cặp chuẩn (giống máy chủ): "xau", "XAU/USDT", "XAUUSD" → XAUUSDT — một tài sản không bị tách thành nhiều cặp
const chuanCap = x => { const s = String(x || '').toUpperCase().replace(/[^A-Z0-9]/g, '').replace(/PERP$/, ''); return !s || /(USDT|USDC)$/.test(s) ? s : /USD$/.test(s) ? s + 'T' : s + 'USDT'; };
const TEN_TS = {XAUUSDT: 'Vàng', XAGUSDT: 'Bạc', PAXGUSDT: 'Vàng token'};
const hhmm = d => d.toLocaleString('vi-VN', {day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit'});
const dLocal = d => { const z = new Date(d.getTime() - d.getTimezoneOffset() * 6e4); return z.toISOString().slice(0, 16); };
const isoTu = v => v ? new Date(v).toISOString() : null;
const ngayKey = d => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
const G = () => +S.qt.gio_chot || 0;
const lui = d => new Date(d.getTime() - G() * 36e5);
const dauGd = d => { const x = lui(d); return new Date(x.getFullYear(), x.getMonth(), x.getDate(), G()); };
const ngayGd = d => ngayKey(lui(d));
const thangKey = d => ngayGd(d).slice(0, 7);
const dem = ms => { if (ms <= 0) return '0:00'; const s = Math.floor(ms / 1000), ng = Math.floor(s / 86400), h = Math.floor(s % 86400 / 3600), m = Math.floor(s % 3600 / 60), ss = s % 60; return (ng ? ng + ' ngày ' + String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') : h ? h + ':' + String(m).padStart(2, '0') : m) + ':' + String(ss).padStart(2, '0'); };

let bnKq = null, bnDang = false, bnIp = null;
let suaKl0 = '', dongMd = '', huong = 'long', klTay = false, ky = '30', nkSo = 40, lenhCho = null, dongId = null, suaId = null;

function toast(t, loi) { const e = $('toast'); e.textContent = t; e.className = 'toast on' + (loi ? ' loi' : ''); clearTimeout(toast.t); toast.t = setTimeout(() => e.className = 'toast', 3200); }

async function api(m, path, body) {
  const r = await fetch(URL0 + path, {method: m, headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF}, body: body ? JSON.stringify(body) : undefined, credentials: 'same-origin'});
  let j = {}; try { j = await r.json(); } catch (e) {}
  if (r.status === 401 || r.status === 419 || r.redirected) { toast('Phiên đăng nhập hết hạn — tải lại trang', true); throw new Error('auth'); }
  if (!r.ok) { const e = new Error(j.message || 'Lỗi ' + r.status); e.st = r.status; e.j = j; throw e; }
  if (j.qt) { const truoc = syms().join(); Object.assign(S, j); veTatCa(); if (syms().join() !== truoc) moWs(); }
  return j;
}
const loiTxt = e => e.j && e.j.errors ? Object.values(e.j.errors).flat().join(' · ') : e.message;

// ── Trạng thái kỷ luật ──
function khoaCon() { const now = Date.now(); return S.tt.khoa.filter(k => !k.den || new Date(k.den).getTime() > now); }
function mo() { return S.lenh.filter(l => l.trang_thai === 'mo'); }
// Funding của lệnh mở: số vừa tính từ lịch sử funding Binance, chưa có thì số đã lưu trên máy chủ
const FUND = {};
const fundOf = l => FUND[l.id] && FUND[l.id].v != null ? FUND[l.id].v : (l.funding || 0);
const laiGia = (l, g) => (l.huong === 'long' ? g - l.gia_vao : l.gia_vao - g) * l.so_luong;
// Ròng nếu đóng bây giờ: lãi theo giá mark − phí 2 chiều + funding đã nhận/trả
function upnl(l) {
  const p = P[l.symbol]; const g = p && (p.mark || p.c); if (!g) return null;
  return laiGia(l, g) - (l.gia_vao + g) * l.so_luong * S.qt.phi_taker / 100 + fundOf(l);
}
function vePanel() {
  const t = S.tt, q = S.qt, k = khoaCon(), now = Date.now();
  $('panel').classList.toggle('khoa', k.length > 0);
  const hienPanel = xem('tq');
  if (hienPanel) chu($('stB'), k.length ? 'Khóa giao dịch' : 'Được phép giao dịch');
  let l = k.map(x => '<span><b>' + esc(x.text) + '</b>' + (x.den ? ' · mở lại sau ' + dem(new Date(x.den) - now) : '') + '</span>').join('');
  const dx = k.length ? null : quyetDinh(), giam = dx && dx.f > 0 && dx.r < q.rui_ro_lenh - .005;
  if (!k.length) l = '<span>Còn ' + Math.max(0, q.lenh_ngay - t.lenh_hom_nay) + ' lệnh hôm nay · rủi ro ' + (giam ? 'đề xuất <b>' + so(dx.usdt) + ' USDT</b>/lệnh (quy tắc ' + so(vonNay() * q.rui_ro_lenh / 100) + ')' : 'tối đa <b>' + so(vonNay() * q.rui_ro_lenh / 100) + ' USDT</b>/lệnh') + '</span>';
  if (S.cho) l += '<span class="cho">Chờ áp dụng từ ' + hhmm(new Date(/T/.test(S.cho.tu) ? S.cho.tu : S.cho.tu + 'T00:00')) + ': ' + Object.keys(S.cho.gia_tri).map(x => esc(TEN[x] || x)).join(', ') + '</span>';
  if (hienPanel) ghi($('stL'), l);
  const pn = t.pnl_hom_nay, dung = pn < 0 ? -pn / (t.gioi_han_lo || 1) : 0;
  const ms = mo(); let u = 0, co = false; ms.forEach(x => { const v = upnl(x); if (v != null) { u += v; co = true; } });
  const bar = (r) => '<div class="bar"><i class="' + (r >= 1 ? 'ng' : r >= .66 ? 'ho' : '') + '" style="width:' + Math.min(100, r * 100) + '%"></i></div>';
  const nghi = t.khoa.find(x => x.ma === 'nghi');
  $('topbar').classList.toggle('khoa', k.length > 0);
  ghi($('mst'), k.length ? '<b>Khóa giao dịch</b><span>' + (k[0].den ? 'còn ' + dem(new Date(k[0].den) - now) + ' · ' : '') + esc(k[0].text) + (k.length > 1 ? ' (+' + (k.length - 1) + ')' : '') + '</span>'
    : '<b>' + (dx.mau === 'xanh' ? 'Được giao dịch' : dx.nhan) + '</b><span>Hôm nay <i class="' + cls(pn) + '">' + dau(pn) + '</i>' + (ms.length ? ' · đang mở <i class="' + cls(u) + '">' + (co ? dau(u) : '…') + '</i>' : '') + ' · ' + t.lenh_hom_nay + '/' + q.lenh_ngay + ' lệnh</span>');
  thuoc($('bdMo'), 'hidden', !ms.length); chu($('bdMo'), String(ms.length)); thuoc($('dnMo'), 'hidden', !ms.length); chu($('dnMo'), String(ms.length)); thuoc($('bdKhoa'), 'hidden', !k.length);
  if (hienPanel) ghi($('meters'), [
    ['Vốn hiện tại', '<span class="num">' + so(t.von_hien_tai) + '</span>', 'Gốc ' + so(t.von_goc) + ' · đã chốt <span class="' + cls(t.tong_pnl) + '">' + dau(t.tong_pnl) + '</span>' + (t.phi_mo >= .005 ? ' · phí mở −' + so(t.phi_mo) : '') + (Math.abs(t.funding_mo || 0) >= .005 ? ' · funding ' + dau(t.funding_mo) : '') + (S.bn && S.bn.co && S.bn.so_du != null ? '<br>Ví Binance ' + so(S.bn.so_du) + (Math.abs(S.bn.so_du - t.von_hien_tai) >= .01 ? ' · lệch ' + dau(S.bn.so_du - t.von_hien_tai) : ' ✓') : '') + '<br><button type="button" class="lk" data-nap>Nạp / rút vốn ›</button><br><button type="button" class="lk" data-khop>Khớp với số dư Binance ›</button>', ''],
    ['Lãi/lỗ hôm nay', '<span class="num ' + cls(pn) + '">' + dau(pn) + '</span>', 'Hạn mức lỗ −' + so(t.gioi_han_lo) + (t.muc_tieu ? ' · mục tiêu +' + so(t.muc_tieu) : ''), bar(dung), 'ngay'],
    ['Lệnh hôm nay', '<span class="num">' + t.lenh_hom_nay + ' / ' + q.lenh_ngay + '</span>', 'Đếm cả lệnh phá kỷ luật', bar(t.lenh_hom_nay / q.lenh_ngay)],
    ['Thua liên tiếp', '<span class="num">' + t.chuoi_thua + ' / ' + q.thua_lien_tiep + '</span>', nghi && new Date(nghi.den) > now ? 'Nghỉ còn ' + dem(new Date(nghi.den) - now) : 'Chạm thì nghỉ ' + q.nghi_phut + ' phút', bar(t.chuoi_thua / q.thua_lien_tiep)],
    ['Đang mở', '<span class="num">' + ms.length + ' / ' + q.lenh_mo_max + '</span>', co ? 'Tạm tính <span class="' + cls(u) + '">' + dau(u) + '</span>' : 'Không có lệnh mở', bar(ms.length / q.lenh_mo_max), ms.length ? 'mo' : ''],
    ['Lãi/lỗ tháng', '<span class="num ' + cls(t.pnl_thang) + '">' + dau(t.pnl_thang) + '</span>', q.lo_thang > 0 ? 'Hạn mức lỗ tháng −' + so(t.gioi_han_thang) : 'Khóa lỗ tháng đang tắt', bar(q.lo_thang > 0 && t.pnl_thang < 0 ? -t.pnl_thang / (t.gioi_han_thang || 1) : 0), 'thang'],
  ].map(([k1, v, s, b, a]) => '<div class="mt' + (a ? ' bam" data-pnl="' + a + '" role="button" tabindex="0" title="Chạm để xem chi tiết và sửa cho khớp Binance' : '') + '"><div class="mt-k">' + k1 + (a ? '<i aria-hidden="true">›</i>' : '') + '</div><div class="mt-v">' + v + '</div>' + b + '<div class="mt-s">' + s + '</div></div>').join(''));
}
const TEN = {gio_chot: 'giờ chốt ngày', lo_thang: 'lỗ tháng', rui_ro_lenh: 'rủi ro/lệnh', lo_ngay: 'lỗ ngày', lenh_ngay: 'số lệnh/ngày', lenh_mo_max: 'lệnh mở cùng lúc', don_bay_max: 'đòn bẩy', rr_min: 'R:R', thua_lien_tiep: 'thua liên tiếp', nghi_phut: 'thời gian nghỉ', muc_tieu_ngay: 'mục tiêu ngày', checklist: 'checklist'};

// ── Bảng giá ──
function syms() { return [...new Set([...S.qt.watchlist, ...mo().map(l => l.symbol)])]; }
let dongGia = {};
function dungBangGia() {
  const sel = $('fSym').value;
  $('tbGia').innerHTML = S.qt.watchlist.map(s => '<tr data-s="' + esc(s) + '"><td class="sym">' + esc(ngan(s)) + '<small>' + esc(TEN_TS[s] || s.slice(ngan(s).length)) + '</small></td><td class="r num px" data-k="c">—</td><td class="r num" data-k="pct">—</td><td class="r num hide-s" data-k="fr">—</td><td class="r num hide-s" data-k="q">—</td><td class="r"><button class="x" type="button" data-xoa="' + esc(s) + '" aria-label="Bỏ ' + esc(s) + '">×</button></td></tr>').join('') || '<tr><td colspan="6" class="empty">Thêm một cặp để xem giá</td></tr>';
  dongGia = {};
  $('tbGia').querySelectorAll('tr[data-s]').forEach(tr => { const o = {tr}; tr.querySelectorAll('[data-k]').forEach(td => o[td.dataset.k] = td); dongGia[tr.dataset.s] = o; });
  const ds = syms();
  $('fSym').innerHTML = ds.map(s => '<option>' + esc(s) + '</option>').join('');
  $('fSym').value = ds.includes(sel) ? sel : (localStorage.getItem('fx_sym') && ds.includes(localStorage.getItem('fx_sym')) ? localStorage.getItem('fx_sym') : ds[0]);
  dungSimGia();
  veGia(true);
}
function veGia(het) {
  const now = Date.now(), chon = $('fSym').value;
  for (const s in dongGia) {
    const o = dongGia[s], p = P[s]; o.tr.classList.toggle('chon', s === chon);
    if (!p) continue;
    if (p.c && (het || p.moi)) {
      chu(o.c, gia(s, p.c)); thuoc(o.c, 'className', 'r num px ' + (p.dir > 0 ? 'up' : p.dir < 0 ? 'dn' : ''));
      if (p.moi && p.dir && o.c.animate) o.c.animate([{background: p.dir > 0 ? '#0A9B6322' : '#E0344A22'}, {background: 'transparent'}], 700);
      ghi(o.pct, '<span class="' + cls(p.pct) + '">' + dau(p.pct, 2) + '%</span>');
      chu(o.q, !p.q ? '—' : p.q >= 1e9 ? so(p.q / 1e9, 2) + ' tỷ' : so(p.q / 1e6, 1) + ' tr');
      p.moi = false;
    }
    if (p.fr != null) ghi(o.fr, '<span class="' + (p.fr < 0 ? 'dn' : '') + '">' + so(p.fr * 100, 4) + '%</span><br><span class="mu" style="font-size:11px">' + dem(p.ft - now) + '</span>');
  }
  capTieuDe();
}
function capTieuDe() {
  const chon = $('fSym').value, p = P[chon], t = (p && p.c ? gia(chon, p.c) + ' ' + ngan(chon) + ' · ' : '') + 'Kỷ luật Futures';
  if (document.title !== t) document.title = t;
}
function nhan(d) {
  if (!d || !d.s) return; const p = P[d.s] ||= {};
  if (d.e === '24hrTicker') { const c = +d.c; p.dir = p.c ? Math.sign(c - p.c) : 0; p.c = c; p.pct = +d.P; p.q = +d.q; p.moi = true; }
  else if (d.e === 'markPriceUpdate') { p.mark = +d.p; p.fr = +d.r; p.ft = +d.T; }
  hen();
}
// Binance gửi mỗi cặp ~2 tin/giây: gộp lại tối đa 4 lần vẽ/giây (mắt không phân biệt nhanh hơn), mục đang ẩn thì bỏ qua
let ban = false, veLuc = 0, daChay = false;
const NHIP = 250;
function hen() {
  if (ban) return; ban = true;
  setTimeout(() => document.hidden ? veNhip() : requestAnimationFrame(veNhip), Math.max(0, NHIP - (performance.now() - veLuc)));
}
function veNhip() {
  ban = false; veLuc = performance.now();
  if (document.hidden) { kiemDemo(); capTieuDe(); return; }
  if (xem('tq')) { veGia(); veMo(); } else capTieuDe();
  vePanel(); kiemDemo();
  if (xem('lenh')) tinhLenh();
  if (simHien()) veSim();
  if ($('dLai').open) veLai();
}

// Kết nối: /market (đường mới của Binance) → /stream (cũ) → dự phòng REST 3 giây/lần, thử lại WS sau 30 giây.
const BASES = ['wss://fstream.binance.com/market/stream', 'wss://fstream.binance.com/stream'];
let ws = null, lan = 0, restT = null, cuoi = 0, henWs = null;
function hienConn(k, t) { const c = $('conn'); c.className = 'conn ' + k; c.lastElementChild.textContent = t; c.title = t; }
function moWs() {
  clearTimeout(henWs); dongWs();
  const ds = syms(); if (!ds.length) return;
  const url = BASES[lan % BASES.length] + '?streams=' + ds.map(s => s.toLowerCase()).flatMap(s => [s + '@ticker', s + '@markPrice@1s']).join('/');
  let s; try { s = new WebSocket(url); } catch (e) { lan++; batRest(); henWs = setTimeout(moWs, 30000); return; }
  ws = s; let co = false;
  if (!restT) hienConn('', 'Đang kết nối Binance…');
  const cho = setTimeout(() => { if (!co) s.close(); }, 7000);
  s.onmessage = e => { cuoi = Date.now(); if (!co) { co = true; lan = 0; tatRest(); hienConn('ws', 'Giá trực tiếp · Binance'); } try { const m = JSON.parse(e.data); nhan(m.data || m); } catch (x) {} };
  s.onerror = () => s.close();
  s.onclose = () => {
    clearTimeout(cho); if (ws !== s) return; ws = null;
    if (co) { hienConn('', 'Mất kết nối, đang nối lại…'); henWs = setTimeout(moWs, 1500); }
    else { lan++; if (lan >= BASES.length) { batRest(); henWs = setTimeout(moWs, 30000); } else moWs(); }
  };
}
function dongWs() { if (ws) { const s = ws; ws = null; s.close(); } }
function batRest() { if (restT) return; hienConn('rest', 'Dự phòng: cập nhật 3 giây/lần'); keoRest(); restT = setInterval(keoRest, 3000); }
function tatRest() { clearInterval(restT); restT = null; }
async function keoRest() {
  const ok = await Promise.all(syms().map(async s => {
    try {
      const [t, m] = await Promise.all(['ticker/24hr', 'premiumIndex'].map(x => fetch('https://fapi.binance.com/fapi/v1/' + x + '?symbol=' + s).then(r => r.json())));
      nhan({e: '24hrTicker', s, c: t.lastPrice, P: t.priceChangePercent, q: t.quoteVolume});
      nhan({e: 'markPriceUpdate', s, p: m.markPrice, r: m.lastFundingRate, T: m.nextFundingTime}); return true;
    } catch (e) { return false; }
  }));
  if (restT && ok.length && !ok.some(Boolean)) hienConn('loi', 'Không lấy được giá Binance');
}
async function napSan() {
  try { localStorage.removeItem('fx_san'); const c = JSON.parse(localStorage.getItem('fx_san2') || 'null'); if (c && Date.now() - c.t < 864e5) { SAN = c.m; return; } } catch (e) {}
  try {
    const j = await (await fetch('https://fapi.binance.com/fapi/v1/exchangeInfo')).json(); const m = {};
    const le = v => Math.max(0, Math.round(-Math.log10(+v)));
    for (const s of j.symbols) {
      if (!/^(TRADIFI_)?PERPETUAL$/.test(s.contractType) || /^(CLOSE|SETTLING|DELIVERING|DELIVERED)$/.test(s.status)) continue;
      const pf = s.filters.find(f => f.filterType === 'PRICE_FILTER'), lf = s.filters.find(f => f.filterType === 'LOT_SIZE');
      if (pf && lf) m[s.symbol] = [le(pf.tickSize), le(lf.stepSize)];
    }
    SAN = m; try { localStorage.setItem('fx_san2', JSON.stringify({t: Date.now(), m})); } catch (e) {}
    veGia(true);
  } catch (e) {}
}

// ── Funding: Binance trừ/cộng vào ví mỗi kỳ (8h/4h/1h) = khối lượng × giá mark lúc chốt × funding rate ──
// Long trả khi rate dương, Short nhận (và ngược lại). Lịch sử funding là dữ liệu công khai, không cần khóa API.
async function layFunding(s, huong, qty, tu, den, gDu) {
  const r = await fetch('https://fapi.binance.com/fapi/v1/fundingRate?symbol=' + s + '&startTime=' + Math.floor(tu) + '&endTime=' + Math.floor(den) + '&limit=1000');
  const a = await r.json(); if (!Array.isArray(a)) throw new Error('funding');
  const side = huong === 'long' ? 1 : -1; let v = 0, n = 0;
  for (const x of a) { const t = +x.fundingTime; if (!(t > tu && t <= den)) continue; v -= side * qty * (+x.markPrice || gDu) * +x.fundingRate; n++; }
  return {v: Math.round(v * 1e6) / 1e6, n};
}
let fundChay = false;
async function capFunding(chiId) {
  if (fundChay && !chiId) return; fundChay = true;
  try {
    for (const l of mo()) {
      if (chiId && l.id !== chiId) continue;
      const now = Date.now(), f = FUND[l.id], p = P[l.symbol] || {}, khoa = l.symbol + l.huong + l.so_luong + l.mo_luc;
      if (!chiId && f && f.khoa === khoa && now < f.han) continue;
      try {
        const k = await layFunding(l.symbol, l.huong, l.so_luong, new Date(l.mo_luc).getTime(), now, p.mark || p.c || l.gia_vao);
        // Hỏi lại ngay sau kỳ funding tới (Binance ghi sổ trễ vài giây), muộn nhất 30 phút/lần
        FUND[l.id] = {v: k.v, n: k.n, t: now, khoa, han: p.ft > now ? Math.min(p.ft + 6e4, now + 18e5) : now + 3e5};
        if (Math.abs(k.v - (l.funding || 0)) >= 1e-6) await api('PUT', '/lenh/' + l.id + '/funding', {funding: k.v}).catch(() => {});
      } catch (e) { FUND[l.id] = {...(f || {}), loi: true, khoa, han: now + 3e5}; }
    }
  } finally { fundChay = false; }
}

// ── Lệnh mới: tính khối lượng + cổng kỷ luật (cùng câu chữ với máy chủ) ──
// ───────── Biến động: ATR 14 (Wilder) từ nến đã đóng trên Binance ─────────
const ATR = {}, TF_ATR = ['15m', '1h', '4h'];
let tfAtr = TF_ATR.includes(localStorage.getItem('fx_atr')) ? localStorage.getItem('fx_atr') : '1h';
function napAtr(s, tf = tfAtr) {
  const k = s + '|' + tf, c = ATR[k];
  if (!s || (c && (c.dang || Date.now() - c.t < (c.loi ? 2e4 : 6e4)))) return;
  ATR[k] = {...c, dang: true};
  fetch('https://fapi.binance.com/fapi/v1/klines?symbol=' + s + '&interval=' + tf + '&limit=100').then(r => r.json()).then(r => {
    const n = Array.isArray(r) ? r.slice(0, -1) : [];   // bỏ cây nến chưa đóng
    if (n.length < 20) throw new Error('thiếu nến');
    let pc = +n[0][4]; const tr = [];
    for (const x of n.slice(1)) { const h = +x[2], lo = +x[3]; tr.push(Math.max(h - lo, Math.abs(h - pc), Math.abs(lo - pc))); pc = +x[4]; }
    let a = tr.slice(0, 14).reduce((x, y) => x + y, 0) / 14;
    for (let i = 14; i < tr.length; i++) a = (a * 13 + tr[i]) / 14;
    ATR[k] = {v: a, t: Date.now()};
  }).catch(() => { ATR[k] = {v: c ? c.v : null, t: Date.now(), loi: true}; }).finally(hen);
}
const atrOf = (s, tf = tfAtr) => (ATR[s + '|' + tf] || {}).v ?? null;

// ───────── Long/Short + vùng thanh lý: dữ liệu công khai của Binance, tải thẳng từ trình duyệt (không cần khóa, không qua máy chủ) ─────────
// Tỷ lệ Long/Short (tài khoản toàn thị trường, vị thế top trader), mua/bán chủ động, Open Interest: số thật của Binance (giữ 30 ngày).
// Vùng thanh lý là ƯỚC TÍNH: mỗi giờ OI tăng là có thêm hợp đồng mới, mỗi hợp đồng có 1 bên Long + 1 bên Short mở quanh giá trung bình giờ đó;
// chia theo đòn bẩy giả định, giá thanh lý ≈ giá vào × (1 ∓ 1/đòn bẩy ± ký quỹ duy trì). Cụm bị bỏ khi giá đã chạm qua (đã cháy),
// co lại theo tỷ lệ khi OI giảm (lệnh được đóng). Cùng cách các trang bản đồ thanh lý dựng mô hình — cho biết thanh khoản dồn ở đâu, không phải số thật.
const LQ = {}, LQ_DB = [[10, .3], [25, .3], [50, .25], [100, .15]], FDATA = 'https://fapi.binance.com/futures/data/';
let lqVe = localStorage.getItem('fx_lqv') !== '0', lqTam = {k: ''};
const layDs = u => fetch(u).then(r => r.ok ? r.json() : Promise.reject(r.status)).then(j => Array.isArray(j) ? j : Promise.reject('dl'));
const gon = x => !isFinite(x) ? '—' : x >= 1e9 ? so(x / 1e9, 2) + ' tỷ' : x >= 1e6 ? so(x / 1e6, x >= 1e8 ? 0 : 1) + ' tr' : x >= 1e3 ? so(x / 1e3, 0) + ' nghìn' : so(x, 0);
function napLq(s) {
  const c = LQ[s]; if (!s || (c && (c.dang || Date.now() - c.t < (c.loi ? 6e4 : 3e5)))) return;
  LQ[s] = {...c, dang: true};
  const q = '?symbol=' + s + '&period=';
  Promise.allSettled([layDs(FDATA + 'globalLongShortAccountRatio' + q + '15m&limit=192'), layDs(FDATA + 'topLongShortPositionRatio' + q + '15m&limit=192'),
    layDs(FDATA + 'takerlongshortRatio' + q + '15m&limit=8'), layDs(FDATA + 'openInterestHist' + q + '1h&limit=500'), layDs('https://fapi.binance.com/fapi/v1/klines?symbol=' + s + '&interval=1h&limit=500')])
    .then(r => {
      const [ga, tp, tk, oi, kl] = r.map(x => x.status === 'fulfilled' && x.value.length ? x.value : null);
      LQ[s] = {t: Date.now(), ga, tp, tk, oi, kl, mh: oi && kl && oi.length > 24 ? moHinhTl(s, oi, kl) : null, loi: !ga && !tp && !oi};
    }).catch(() => { LQ[s] = {...(c || {}), dang: false, t: Date.now(), loi: !(c && c.t && !c.loi)}; }).finally(() => { if (simHien()) veSim(); });
}
function moHinhTl(s, oi, kl) {
  const m = mmrOf(s), H = 36e5, by = new Map(oi.map(x => [Math.round(+x.timestamp / H) * H, +x.sumOpenInterest])), cum = [];
  for (const x of kl) {
    const t = +x[0], h = +x[2], lo = +x[3], c = +x[4];
    for (const z of cum) if (z.q && (z.l ? lo <= z.p : h >= z.p)) z.q = 0;   // giá đã quét qua → cụm đã cháy
    const o0 = by.get(t), o1 = by.get(t + H); if (!(o0 > 0) || o1 == null) continue;
    if (o1 > o0) { const p = (h + lo + c) / 3, dq = o1 - o0; for (const [L, w] of LQ_DB) cum.push({p: p * (1 - 1 / L + m), q: dq * w, l: 1}, {p: p * (1 + 1 / L - m), q: dq * w, l: 0}); }
    else if (o1 < o0) { const f = o1 / o0; for (const z of cum) z.q *= f; }
  }
  return cum.filter(z => z.q > 0).map(z => ({p: z.p, u: z.q * z.p, l: z.l}));
}
// Tóm tắt quanh giá g: tỷ lệ L/S, OI, cụm thanh lý lớn nhất mỗi phía (gom ô 0,25% giá, ghép ô kề nhau), tổng thanh lý trong ±1/2/5%
function tomLq(s, g) {
  const d = LQ[s]; if (!d || !d.t || d.loi || !g) return null;
  const key = s + '|' + d.t + '|' + Math.round(Math.log(g) * 2000);
  if (lqTam.k === key) return lqTam.v;
  const cuoi = a => a[a.length - 1], lui = (a, n) => a.length > n ? a[a.length - 1 - n] : null, r = {t: d.t};
  const ls = a => { const y = lui(a, 96); return {long: +cuoi(a).longAccount, ls: +cuoi(a).longShortRatio, ls24: y ? +y.longShortRatio : null, sp: a.slice(-96).map(z => +z.longShortRatio)}; };
  if (d.ga) r.ga = ls(d.ga); if (d.tp) r.tp = ls(d.tp);
  if (d.tk) { const a = d.tk.slice(-4), mua = a.reduce((x, z) => x + +z.buyVol, 0), ban = a.reduce((x, z) => x + +z.sellVol, 0); r.tk = ban > 0 ? mua / ban : null; }
  if (d.oi) { const x = cuoi(d.oi), pc = b => b && +b.sumOpenInterest > 0 ? (+x.sumOpenInterest / +b.sumOpenInterest - 1) * 100 : null; r.oi = {u: +x.sumOpenInterestValue, d4: pc(lui(d.oi, 4)), d24: pc(lui(d.oi, 24)), sp: d.oi.slice(-48).map(z => +z.sumOpenInterestValue)}; }
  if (d.kl && d.kl.length > 25) { const k0 = d.kl[d.kl.length - 25]; r.g24 = (g / +k0[4] - 1) * 100; }
  if (d.mh) {
    const b = g * .0025, o = new Map();
    for (const z of d.mh) {
      if (Math.abs(z.p / g - 1) > .15 || (z.l ? z.p >= g : z.p <= g)) continue;
      const i = Math.floor(z.p / b), k = z.l + ':' + i; let x = o.get(k); if (!x) o.set(k, x = {l: z.l, i, u: 0, pu: 0}); x.u += z.u; x.pu += z.p * z.u;
    }
    const o2 = [...o.values()];
    const dinh = l => {
      const a = o2.filter(x => x.l === l), chon = [];
      for (const x of a.slice().sort((p, q) => q.u - p.u)) {
        if (chon.length >= 6) break; if (chon.some(c => Math.abs(c.i - x.i) <= 2)) continue;
        const ke = a.filter(y => Math.abs(y.i - x.i) <= 1 && y.u >= x.u * .4), u = ke.reduce((t, y) => t + y.u, 0);
        chon.push({v: ke.reduce((t, y) => t + y.pu, 0) / u, u, lo: Math.min(...ke.map(y => y.i)) * b, hi: (Math.max(...ke.map(y => y.i)) + 1) * b, i: x.i});
      }
      return chon;
    };
    // Tối đa 6 cụm mỗi phía (lớn trước); bảng hiện 3 cụm lớn nhất. maxU5 = cụm lớn nhất trong ±5% — mốc so sánh khi xét SL / TP / điểm vào
    r.tren = dinh(0); r.duoi = dinh(1); const all = [...r.tren, ...r.duoi]; r.maxU = Math.max(0, ...r.tren.slice(0, 3).map(c => c.u), ...r.duoi.slice(0, 3).map(c => c.u)); r.maxU5 = Math.max(0, ...all.filter(c => Math.abs(c.v / g - 1) <= .05).map(c => c.u));
    const tong = (l, pc) => o2.filter(x => x.l === l && Math.abs(x.pu / x.u / g - 1) <= pc).reduce((t, x) => t + x.u, 0);
    r.cong = [1, 2, 5].map(pc => [pc, tong(0, pc / 100), tong(1, pc / 100)]);
  }
  lqTam = {k: key, v: r}; return r;
}
// Đọc nhanh: đám đông vs top trader, OI vs giá 24h, funding, cụm thanh lý phía nào lớn hơn trong ±2%
function docLq(r, s) {
  const o = [], pc = x => so(x * 100, 0) + '%', fr = (P[s] || {}).fr;
  if (r.ga) {
    const lp = r.ga.long;
    o.push(lp >= .6 ? ['vang', 'Đám đông nghiêng <b>Long</b>: ' + pc(lp) + ' tài khoản đang Long.'] : lp <= .4 ? ['vang', 'Đám đông nghiêng <b>Short</b>: ' + pc(1 - lp) + ' tài khoản đang Short.'] : ['', 'Tài khoản Long/Short khá cân bằng (' + pc(lp) + ' Long).']);
    if (r.tp) {
      const tl = r.tp.ls;
      o.push(lp >= .55 && tl < 1 ? ['vang', 'Top trader lại nghiêng Short (tỷ lệ vị thế ' + so2(tl) + ') — ngược đám đông: Long nhỏ lẻ dễ bị quét.']
        : lp <= .45 && tl > 1 ? ['vang', 'Top trader lại nghiêng Long (tỷ lệ vị thế ' + so2(tl) + ') — ngược đám đông: Short nhỏ lẻ dễ bị quét.']
        : ['', 'Top trader cùng hướng đám đông (tỷ lệ vị thế ' + so2(tl) + ').']);
    }
  }
  if (r.oi && r.oi.d24 != null && r.g24 != null) {
    const a = r.oi.d24, gg = r.g24, A = dau(a, 1) + '%', G = dau(gg, 1) + '%';
    o.push(a > 2 && gg > 0 ? ['', 'OI ' + A + ' cùng giá ' + G + ' trong 24h: tiền mới vào phe Long — xu hướng có lực, nhưng bên dưới tích thêm nhiều Long đòn bẩy.']
      : a > 2 ? ['vang', 'OI ' + A + ' khi giá ' + G + ' trong 24h: Short mới mở mạnh — giá bật lên dễ kích hoạt thanh lý Short dây chuyền.']
      : a < -2 && gg > 0 ? ['', 'OI ' + A + ' khi giá ' + G + ' trong 24h: chủ yếu Short đóng / cắt lỗ — lực tăng yếu hơn tiền mới vào.']
      : a < -2 ? ['', 'OI ' + A + ' khi giá ' + G + ' trong 24h: Long đóng / bị thanh lý — áp lực bán có thể sắp cạn.']
      : ['', 'OI gần như đi ngang 24h (' + A + ', giá ' + G + ').']);
  }
  if (fr != null && Math.abs(fr) >= 5e-4) o.push(['vang', 'Funding ' + dau(fr * 100, 4) + '%/kỳ: phe ' + (fr > 0 ? 'Long' : 'Short') + ' trả phí cao — thị trường đang nóng phía ' + (fr > 0 ? 'Long' : 'Short') + '.']);
  if (r.cong) {
    const [, tr, du] = r.cong[1], lon = Math.max(tr, du), nho = Math.min(tr, du);
    if (lon > 0 && (nho === 0 || lon / nho >= 1.5)) o.push(['', 'Trong ±2%: thanh lý ' + (tr > du ? 'Short phía trên' : 'Long phía dưới') + ' ≈ ' + gon(lon) + ' USDT' + (nho > 0 ? ', gấp ' + so(lon / nho, 1) + ' lần phía ' + (tr > du ? 'dưới' : 'trên') : '') + ' — giá dễ bị hút ' + (tr > du ? 'lên' : 'xuống') + ' quét trước.']);
  }
  return o;
}
const spark = (a, mau) => {
  if (!a || a.length < 2) return ''; const lo = Math.min(...a), sp = Math.max(...a) - lo || 1;
  return '<svg class="lq-sp" viewBox="0 0 100 22" preserveAspectRatio="none" aria-hidden="true"><polyline fill="none" stroke="' + mau + '" stroke-width="1.5" vector-effect="non-scaling-stroke" points="' + a.map((v, i) => (i / (a.length - 1) * 100).toFixed(1) + ',' + (21 - (v - lo) / sp * 20).toFixed(1)).join(' ') + '"/></svg>';
};
function veLq(s, g) {
  const d = LQ[s], el = $('mpLq'), r = d && d.t && !d.loi ? tomLq(s, g) : null;
  chu($('lqTom'), !d || !d.t ? 'đang tải…' : d.loi ? 'chưa tải được' : !r ? 'chờ giá…' : [r.ga ? 'Long ' + so(r.ga.long * 100, 0) + '%' : '', r.oi && r.oi.d24 != null ? 'OI ' + dau(r.oi.d24, 1) + '% 24h' : ''].filter(Boolean).join(' · '));
  chu($('lqCs'), ngan(s) + ' · Binance USDⓈ-M' + (d && d.t && !d.loi ? ' · cập nhật ' + hm(d.t) + ', 5 phút/lần' : ''));
  if (!d || !d.t) return veGiu(el, '<div class="lq-cho">Đang tải tỷ lệ Long/Short và Open Interest từ Binance…</div>');
  if (d.loi) return veGiu(el, '<div class="lq-cho">Không tải được dữ liệu Long/Short từ Binance — app tự thử lại sau 1 phút.</div>');
  if (!r) return veGiu(el, '<div class="lq-cho">Đang chờ giá ' + esc(ngan(s)) + '…</div>');
  const ls = x => x ? '<span class="up">' + so(x.long * 100, 0) + '%</span> / <span class="dn">' + so((1 - x.long) * 100, 0) + '%</span>' : '—';
  const lsS = x => x ? '<span class="lq-bar"><i style="width:' + (x.long * 100).toFixed(1) + '%"></i></span>tỷ lệ ' + so2(x.ls) + (x.ls24 != null ? ' · 24h trước ' + so2(x.ls24) : '') : 'chưa có số';
  const o = [
    ['Tài khoản Long / Short', ls(r.ga), lsS(r.ga), r.ga && spark(r.ga.sp, '#4F6BED')],
    ['Top trader · vị thế', ls(r.tp), lsS(r.tp), r.tp && spark(r.tp.sp, '#4F6BED')],
    ['Mua / bán chủ động 1h', r.tk != null ? '<span class="' + (r.tk >= 1 ? 'up' : 'dn') + '">' + so2(r.tk) + '</span>' : '—', r.tk != null ? (r.tk >= 1.05 ? 'phe mua chủ động lấn át' : r.tk <= .95 ? 'phe bán chủ động lấn át' : 'mua bán cân bằng') : 'chưa có số', ''],
    ['Open Interest', r.oi ? gon(r.oi.u) : '—', r.oi ? 'USDT' + (r.oi.d24 != null ? ' · <span class="' + cls(r.oi.d24) + '">' + dau(r.oi.d24, 1) + '%</span> 24h' : '') + (r.oi.d4 != null ? ' · <span class="' + cls(r.oi.d4) + '">' + dau(r.oi.d4, 1) + '%</span> 4h' : '') : 'chưa có số', r.oi && spark(r.oi.sp, '#56634C')],
  ];
  // Mỗi phía: tối đa 4 cụm gần giá nhất trong số cụm ≥ 30% cụm lớn nhất phía đó
  const gan = a => { const m = Math.max(0, ...(a || []).map(c => c.u)); return (a || []).filter(c => c.u >= .3 * m).sort((x, y) => Math.abs(x.v - g) - Math.abs(y.v - g)).slice(0, 4); };
  const vT = gan(r.tren), vD = gan(r.duoi), mU = Math.max(1, ...vT.map(c => c.u), ...vD.map(c => c.u));
  const doc = docLq(r, s), dz = (c, l) => '<div class="lq-r ' + (l ? 'du' : 'tr') + '"><span class="num">' + gia(s, c.v) + '</span><span class="num mu">' + dau((c.v / g - 1) * 100, 1) + '%</span><span class="num">≈ ' + gon(c.u) + '</span><i style="width:' + Math.max(4, c.u / mU * 100).toFixed(0) + '%"></i></div>';
  const cot = (a, l, ten) => '<div><div class="lq-vh ' + (l ? 'du' : 'tr') + '">' + ten + '</div>' + (a.length ? a.map(c => dz(c, l)).join('') : '<div class="mu lq-0">Chưa có cụm đáng kể trong ±15%</div>') + '</div>';
  const L = LIQ[s], gio = Date.now() - 36e5, ds = L ? L.ds.filter(x => x.t >= gio) : [], tong = l => ds.filter(x => x.l === l).reduce((a, x) => a + x.u, 0);
  veGiu(el, '<div class="lq-c1"><div class="lq-k">' + o.map(([a, b, c2, sp]) => '<div><span class="k">' + a + '</span><span class="v num">' + b + '</span><span class="s">' + c2 + '</span>' + (sp || '') + '</div>').join('') + '</div>'
    + (doc.length ? '<ul class="lq-doc">' + doc.map(([m, t]) => '<li class="' + m + '"><span>' + t + '</span></li>').join('') + '</ul>' : '') + '</div><div class="lq-c2">'
    + (r.cong ? '<div class="lq-t">Vùng thanh lý ước tính</div><div class="lq-v">' + cot(vT, 0, '↑ Trên giá · Short bị thanh lý') + cot(vD, 1, '↓ Dưới giá · Long bị thanh lý') + '</div>'
      + '<div class="lq-cg">Tổng theo khoảng giá: ' + r.cong.map(([pc, tr, du]) => '±' + pc + '% <b class="lq-tr">↑ ' + gon(tr) + '</b> / <b class="lq-du">↓ ' + gon(du) + '</b>').join(' · ') + ' USDT</div>'
      : '<div class="mu lq-0">Chưa đủ lịch sử Open Interest để ước tính vùng thanh lý.</div>')
    + '<div class="lq-t">Thanh lý thật trên Binance <small>' + (liqSym === s && liqCo ? '● trực tiếp' : 'đang kết nối…') + '</small></div>'
    + (ds.length ? '<div class="lq-cg">' + (L.tu > gio ? 'Từ ' + hm(L.tu) : '1 giờ qua') + ': <b class="lq-du">Long ' + gon(tong(1)) + '</b> · <b class="lq-tr">Short ' + gon(tong(0)) + '</b> USDT bị thanh lý (' + ds.length + ' lệnh)</div><div class="lq-ds">'
        + ds.slice(-5).reverse().map(x => '<div><span class="mu">' + hm(x.t) + '</span><b class="' + (x.l ? 'lq-du' : 'lq-tr') + '">' + (x.l ? 'Long' : 'Short') + '</b><span class="num">' + gia(s, x.p) + '</span><span class="num">≈ ' + gon(x.u) + '</span></div>').join('') + '</div>'
      : '<div class="mu lq-0">Chưa có lệnh thanh lý ' + esc(ngan(s)) + ' nào' + (L ? ' từ ' + hm(L.tu) : '') + '.</div>') + '</div>'
    + '<div class="ai-ft lq-ft">Long/Short, mua/bán chủ động, OI: số của Binance, cập nhật ' + hm(d.t) + ' (5 phút/lần). Vùng thanh lý là <b>ước tính</b>: Open Interest tăng trong ~3 tuần × đòn bẩy giả định 10/25/50/100x, bỏ các cụm giá đã quét qua — cho biết thanh khoản dồn ở đâu, không phải số thật. Thanh lý thật: mỗi giây Binance chỉ gửi lệnh lớn nhất nên tổng thấp hơn thực tế.</div>');
}
// Thanh lý thật: luồng công khai <cặp>@forceOrder của cặp đang xem (SELL = Long bị thanh lý, BUY = Short bị thanh lý)
const LIQ = {}, LIQ_URL = ['wss://fstream.binance.com/ws/', 'wss://fstream.binance.com/market/ws/'];
let liqWs = null, liqSym = '', liqCo = false, liqLan = 0, liqHen = null;
function moLiq(s) {
  if (liqSym === s && (liqWs || liqHen)) return;
  clearTimeout(liqHen); liqHen = null; if (liqWs) { const o = liqWs; liqWs = null; o.close(); }
  liqSym = s; liqCo = false; if (!s) return;
  LIQ[s] = LIQ[s] || {ds: [], tu: Date.now()};
  let w; try { w = new WebSocket(LIQ_URL[liqLan % LIQ_URL.length] + s.toLowerCase() + '@forceOrder'); } catch (e) { return; }
  liqWs = w;
  w.onopen = () => { if (liqWs === w) { liqCo = true; hen(); } };
  w.onmessage = e => {
    try {
      const m = JSON.parse(e.data), x = m.data || m, o = x.o; if (x.e !== 'forceOrder' || !o || o.s !== s) return;
      const q = +o.z || +o.q, p = +o.ap || +o.p; if (!(q > 0 && p > 0)) return;
      const L = LIQ[s]; L.ds.push({t: +o.T || Date.now(), l: o.S === 'SELL' ? 1 : 0, p, u: q * p}); if (L.ds.length > 300) L.ds.shift(); hen();
    } catch (x) {}
  };
  w.onerror = () => w.close();
  w.onclose = () => {
    if (liqWs !== w) return; const daCo = liqCo; liqWs = null; liqCo = false; if (!daCo) liqLan++;
    liqHen = setTimeout(() => { liqHen = null; if (liqSym === s) { liqSym = ''; moLiq(s); } }, daCo ? 3000 : 15000);
  };
}

// ───────── Mô phỏng lệnh demo + biểu đồ nến trực tiếp ─────────
const TF_SIM = {'5m': 3e5, '15m': 9e5, '1h': 36e5, '4h': 144e5, '1d': 864e5}, KL = {};
let mpH = 'long', mpTf = TF_SIM[localStorage.getItem('fx_mptf')] ? localStorage.getItem('fx_mptf') : '15m', mpCham = 'sl', mpTruc = null, mpDong = {};
const simHien = () => !(DT.matches && $('cSim').classList.contains('v-an'));
function napKl(s, tf) {
  const k = s + '|' + tf, c = KL[k];
  if (!s || (c && (c.dang || Date.now() - c.t < (c.loi ? 2e4 : 6e4)))) return;
  KL[k] = {...c, dang: true};
  fetch('https://fapi.binance.com/fapi/v1/klines?symbol=' + s + '&interval=' + tf + '&limit=150').then(r => r.json()).then(r => {
    if (!Array.isArray(r) || !r.length) throw new Error('nến');
    KL[k] = {t: Date.now(), n: r.map(x => [+x[0], +x[1], +x[2], +x[3], +x[4]])};
  }).catch(() => { KL[k] = {...(c || {}), dang: false, t: Date.now(), loi: true}; }).finally(() => { if (simHien()) veSim(); });
}
// Ghép giá trực tiếp vào cây nến cuối (mở nến mới khi qua khung giờ)
function nenSong(s, tf) {
  const c = KL[s + '|' + tf], g = (P[s] || {}).c; if (!c || !c.n) return null;
  const n = c.n, ms = TF_SIM[tf], l = n[n.length - 1];
  if (g) {
    const t0 = Math.floor(Date.now() / ms) * ms;
    if (t0 > l[0]) { n.push([t0, l[4], Math.max(l[4], g), Math.min(l[4], g), g]); if (n.length > 300) n.shift(); }
    else { l[2] = Math.max(l[2], g); l[3] = Math.min(l[3], g); l[4] = g; }
  }
  return n;
}
function liqCua(long, vao, qty, lev, s, cross) { return giaTl(long, vao, qty, mmrOf(s), cross ? ganhCross(null) - vao * qty * S.qt.phi_taker / 100 : vao * qty / lev); }
function docSim() {
  const s = $('mpSym').value, p = P[s] || {}, vaoTay = num($('mpVao').value);
  return {s, p, h: mpH, gNay: p.c || null, vaoTay, vao: vaoTay ?? p.c ?? null, lev: Math.min(150, Math.max(1, Math.round(num($('mpLev').value) || 1))), kl: num($('mpKl').value), sl: num($('mpSl').value), tp: num($('mpTp').value)};
}
function tinhSim(d) {
  if (!d.vao) return null;
  const s = d.s, vao = d.vao, lev = d.lev, long = d.h === 'long', f = S.qt.phi_taker / 100, von = S.tt.von_hien_tai;
  const slDung = d.sl != null && (long ? d.sl < vao : d.sl > vao), tpDung = d.tp != null && (long ? d.tp > vao : d.tp < vao);
  let qty = null, tuDong = false;
  if (d.kl > 0) qty = quyKl(d.kl * lev, vao, s);
  else if (slDung) { qty = qtyRui(vao, d.sl, s); tuDong = true; }
  if (!qty) return {thieu: true, slDung, tpDung};
  const noti = vao * qty, ky = noti / lev, phiMo = noti * f, liqC = liqCua(long, vao, qty, lev, s, true), liqI = liqCua(long, vao, qty, lev, s, false), liq = laCross() ? liqC : liqI;
  const pnlAt = g => (long ? g - vao : vao - g) * qty - (vao + g) * qty * f;
  return {qty, tuDong, noti, ky, phiMo, liq, liqC, liqI, slDung, tpDung, pnlAt, atSl: slDung ? pnlAt(d.sl) : null, atTp: tpDung ? pnlAt(d.tp) : null,
    rr: slDung && tpDung ? Math.abs(d.tp - vao) / Math.abs(vao - d.sl) : null, hv: long ? vao * (1 + f) / (1 - f) : vao * (1 - f) / (1 + f),
    fund: d.p.fr != null ? -(long ? 1 : -1) * qty * (d.p.mark || vao) * d.p.fr : null, slSauTl: slDung && liq != null && (long ? d.sl <= liq : d.sl >= liq)};
}
// Khối lượng theo rủi ro đề xuất (đã giảm theo trạng thái: chuỗi thua, vừa thua, sụt vốn…)
const ruiDeXuat = () => { const dx = quyetDinh(); return dx.f > 0 ? dx.usdt : S.tt.von_hien_tai * S.qt.rui_ro_lenh / 100; };
function qtyRui(vao, sl, s) { const m = 10 ** qDec(s, vao), q = Math.floor(ruiDeXuat() / (Math.abs(vao - sl) + (vao + sl) * S.qt.phi_taker / 100) * m) / m; return q > 0 ? q : null; }
const fmtG = (s, g) => g.toFixed(pDec(s, g)).replace('.', ','), fmtU = x => String(+x.toFixed(2)).replace('.', ',');
// Phân phối chuẩn: xác suất chạm một mức giá trong T giờ (chuyển động ngẫu nhiên, nguyên lý phản xạ)
function Phi(x) { const t = 1 / (1 + .3275911 * Math.abs(x) / Math.SQRT2), y = 1 - (((((1.061405429 * t - 1.453152027) * t) + 1.421413741) * t - .284496736) * t + .254829592) * t * Math.exp(-x * x / 2); return x >= 0 ? (1 + y) / 2 : (1 - y) / 2; }
const pCham = (d, sig) => !(sig > 0) || d == null ? null : d <= 0 ? 1 : Math.min(1, 2 * (1 - Phi(d / sig)));
function atrNen(n) {
  const c = n.slice(0, -1); if (c.length < 16) return null;
  let pc = c[0][4]; const tr = []; for (const x of c.slice(1)) { tr.push(Math.max(x[2] - x[3], Math.abs(x[2] - pc), Math.abs(x[3] - pc))); pc = x[4]; }
  let a = tr.slice(0, 14).reduce((x, y) => x + y, 0) / 14; for (let i = 14; i < tr.length; i++) a = (a * 13 + tr[i]) / 14; return a;
}
// Giữ nguyên khối đang được chạm, để giá chạy liên tục không thay mất nút người dùng đang bấm
function veGiu(el, h) { if (el._giu || el._h === h) return; el._h = h; el.innerHTML = h; }
// Giá nhảy nhiều lần mỗi giây: chỉ ghi vào trang khi nội dung thật sự đổi (đỡ tính lại bố cục, đỡ tốn pin).
// el._giu = đang chạm vào khối đó → giữ nguyên để cú bấm không bị mất vì nút vừa bị vẽ lại.
const ghi = veGiu, chu = (el, t) => { if (el.textContent !== t) el.textContent = t; }, thuoc = (el, k, v) => { if (el[k] !== v) el[k] = v; };
function giuKhiCham(el) { el.addEventListener('pointerdown', () => el._giu = true); ['pointerup', 'pointercancel', 'pointerleave'].forEach(t => el.addEventListener(t, () => setTimeout(() => el._giu = false, 400))); }
function tyLeThang(s, h) {
  const dong = S.lenh.filter(l => l.trang_thai === 'dong'), ls = thongKe(dong.filter(l => l.symbol === s && l.huong === h)), la = thongKe(dong);
  return ls.n >= 5 ? {wr: ls.wr, nguon: esc(ngan(s)) + ' ' + (h === 'long' ? 'Long' : 'Short') + ' (' + ls.n + ' lệnh)'} : la.n >= 10 ? {wr: la.wr, nguon: 'mọi lệnh (' + la.n + ' lệnh)'} : {wr: null, nguon: ''};
}
// ── Điểm vào gợi ý: vùng hỗ trợ/kháng cự từ đỉnh/đáy nến (fractal 3 nến mỗi bên, gom các mức cách nhau ≤ 0,35 ATR),
// so sánh vào ngay với chờ hồi về vùng hỗ trợ theo R:R, khả năng khớp trong 24 giờ và kỳ vọng theo tỷ lệ thắng thật
function mucGia(n, aC) {
  const c = n.slice(-121, -1), k = 3, dd = [];
  for (let i = k; i < c.length - k; i++) {
    let cao = true, thap = true;
    for (let j = i - k; j <= i + k; j++) { if (j === i) continue; if (c[j][2] > c[i][2]) cao = false; if (c[j][3] < c[i][3]) thap = false; }
    if (cao) dd.push(c[i][2]); if (thap) dd.push(c[i][3]);
  }
  const gom = [];
  dd.sort((a, b) => a - b).forEach(v => { const g = gom[gom.length - 1]; if (g && v - g.hi <= .35 * aC) { g.hi = v; g.tong += v; g.cham++; } else gom.push({lo: v, hi: v, tong: v, cham: 1}); });
  return gom.map(g => ({v: g.tong / g.cham, lo: g.lo, hi: g.hi, cham: g.cham}));
}
function vungVao(d) {
  const s = d.s, g = d.gNay, n = (KL[s + '|' + mpTf] || {}).n; if (!g || !n || n.length < 40) return null;
  const aC = atrNen(n); if (!aC) return null;
  const long = d.h === 'long', sg = long ? 1 : -1, muc = mucGia(n, aC), f = S.qt.phi_taker / 100;
  const ht = muc.filter(m => sg * (g - m.v) > .3 * aC).sort((a, b) => Math.abs(g - a.v) - Math.abs(g - b.v));   // vùng đỡ phía sau hướng lệnh
  const kc = muc.filter(m => sg * (m.v - g) > .3 * aC).sort((a, b) => Math.abs(g - a.v) - Math.abs(g - b.v));   // vùng cản phía trước
  const a1 = atrOf(s, '1h') || aC * Math.sqrt(36e5 / TF_SIM[mpTf]), s24 = a1 / 1.6 * Math.sqrt(24);
  const {wr, nguon} = tyLeThang(s, d.h), rrMin = Math.max(S.qt.rr_min || 0, 1.5), rrDat = Math.max(2, S.qt.rr_min || 0), R = ruiDeXuat();
  const sau = m => long ? m.lo - .25 * aC : m.hi + .25 * aC, ten = m => gia(s, m.v) + (m.cham > 1 ? ' · chạm ' + m.cham + ' lần' : '');
  const vDo = long ? 'vùng đỡ' : 'vùng cản', vTr = long ? 'vùng cản' : 'vùng đỡ', rMin = 1.05 * aC;   // SL ≥ 1 ATR: khớp ngưỡng nhiễu của phần chấm điểm
  const pa = [], tao = (o, e, sl) => {
    const r = Math.abs(e - sl); if (!(r > 0)) return;
    // TP: vùng cản đầu tiên cách ≥ R:R tối thiểu (đặt trước vùng cản 0,1 ATR); không có thì R:R mặc định
    const tpOf = m => (long ? m.lo : m.hi) - sg * .1 * aC, t = muc.filter(m => sg * (tpOf(m) - e) >= rrMin * r - 1e-9).sort((a, b) => Math.abs(e - a.v) - Math.abs(e - b.v))[0];
    const tp = t ? tpOf(t) : e + sg * rrDat * r, rew = Math.abs(tp - e), chan = t ? null : muc.filter(m => sg * (m.v - e) > 0 && sg * (tp - m.v) > 0).sort((a, b) => Math.abs(e - a.v) - Math.abs(e - b.v))[0];
    const thang = R * (rew - (e + tp) * f) / (r + (e + sl) * f), can = R / (R + thang), pF = o.kieu === 'ngay' ? 1 : pCham(Math.abs(g - e), s24);
    pa.push({...o, e, sl, tp, rr: rew / r, pF, can, ev: wr != null && thang > 0 ? pF * (wr * thang - (1 - wr) * R) : null, tpMo: t ? 'TP trước ' + vTr + ' ' + ten(t) : chan ? 'TP ' + so(rrDat, 1) + 'R — phải vượt ' + vTr + ' ' + ten(chan) + ' (quá gần để chốt)' : 'TP ' + so(rrDat, 1) + 'R (phía trước chưa có ' + vTr + ' rõ)'});
  };
  // 1) Vào ngay: SL sau vùng đỡ (Long) / vùng cản (Short) gần nhất nếu cách 1–3 ATR, không thì 1,5 ATR
  const m0 = ht.find(m => { const x = sg * (g - sau(m)); return x >= rMin && x <= 3 * aC; });
  tao({kieu: 'ngay', ten: 'Vào ngay', mo: m0 ? 'SL sau ' + vDo + ' ' + ten(m0) : 'SL 1,5 ATR (chưa có ' + vDo + ' phù hợp)'}, g, m0 ? sau(m0) : g - sg * 1.5 * aC);
  // 2–3) Chờ hồi về vùng thứ 1, 2 (Limit ngay trên/dưới mép vùng để dễ khớp), SL sau vùng thêm 0,25 ATR và không sát hơn 1 ATR
  let soHoi = 0;
  ht.slice(0, 2).forEach(m => {
    const e = long ? m.hi + .1 * aC : m.lo - .1 * aC; if (sg * (g - e) < .3 * aC || Math.abs(g - e) > 5 * aC) return;
    const sl = Math.abs(e - sau(m)) < rMin ? e - sg * rMin : sau(m);
    tao({kieu: 'hoi', ten: soHoi++ ? 'Chờ hồi sâu' : (long ? 'Chờ hồi về vùng đỡ' : 'Chờ hồi lên vùng cản'), mo: 'Limit ở mép ' + vDo + ' ' + ten(m)}, e, sl);
  });
  // 4) Chờ quét thanh lý: Limit giữa cụm thanh lý ước tính phía sau (giá quét cụm thường để lại râu nến dài rồi đảo chiều), SL sau cụm 0,6 ATR
  const lq = tomLq(s, g), cq = lq && lq.maxU5 > 0 ? ((long ? lq.duoi : lq.tren) || []).filter(c => c.u >= .35 * lq.maxU5 && sg * (g - c.v) >= .5 * aC && sg * (g - c.v) <= 5 * aC).sort((a, b) => b.u - a.u)[0] : null;
  if (cq && !pa.some(o => Math.abs(o.e - cq.v) < .3 * aC)) { const sl0 = long ? cq.lo - .6 * aC : cq.hi + .6 * aC; tao({kieu: 'hoi', ten: 'Chờ quét thanh lý', mo: 'Limit giữa vùng thanh lý ' + (long ? 'Long' : 'Short') + ' ước tính ' + gia(s, cq.lo) + '–' + gia(s, cq.hi) + ' (≈ ' + gon(cq.u) + ' USDT)'}, cq.v, Math.abs(cq.v - sl0) < rMin ? cq.v - sg * rMin : sl0); }
  // Vị trí giá trong biên 30 nến: Long ở trên 70% / Short dưới 30% là đuổi giá → ưu tiên phương án chờ hồi nếu có
  const c30 = n.slice(-31, -1), lo30 = Math.min(...c30.map(x => x[3])), hi30 = Math.max(...c30.map(x => x[2])), vt = hi30 > lo30 ? (g - lo30) / (hi30 - lo30) : .5;
  const cao = long ? vt > .7 : vt < .3, uu = a => { if (!cao) return a; const h = a.filter(o => o.kieu === 'hoi'); return h.length ? h : a; };
  // Chọn: có lịch sử thì kỳ vọng lớn nhất (phải dương); chưa đủ lịch sử thì R:R tốt nhất trong các phương án dễ khớp (≥ 45%)
  const dat = pa.filter(o => o.rr >= rrMin - 1e-9);
  let tot = null, vi = '';
  if (wr != null) {
    const duong = dat.filter(o => o.ev > 0), maxEv = Math.max(...duong.map(o => o.ev)); tot = uu(duong).sort((a, b) => b.ev - a.ev)[0] || null;
    vi = !tot ? 'với tỷ lệ thắng ' + so(wr * 100, 0) + '% của ' + nguon + ', chưa phương án nào có kỳ vọng dương'
      : (tot.ev < maxEv ? 'giá đang đuổi ở vùng cao của biên, chờ hồi vẫn có kỳ vọng ' : 'kỳ vọng cao nhất: ') + dau(tot.ev) + ' USDT mỗi lần đặt, theo tỷ lệ thắng ' + so(wr * 100, 0) + '% của ' + nguon;
  } else {
    tot = uu(dat.filter(o => o.pF >= .45)).sort((a, b) => b.rr - a.rr)[0] || dat.sort((a, b) => b.pF * b.rr - a.pF * a.rr)[0] || null;
    vi = tot ? (cao && tot.kieu === 'hoi' ? 'giá đang ở vùng cao của biên nên ưu tiên chờ hồi; ' : '') + 'R:R tốt nhất trong các phương án dễ khớp (chưa đủ 10 lệnh lịch sử để tính kỳ vọng)' : '';
  }
  return {pa, tot, vi, wr, aC, ht, kc, vt, lo30, hi30, long, cao};
}
let mpVv = null;
function veVv(vv, d) {
  const el = $('mpVv');
  if (!vv) { veGiu(el, d.gNay ? '<div class="vv-h"><b>Điểm vào gợi ý</b><span>Đang tải nến để tìm vùng hỗ trợ / kháng cự…</span></div>' : ''); return; }
  const s = d.s, long = vv.long, cao = vv.cao, dep = long ? vv.vt < .35 : vv.vt > .65, H = long ? 'Long' : 'Short';
  const bien = 'Giá đang ở ' + so(vv.vt * 100, 0) + '% biên 30 nến ' + mpTf + ' (' + gia(s, vv.lo30) + ' – ' + gia(s, vv.hi30) + ')'
    + (cao ? (vv.tot && vv.tot.kieu === 'ngay' ? ': vào ' + H + ' ngay là đuổi giá và chưa có vùng chờ hồi phù hợp — nếu vào, giữ đúng SL và rủi ro.' : ': vào ' + H + ' ngay là đuổi giá, nên chờ hồi.') : dep ? ': vị trí tốt cho ' + H + '.' : '.');
  const t = vv.tot, dong = (o, i) => '<div class="vv-r' + (o === t ? ' on' : '') + '"><div class="vv-t"><b>' + o.ten + '</b>' + (o === t ? '<span class="vv-tag">Đề xuất</span>' : '') + '<small>' + (o.kieu === 'ngay' ? 'thị trường' : 'Limit') + '</small></div>'
    + '<div class="vv-so">Vào <b>' + gia(s, o.e) + '</b> · SL ' + gia(s, o.sl) + ' · TP ' + gia(s, o.tp) + '</div>'
    + '<div class="vv-so">R:R ' + so2(o.rr) + ' · ' + (o.kieu === 'ngay' ? 'khớp ngay' : 'khớp trong 24h ~' + so(o.pF * 100, 0) + '%') + ' · cần thắng ' + so(o.can * 100, 0) + '%' + (o.ev != null ? ' · kỳ vọng <b class="' + cls(o.ev) + '">' + dau(o.ev) + '</b>' : '') + '</div>'
    + '<button type="button" class="ghost sm" data-vv="' + i + '">Dùng</button></div>';
  veGiu(el, '<div class="vv-h"><b>' + (t ? 'Điểm vào hợp lý nhất: ' + (t.kieu === 'ngay' ? 'vào ngay ' : 'Limit ') + gia(s, t.e) : vv.wr != null ? 'Chưa có điểm vào ' + (long ? 'Long' : 'Short') + ' có kỳ vọng dương' : 'Chưa có điểm vào đạt R:R ≥ ' + so(Math.max(S.qt.rr_min || 0, 1.5), 1)) + '</b><span>'
    + (t ? 'Vì ' + vv.vi + '. ' + t.mo + '; ' + t.tpMo + '.' : vv.vi ? 'Lý do: ' + vv.vi + '. Nên chờ cấu trúc rõ hơn hoặc đổi hướng.' : 'Các vùng đỡ / cản gần quá sát hoặc quá xa so với ATR.') + '</span></div>'
    + '<div class="vv-bien">' + bien + '</div><div class="vv-ds">' + vv.pa.map(dong).join('') + '</div>'
    + '<div class="ai-ft">Kỳ vọng = khả năng khớp × (tỷ lệ thắng × lãi − tỷ lệ thua × rủi ro ' + so(ruiDeXuat()) + ' USDT), giả định tỷ lệ thắng như lịch sử của bạn. Vùng đỡ/cản lấy từ đỉnh/đáy nến ' + mpTf + '.' + (vv.pa.some(o => o.ten === 'Chờ quét thanh lý') ? ' Vùng thanh lý là ước tính từ Open Interest.' : '') + '</div>');
}
// Điền giá vào / SL / TP và chọn ký quỹ + đòn bẩy theo rủi ro đề xuất (dùng chung cho Tự lập lệnh, Điểm vào gợi ý, AI)
function datLenh(vao, sl, tp, laThiTruong) {
  const d = docSim(), s = d.s, q = qtyRui(vao, sl, s);
  if (!q) { toast('Rủi ro cho phép quá nhỏ so với bước khối lượng của ' + s, true); return null; }
  const kc = Math.abs(vao - sl), noti = q * vao, kd = Math.max(0, S.tt.von_hien_tai - (S.tt.ky_quy_mo || 0)), lSafe = Math.max(1, Math.floor(1 / (1.5 * kc / vao + mmrOf(s)))), lMin = Math.max(1, Math.ceil(noti / Math.max(kd * .3, 1e-9)));
  const tran = Math.max(1, Math.min(S.qt.don_bay_max, lSafe, 125)), L = [1, 2, 3, 5, 10, 15, 20, 25, 50, 75, 100, 125].find(x => x >= lMin && x <= tran) ?? tran;
  $('mpVao').value = laThiTruong ? '' : fmtG(s, vao); $('mpSl').value = fmtG(s, sl); $('mpTp').value = fmtG(s, tp); $('mpLev').value = L; $('mpKl').value = fmtU(noti / L);
  return {L, ky: noti / L, lon: lMin > tran};
}
function dungVv(i) {
  const o = mpVv && mpVv.pa[i]; if (!o) return;
  const d = docSim(), x = datLenh(o.e, o.sl, o.tp, o.kieu === 'ngay'); if (!x) return;
  mpGoiY = '<b>' + o.ten + ':</b> ' + o.mo + ' · ' + o.tpMo + ' · đòn bẩy ' + x.L + 'x, ký quỹ ' + so(x.ky) + ' USDT theo rủi ro ' + so(ruiDeXuat()) + ' USDT' + (o.kieu === 'hoi' ? ' · trên Binance đặt lệnh <b>Limit</b> ' + gia(d.s, o.e) + ' kèm SL/TP' : '');
  ['mpDg', 'mpVv'].forEach(k => $(k)._giu = false); veSim(); toast(o.ten + ': ' + (o.kieu === 'ngay' ? 'vào ' : 'Limit ') + gia(d.s, o.e));
}
let mpGoiY = '', mpApp = null, mpChiSo = null;
function veSim() {
  const d = docSim(), s = d.s; if (!s) return;
  napKl(s, mpTf); napAtr(s, '1h'); napLq(s); moLiq(s);
  const k = tinhSim(d), von = S.tt.von_hien_tai, long = d.h === 'long', p = d.p, base = ngan(s), dx = quyetDinh(), n = (KL[s + '|' + mpTf] || {}).n, aC = n ? atrNen(n) : null;
  thuoc($('mpVao'), 'placeholder', d.gNay ? gia(s, d.gNay) : 'Chờ giá…');
  thuoc($('mpKl'), 'placeholder', d.sl != null ? 'Trống = rủi ro ' + so(dx.f > 0 ? dx.r : S.qt.rui_ro_lenh, 2) + '%' : 'Ví dụ 50');
  thuoc($('mpBn'), 'href', 'https://www.binance.com/vi/futures/' + encodeURIComponent(s));
  chu($('mpCt'), base + ' ' + (d.gNay ? gia(s, d.gNay) : '…'));
  ghi($('mpCs'), (p.pct != null ? '<span class="' + cls(p.pct) + '">' + dau(p.pct, 2) + '% 24h</span>' : 'Binance USDⓈ-M') + (p.fr != null ? ' · funding ' + so(p.fr * 100, 4) + '% · còn ' + dem(p.ft - Date.now()) : '') + (aC ? ' · ATR ' + mpTf + ' ' + so(aC / (d.gNay || aC) * 100, 2) + '%' : ''));
  mpVv = vungVao(d); veGiaSim(); veBieuDo(d, k); capDemo(); veVv(mpVv, d); veLq(s, d.gNay);
  if (!k || k.thieu) {
    ghi($('mpKey'), '<div class="rong"><span class="k">Phiếu lệnh</span><span class="v" style="font-size:16px">' + (!k ? 'Đang chờ giá…' : 'Nhập ký quỹ hoặc Stop Loss — hoặc bấm “Tự lập lệnh”') + '</span></div>');
    veGiu($('mpDg'), mpGoiY ? '<div class="dg-gy">' + mpGoiY + '</div>' : ''); ['mpXs', 'mpKq', 'mpKb', 'mpGate'].forEach(i => $(i).innerHTML = ''); mpApp = mpChiSo = null; veAiCu(); return;
  }
  const vao = d.vao, f = S.qt.phi_taker / 100, kd = Math.max(0, von - (S.tt.ky_quy_mo || 0));
  // Biến động: σ giá mỗi giờ ≈ ATR(1h) ÷ 1,6 (biên độ trung bình của chuyển động ngẫu nhiên ≈ 1,6σ)
  const a1 = atrOf(s, '1h') || (aC ? aC * Math.sqrt(36e5 / TF_SIM[mpTf]) : null), sH = a1 ? a1 / 1.6 : null, s24 = sH ? sH * Math.sqrt(24) : null;
  const dSl = k.slDung ? Math.abs(vao - d.sl) : null, dTp = k.tpDung ? Math.abs(d.tp - vao) : null, dTl = k.liq ? Math.abs(vao - k.liq) : null;
  const pTp = dSl && dTp ? dSl / (dSl + dTp) : null, can = k.atSl != null && k.atTp != null && k.atTp > 0 ? -k.atSl / (k.atTp - k.atSl) : null;
  const {wr: wrH, nguon} = tyLeThang(s, d.h);
  const ev = w => w * k.atTp + (1 - w) * k.atSl, ruiP = k.atSl != null ? -k.atSl / Math.max(von, 1e-9) * 100 : null;
  // ── Chấm điểm lệnh: lỗi nặng trừ nhiều, mỗi lỗi có nút sửa ──
  const ly = [], add = (mau, tru, txt, fix) => ly.push({mau, tru, txt, fix}), ruiTag = dx.r < S.qt.rui_ro_lenh - .005 ? dx.ly.filter(x => x[2]).map(x => x[2]).join(' · ') : '';
  if (dx.f === 0) add('do', 40, 'Đang khóa giao dịch theo kỷ luật — vào lệnh thật lúc này là phá kỷ luật.');
  if (!k.slDung) add('do', 35, (d.sl != null ? 'SL nằm sai phía giá vào' : 'Chưa có SL') + (dTl ? ': giá về thanh lý ' + gia(s, k.liq) + ' là mất ≈ ' + so(-k.pnlAt(k.liq)) + ' USDT' + (s24 ? ' (khả năng chạm trong 24h ~' + so(pCham(dTl, s24) * 100, 0) + '%)' : '') : ': lỗ không có giới hạn, ví gánh tới đâu mất tới đó') + '.', aC ? ['sl:1.5', 'Đặt SL 1,5 ATR'] : null);
  else if (k.slSauTl) add('do', 35, 'SL nằm sau giá thanh lý ' + gia(s, k.liq) + ': lệnh cháy trước khi chạm SL.', ['kyrui', 'Ký quỹ theo rủi ro']);
  if (k.ky + k.phiMo > kd + 1e-9) add('do', 30, 'Ký quỹ ' + so(k.ky + k.phiMo) + ' USDT (gồm phí mở) vượt số dư khả dụng ' + so(kd) + ' USDT.', k.slDung ? ['kyrui', 'Ký quỹ theo rủi ro'] : null);
  if (ruiP != null && dx.f > 0) {
    if (ruiP > dx.r + .005) { const q2 = qtyRui(vao, d.sl, s), ky2 = q2 ? q2 * vao / d.lev : null; add(ruiP > 2 * dx.r ? 'do' : 'vang', ruiP > 2 * dx.r ? 25 : 15, 'Rủi ro ' + so(ruiP, 2) + '% vốn (' + dau(k.atSl) + ' USDT tại SL) vượt mức đề xuất ' + so(dx.r, 2) + '%' + (ruiTag ? ' vì: ' + esc(ruiTag) : '') + '.', ky2 ? ['kyrui', 'Ký quỹ ' + so(ky2)] : null); }
    else add('xanh', 0, 'Rủi ro ' + so(ruiP, 2) + '% vốn — trong mức cho phép ' + so(dx.r, 2) + '%.');
  }
  if (k.slDung && aC) {
    const x = dSl / aC;
    if (x < 1) add('vang', x < .5 ? 20 : 12, 'SL chỉ cách ' + so(x, 1) + ' ATR ' + mpTf + ': một cây nến bình thường là chạm, dễ bị quét.', ['sl:1.5', 'Nới SL 1,5 ATR']);
    else if (x > 5) add('vang', 6, 'SL cách ' + so(x, 1) + ' ATR ' + mpTf + ': rất xa, TP sẽ lâu — cân nhắc khung thời gian lớn hơn.');
    else add('xanh', 0, 'SL cách ' + so(x, 1) + ' ATR ' + mpTf + ' — ngoài vùng nhiễu.');
  }
  // ── Thanh khoản: SL sát cụm thanh lý ước tính dễ bị quét; TP ở cụm thanh lý phía trước là chỗ giá hay bị hút tới; đám đông lệch một phía ──
  const lq = tomLq(s, d.gNay || vao), lqTr = long ? 'Long' : 'Short', lqNg = long ? 'Short' : 'Long';
  if (lq && lq.maxU5 > 0 && aC) {
    const sau = (long ? lq.duoi : lq.tren) || [], truoc = (long ? lq.tren : lq.duoi) || [];
    if (k.slDung) {
      const sat = sau.filter(c => c.u >= .35 * lq.maxU5 && d.sl >= c.lo - .5 * aC && d.sl <= c.hi + .5 * aC).sort((a, b) => b.u - a.u)[0];
      const qua = sau.find(c => c.u >= .35 * lq.maxU5 && (long ? d.sl < c.lo - .5 * aC && c.hi < vao : d.sl > c.hi + .5 * aC && c.lo > vao));
      if (sat) {
        const lon = sau.filter(c => c.u >= .35 * lq.maxU5), trong = x => lon.find(c => x >= c.lo - .5 * aC && x <= c.hi + .5 * aC);
        let g2 = long ? sat.lo - .6 * aC : sat.hi + .6 * aC, c2; for (let i = 0; i < 6 && (c2 = trong(g2)); i++) g2 = long ? c2.lo - .6 * aC : c2.hi + .6 * aC;
        const duoc = !trong(g2) && Math.abs(vao - g2) <= 5 * aC;
        add('vang', 8, 'SL ' + gia(s, d.sl) + ' nằm sát vùng thanh lý ' + lqTr + ' ước tính ' + gia(s, sat.lo) + '–' + gia(s, sat.hi) + ' (≈ ' + gon(sat.u) + ' USDT): giá hay bị hút về quét vùng này rồi mới đảo chiều' + (duoc ? '.' : ' — các cụm nối liền nhau, dời SL ra ngoài sẽ quá xa: cân nhắc giảm khối lượng hoặc chờ giá quét xong.'), duoc ? ['slq:' + +g2.toPrecision(8), 'SL ' + gia(s, g2)] : null);
      }
      else if (qua) ly.push({mau: 'xanh', tru: 0, lq: 1, txt: 'SL đặt sau vùng thanh lý ' + lqTr + ' ước tính ' + gia(s, qua.v) + ' (≈ ' + gon(qua.u) + ' USDT): đợt quét thanh khoản khó chạm tới SL.'});
    }
    if (k.tpDung) { const c = truoc.find(c => c.u >= .25 * lq.maxU5 && (long ? d.tp >= c.lo - .6 * aC && d.tp <= c.hi + .2 * aC : d.tp <= c.hi + .6 * aC && d.tp >= c.lo - .2 * aC)); if (c) ly.push({mau: 'xanh', tru: 0, lq: 1, txt: 'TP ở vùng thanh lý ' + lqNg + ' ước tính ' + gia(s, c.v) + ' (≈ ' + gon(c.u) + ' USDT): giá hay bị hút tới đây — điểm chốt hợp lý.'}); }
  }
  if (lq && lq.ga && lq.tp) {
    const lp = lq.ga.long;
    if (long && lp >= .65 && lq.tp.ls < 1) add('vang', 5, 'Đám đông đang Long ' + so(lp * 100, 0) + '% tài khoản trong khi top trader nghiêng Short (tỷ lệ vị thế ' + so2(lq.tp.ls) + '): vào Long cùng đám đông dễ bị quét.');
    else if (!long && lp <= .35 && lq.tp.ls > 1) add('vang', 5, 'Đám đông đang Short ' + so((1 - lp) * 100, 0) + '% tài khoản trong khi top trader nghiêng Long (tỷ lệ vị thế ' + so2(lq.tp.ls) + '): vào Short cùng đám đông dễ bị quét.');
  }
  const rrMin = Math.max(S.qt.rr_min || 0, 1.5), rrDat = Math.max(2, S.qt.rr_min || 0);
  if (k.slDung) {
    if (!k.tpDung) add('vang', 12, d.tp != null ? 'TP nằm sai phía giá vào.' : 'Chưa có TP: chưa biết lệnh có đáng vào không.', ['tp:' + rrDat, 'Đặt TP ' + so(rrDat, 1) + 'R']);
    else if (k.rr < rrMin - 1e-9) add('vang', 12, 'R:R 1:' + so2(k.rr) + ' thấp: phải thắng ≥ ' + so(can * 100, 0) + '% mới hòa vốn.', ['tp:' + rrDat, 'Đặt TP ' + so(rrDat, 1) + 'R']);
    else add('xanh', 0, 'R:R 1:' + so2(k.rr) + ' — chỉ cần thắng ' + so(can * 100, 0) + '% là hòa vốn (đã gồm phí).');
  }
  if (k.atTp > 0 && k.phiMo * 2 / k.atTp > .25) add('vang', 8, 'Phí 2 chiều ' + so(k.phiMo * 2, 2) + ' USDT ăn ' + so(k.phiMo * 2 / k.atTp * 100, 0) + '% lãi TP: đặt TP xa hơn hoặc vào/chốt bằng lệnh Limit.');
  if (d.lev > S.qt.don_bay_max) add('vang', 10, 'Đòn bẩy ' + d.lev + 'x vượt quy tắc ' + S.qt.don_bay_max + 'x.', ['lev:' + S.qt.don_bay_max, 'Đòn bẩy ' + S.qt.don_bay_max + 'x']);
  const dbt = k.noti / Math.max(von, 1e-9);
  if (dbt > 10) add(dbt > 20 ? 'do' : 'vang', dbt > 20 ? 20 : 10, 'Giá trị lệnh gấp ' + so(dbt, 1) + ' lần ví: giá ngược ' + so(100 / dbt, 2) + '% là mất cả ví.', k.slDung ? ['kyrui', 'Ký quỹ theo rủi ro'] : null);
  if (k.liq && k.slDung && !k.slSauTl) { const bo = dTl / dSl; if (bo < 1.5) add('vang', 10, 'Thanh lý chỉ xa hơn SL ' + so(bo, 1) + ' lần: giá giật mạnh có thể cháy trước khi SL khớp.', ['kyrui', 'Ký quỹ theo rủi ro']); else add('xanh', 0, 'Thanh lý xa gấp ' + so(bo, 1) + ' lần khoảng cách SL.'); }
  if (k.fund != null && k.fund < 0 && Math.abs(p.fr) >= 3e-4) add('vang', 5, 'Funding ' + dau(p.fr * 100, 4) + '%/kỳ: bạn trả ≈ ' + so(-k.fund, 3) + ' USDT mỗi kỳ, giữ lâu sẽ ăn vào lãi.');
  if (wrH != null && can != null) {
    if (wrH < can) add('vang', 15, 'Lịch sử ' + nguon + ' thắng ' + so(wrH * 100, 0) + '% — thấp hơn ' + so(can * 100, 0) + '% cần để hòa với R:R này: kỳ vọng ' + dau(ev(wrH)) + ' USDT/lệnh.');
    else add('xanh', 0, 'Lịch sử ' + nguon + ' thắng ' + so(wrH * 100, 0) + '% ≥ ' + so(can * 100, 0) + '% cần: kỳ vọng ' + dau(ev(wrH)) + ' USDT/lệnh.');
  }
  const xau = ly.filter(x => x.mau !== 'xanh').sort((a, b) => b.tru - a.tru), xanh = ly.filter(x => x.mau === 'xanh'), tot = [...xanh.filter(x => !x.lq).slice(0, 3), ...xanh.filter(x => x.lq).slice(0, 1)];
  // Có lỗi nặng thì điểm không quá 49; lỗi vừa (trừ ≥ 15) thì chưa được gọi là "lệnh tốt"
  const coDo = xau.some(x => x.mau === 'do'), diem = Math.max(0, Math.min(coDo ? 49 : 100, 100 - xau.reduce((a, x) => a + x.tru, 0))), vua = xau.some(x => x.tru >= 15);
  const [mau, nhan] = dx.f === 0 ? ['do', 'Đang khóa giao dịch'] : diem >= 85 && !vua ? ['xanh', 'Lệnh tốt'] : diem >= 55 ? ['vang', 'Cần chỉnh trước khi vào'] : ['do', 'Không nên vào lệnh này'];
  const daCo = new Set(); xau.forEach(x => { if (x.fix && daCo.has(x.fix[0])) x.fix = null; else if (x.fix) daCo.add(x.fix[0]); });
  mpApp = {diem, nhan, ly: [...xau, ...tot].map(x => (x.mau === 'do' ? 'Nặng: ' : x.mau === 'vang' ? 'Cần chỉnh: ' : 'Tốt: ') + x.txt.replace(/<[^>]+>/g, '').replace(/&amp;/g, '&'))};
  veGiu($('mpDg'), '<div class="dg-h"><div class="dg-d ' + mau + '">' + diem + '</div><div><b>' + nhan + '</b><span>Điểm lệnh /100 · ' + (xau.length ? xau.length + ' điểm cần chỉnh' : 'không có điểm cần chỉnh') + '</span></div></div>'
    + '<ul>' + [...xau, ...tot].map(x => '<li class="' + x.mau + '"><span>' + x.txt + '</span>' + (x.fix ? '<button type="button" class="ghost sm" data-mpfix="' + x.fix[0] + '">' + x.fix[1] + '</button>' : '') + '</li>').join('') + '</ul>'
    + (mpGoiY ? '<div class="dg-gy">' + mpGoiY + '</div>' : ''));
  // ── 4 số chính ──
  ghi($('mpKey'), [
    ['Giá thanh lý', k.liq ? '<span class="dn">' + gia(s, k.liq) + '</span>' : 'Không', k.liq ? 'ngược ' + so(dTl / vao * 100, 2) + '%' + (aC && dTl / aC < 50 ? ' ≈ ' + so(dTl / aC, 1) + ' ATR' : '') + (laCross() ? ' · cross' : ' · isolated') : 'ví đủ gánh'],
    ['Lỗ tại SL', k.atSl != null ? '<span class="dn">' + dau(k.atSl) + '</span>' : '<span class="dn">—</span>', k.atSl != null ? so(ruiP, 2) + '% vốn' : 'chưa có SL'],
    ['Lãi tại TP', k.atTp != null ? '<span class="up">' + dau(k.atTp) + '</span>' : '—', k.atTp != null ? 'ROE ' + so(k.atTp / k.ky * 100, 0) + '%' + (k.rr != null ? ' · R:R 1:' + so2(k.rr) : '') : 'chưa có TP'],
    ['Cần thắng để hòa', can != null ? so(can * 100, 0) + '%' : '—', wrH != null ? 'bạn đang thắng ' + so(wrH * 100, 0) + '%' : can != null ? 'chưa đủ lịch sử để so' : 'cần SL và TP'],
  ].map(([k1, v, s1]) => '<div><span class="k">' + k1 + '</span><span class="v num">' + v + '</span><span class="s">' + s1 + '</span></div>').join(''));
  const tron = x => x == null || !isFinite(x) ? null : +(+x).toPrecision(7);
  mpChiSo = {ky_quy: tron(k.ky), gia_tri_vi_the: tron(k.noti), phi_mo: tron(k.phiMo), che_do_ky_quy: laCross() ? 'cross' : 'isolated', gia_thanh_ly: tron(k.liq), gia_thanh_ly_cross: tron(k.liqC), gia_thanh_ly_isolated: tron(k.liqI),
    lo_tai_sl: tron(k.atSl), lai_tai_tp: tron(k.atTp), rr: tron(k.rr), gia_hoa_von: tron(k.hv), sl_sau_thanh_ly: !!k.slSauTl, von_hien_tai: tron(von), so_du_kha_dung: tron(kd),
    rui_ro_pct_von: tron(ruiP), rui_ro_de_xuat_pct: tron(dx.r), rui_ro_quy_tac_pct: S.qt.rui_ro_lenh, ly_do_giam_rui_ro: ruiTag.replace(/&amp;/g, '&') || null, don_bay_thuc_te_tren_vi: tron(dbt),
    atr_khung_bieu_do: tron(aC), atr_khung_pct: aC ? tron(aC / vao * 100) : null, atr_1h_pct: a1 ? tron(a1 / vao * 100) : null, sl_cach_atr: dSl && aC ? tron(dSl / aC) : null,
    bien_dong_24h_pct: p.pct != null ? tron(p.pct) : null, funding_rate_pct: p.fr != null ? tron(p.fr * 100) : null, funding_moi_ky_usdt: tron(k.fund), phut_toi_funding: p.ft ? Math.round((p.ft - Date.now()) / 6e4) : null,
    xs_cham_tp_truoc_sl_neu_ngau_nhien: tron(pTp), can_thang_de_hoa: tron(can), ty_le_thang_lich_su: tron(wrH), nguon_ty_le_thang: nguon ? nguon.replace(/&amp;/g, '&') : null,
    xs_cham_tp_24h: dTp && s24 ? tron(pCham(dTp, s24)) : null, xs_cham_sl_24h: dSl && s24 ? tron(pCham(dSl, s24)) : null, xs_cham_thanh_ly_24h: dTl && s24 ? tron(pCham(dTl, s24)) : null};
  veAiCu();
  // ── Xác suất & kỳ vọng (giả định giá đi ngẫu nhiên, biến độ lấy từ ATR thật) ──
  const r24 = [dTp != null ? 'TP ~' + so(pCham(dTp, s24) * 100, 0) + '%' : null, dSl != null ? 'SL ~' + so(pCham(dSl, s24) * 100, 0) + '%' : null, dTl && (!k.slDung || k.slSauTl) ? 'thanh lý ~' + so(pCham(dTl, s24) * 100, 0) + '%' : null].filter(Boolean);
  const tH = dSl && dTp && sH ? dSl * dTp / (sH * sH) : null;
  ghi($('mpXs'), [
    pTp != null ? ['Chạm TP trước SL', so(pTp * 100, 0) + '%', 'nếu giá đi ngẫu nhiên — lợi thế của bạn phải bù phần còn lại'] : null,
    pTp != null ? ['Kỳ vọng mỗi lệnh', '<span class="' + cls(ev(wrH ?? pTp)) + '">' + dau(ev(wrH ?? pTp)) + ' USDT</span>', wrH != null ? 'theo tỷ lệ thắng ' + nguon + ' · không lợi thế thì ' + dau(ev(pTp)) : 'không có lợi thế = mất phí; ghi thêm lệnh để app tính theo tỷ lệ thắng của bạn'] : null,
    s24 && r24.length ? ['Khả năng chạm trong 24 giờ', r24.join(' · '), 'theo biến động ATR 1h hiện tại'] : null,
    tH ? ['Thời gian dự kiến', '≈ ' + tgian(tH * 60), 'tới khi chạm SL hoặc TP'] : null,
  ].filter(Boolean).map(([k1, v, s1]) => '<div><span>' + k1 + '<small>' + s1 + '</small></span><b>' + v + '</b></div>').join(''));
  // ── Chi tiết ──
  const khac = laCross() ? k.liqI : k.liqC;
  const o = [
    ['', 'Giá vào', gia(s, vao) + '<small>' + (d.vaoTay != null ? 'giá đặt' : 'giá thị trường') + '</small>'],
    ['', 'Khối lượng', so(k.qty, 8) + ' ' + esc(base)],
    ['', 'Giá trị vị thế', so(k.noti) + ' USDT'],
    ['', 'Ký quỹ' + (k.tuDong ? ' (theo rủi ro)' : ''), so(k.ky) + ' USDT'],
    ['', 'SL cách', dSl ? so(dSl / vao * 100, 2) + '%' + (aC ? '<small>' + so(dSl / aC, 1) + ' ATR ' + mpTf + '</small>' : '') : '—'],
    ['', 'Hòa vốn (gồm phí)', gia(s, k.hv)],
    ['', 'Phí mở + đóng ≈', so(k.phiMo * 2, 3) + ' USDT'],
    ['', 'Funding mỗi kỳ', k.fund != null ? '<span class="' + cls(k.fund) + '">' + dau(k.fund, 3) + '</span><small>' + (k.fund < 0 ? 'bạn trả' : 'bạn nhận') + '</small>' : '—'],
    ['', laCross() ? 'Nếu dùng isolated' : 'Nếu dùng cross', khac ? gia(s, khac) + '<small>cách ' + so(Math.abs(vao - khac) / vao * 100, 2) + '%</small>' : 'Không thanh lý'],
    ['', 'Đòn bẩy thực tế / ví', so(dbt, 1) + 'x<small>giá ngược ' + so(100 / dbt, 2) + '% = mất cả ví</small>'],
    ['', 'Đòn bẩy an toàn (isolated)', dSl ? '≤ ' + Math.max(1, Math.floor(1 / (1.5 * dSl / vao + mmrOf(s)))) + 'x<small>thanh lý xa hơn SL ≥ 1,5 lần</small>' : '—'],
    ['', 'Biến động ' + mpTf, aC ? gia(s, aC) + '<small>' + so(aC / vao * 100, 2) + '% mỗi cây nến</small>' : '—'],
  ];
  if (d.vaoTay != null && d.gNay) { const u = k.pnlAt(d.gNay); o.push(['rong', 'Nếu đã vào ở ' + gia(s, vao) + ', ở giá hiện tại ' + gia(s, d.gNay), '<span class="' + cls(u) + '">' + dau(u) + ' USDT</span> <span class="mu" style="font-size:13px">ROE ' + so(u / k.ky * 100, 0) + '%</span>']); }
  ghi($('mpKq'), o.map(([c, k1, v]) => '<div class="' + c + '"><span class="k">' + k1 + '</span><span class="v num">' + v + '</span></div>').join(''));
  // ── Kịch bản giá ──
  const tot2 = g => long ? g - vao : vao - g, rows = [];
  (d.lev >= 20 ? [.5, 1, 2, 5, 10] : [1, 2, 5, 10, 20]).forEach(x => { rows.push(['', vao * (1 + x / 100)]); rows.push(['', vao * (1 - x / 100)]); });
  if (k.slDung) rows.push(['SL', d.sl, 'mk']); if (k.tpDung) rows.push(['TP', d.tp, 'mk']);
  const moc = rows.filter(r => r[2]).map(r => r[1]), kb = rows.filter(r => (!k.liq || tot2(r[1]) > tot2(k.liq) + 1e-12) && (r[2] || !moc.some(g => Math.abs(g - r[1]) / vao < 5e-4)));
  if (k.liq) kb.push(['Thanh lý', k.liq, 'tl']);
  kb.sort((a, b) => tot2(b[1]) - tot2(a[1]));
  ghi($('mpKb'), '<div class="mp-r pt-h"><span>Giá đi</span><span>Giá</span><span>Lãi/lỗ</span><span>ROE</span><span>% vốn</span></div>' + kb.map(([lb, g, c]) => {
    const u = k.pnlAt(g), chg = (g / vao - 1) * 100;
    return '<div class="mp-r ' + (c || '') + '"><span>' + (lb ? '<b class="' + (c === 'tl' || lb === 'SL' ? 'dn' : 'up') + '">' + lb + '</b> ' : '') + dau(chg, Math.abs(chg) < 1 ? 2 : 1) + '%</span><span class="num">' + gia(s, g) + '</span><span class="num ' + cls(u) + '">' + dau(u) + '</span><span class="num">' + so(u / k.ky * 100, 0) + '%</span><span class="num ' + cls(u) + '">' + so(u / Math.max(von, 1e-9) * 100, 1) + '%</span></div>';
  }).join(''));
  const v = kiem({symbol: s, huong: d.h, gia_vao: vao, sl: d.sl, tp: d.tp, don_bay: d.lev, so_luong: k.qty, checklist: S.qt.checklist, setup: 'demo'});
  ghi($('mpGate'), v.length ? '<div class="gate bad"><b>Nếu đi lệnh thật: chưa đạt ' + v.length + ' quy tắc</b><ul>' + v.map(x => '<li>' + esc(x) + '</li>').join('') + '</ul></div>' : '<div class="gate ok">Đạt mọi quy tắc kỷ luật — có thể đi lệnh thật</div>');
}
// ── AI chấm lệnh: gửi phiếu lệnh + chỉ số + nến cho máy chủ, máy chủ thêm quy tắc/lịch sử rồi hỏi Claude ──
let mpAi = null, mpAiDang = false, mpAiCuCu = null;
function aiKhoa() { const d = docSim(), k = tinhSim(d); return k && !k.thieu ? [d.s, d.h, d.vao && +d.vao.toPrecision(6), d.lev, k.qty, d.sl, d.tp].join('|') : ''; }
const t7 = x => x == null || !isFinite(x) ? null : +(+x).toPrecision(7);
function aiPhieu() {
  const d = docSim(), k = tinhSim(d); if (!k || k.thieu || !mpChiSo) return null;
  const n = (KL[d.s + '|' + mpTf] || {}).n || [];
  return {symbol: d.s, huong: d.h, gia_vao: d.vao, gia_hien_tai: d.gNay, cho_khop: d.vaoTay != null && d.gNay != null && Math.abs(d.vaoTay - d.gNay) / d.gNay > 5e-4,
    don_bay: d.lev, so_luong: k.qty, sl: d.sl, tp: d.tp, chi_so: mpChiSo, app: mpApp || {}, nen: {khung: mpTf, ohlc: n.slice(-80).map(x => x.map(v => +(+v).toPrecision(8)))},
    phuong_an: mpVv ? mpVv.pa.map(o => ({ten: o.ten, kieu: o.kieu, gia_vao: t7(o.e), sl: t7(o.sl), tp: t7(o.tp), rr: t7(o.rr), kha_nang_khop_24h: t7(o.pF), ky_vong_usdt: t7(o.ev), de_xuat: o === mpVv.tot, mo_ta: o.mo + '; ' + o.tpMo})) : [],
    muc_gia: mpVv ? {duoi_gia: [...mpVv.ht, ...mpVv.kc].filter(m => m.v < d.gNay).sort((a, b) => b.v - a.v).slice(0, 5).map(m => [t7(m.v), m.cham]), tren_gia: [...mpVv.ht, ...mpVv.kc].filter(m => m.v > d.gNay).sort((a, b) => a.v - b.v).slice(0, 5).map(m => [t7(m.v), m.cham]),
      vi_tri_bien_30_nen_pct: t7(mpVv.vt * 100), day_30_nen: t7(mpVv.lo30), dinh_30_nen: t7(mpVv.hi30)} : null, thanh_khoan: lqAi(d.s, d.gNay)};
}
function lqAi(s, g) {
  const r = tomLq(s, g); if (!r) return null;
  const L = LIQ[s], gio = Date.now() - 36e5, ds = L ? L.ds.filter(x => x.t >= gio) : [], tong = l => t7(ds.filter(x => x.l === l).reduce((a, x) => a + x.u, 0));
  return {long_pct_tai_khoan: r.ga ? t7(r.ga.long * 100) : null, ty_le_ls_tai_khoan: r.ga ? t7(r.ga.ls) : null, ty_le_ls_tai_khoan_24h_truoc: r.ga ? t7(r.ga.ls24) : null,
    ty_le_ls_top_trader_vi_the: r.tp ? t7(r.tp.ls) : null, mua_ban_chu_dong_1h: t7(r.tk), oi_usdt: r.oi ? t7(r.oi.u) : null, oi_doi_4h_pct: r.oi ? t7(r.oi.d4) : null, oi_doi_24h_pct: r.oi ? t7(r.oi.d24) : null, gia_doi_24h_pct: t7(r.g24),
    vung_thanh_ly_tren: (r.tren || []).slice(0, 5).map(c => [t7(c.v), t7(c.u)]), vung_thanh_ly_duoi: (r.duoi || []).slice(0, 5).map(c => [t7(c.v), t7(c.u)]),
    thanh_ly_that_long_usdt: L ? tong(1) : null, thanh_ly_that_short_usdt: L ? tong(0) : null, thanh_ly_that_so_phut: L ? Math.round((Date.now() - Math.max(L.tu, gio)) / 6e4) : null};
}
function veAi() {
  const el = $('mpAi');
  if (mpAiDang) { el.innerHTML = '<div class="dg ai"><div class="ai-dang"><span class="ai-quay"></span><span>AI đang đọc nến, lịch sử lệnh và quy tắc của bạn… thường mất 15–60 giây.</span></div></div>'; return; }
  if (!mpAi) { el.innerHTML = ''; return; }
  if (mpAi.loi) { el.innerHTML = '<div class="dg ai"><div class="ai-loi">' + esc(mpAi.loi) + (mpAi.thieuKhoa ? ' <a href="' + esc(URL_AI) + '">Mở Cài đặt › Trí tuệ nhân tạo</a>' : '') + '</div></div>'; return; }
  const q = mpAi.kq, [mau, nhan] = {vao: ['xanh', 'Vào được'], chinh: ['vang', 'Chỉnh rồi vào'], bo: ['do', 'Bỏ lệnh này']}[q.ket_luan] || ['vang', 'Chỉnh rồi vào'];
  const li = (a, c) => a.map(x => '<li class="' + c + '"><span>' + esc(x) + '</span></li>').join(''), t = new Date(mpAi.luc);
  el.innerHTML = '<div class="dg ai' + (mpAiCuCu ? ' cu' : '') + '">'
    + (mpAiCuCu ? '<div class="ai-cu">Lệnh đã đổi sau khi AI chấm<button type="button" class="ghost sm" data-aicham>Chấm lại</button></div>' : '')
    + '<div class="dg-h"><div class="dg-d ' + mau + '">' + q.diem + '</div><div><b>AI: ' + nhan + '</b><span>' + esc(mpAi.nhan) + '</span></div></div>'
    + (q.tom_tat ? '<p class="ai-p">' + esc(q.tom_tat) + '</p>' : '')
    + (q.diem_vao ? aiVaoHtml(q.diem_vao) : '')
    + (q.cau_truc ? '<div class="ai-t">Cấu trúc giá</div><p class="ai-p">' + esc(q.cau_truc) + '</p>' : '')
    + (q.rui_ro.length ? '<div class="ai-t">Rủi ro</div><ul>' + li(q.rui_ro, q.ket_luan === 'bo' ? 'do' : 'vang') + '</ul>' : '')
    + (q.diem_manh.length ? '<div class="ai-t">Điểm mạnh</div><ul>' + li(q.diem_manh, 'xanh') + '</ul>' : '')
    + (q.nen_lam.length ? '<div class="ai-t">Nên làm</div><ol>' + q.nen_lam.map(x => '<li>' + esc(x) + '</li>').join('') + '</ol>' : '')
    + (q.dieu_kien_huy ? '<div class="ai-t">Ý tưởng sai khi</div><p class="ai-p">' + esc(q.dieu_kien_huy) + '</p>' : '')
    + '<div class="ai-ft">Claude · ' + esc(mpAi.model) + ' · ≈ $' + so(mpAi.chi_phi, 3) + ' · ' + String(t.getHours()).padStart(2, '0') + ':' + String(t.getMinutes()).padStart(2, '0') + ' · ý kiến tham khảo, quyết định vẫn là của bạn</div></div>';
}
function aiVaoHtml(v) {
  const s = mpAi.sym;
  if (v.kieu === 'khong_vao') return '<div class="ai-t">Điểm vào AI đề xuất</div><div class="ai-vao"><b class="dn">Không nên vào lúc này</b><span>' + esc(v.ly_do) + '</span></div>';
  if (v.gia_vao == null) return v.ly_do ? '<div class="ai-t">Điểm vào AI đề xuất</div><p class="ai-p">' + esc(v.ly_do) + '</p>' : '';
  const rr = Math.abs(v.tp - v.gia_vao) / Math.abs(v.gia_vao - v.sl);
  return '<div class="ai-t">Điểm vào AI đề xuất</div><div class="ai-vao"><b>' + (v.kieu === 'limit' ? 'Limit ' : 'Vào ngay ') + gia(s, v.gia_vao) + ' · SL ' + gia(s, v.sl) + ' · TP ' + gia(s, v.tp) + ' · R:R ' + so2(rr) + '</b>'
    + '<button type="button" class="ghost sm" data-aivao>Dùng</button><span>' + esc(v.ly_do) + '</span></div>';
}
// Lệnh đổi sau khi AI chấm: làm mờ kết quả và mời chấm lại (chỉ vẽ lại khi trạng thái đổi)
function veAiCu() { if (!mpAi || !mpAi.kq || mpAiDang) return; const cu = mpAi.khoa !== aiKhoa(); if (cu !== mpAiCuCu) { mpAiCuCu = cu; veAi(); } }
async function aiCham() {
  if (mpAiDang) return;
  if (!S.ai) { mpAi = {loi: 'Chưa có khóa API Anthropic. Điền khóa ở trang Cài đặt, mục Trí tuệ nhân tạo (Claude), bấm Lưu rồi quay lại đây.', thieuKhoa: true}; veAi(); return; }
  const b = aiPhieu(); if (!b) return toast('Nhập ký quỹ hoặc Stop Loss (hoặc bấm Tự lập lệnh) trước khi nhờ AI chấm', true);
  const nhan = ngan(b.symbol) + ' ' + (b.huong === 'long' ? 'Long' : 'Short') + ' ' + b.don_bay + 'x · vào ' + gia(b.symbol, b.gia_vao) + (b.sl != null ? ' · SL ' + gia(b.symbol, b.sl) : '') + (b.tp != null ? ' · TP ' + gia(b.symbol, b.tp) : ''), khoa = aiKhoa();
  mpAiDang = true; $('mpAiBtn').disabled = true; veAi();
  try { const j = await api('POST', '/ai-cham', b); mpAi = {kq: j.kq, model: j.model, chi_phi: j.chi_phi, luc: Date.now(), khoa, nhan, sym: b.symbol, huong: b.huong}; }
  catch (e) { mpAi = e.message === 'auth' ? null : {loi: e.j && e.j.error ? e.j.error : e.st === 429 ? 'Bấm quá nhiều lần — đợi 1 phút rồi thử lại.' : loiTxt(e), thieuKhoa: !!(e.j && e.j.thieu_khoa)}; }
  finally { mpAiDang = false; mpAiCuCu = false; $('mpAiBtn').disabled = false; veAi(); veAiCu(); }
}
// Nút sửa nhanh trong phần chấm điểm: tính lại theo giá lúc bấm
function suaSim(ma) {
  const d = docSim(), s = d.s, vao = d.vao, long = d.h === 'long', n = (KL[s + '|' + mpTf] || {}).n, aC = n ? atrNen(n) : null, [m, v] = ma.split(':');
  if (!vao) return;
  if (m === 'sl' && aC) { const g = long ? vao - +v * aC : vao + +v * aC; $('mpSl').value = fmtG(s, g); if (d.kl > 0) { const q = qtyRui(vao, g, s); if (q) $('mpKl').value = fmtU(q * vao / d.lev); } }
  else if (m === 'slq' && +v > 0) { $('mpSl').value = fmtG(s, +v); if (d.kl > 0) { const q = qtyRui(vao, +v, s); if (q) $('mpKl').value = fmtU(q * vao / d.lev); } }
  else if (m === 'tp' && d.sl != null) { const r = Math.abs(vao - d.sl) * +v; $('mpTp').value = fmtG(s, long ? vao + r : vao - r); }
  else if (m === 'kyrui' && d.sl != null) { const q = qtyRui(vao, d.sl, s); if (q) $('mpKl').value = fmtU(q * vao / d.lev); }
  else if (m === 'lev') { const k = tinhSim(d); $('mpLev').value = v; if (d.kl > 0 && k && !k.thieu) $('mpKl').value = fmtU(k.noti / +v); }
  $('mpDg')._giu = false; veSim();
}
// Tự lập lệnh: SL sau đáy/đỉnh 30 nến gần nhất (+0,25 ATR), nếu quá sát/xa thì 1,5 ATR; TP ≥ 2R;
// khối lượng theo rủi ro đề xuất; đòn bẩy nhỏ nhất để ký quỹ ≤ 30% số dư khả dụng, không vượt mức an toàn và quy tắc
function goiYLenh() {
  const d = docSim(), s = d.s, vao = d.vao, n = (KL[s + '|' + mpTf] || {}).n, aC = n ? atrNen(n) : null;
  if (!vao) return toast('Chưa có giá ' + s, true);
  if (!aC) return toast('Đang tải nến, thử lại sau vài giây', true);
  const long = d.h === 'long', dx = quyetDinh(), von = S.tt.von_hien_tai, gan = n.slice(-31, -1), moc = long ? Math.min(...gan.map(x => x[3])) : Math.max(...gan.map(x => x[2]));
  let kc = Math.abs(vao - moc) + .25 * aC, cach = (long ? 'dưới đáy' : 'trên đỉnh') + ' 30 nến ' + mpTf + ' (' + gia(s, moc) + ') thêm 0,25 ATR';
  if (!(long ? moc < vao : moc > vao) || kc < aC || kc > 3 * aC) { kc = 1.5 * aC; cach = '1,5 ATR ' + mpTf + ' (đáy/đỉnh gần nhất quá sát hoặc quá xa)'; }
  const sl = long ? vao - kc : vao + kc, q = qtyRui(vao, sl, s);
  if (!q) return toast('Rủi ro cho phép quá nhỏ so với bước khối lượng của ' + s, true);
  // Tỷ lệ thắng cần để hòa với R:R = x (đã gồm phí 2 chiều)
  const f = S.qt.phi_taker / 100, canTk = x => { const lo = kc + (2 * vao - kc) * f, lai = x * kc - (2 * vao + x * kc) * f; return lai > 0 ? lo / (lo + lai) : 1; };
  const {wr, nguon} = tyLeThang(s, d.h), rr0 = Math.max(2, S.qt.rr_min || 0);
  let rr = rr0; if (wr != null) while (canTk(rr) > wr - .02 && rr < 4) rr += .5;
  const tp = long ? vao + rr * kc : vao - rr * kc;
  const x = datLenh(vao, sl, tp, d.vaoTay == null); if (!x) return;
  const L = x.L, R = ruiDeXuat();
  mpGoiY = '<b>Vì sao:</b> SL ' + cach + ' · TP = ' + so(rr, 1) + 'R' + (rr > rr0 ? ' (tỷ lệ thắng ' + nguon + ' là ' + so(wr * 100, 0) + '%, R:R ' + so(rr0, 1) + ' cần ' + so(canTk(rr0) * 100, 0) + '% — chưa đủ)' : wr != null ? ' (cần thắng ' + so(canTk(rr) * 100, 0) + '%, bạn đang thắng ' + so(wr * 100, 0) + '%)' : '') + ' · rủi ro ' + so(R / von * 100, 2) + '% = ' + so(R) + ' USDT' + (dx.f > 0 && dx.r < S.qt.rui_ro_lenh - .005 ? ' (đã giảm theo trạng thái hiện tại của bạn)' : '') + (dx.f === 0 ? ' (<b class="dn">đang khóa giao dịch</b>)' : '')
    + ' · đòn bẩy ' + L + 'x: ký quỹ ' + so(x.ky) + ' USDT' + (x.lon ? ' — <b class="dn">lệnh lớn so với số dư khả dụng</b>' : ' ≤ 30% số dư khả dụng, nếu dùng isolated thì thanh lý vẫn xa hơn SL');
  $('mpDg')._giu = false; veSim(); toast('Đã lập lệnh ' + ngan(s) + ' ' + (long ? 'Long' : 'Short') + ' · ' + L + 'x');
}
const buocGia = r => { const p = 10 ** Math.floor(Math.log10(r)), m = r / p; return (m < 1.5 ? 1 : m < 3 ? 2 : m < 7 ? 5 : 10) * p; };
function veBieuDo(d, k) {
  const cv = $('mpCv'), w = cv.clientWidth, h = cv.clientHeight; if (!w || !h) return;
  const dpr = devicePixelRatio || 1; if (cv.width !== Math.round(w * dpr) || cv.height !== Math.round(h * dpr)) { cv.width = Math.round(w * dpr); cv.height = Math.round(h * dpr); }
  const c = cv.getContext('2d'); c.setTransform(dpr, 0, 0, dpr, 0, 0); c.clearRect(0, 0, w, h);
  const s = d.s, n0 = nenSong(s, mpTf); c.font = '600 11px "Be Vietnam Pro", system-ui, sans-serif'; c.textBaseline = 'middle';
  if (!n0 || !n0.length) { mpTruc = null; $('mpNgoai').innerHTML = ''; c.fillStyle = '#8A9680'; c.fillText((KL[s + '|' + mpTf] || {}).loi ? 'Không tải được nến từ Binance' : 'Đang tải nến…', 14, 22); return; }
  const ax = 70, pt = 10, pb = 20, bw = DT.matches ? 6 : 7, n = n0.slice(-Math.max(20, Math.floor((w - ax - 4) / bw)));
  let lo = Math.min(...n.map(x => x[3])), hi = Math.max(...n.map(x => x[2]));
  const sp = (hi - lo) || hi * .002, giua = (hi + lo) / 2, ln = [], ngoai = [];
  if (d.vao) ln.push([d.vao, 'Vào', '#13200B', 0]);
  const long = d.h === 'long';
  if (d.sl != null) ln.push([d.sl, 'SL' + (k && k.atSl != null ? ' ' + dau(k.atSl) : ''), '#E0344A', 0]);
  if (d.tp != null) ln.push([d.tp, 'TP' + (k && k.atTp != null ? ' ' + dau(k.atTp) : ''), '#0A9B63', 0]);
  if (k && !k.thieu && k.liq) ln.push([k.liq, 'Thanh lý ' + dau(k.pnlAt(k.liq)), '#B45309', 1]);
  ln.forEach(x => { if (Math.abs(x[0] - giua) <= 2.5 * sp) { lo = Math.min(lo, x[0]); hi = Math.max(hi, x[0]); } else ngoai.push(x); });
  const pad = (hi - lo) * .06 || hi * .001; lo -= pad; hi += pad;
  const ph = h - pt - pb, y = v => pt + (hi - v) / (hi - lo) * ph, X = w - ax;
  mpTruc = {pt, ph, lo, hi, s, X};
  // Lưới + trục giá
  const st = buocGia((hi - lo) / 5); c.lineWidth = 1;
  for (let v = Math.ceil(lo / st) * st; v <= hi; v += st) { const yy = Math.round(y(v)) + .5; c.strokeStyle = '#EEF2EA'; c.beginPath(); c.moveTo(0, yy); c.lineTo(X, yy); c.stroke(); c.fillStyle = '#8A9680'; c.fillText(gia(s, v), X + 6, yy); }
  // Vùng thanh lý ước tính: cột ngang sát trục giá — cam = Long bị thanh lý (dưới giá), tím = Short bị thanh lý (trên giá)
  const gL = (P[s] || {}).c || d.gNay, mh = lqVe && gL && LQ[s] && LQ[s].mh, lqNhan = [], nhanY = [];
  if (mh) {
    const hg = 4, nh = Math.max(1, Math.ceil(ph / hg)), cot = [new Float64Array(nh), new Float64Array(nh)], W = Math.min(150, X * .32), hang = v => Math.min(nh - 1, Math.max(0, Math.floor((y(v) - pt) / hg)));
    for (const z of mh) { if (z.p < lo || z.p > hi || (z.l ? z.p >= gL : z.p <= gL)) continue; cot[z.l][hang(z.p)] += z.u; }
    const mx = Math.max(0, ...cot[0], ...cot[1]);
    if (mx > 0) {
      [0, 1].forEach(l => { c.fillStyle = l ? 'rgba(234,88,12,.30)' : 'rgba(124,58,237,.26)'; cot[l].forEach((u, i) => { if (u > 0) { const b = Math.max(1, u / mx * W); c.fillRect(X - b, pt + i * hg, b, hg - 1); } }); });
      const r = tomLq(s, gL);
      if (r) [[r.tren, 0], [r.duoi, 1]].forEach(([a, l]) => { const cm = (a || []).filter(x => x.v >= lo && x.v <= hi)[0]; if (!cm) return; const lb = '≈ ' + gon(cm.u); lqNhan.push([lb, Math.max(4, X - cot[l][hang(cm.v)] / mx * W - c.measureText(lb).width - 6), y(cm.v), l]); });
    }
  }
  // Vùng đỡ / cản gần nhất và điểm vào đề xuất
  if (mpVv && mpVv.long === long) {
    const ve = [...mpVv.ht.slice(0, 2), ...mpVv.kc.slice(0, 1)].map(m => [m, m.v < (d.gNay || 0) ? 'Đỡ' : 'Cản']);
    ve.forEach(([m, lb]) => { if (m.hi < lo || m.lo > hi) return; const y1 = y(Math.min(hi, m.hi + .1 * mpVv.aC)), y2 = y(Math.max(lo, m.lo - .1 * mpVv.aC)); c.fillStyle = lb === 'Đỡ' ? '#4F6BED14' : '#B4530914'; c.fillRect(0, y1, X, Math.max(2, y2 - y1)); c.fillStyle = lb === 'Đỡ' ? '#4F6BED' : '#B45309'; c.fillText(lb + ' ' + gia(s, m.v), X - c.measureText(lb + ' ' + gia(s, m.v)).width - 6, (y1 + y2) / 2); nhanY.push((y1 + y2) / 2); });
    const t = mpVv.tot; if (t && t.kieu === 'hoi' && t.e >= lo && t.e <= hi && Math.abs(t.e - (d.vao || 0)) > mpVv.aC * .05) { const yy = Math.round(y(t.e)) + .5; c.setLineDash([6, 4]); c.strokeStyle = '#4F6BED'; c.beginPath(); c.moveTo(0, yy); c.lineTo(X, yy); c.stroke(); c.setLineDash([]); }
  }
  // Nhãn cụm thanh lý: né nhãn đỡ/cản để khỏi đè chữ
  lqNhan.forEach(([lb, x, yy, l]) => { for (let i = 0; i < 4 && nhanY.some(t => Math.abs(t - yy) < 13); i++) yy += l ? 13 : -13; c.fillStyle = l ? '#C2410C' : '#6D28D9'; c.fillText(lb, x, Math.min(pt + ph - 6, Math.max(pt + 6, yy))); });
  // Vùng lỗ / lãi
  if (d.vao && d.sl != null) { c.fillStyle = '#E0344A12'; c.fillRect(0, Math.min(y(d.vao), y(d.sl)), X, Math.abs(y(d.vao) - y(d.sl))); }
  if (d.vao && d.tp != null) { c.fillStyle = '#0A9B6312'; c.fillRect(0, Math.min(y(d.vao), y(d.tp)), X, Math.abs(y(d.vao) - y(d.tp))); }
  // Nến
  n.forEach((x, i) => {
    const cx = Math.round(i * bw + bw / 2) + .5, up = x[4] >= x[1], col = up ? '#0A9B63' : '#E0344A';
    c.strokeStyle = col; c.beginPath(); c.moveTo(cx, y(x[2])); c.lineTo(cx, y(x[3])); c.stroke();
    const t1 = y(Math.max(x[1], x[4])), t2 = y(Math.min(x[1], x[4])); c.fillStyle = col; c.fillRect(cx - (bw - 2) / 2, t1, bw - 2, Math.max(1, t2 - t1));
  });
  // Mốc thời gian
  c.fillStyle = '#8A9680'; const buoc = Math.max(1, Math.floor(n.length / 4)), ngay = mpTf === '1d' || mpTf === '4h';
  for (let i = buoc; i < n.length; i += buoc) { const t = new Date(n[i][0]); c.fillText(ngay ? String(t.getDate()).padStart(2, '0') + '/' + String(t.getMonth() + 1).padStart(2, '0') : t.toLocaleTimeString('vi-VN', {hour: '2-digit', minute: '2-digit'}), Math.max(2, i * bw - 14), h - pb / 2); }
  // Đường giá vào / SL / TP / thanh lý
  const nhan = (yy, txt, col, nen) => { c.fillStyle = col; c.fillRect(X, yy - 9, ax, 18); c.fillStyle = nen || '#fff'; c.fillText(txt, X + 5, yy); };
  ln.filter(x => !ngoai.includes(x)).forEach(([v, lb, col, gach]) => {
    const yy = Math.round(y(v)) + .5; c.setLineDash(gach ? [5, 4] : []); c.strokeStyle = col; c.lineWidth = 1.3; c.beginPath(); c.moveTo(0, yy); c.lineTo(X, yy); c.stroke(); c.setLineDash([]); c.lineWidth = 1;
    const tw = c.measureText(lb).width + 10; c.fillStyle = col; c.fillRect(4, yy - 9, tw, 18); c.fillStyle = '#fff'; c.fillText(lb, 9, yy); nhan(yy, gia(s, v), col);
  });
  const ng = ngoai.map(([v, lb, col]) => '<span style="color:' + col + '">' + (v > hi ? '↑ ' : '↓ ') + lb + ' ' + gia(s, v) + (d.vao ? ' (' + dau((v / d.vao - 1) * 100, 1) + '%)' : '') + '</span>').join(' · ');
  if ($('mpNgoai').innerHTML !== ng) $('mpNgoai').innerHTML = ng;
  // Giá hiện tại
  const g = (P[s] || {}).c; if (g && g >= lo && g <= hi) { const yy = Math.round(y(g)) + .5; c.setLineDash([2, 3]); c.strokeStyle = '#56634C'; c.beginPath(); c.moveTo(0, yy); c.lineTo(X, yy); c.stroke(); c.setLineDash([]); nhan(yy, gia(s, g), '#13200B'); }
}
function dungSimGia() {
  const ds = syms(), sel = $('mpSym').value || localStorage.getItem('fx_mpsym') || $('fSym').value;
  $('mpSym').innerHTML = ds.map(s => '<option>' + esc(s) + '</option>').join('');
  $('mpSym').value = ds.includes(sel) ? sel : ds[0] || '';
  $('mpGia').innerHTML = '<div class="h"><span>Cặp</span><span>Giá</span><span>24h</span><span>Funding</span></div>' + ds.map(s => '<button type="button" data-s="' + esc(s) + '"><b>' + esc(ngan(s)) + '</b><span class="num" data-k="c">—</span><span class="num" data-k="pct">—</span><span class="num mg-f" data-k="fr">—</span></button>').join('');
  mpDong = {}; $('mpGia').querySelectorAll('button[data-s]').forEach(b => { const o = {b}; b.querySelectorAll('[data-k]').forEach(e => o[e.dataset.k] = e); mpDong[b.dataset.s] = o; });
}
function veGiaSim() {
  const chon = $('mpSym').value;
  for (const s in mpDong) {
    const o = mpDong[s], p = P[s]; o.b.classList.toggle('on', s === chon); if (!p || !p.c) continue;
    const t = gia(s, p.c); if (o.c.textContent !== t) { o.c.textContent = t; o.c.className = 'num ' + (p.dir > 0 ? 'up' : p.dir < 0 ? 'dn' : ''); }
    const q = '<span class="' + cls(p.pct) + '">' + dau(p.pct, 2) + '%</span>'; if (o.pct.innerHTML !== q) o.pct.innerHTML = q;
    chu(o.fr, p.fr != null ? so(p.fr * 100, 4) + '%' : '—');
  }
}
// Lệnh demo: lưu trên máy này, khớp/đóng theo giá thật (SL/TP theo giá cuối, đã trừ phí taker 2 chiều, chưa tính funding)
let DEMO = []; try { DEMO = JSON.parse(localStorage.getItem('fx_demo') || '[]'); if (!Array.isArray(DEMO)) DEMO = []; } catch (e) { DEMO = []; }
const luuDemo = () => { try { localStorage.setItem('fx_demo', JSON.stringify(DEMO.slice(-60))); } catch (e) {} };
const pnlDemo = (x, g) => (x.h === 'long' ? g - x.vao : x.vao - g) * x.qty - (x.vao + g) * x.qty * S.qt.phi_taker / 100;
function dongDemo(x, g, ly, t) { x.tt = 'dong'; x.ra = g; x.ly = ly; x.dong = t; x.pnl = pnlDemo(x, g); return true; }
// lo/hi: vùng giá trong một khoảng (1 tick hoặc 1 cây nến). Trong cùng cây nến, giả định xấu nhất: SL/thanh lý trước TP.
function buocDemo(x, lo, hi, t) {
  const long = x.h === 'long';
  if (x.tt === 'cho') { if (long ? lo <= x.vao : hi >= x.vao) { x.tt = 'mo'; x.mo = t; return true; } return false; }
  if (x.tt !== 'mo') return false;
  const xau = long ? lo : hi, tot = long ? hi : lo;
  const tl = x.liq != null && (long ? xau <= x.liq : xau >= x.liq), sl = x.sl != null && (long ? xau <= x.sl : xau >= x.sl);
  if (sl && (!tl || (long ? x.sl > x.liq : x.sl < x.liq))) return dongDemo(x, x.sl, 'sl', t);
  if (tl) return dongDemo(x, x.liq, 'tl', t);
  if (x.tp != null && (long ? tot >= x.tp : tot <= x.tp)) return dongDemo(x, x.tp, 'tp', t);
  return false;
}
function kiemDemo() {
  let doi = false; const now = Date.now();
  for (const x of DEMO) { if (x.tt === 'dong') continue; const g = (P[x.s] || {}).c; if (!g) continue; const m = buocDemo(x, g, g, now); if (m) { doi = true; toast('Demo ' + ngan(x.s) + ': ' + (x.tt === 'mo' ? 'đã khớp giá vào ' + gia(x.s, x.vao) : LY_DEMO[x.ly] + ' ' + dau(x.pnl) + ' USDT')); } }
  if (doi) { luuDemo(); veDemo(); }
}
// Mở app sau một thời gian: soát lại bằng nến 1m/15m/1h từ lần kiểm tra cuối
async function soatDemo() {
  const now = Date.now(); let doi = false;
  for (const x of DEMO) {
    if (x.tt === 'dong' || now - (x.kt || x.tao) < 9e4) continue;
    const tu = x.kt || x.tao, phut = (now - tu) / 6e4, tf = phut <= 990 ? '1m' : phut <= 14900 ? '15m' : '1h';
    try {
      const r = await (await fetch('https://fapi.binance.com/fapi/v1/klines?symbol=' + x.s + '&interval=' + tf + '&startTime=' + Math.floor(tu) + '&limit=1000')).json();
      if (!Array.isArray(r)) continue;
      for (const c of r) { if (x.tt === 'dong') break; if (buocDemo(x, +c[3], +c[2], Math.max(+c[0], tu))) doi = true; }
      x.kt = now; doi = true;
    } catch (e) {}
  }
  if (doi) { luuDemo(); veDemo(); }
}
const LY_DEMO = {sl: 'Chạm SL', tp: 'Chạm TP', tl: 'Thanh lý', tay: 'Đóng tay'};
let demoO = {};
function veDemo() {
  const mo2 = DEMO.filter(x => x.tt !== 'dong').reverse(), xong = DEMO.filter(x => x.tt === 'dong').reverse(), tg = t => { const d = new Date(t); return hm(d) + ' ' + String(d.getDate()).padStart(2, '0') + '/' + String(d.getMonth() + 1).padStart(2, '0'); };
  const ten = x => '<b>' + esc(ngan(x.s)) + '</b> <span class="' + (x.h === 'long' ? 'up' : 'dn') + '">' + (x.h === 'long' ? 'Long' : 'Short') + ' ' + x.lev + 'x</span>';
  const tk = thongKe(xong.map(x => ({pnl: x.pnl, r: null})));
  $('mpTk').textContent = xong.length ? '· đã đóng ' + xong.length + ' lệnh, thắng ' + so(tk.wr * 100, 0) + '%, tổng ' + dau(tk.tong) + ' USDT' : '';
  $('mpDs').innerHTML = (mo2.map(x => '<div data-id="' + x.id + '"><span>' + ten(x) + '<small>' + (x.tt === 'cho' ? 'Chờ khớp ' + gia(x.s, x.vao) : 'Vào ' + gia(x.s, x.vao)) + ' · ' + so(x.qty, 8) + ' · SL ' + gia(x.s, x.sl) + ' · TP ' + gia(x.s, x.tp) + (x.liq ? ' · thanh lý ' + gia(x.s, x.liq) : '') + '</small></span><span class="num" data-k="u">—</span><span style="white-space:nowrap"><button type="button" class="ghost sm" data-dmd="' + x.id + '">Đóng</button> <button type="button" class="x" data-dmx="' + x.id + '" aria-label="Xóa">×</button></span></div>').join('')
    + xong.slice(0, 12).map(x => '<div><span>' + ten(x) + '<small>' + LY_DEMO[x.ly] + ' ' + gia(x.s, x.ra) + ' · ' + tg(x.dong) + '</small></span><span class="num ' + cls(x.pnl) + '">' + dau(x.pnl) + '<small>ROE ' + so(x.pnl / (x.vao * x.qty / x.lev) * 100, 0) + '%</small></span><span><button type="button" class="x" data-dmx="' + x.id + '" aria-label="Xóa">×</button></span></div>').join(''))
    || '<span class="note" style="padding:10px 2px">Bấm “Vào lệnh demo” để theo dõi lệnh giả lập theo giá thật: tự khớp, chạm SL/TP hoặc thanh lý. Lưu trên máy này.</span>';
  demoO = {}; $('mpDs').querySelectorAll('[data-id]').forEach(e => demoO[e.dataset.id] = e.querySelector('[data-k=u]'));
  capDemo();
}
function capDemo() {
  for (const x of DEMO) {
    const e = demoO[x.id]; if (!e) continue; const g = (P[x.s] || {}).c;
    if (x.tt === 'cho') { ghi(e, '<span class="mu">chờ</span>'); continue; }
    if (!g) continue; const u = pnlDemo(x, g), h = '<span class="' + cls(u) + '">' + dau(u) + '</span><small>ROE ' + so(u / (x.vao * x.qty / x.lev) * 100, 0) + '%</small>';
    ghi(e, h);
  }
}
function vaoDemo() {
  const d = docSim(), k = tinhSim(d), g = d.gNay;
  if (!g) return toast('Chưa có giá ' + d.s, true);
  if (!k || k.thieu) return toast('Nhập ký quỹ hoặc Stop Loss trước', true);
  const long = d.h === 'long'; let vao = d.vao, tt = 'mo';
  if (d.vaoTay != null && Math.abs(d.vaoTay - g) / g > 5e-4) { if (long ? d.vaoTay < g : d.vaoTay > g) tt = 'cho'; else vao = g; }   // limit chưa tới giá thì chờ; vượt giá thì khớp ngay ở giá thị trường
  const now = Date.now();
  DEMO.push({id: now, s: d.s, h: d.h, lev: d.lev, vao, qty: k.qty, sl: k.slDung ? d.sl : null, tp: k.tpDung ? d.tp : null, liq: liqCua(long, vao, k.qty, d.lev, d.s, laCross()), tt, tao: now, mo: tt === 'mo' ? now : null, kt: now});
  luuDemo(); veDemo(); toast(tt === 'cho' ? 'Đã đặt demo, chờ giá về ' + gia(d.s, vao) : 'Đã vào demo ' + ngan(d.s) + ' ở ' + gia(d.s, vao));
}
// Đi lệnh thực tế: chuyển nguyên lệnh demo sang form Vào lệnh (vẫn qua kiểm tra kỷ luật), rồi đặt trên Binance
function diLenhThat() {
  const d = docSim();
  if ($('fSym').value !== d.s) { $('fSym').value = d.s; $('fSym').dispatchEvent(new Event('change')); }
  const b = $('fHuong').querySelector('[data-h="' + d.h + '"]'); if (b && !b.classList.contains('on')) b.click();
  $('fVao').value = $('mpVao').value; $('fLev').value = d.lev; $('fSl').value = $('mpSl').value; $('fTp').value = $('mpTp').value;
  if (d.kl > 0) { $('fKl').value = $('mpKl').value; klTay = true; } else { $('fKl').value = ''; klTay = false; }
  tinhLenh();
  if (DT.matches) chuyenTab('lenh'); else $('cLenh').scrollIntoView({behavior: 'smooth', block: 'start'});
  toast('Đã chuyển sang form Vào lệnh: đặt lệnh trên Binance rồi bấm Ghi lệnh');
}

// ───────── Thống kê ─────────
const dR = x => dau(Math.round(x * 100) / 100 || 0, 2) + 'R';
const chuanSetup = x => String(x || '').trim().toLowerCase().replace(/\s+/g, ' ');
function thongKe(a) {
  const rs = a.filter(l => l.r != null).map(l => +l.r);
  return {n: a.length, nR: rs.length, rs, tong: a.reduce((x, l) => x + l.pnl, 0), wr: a.length ? a.filter(l => l.pnl > 0).length / a.length : 0, er: rs.length ? rs.reduce((x, y) => x + y, 0) / rs.length : null};
}
// Lệnh vào trong 30 phút sau khi vừa đóng một lệnh thua (dấu hiệu "gỡ")
let stRef = null, stSet = new Set();
function sauThua(l) {
  if (stRef !== S.lenh) {
    stRef = S.lenh; stSet = new Set();
    const d = S.lenh.filter(x => x.trang_thai === 'dong').sort((x, y) => new Date(x.dong_luc) - new Date(y.dong_luc));
    S.lenh.forEach(x => { const m = new Date(x.mo_luc).getTime(); let tr = null; for (const y of d) { if (y.id === x.id) continue; if (new Date(y.dong_luc).getTime() <= m) tr = y; else break; }
      if (tr && tr.pnl < 0 && m - new Date(tr.dong_luc).getTime() <= 30 * 6e4) stSet.add(x.id); });
  }
  return stSet.has(l.id);
}
const TCRIT = [12.71, 4.30, 3.18, 2.78, 2.57, 2.45, 2.36, 2.31, 2.26, 2.23, 2.20, 2.18, 2.16, 2.14, 2.13, 2.12, 2.11, 2.10, 2.09, 2.09, 2.08, 2.07, 2.07, 2.06, 2.06, 2.06, 2.05, 2.05, 2.05, 2.04];
const tcrit = df => df <= 30 ? TCRIT[df - 1] : df <= 60 ? 2.00 : df <= 120 ? 1.98 : 1.96;
function wilson(k, n, z = 1.96) { if (!n) return [0, 0]; const p = k / n, d = 1 + z * z / n, c = (p + z * z / (2 * n)) / d, h = z * Math.sqrt(p * (1 - p) / n + z * z / (4 * n * n)) / d; return [Math.max(0, c - h), Math.min(1, c + h)]; }
function rng(seed) { return () => { seed = seed + 0x6D2B79F5 | 0; let t = Math.imul(seed ^ seed >>> 15, 1 | seed); t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t; return ((t ^ t >>> 14) >>> 0) / 4294967296; }; }
// Bootstrap: bốc ngẫu nhiên R từ chính lịch sử, 2.000 chuỗi × 100 lệnh, vốn nhân (1 + rủi ro × R)
function monteCarlo(rs, rui, soLenh = 100, soDuong = 2000) {
  const r = rng(rs.length * 7919 + Math.round(rs.reduce((a, b) => a + b, 0) * 1000)), cuoi = [], dd = [];
  for (let i = 0; i < soDuong; i++) {
    let v = 1, dinh = 1, m = 0;
    for (let j = 0; j < soLenh && v > 0; j++) { v *= Math.max(0, 1 + rui * rs[Math.floor(r() * rs.length)]); if (v > dinh) dinh = v; else m = Math.max(m, 1 - v / dinh); }
    cuoi.push(v); dd.push(m);
  }
  cuoi.sort((a, b) => a - b);
  const q = p => cuoi[Math.min(cuoi.length - 1, Math.floor(p * cuoi.length))];
  return {p5: q(.05), p50: q(.5), dd20: dd.filter(x => x >= .2).length / soDuong, dd50: dd.filter(x => x >= .5).length / soDuong, lo: cuoi.filter(x => x < 1).length / soDuong};
}

function docLenh() {
  const s = $('fSym').value, p = P[s] || {};
  const vao = num($('fVao').value) ?? p.c ?? null;
  return {symbol: s, huong, gia_vao: vao, sl: num($('fSl').value), tp: num($('fTp').value), don_bay: Math.max(1, Math.round(num($('fLev').value) || 1)), rui: num($('fRui').value) ?? S.qt.rui_ro_lenh, so_luong: klTay ? quyKl((num($('fKl').value) || 0) * Math.max(1, Math.round(num($('fLev').value) || 1)), vao, s) : null, setup: $('fSetup').value.trim(), checklist: [...$('ckl').querySelectorAll('input:checked')].map(i => i.value)};
}
function kiem(d) {
  const q = S.qt, t = S.tt, v = khoaCon().map(k => k.text), long = d.huong === 'long', vao = d.gia_vao, sl = d.sl, tp = d.tp, lev = d.don_bay, qty = d.so_luong || 0, f = q.phi_taker / 100;
  const slDung = sl != null && (long ? sl < vao : sl > vao);
  if (sl == null) v.push('Chưa đặt Stop Loss');
  else if (!slDung) v.push('Stop Loss nằm sai phía giá vào');
  else {
    const rr0 = Math.abs(vao - sl) * qty + (vao + sl) * qty * f, mx = t.von_hien_tai * q.rui_ro_lenh / 100;
    if (rr0 > mx * 1.02 + 1e-9) v.push('Rủi ro ' + so(rr0) + ' USDT vượt mức ' + so(mx) + ' USDT (' + so(q.rui_ro_lenh) + '% vốn)');
    const liq = giaTl(long, vao, qty, mmrOf(d.symbol), laCross() ? ganhCross(null) - vao * qty * f : vao * qty / lev);
    if (liq != null && (long ? sl <= liq : sl >= liq)) v.push('Stop Loss nằm sau giá thanh lý ước tính');
  }
  if (lev > q.don_bay_max) v.push('Đòn bẩy ' + lev + 'x vượt giới hạn ' + q.don_bay_max + 'x');
  if (q.rr_min > 0) {
    if (tp == null) v.push('Chưa đặt Take Profit để tính R:R');
    else if (long ? tp <= vao : tp >= vao) v.push('Take Profit nằm sai phía giá vào');
    else if (slDung) { const rr = Math.abs(tp - vao) / Math.abs(vao - sl); if (rr < q.rr_min - 1e-9) v.push('R:R ' + so2(rr) + ' thấp hơn tối thiểu ' + so(q.rr_min)); }
  }
  const can = vao * qty / lev + vao * qty * f, kd = Math.max(0, t.von_hien_tai - (t.ky_quy_mo || 0));
  if (can > kd + 1e-9) v.push('Ký quỹ ' + so(can) + ' USDT vượt số dư khả dụng ' + so(kd) + ' USDT');
  const thieu = q.checklist.filter(c => !d.checklist.includes(c));
  if (thieu.length) v.push('Checklist chưa đủ: ' + thieu.join('; '));
  if (!d.setup) v.push('Chưa ghi lý do / setup vào lệnh');
  return v;
}
// Chỉ vẽ lại khung cảnh báo khi nội dung đổi, để nút bên trong không bị thay giữa lúc đang chạm
let canhCu = null;
function veCanh(h) { if (h !== canhCu) { canhCu = h; $('canh').innerHTML = h; } }
function tinhLenh() {
  const d = docLenh(), q = S.qt, f = q.phi_taker / 100, long = huong === 'long';
  thuoc($('fVao'), 'placeholder', P[d.symbol] && P[d.symbol].c ? gia(d.symbol, P[d.symbol].c) : 'Chờ giá…');
  if (!d.gia_vao) { ghi($('kq'), '<div class="big"><span class="k">Khối lượng đề xuất</span><span class="v">Đang chờ giá…</span></div>'); ghi($('gate'), ''); veCanh(''); ghi($('fTom'), esc('Đang chờ giá ' + d.symbol + '…')); return; }
  const vao = d.gia_vao, slDung = d.sl != null && (long ? d.sl < vao : d.sl > vao);
  const R = S.tt.von_hien_tai * d.rui / 100;
  const qd = qDec(d.symbol, vao), m = 10 ** qd;
  const goiY = slDung ? Math.floor(R / (Math.abs(vao - d.sl) + (vao + d.sl) * f) * m) / m : null;
  if (!klTay) { $('fKl').value = goiY ? (goiY * vao / d.don_bay).toFixed(2) : ''; d.so_luong = goiY; }
  const qty = d.so_luong || 0, noti = vao * qty, kyQuy = noti / d.don_bay;
  const rui = slDung ? Math.abs(vao - d.sl) * qty + (vao + d.sl) * qty * f : null;
  const laiTp = d.tp != null ? ((long ? d.tp - vao : vao - d.tp) * qty - (vao + d.tp) * qty * f) : null;
  const rr = d.tp != null && slDung ? Math.abs(d.tp - vao) / Math.abs(vao - d.sl) : null;
  const liq = giaTl(long, vao, qty, mmrOf(d.symbol), laCross() ? ganhCross(null) - vao * qty * f : kyQuy);
  const base = ngan(d.symbol);
  ghi($('kq'), [
    ['big', klTay ? 'Theo ký quỹ đã nhập' + (goiY ? ' · đề xuất ký quỹ ' + so(goiY * vao / d.don_bay) + ' USDT' : '') : 'Khối lượng đề xuất', qty ? so(qty, 8) + ' ' + esc(base) + ' <span class="mu" style="font-size:15px;font-weight:600">≈ ' + so(noti) + ' USDT vị thế</span>' : (slDung ? '—' : 'Nhập Stop Loss để tính')],
    ['', 'Mất nếu chạm SL', rui != null ? '<span class="dn">−' + so(rui) + '</span>' : '—'],
    ['', 'Lãi tại TP', laiTp != null ? '<span class="' + cls(laiTp) + '">' + dau(laiTp) + '</span>' : '—'],
    ['', 'R:R', rr != null ? '1 : ' + so2(rr) : '—'],
    ['', 'Giá trị vị thế', so(noti) + ' USDT'],
    ['', 'Cách SL', slDung ? so(Math.abs(vao - d.sl) / vao * 100, 2) + '%' : '—'],
    ['', 'Thanh lý ≈ (' + (laCross() ? 'cross' : 'isolated') + ')', liq ? gia(d.symbol, liq) + ' <span class="mu" style="font-size:12px">' + so(Math.abs(vao - liq) / vao * 100, 2) + '%</span>' : qty ? 'Không — ví đủ gánh' : '—'],
  ].map(([c, k, v]) => '<div class="' + c + '"><span class="k">' + k + '</span><span class="v num">' + v + '</span></div>').join(''));
  veAtr(d, liq);
  const cb = canhBao(d, liq, qty), dx = quyetDinh();
  if (dx.f > 0 && d.rui > dx.r + .005) { const ly = dx.ly.filter(x => x[2]).map(x => x[2]).join(' · '); cb.unshift([dx.mau === 'do' ? 'do' : 'vang', 'Phân tích đề xuất rủi ro <b>' + so(dx.r, 2) + '% = ' + so(dx.usdt) + ' USDT</b> (đang nhập ' + so(d.rui, 2) + '%)' + (ly ? ' vì: ' + esc(ly) + '.' : '.') + ' <button type="button" class="ghost sm" data-dungr="' + (+dx.r.toFixed(2)) + '">Dùng ' + so(dx.r, 2) + '%</button>']); }
  else if (dx.f > 0 && dx.mau === 'do') { const ly = dx.ly.find(x => x[0] === 'do'); if (ly) cb.unshift(['do', ly[1]]); }
  veCanh(cb.length ? '<div class="cb"><div class="cb-t">Phân tích trước khi vào <span class="mu">· gợi ý, không chặn lệnh</span></div>' + cb.map(([m, t]) => '<div class="cb-i ' + m + '">' + t + '</div>').join('') + '</div>' : '');
  const v = kiem(d); lenhCho = {d, v};
  ghi($('gate'), v.length ? '<div class="gate bad"><b>Chưa đạt ' + v.length + ' quy tắc</b><ul>' + v.map(x => '<li>' + esc(x) + '</li>').join('') + '</ul></div>' : '<div class="gate ok">Đạt mọi quy tắc — được vào lệnh</div>');
  const b = $('bVao'); chu(b, v.length ? 'Ghi lệnh phá kỷ luật…' : 'Ghi lệnh vào'); thuoc(b, 'className', 'btn' + (v.length ? ' red' : ''));
  ghi($('fTom'), (qty ? so(qty, 8) + ' ' + esc(base) + ' · ký quỹ ' + so(kyQuy) + ' USDT' + (rui != null ? ' · mất <span class="dn">−' + so(rui) + '</span> nếu chạm SL' : '') : klTay ? 'Ký quỹ quá nhỏ hoặc chưa có giá vào' : 'Nhập Stop Loss để tính khối lượng')
    + '<br>' + (v.length ? '<b class="dn">Chưa đạt ' + v.length + ' quy tắc</b>' : '<b class="up">Đạt mọi quy tắc</b>'));
}
function veAtr(d, liq) {
  const s = d.symbol, vao = d.gia_vao, a = atrOf(s), c = ATR[s + '|' + tfAtr] || {}; napAtr(s);
  $('atrTf').querySelectorAll('button').forEach(b => b.classList.toggle('on', b.dataset.tf === tfAtr));
  const x = v => '<b>' + so(Math.abs(vao - v) / a, 1) + ' ATR</b>', ds = [];
  if (a && d.sl != null) ds.push('SL cách ' + x(d.sl));
  if (a && d.tp != null) ds.push('TP cách ' + x(d.tp));
  if (a && liq) ds.push('<span class="' + (Math.abs(vao - liq) / a < 3 ? 'dn' : '') + '">thanh lý cách ' + so(Math.abs(vao - liq) / a, 1) + ' ATR</span>');
  ghi($('atrV'), a ? 'Mỗi cây ' + tfAtr + ' giá dao động trung bình <b class="num">' + gia(s, a) + '</b> (' + so(a / vao * 100, 2) + '%)' + (ds.length ? '<br>' + ds.join(' · ') : '')
    : '<span class="mu">' + (c.loi ? 'Không tải được nến từ Binance, thử lại sau.' : 'Đang tải nến ' + tfAtr + '…') + '</span>');
}
// Cảnh báo dựa trên số liệu: không chặn lệnh, giúp nhìn rõ rủi ro thật trước khi bấm
function canhBao(d, liq, qty) {
  const out = [], s = d.symbol, vao = d.gia_vao, long = d.huong === 'long', a = atrOf(s), tf = tfAtr, vi = S.tt.von_hien_tai;
  const slDung = d.sl != null && (long ? d.sl < vao : d.sl > vao);
  if (a && slDung && Math.abs(vao - d.sl) < a) out.push(['vang', 'SL chỉ cách ' + so(Math.abs(vao - d.sl) / a, 1) + ' ATR (' + tf + '): nằm trong dao động bình thường của một cây nến, dễ bị quét. Nới SL ra ≥ 1 ATR, khối lượng tự giảm để giữ nguyên rủi ro.']);
  if (liq && qty) {
    const mL = a ? Math.abs(vao - liq) / a : null, mat = Math.abs(vao - liq) * qty;
    if (!slDung) out.push(['do', 'Không có SL: nếu giá về thanh lý ' + gia(s, liq) + ' (cách ' + so(Math.abs(vao - liq) / vao * 100, 2) + '%' + (mL != null ? ' ≈ ' + so(mL, 1) + ' ATR ' + tf : '') + ') bạn mất ≈ ' + so(mat) + ' USDT' + (vi > 0 ? ' = ' + so(mat / vi * 100, 0) + '% ví' : '') + '.']);
    else if (mL != null && mL < 3) out.push(['do', 'Thanh lý chỉ cách ' + so(mL, 1) + ' ATR (' + tf + '): vài cây nến bình thường là chạm. Giảm khối lượng hoặc chuyển ví sang cross đủ tiền.']);
  }
  if (qty && vi > 0) {
    const dbt = vao * qty / vi;
    if (dbt > 10) out.push([dbt > 20 ? 'do' : 'vang', 'Đòn bẩy thực tế ' + so(dbt, 1) + 'x so với ví (giá trị lệnh ' + so(vao * qty, 0) + ' / ví ' + so(vi) + ' USDT): giá đi ngược ' + so(100 / dbt, 2) + '% là mất trọn số dư.']);
  }
  const p = P[s] || {};
  if (p.fr != null && qty) { const tra = long ? p.fr : -p.fr; if (tra >= 0.0003) out.push(['vang', 'Funding ' + dau(p.fr * 100, 4) + '%/kỳ: ' + (long ? 'Long' : 'Short') + ' đang trả ≈ ' + so(vao * qty * tra, 3) + ' USDT mỗi kỳ cho lệnh này' + (p.ft ? ', kỳ tới sau ' + dem(p.ft - Date.now()) : '') + '.']); }
  const dong = S.lenh.filter(l => l.trang_thai === 'dong').sort((x, y) => new Date(y.dong_luc) - new Date(x.dong_luc));
  const cuoi = dong[0], phut = cuoi ? (Date.now() - new Date(cuoi.dong_luc)) / 6e4 : Infinity;
  if (cuoi && cuoi.pnl < 0 && phut <= 30) {
    const h = thongKe(dong.filter(sauThua));
    out.push(['vang', 'Vừa thua ' + esc(ngan(cuoi.symbol)) + ' ' + dau(cuoi.pnl) + ' USDT cách đây ' + Math.max(1, Math.round(phut)) + ' phút.' + (h.n >= 3 ? ' Lịch sử của bạn: ' + h.n + ' lệnh vào trong 30 phút sau lệnh thua, thắng ' + so(h.wr * 100, 0) + '%' + (h.er != null ? ', kỳ vọng ' + dau(h.er, 2) + 'R' : '') + ', tổng ' + dau(h.tong) + ' USDT.' : ' Đợi hết 30 phút rồi xem lại setup.')]);
  }
  const ls = thongKe(dong.filter(l => l.symbol === s && l.huong === d.huong)), mau = h => (h.er ?? h.tong) < 0 ? 'vang' : 'xanh';
  if (ls.n >= 3) out.push([mau(ls), 'Lịch sử ' + esc(ngan(s)) + ' ' + (long ? 'Long' : 'Short') + ': ' + ls.n + ' lệnh, thắng ' + so(ls.wr * 100, 0) + '%' + (ls.er != null ? ', kỳ vọng ' + dau(ls.er, 2) + 'R' : '') + ', tổng ' + dau(ls.tong) + ' USDT.']);
  const st = chuanSetup(d.setup);
  if (st) { const h = thongKe(dong.filter(l => chuanSetup(l.setup) === st)); if (h.n >= 2) out.push([mau(h), 'Setup “' + esc(d.setup.trim()) + '”: ' + h.n + ' lệnh, thắng ' + so(h.wr * 100, 0) + '%' + (h.er != null ? ', kỳ vọng ' + dau(h.er, 2) + 'R' : '') + ', tổng ' + dau(h.tong) + ' USDT.']); }
  return out;
}
function veChecklist() {
  const giu = new Set([...$('ckl').querySelectorAll('input:checked')].map(i => i.value));
  $('ckl').innerHTML = S.qt.checklist.map((c, i) => '<label class="ck"><input type="checkbox" value="' + esc(c) + '"' + (giu.has(c) ? ' checked' : '') + '><span>' + esc(c) + '</span></label>').join('') || '<span class="mu">Chưa có mục nào — thêm trong Quy tắc kỷ luật.</span>';
}
async function guiLenh(chap) {
  const {d} = lenhCho; const body = {symbol: d.symbol, huong: d.huong, gia_vao: d.gia_vao, sl: d.sl, tp: d.tp, so_luong: d.so_luong, don_bay: d.don_bay, setup: d.setup, checklist: d.checklist, chap_nhan: !!chap};
  try {
    await api('POST', '/lenh', body);
    toast(chap ? 'Đã ghi lệnh — có dấu phá kỷ luật' : 'Đã ghi lệnh ' + d.symbol);
    ['fVao', 'fSl', 'fTp', 'fSetup'].forEach(i => $(i).value = ''); klTay = false;
    $('ckl').querySelectorAll('input').forEach(i => i.checked = false); veTatCa();
    if (DT.matches) chuyenTab('tq');
  } catch (e) {
    if (e.st === 422 && e.j && e.j.vi_pham) moPha(e.j.vi_pham); else if (e.message !== 'auth') toast(loiTxt(e), true);
  }
}
let phaT = null;
function moPha(ds) {
  $('phaDs').innerHTML = ds.map(x => '<li>' + esc(x) + '</li>').join('');
  let n = 10; $('dPha').returnValue = ''; $('phaCd').textContent = n; $('phaOk').disabled = true; clearInterval(phaT);
  phaT = setInterval(() => { n--; $('phaCd').textContent = n > 0 ? n : 'Bạn chắc chứ?'; if (n <= 0) { clearInterval(phaT); $('phaOk').disabled = false; } }, 1000);
  $('dPha').showModal();
}

// ── Lệnh đang mở ──
function veMo() {
  const ds = mo(); $('cMo').classList.toggle('rong', !ds.length);
  if (!ds.length) { ghi($('tbMo'), '<tr><td colspan="8" class="empty">Không có lệnh mở. Kỷ luật tốt nhất đôi khi là không vào lệnh.</td></tr>'); return; }
  ghi($('tbMo'), ds.map(l => {
    const p = P[l.symbol] || {}, g = p.mark || p.c, u = upnl(l), r = u != null && l.rui_ro ? u / l.rui_ro : null;
    const cach = g && l.sl ? (l.huong === 'long' ? (g - l.sl) / g : (l.sl - g) / g) * 100 : null;
    const liq = tlLenh(l), cTl = g && liq ? Math.abs(g - liq) / g * 100 : null, aT = atrOf(l.symbol), tlA = aT && liq && g ? Math.abs(g - liq) / aT : null; napAtr(l.symbol);
    const klTxt = so(l.so_luong, 8) + ' ' + esc(ngan(l.symbol)) + ' · ' + so(l.so_luong * (g || l.gia_vao)) + ' USDT' + (liq ? ' · thanh lý ' + gia(l.symbol, liq) : '');
    return '<tr><td class="a-cap"><span class="sym">' + esc(ngan(l.symbol)) + '</span> <span class="tag ' + l.huong + '">' + (l.huong === 'long' ? 'Long' : 'Short') + ' ' + l.don_bay + 'x</span>' + ((l.vi_pham || []).length ? ' <span class="tag vp" title="' + esc(l.vi_pham.join('\n')) + '">⚠ ' + l.vi_pham.length + '</span>' : '') + '<span class="chi-the">' + klTxt + '</span></td>'
      + '<td class="r num a-vao" data-l="Vào">' + gia(l.symbol, l.gia_vao) + '</td><td class="r num a-sltp" data-l="SL / TP">' + (l.sl ? '<span class="dn">' + gia(l.symbol, l.sl) + '</span>' : '<b class="dn">Không SL</b>') + '<br>' + (l.tp ? '<span class="up">' + gia(l.symbol, l.tp) + '</span>' : '—') + '</td>'
      + '<td class="r num hide-s an-the">' + so(l.so_luong, 8) + '<span class="kl2d">' + so(l.so_luong * (g || l.gia_vao)) + ' USDT</span></td><td class="r num hide-s a-mark" data-l="Giá mark">' + gia(l.symbol, g) + '</td>'
      + '<td class="r num a-pnl" data-lai="' + l.id + '" title="Chạm để xem chi tiết: lãi theo giá, phí, funding"><b class="' + cls(u) + '">' + dau(u) + '</b>' + (r != null ? '<br><span class="mu">' + dau(r, 2) + 'R</span>' : '') + (Math.abs(fundOf(l)) >= .005 ? '<span class="fd">funding ' + dau(fundOf(l)) + '</span>' : '') + '<span class="xct">Chi tiết ›</span></td>'
      + '<td class="r num hide-s a-cach ' + (cach != null && cach < 0 ? 'dn' : '') + '" data-l="' + (l.sl ? 'Cách SL' : 'Cách thanh lý') + '">' + (l.sl ? (cach != null ? so(cach, 2) + '%' : '—') + (cTl != null ? '<br><span class="mu">TL ' + so(cTl, 2) + '%' + (tlA != null ? ' · ' + so(tlA, 1) + ' ATR' : '') + '</span>' : '') : cTl != null ? '<b class="dn">' + so(cTl, 2) + '%</b>' + (tlA != null ? '<br><span class="mu">' + so(tlA, 1) + ' ATR ' + tfAtr + '</span>' : '') : '—') + '</td>'
      + '<td class="r a-act" style="white-space:nowrap"><button class="btn" style="min-height:34px;padding:6px 12px" data-dong="' + l.id + '">Đóng lệnh</button> <button class="ghost sm hide-s" data-sua="' + l.id + '">Sửa</button></td></tr>';
  }).join(''));
}

// ── Tổng kết ──
function tuKy(k) {
  const now = new Date(), d0 = dauGd(now), x = lui(now);
  return k === 'nay' ? d0 : k === '7' ? new Date(d0.getTime() - 6 * 864e5) : k === '30' ? new Date(d0.getTime() - 29 * 864e5) : k === 'thang' ? new Date(x.getFullYear(), x.getMonth(), 1, G()) : null;
}
const napTu = tu => (S.nap_rut || []).filter(x => !tu || new Date(x.luc) >= tu).reduce((a, x) => a + (x.loai === 'rut' ? -x.so_tien : x.so_tien), 0);
function locKy(k) {
  const tu = tuKy(k);
  return S.lenh.filter(l => l.trang_thai === 'dong' && (!tu || new Date(l.dong_luc) >= tu)).sort((a, b) => new Date(a.dong_luc) - new Date(b.dong_luc) || a.id - b.id);
}
function veTongKet() {
  const ds = locKy(ky), n = ds.length, ten = {nay: 'Hôm nay', '7': '7 ngày qua', '30': '30 ngày qua', thang: 'Tháng này', all: 'Từ đầu'}[ky];
  const tong = ds.reduce((a, l) => a + l.pnl, 0), th = ds.filter(l => l.pnl > 0), tu = ds.filter(l => l.pnl < 0);
  const lai = th.reduce((a, l) => a + l.pnl, 0), lo = tu.reduce((a, l) => a + l.pnl, 0);
  const rs = ds.filter(l => l.r != null), kv = rs.length ? rs.reduce((a, l) => a + l.r, 0) / rs.length : null;
  let c = 0, dinh = 0, mdd = 0; ds.forEach(l => { c += l.pnl; dinh = Math.max(dinh, c); mdd = Math.min(mdd, c - dinh); });
  const phi = ds.reduce((a, l) => a + l.phi, 0), fund = ds.reduce((a, l) => a + l.funding, 0);
  const dung = ds.filter(l => !(l.vi_pham || []).length), pha = ds.filter(l => (l.vi_pham || []).length);
  $('tkHead').innerHTML = n ? ten + ': <span class="' + cls(tong) + '">' + dau(tong) + ' USDT</span> sau phí, ' + n + ' lệnh, thắng ' + so(th.length / n * 100, 0) + '%' : ten + ': chưa có lệnh đóng';
  $('kpis').innerHTML = [
    ['Lãi/lỗ ròng', '<span class="' + cls(tong) + '">' + dau(tong) + '</span>', so(tong / (S.tt.von_hien_tai + (S.tt.phi_mo || 0) - tong - napTu(tuKy(ky)) || 1) * 100, 2) + '% so với vốn đầu kỳ' + (napTu(tuKy(ky)) ? ' (không tính tiền nạp/rút)' : '')],
    ['Tỷ lệ thắng', n ? so(th.length / n * 100, 1) + '%' : '—', th.length + ' thắng · ' + tu.length + ' thua'],
    ['Profit factor', lo ? so(lai / -lo, 2) : (lai ? '∞' : '—'), 'Tổng lãi ÷ tổng lỗ'],
    ['Kỳ vọng mỗi lệnh', kv != null ? dau(kv, 2) + 'R' : '—', n ? 'TB ' + dau(tong / n) + ' USDT' : ''],
    ['TB lệnh thắng', th.length ? '<span class="up">+' + so(lai / th.length) + '</span>' : '—', 'TB lệnh thua ' + (tu.length ? '<span class="dn">' + so(lo / tu.length) + '</span>' : '—')],
    ['Sụt giảm tối đa', '<span class="' + (mdd < 0 ? 'dn' : '') + '">' + so(mdd) + '</span>', 'Từ đỉnh lãi cộng dồn'],
    ['Phí + funding', '<span class="dn">' + so(-phi + fund) + '</span>', 'Phí ' + so(phi) + ' · funding ' + dau(fund)],
    ['Tuân thủ kỷ luật', n ? so(dung.length / n * 100, 0) + '%' : '—', dung.length + ' / ' + n + ' lệnh đúng quy tắc'],
  ].map(([k1, v, s]) => '<div><span class="k">' + k1 + '</span><span class="v num">' + v + '</span><span class="s">' + s + '</span></div>').join('');
  const nhom = (a) => { const p = a.reduce((x, l) => x + l.pnl, 0); return '<span class="v ' + cls(p) + '">' + dau(p) + '</span><span class="note">' + a.length + ' lệnh · thắng ' + (a.length ? so(a.filter(l => l.pnl > 0).length / a.length * 100, 0) : 0) + '%</span>'; };
  $('kl2').innerHTML = '<div class="a"><span class="note"><b>Đúng kỷ luật</b></span>' + nhom(dung) + '</div><div class="b"><span class="note"><b>Phá kỷ luật</b></span>' + nhom(pha) + '</div>';
  const pp = pha.reduce((x, l) => x + l.pnl, 0);
  $('klNote').textContent = !pha.length ? (n ? 'Không có lệnh phá kỷ luật trong kỳ.' : '') : pp < 0 ? 'Phá kỷ luật đã lấy của bạn ' + so(-pp) + ' USDT trong kỳ này.' : 'Lệnh phá kỷ luật đang có lãi — may mắn, không phải lợi thế.';
  const theo = (key) => { const m = new Map(); ds.forEach(l => m.set(key(l), (m.get(key(l)) || 0) + l.pnl)); return [...m]; };
  const zrows = (arr, lb) => { if (!arr.length) return '<span class="mu">—</span>'; const mx = Math.max(...arr.map(a => Math.abs(a[1]))) || 1;
    return arr.map(([k1, v]) => '<div class="rw"><span class="lb">' + esc(lb(k1)) + '</span><div class="zb"><span>' + (v < 0 ? '<i class="n" style="width:' + (-v / mx * 100) + '%"></i>' : '') + '</span><span>' + (v > 0 ? '<i class="p" style="width:' + (v / mx * 100) + '%"></i>' : '') + '</span></div><span class="r num ' + cls(v) + '" style="text-align:right">' + dau(v) + '</span></div>').join(''); };
  $('theoNgay').innerHTML = zrows(theo(l => ngayGd(new Date(l.dong_luc))).slice(-14).reverse(), k1 => k1.slice(8) + '/' + k1.slice(5, 7));
  $('theoCap').innerHTML = zrows(theo(l => l.symbol).sort((a, b) => Math.abs(b[1]) - Math.abs(a[1])).slice(0, 8), ngan);
  const lm = new Map(); ds.forEach(l => (l.vi_pham || []).forEach(x => { const k1 = nhomLoi(x); lm.set(k1, (lm.get(k1) || 0) + 1); }));
  $('loi').innerHTML = lm.size ? [...lm].sort((a, b) => b[1] - a[1]).slice(0, 5).map(([k1, v]) => '<div class="rw" style="grid-template-columns:minmax(0,1fr) 4em"><span>' + esc(k1) + '</span><span class="num" style="text-align:right">' + v + ' lần</span></div>').join('') : '<span class="mu">Không có lỗi nào được ghi.</span>';
  veDuong(ds);
  vePhanTich(ds, ten);
}
const PT_NHOM = {
  setup: ['Setup', l => [chuanSetup(l.setup), (l.setup || '').trim() || '(không ghi)']],
  cap: ['Cặp', l => [l.symbol, ngan(l.symbol)]],
  huong: ['Hướng', l => [l.huong, l.huong === 'long' ? 'Long' : 'Short']],
  phien: ['Phiên', l => { const h = new Date(l.mo_luc).getHours(), k = h >= 7 && h < 15 ? 'Á 07–15h' : h >= 15 && h < 20 ? 'Âu 15–20h' : h >= 20 || h < 3 ? 'Mỹ 20–03h' : 'Khuya 03–07h'; return [k, k]; }],
  bay: ['Đòn bẩy', l => { const x = l.don_bay, k = x <= 5 ? '≤ 5x' : x <= 10 ? '6–10x' : x <= 20 ? '11–20x' : x <= 50 ? '21–50x' : '> 50x'; return [k, k]; }],
  giu: ['Thời gian giữ', l => { const m = (new Date(l.dong_luc) - new Date(l.mo_luc)) / 6e4, k = m < 15 ? '< 15 phút' : m < 60 ? '15–60 phút' : m < 240 ? '1–4 giờ' : m < 1440 ? '4–24 giờ' : '> 1 ngày'; return [k, k]; }],
  thua: ['Sau lệnh thua', l => sauThua(l) ? ['g', 'Vào ≤ 30 phút sau lệnh thua'] : ['b', 'Bình thường']],
  thu: ['Lệnh thứ mấy', l => { const i = thuTrongNgay(l); return i === 1 ? ['1', 'Lệnh đầu tiên trong ngày'] : i === 2 ? ['2', 'Lệnh thứ 2 trong ngày'] : ['3', 'Lệnh thứ 3 trở đi']; }],
  sl: ['Có SL', l => l.sl ? ['c', 'Có SL'] : ['k', 'Không SL']],
  kl: ['Kỷ luật', l => (l.vi_pham || []).length ? ['p', 'Phá kỷ luật'] : ['d', 'Đúng kỷ luật']],
};
let ptK = PT_NHOM[localStorage.getItem('fx_pt')] ? localStorage.getItem('fx_pt') : 'setup';
// Thứ tự lệnh trong ngày giao dịch (theo giờ mở)
let thuRef = null, thuMap = new Map();
function thuTrongNgay(l) {
  if (thuRef !== S.lenh) {
    thuRef = S.lenh; thuMap = new Map(); const g = new Map();
    [...S.lenh].sort((a, b) => new Date(a.mo_luc) - new Date(b.mo_luc) || a.id - b.id).forEach(x => { const k = ngayGd(new Date(x.mo_luc)), i = (g.get(k) || 0) + 1; g.set(k, i); thuMap.set(x.id, i); });
  }
  return thuMap.get(l.id) || 1;
}

// ───────── Xác suất & ra quyết định ─────────
function lgam(x) { if (x < .5) return Math.log(Math.PI / Math.sin(Math.PI * x)) - lgam(1 - x); const c = [0.99999999999980993, 676.5203681218851, -1259.1392167224028, 771.32342877765313, -176.61502916214059, 12.507343278686905, -0.13857109526572012, 9.9843695780195716e-6, 1.5056327351493116e-7]; x -= 1; let a = c[0]; const t = x + 7.5; for (let i = 1; i < 9; i++) a += c[i] / (x + i); return .5 * Math.log(2 * Math.PI) + (x + .5) * Math.log(t) - t + Math.log(a); }
// Phân phối Student t: xác suất kỳ vọng thật > 0 khi mẫu còn nhỏ (kiểm định t một phía)
function tCdf(t, v) { const k = Math.exp(lgam((v + 1) / 2) - lgam(v / 2)) / Math.sqrt(v * Math.PI), f = x => k * Math.pow(1 + x * x / v, -(v + 1) / 2), a = Math.min(Math.abs(t), 60), N = 400, h = a / N; let s = f(0) + f(a); for (let i = 1; i < N; i++) s += f(i * h) * (i % 2 ? 4 : 2); const I = Math.min(.5, s * h / 3); return t >= 0 ? .5 + I : .5 - I; }
function xsLoi(xs) {
  const n = xs.length; if (n < 3) return null;
  const m = xs.reduce((a, b) => a + b, 0) / n, sd = Math.sqrt(xs.reduce((a, x) => a + (x - m) ** 2, 0) / (n - 1));
  if (!(sd > 1e-12)) return {n, m, sd: 0, p: m > 0 ? 1 : m < 0 ? 0 : .5, can: null};
  return {n, m, sd, p: tCdf(m / (sd / Math.sqrt(n)), n - 1), can: m > 0 ? Math.ceil((tcrit(Math.max(1, n - 1)) * sd / m) ** 2) : null};
}
// Đo lợi thế bằng R khi có ≥ 3 lệnh có SL, không thì bằng USDT/lệnh
function doLoi(ds) {
  const rs = ds.filter(l => l.r != null).map(l => +l.r);
  if (rs.length >= 3) return {dv: 'R', ...xsLoi(rs)};
  const us = ds.map(l => l.pnl);
  return us.length >= 3 ? {dv: 'USDT', ...xsLoi(us)} : {dv: 'USDT', n: us.length, p: null, m: us.length ? us.reduce((a, b) => a + b, 0) / us.length : null};
}
const dvTxt = e => e.m == null ? '—' : e.dv === 'R' ? dR(e.m) : dau(e.m) + ' USDT';
const vonNay = () => S.tt.von_hien_tai;
const hm = d => new Date(d).toLocaleTimeString('vi-VN', {hour: '2-digit', minute: '2-digit'});
const tgian = m => m == null ? '—' : m < 60 ? so(m, 0) + ' phút' : m < 1440 ? so(m / 60, 1) + ' giờ' : so(m / 1440, 1) + ' ngày';

// Lệnh tiếp theo: được vào không, rủi ro bao nhiêu, vì sao. Gộp khóa kỷ luật, sụt giảm, chuỗi thua,
// lợi thế đã đo, phong độ gần đây, phiên hiện tại và phần lỗ còn được phép trong ngày/tháng.
let qdNho = null;
function quyetDinh() {
  const now = Date.now(), key = S.tt.luc + '|' + Math.floor(now / 15000);
  if (qdNho && qdNho.ref === S.lenh && qdNho.key === key) return qdNho.v;
  const t = S.tt, q = S.qt, C = vonNay(), ly = [], k = khoaCon();
  const all = S.lenh.filter(l => l.trang_thai === 'dong').sort((a, b) => new Date(a.dong_luc) - new Date(b.dong_luc) || a.id - b.id);
  let f = 1, cho = null;
  if (k.length) { f = 0; ly.push(['do', 'Đang khóa: ' + esc(k[0].text) + (k[0].den ? ' — mở lại sau ' + dem(new Date(k[0].den) - now) : '') + '.', 'đang khóa']); }
  const khongSl = mo().filter(l => !l.sl);
  khongSl.forEach(l => { const liq = tlLenh(l), mat = liq ? Math.abs(l.gia_vao - liq) * l.so_luong : null;
    ly.push(['do', esc(ngan(l.symbol)) + ' ' + (l.huong === 'long' ? 'Long' : 'Short') + ' ' + l.don_bay + 'x đang mở không có SL' + (mat ? ': về thanh lý ' + gia(l.symbol, liq) + ' là mất ≈ ' + so(mat) + ' USDT (' + so(mat / Math.max(C, 1e-9) * 100, 0) + '% vốn)' : '') + '. Đặt SL cho lệnh này trước khi mở lệnh mới.', ngan(l.symbol) + ' đang mở chưa có SL']); });
  const cuoi = all[all.length - 1];
  if (cuoi && cuoi.pnl < 0 && now - new Date(cuoi.dong_luc) < 30 * 6e4) {
    cho = new Date(new Date(cuoi.dong_luc).getTime() + 30 * 6e4); const h = thongKe(all.filter(sauThua));
    ly.push(['vang', 'Vừa thua ' + dau(cuoi.pnl) + ' USDT lúc ' + hm(cuoi.dong_luc) + ': chờ tới ' + hm(cho) + ' rồi xem lại setup.' + (h.n >= 3 ? ' Các lệnh bạn vào ≤ 30 phút sau lệnh thua: ' + h.n + ' lệnh, thắng ' + so(h.wr * 100, 0) + '%, tổng ' + dau(h.tong) + ' USDT.' : ''), 'vừa thua, chờ tới ' + hm(cho)]);
  }
  if (t.chuoi_thua >= 2) { f *= .5; ly.push(['vang', 'Đang thua ' + t.chuoi_thua + ' lệnh liên tiếp → giảm nửa rủi ro tới khi có lệnh thắng.', 'thua ' + t.chuoi_thua + ' lệnh liên tiếp']); }
  let c = 0, dinh = 0; all.forEach(l => { c += l.pnl; dinh = Math.max(dinh, c); });
  const sut = dinh - c, sutP = sut > 0 ? sut / Math.max(C + sut, 1e-9) : 0;
  if (sutP >= .2) { f *= .25; ly.push(['do', 'Vốn đang sụt ' + so(sutP * 100, 0) + '% từ đỉnh (−' + so(sut) + ' USDT) → chỉ dùng ¼ rủi ro, đọc lại nhật ký trước khi tăng.', 'vốn sụt ' + so(sutP * 100, 0) + '% từ đỉnh']); }
  else if (sutP >= .1) { f *= .5; ly.push(['vang', 'Vốn đang sụt ' + so(sutP * 100, 0) + '% từ đỉnh (−' + so(sut) + ' USDT) → giảm nửa rủi ro tới khi lấy lại một nửa phần sụt.', 'vốn sụt ' + so(sutP * 100, 0) + '% từ đỉnh']); }
  else if (sutP >= .05) { f *= .75; ly.push(['vang', 'Vốn sụt ' + so(sutP * 100, 1) + '% từ đỉnh → giảm ¼ rủi ro.', 'vốn sụt ' + so(sutP * 100, 1) + '% từ đỉnh']); }
  const e = doLoi(all), nR = all.filter(l => l.r != null).length;
  if (e.p != null && e.n >= 10 && e.p <= .1) { f *= .5; ly.push(['do', 'Lịch sử ' + e.n + ' lệnh nghiêng về lợi thế âm (' + dvTxt(e) + '/lệnh, chỉ ' + so(e.p * 100, 0) + '% khả năng có lãi dài hạn) → giao dịch nhỏ trong lúc sửa cách vào lệnh.', 'lịch sử nghiêng về lỗ']); }
  else if (e.p != null && e.dv === 'R' && e.n >= 30 && e.p >= .975) ly.push(['xanh', 'Đã có lợi thế thống kê: ' + dvTxt(e) + '/lệnh qua ' + e.n + ' lệnh (chắc ' + so(e.p * 100, 1) + '%).']);
  else if (nR >= 30) ly.push(['xam', 'Sau ' + nR + ' lệnh có SL vẫn chưa thấy lợi thế rõ (khả năng có lãi dài hạn ' + so(e.p * 100, 0) + '%) → giữ rủi ro theo quy tắc, sửa các mục ở “Việc nên làm” trước khi tăng.']);
  else ly.push(['xam', 'Chưa chứng minh được lợi thế (' + nR + '/30 lệnh có SL' + (e.p != null ? ', khả năng có lãi dài hạn ' + so(e.p * 100, 0) + '%' : '') + ') → giữ rủi ro theo quy tắc, chưa tăng.']);
  if (e.m > 0 && all.length >= 20) {
    const gan = all.slice(-10).filter(l => e.dv !== 'R' || l.r != null).map(l => e.dv === 'R' ? +l.r : l.pnl);
    const mg = gan.length >= 5 ? gan.reduce((a, b) => a + b, 0) / gan.length : null;
    if (mg != null && mg < 0) { f *= .75; ly.push(['vang', 'Phong độ giảm: 10 lệnh gần nhất ' + dvTxt({dv: e.dv, m: mg}) + '/lệnh, trung bình chung ' + dvTxt(e) + ' → giảm ¼ rủi ro, đọc lại 10 lệnh này.', '10 lệnh gần nhất đang lỗ']); }
  }
  const phNay = PT_NHOM.phien[1]({mo_luc: new Date()}), gp = all.filter(l => PT_NHOM.phien[1](l)[0] === phNay[0]), ep = doLoi(gp);
  if (gp.length >= 5 && ep.p != null && ep.p <= .2) { f *= .5; ly.push(['vang', 'Bây giờ là phiên ' + phNay[1] + ': bạn có ' + gp.length + ' lệnh phiên này, ' + dvTxt(ep) + '/lệnh, tổng ' + dau(thongKe(gp).tong) + ' USDT → giảm nửa rủi ro hoặc đợi phiên khác.', 'phiên ' + phNay[1] + ' bạn hay lỗ']); }
  let r = q.rui_ro_lenh * f, usdt = C * r / 100;
  const conN = t.gioi_han_lo + Math.min(0, t.pnl_hom_nay), conT = q.lo_thang > 0 ? t.gioi_han_thang + Math.min(0, t.pnl_thang) : Infinity, con = Math.min(conN, conT);
  if (f > 0 && con > 0 && usdt > con) { usdt = con; r = con / Math.max(C, 1e-9) * 100; ly.push(['vang', 'Chỉ còn được lỗ ' + so(con) + ' USDT ' + (conN <= conT ? 'hôm nay' : 'tháng này') + ' → rủi ro lệnh tới không vượt số này.', 'chỉ còn được lỗ ' + so(con) + ' USDT ' + (conN <= conT ? 'hôm nay' : 'tháng này')]); }
  else if (f > 0 && t.pnl_hom_nay < 0 && t.gioi_han_lo > 0 && -t.pnl_hom_nay >= t.gioi_han_lo / 2) ly.push(['vang', 'Đã dùng ' + so(-t.pnl_hom_nay / t.gioi_han_lo * 100, 0) + '% hạn mức lỗ hôm nay — còn ' + so(conN) + ' USDT.']);
  const [mau, nhan] = f === 0 ? ['do', 'Nghỉ — đang khóa'] : cho ? ['vang', 'Chờ tới ' + hm(cho)] : khongSl.length ? ['do', 'Đặt SL lệnh đang mở trước'] : f < 1 ? ['vang', 'Giảm rủi ro'] : ['xanh', 'Được giao dịch'];
  const thu = {do: 0, vang: 1, xam: 2, xanh: 3}; ly.sort((a, b) => thu[a[0]] - thu[b[0]]);
  const v = {mau, nhan, f, r, usdt, rQt: q.rui_ro_lenh, ly, C};
  qdNho = {ref: S.lenh, key, v};
  return v;
}
function veQd() {
  const d = quyetDinh(), dangNhap = num($('fRui').value) ?? d.rQt;
  $('ptQd').className = 'pt-ket qd ' + d.mau;
  $('ptQd').innerHTML = '<div class="qd-h"><span class="qd-b ' + d.mau + '">' + d.nhan + '</span><span class="qd-r">Lệnh tiếp theo: rủi ro <b>' + (d.f ? so(d.r, 2) + '% = ' + so(d.usdt) + ' USDT' : '0') + '</b>'
    + (d.f && Math.abs(d.r - d.rQt) > .005 ? ' <span class="mu">(quy tắc ' + so(d.rQt, 2) + '% = ' + so(d.C * d.rQt / 100) + ')</span>' : '') + '</span>'
    + (d.f && Math.abs(d.r - dangNhap) > .005 ? '<button type="button" class="ghost sm" data-dungr="' + (+d.r.toFixed(2)) + '">Dùng cho lệnh mới</button>' : '') + '</div>'
    + '<ul>' + d.ly.map(([m, x]) => '<li class="' + m + '">' + x + '</li>').join('') + '</ul>';
}
async function apQt(doi, moTa) {
  if (!confirm('Áp dụng quy tắc: ' + moTa + '?\nĐây là siết chặt nên có hiệu lực ngay.')) return;
  try { await api('POST', '/quy-tac', {...S.qt, ...(S.cho ? S.cho.gia_tri : {}), ...doi}); toast('Đã áp dụng: ' + moTa); } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
}
const HD_NHOM = {
  setup: g => 'Ngừng setup “' + esc(g.lb) + '”', cap: g => 'Ngừng giao dịch ' + esc(g.lb), huong: g => 'Hạn chế lệnh ' + esc(g.lb),
  phien: g => 'Không vào lệnh phiên ' + esc(g.lb), bay: g => 'Không dùng đòn bẩy ' + esc(g.lb), giu: g => 'Tránh lệnh giữ ' + esc(g.lb),
  thua: () => 'Nghỉ ít nhất 30 phút sau lệnh thua', thu: g => g.k === '2' ? 'Mỗi ngày chỉ vào 1 lệnh' : 'Mỗi ngày tối đa 2 lệnh', kl: () => 'Không vượt quy tắc khi app đã chặn',
};
const BO_NHOM = {thua: ['b'], kl: ['d'], thu: ['1']};
function nutNhom(dim, k) {
  const q = S.qt;
  if (dim === 'bay') { const n = {'6–10x': 5, '11–20x': 10, '21–50x': 20, '> 50x': 50}[k]; return n && q.don_bay_max > n ? ['Đòn bẩy tối đa ' + n + 'x', () => apQt({don_bay_max: n}, 'đòn bẩy tối đa ' + n + 'x')] : null; }
  if (dim === 'thua' && (q.thua_lien_tiep > 1 || q.nghi_phut < 30)) { const m = Math.max(30, q.nghi_phut); return ['Thua 1 lệnh nghỉ ' + m + ' phút', () => apQt({thua_lien_tiep: 1, nghi_phut: m}, 'thua 1 lệnh là nghỉ ' + m + ' phút')]; }
  if (dim === 'thu') { const n = k === '2' ? 1 : 2; return q.lenh_ngay > n ? ['Tối đa ' + n + ' lệnh/ngày', () => apQt({lenh_ngay: n}, 'tối đa ' + n + ' lệnh mỗi ngày')] : null; }
  return null;
}
// Việc nên làm: an toàn trước, sau đó các chỗ rò rỉ xếp theo số USDT bạn lấy lại được (phản thực tế trên chính lệnh của bạn)
let VIEC = [];
function viecNenLam(ds) {
  const out = [], q = S.qt, C = vonNay(), t = thongKe(ds), fee = q.phi_taker / 100;
  mo().filter(l => !l.sl).forEach(l => { const liq = tlLenh(l), mat = liq ? Math.abs(l.gia_vao - liq) * l.so_luong : null;
    out.push({mau: 'do', diem: 1e9, tieu: 'Đặt SL cho ' + esc(ngan(l.symbol)) + ' ' + (l.huong === 'long' ? 'Long' : 'Short') + ' ' + l.don_bay + 'x đang mở',
      bc: (mat ? 'Giá về thanh lý ' + gia(l.symbol, liq) + ' là mất ≈ ' + so(mat) + ' USDT = ' + so(mat / Math.max(C, 1e-9) * 100, 0) + '% vốn.' : 'Lệnh không có điểm cắt lỗ.') + ' Đặt lệnh Stop trên Binance rồi ghi giá SL vào app để app tính đúng rủi ro.', nut: ['Ghi SL', () => { moSua(l.id); $('sSl').focus(); }]}); });
  const kSl = ds.filter(l => !l.sl);
  if (kSl.length) { const s1 = thongKe(kSl).tong; out.push({mau: 'do', diem: 1e8 + kSl.length, tieu: 'Đặt SL cho mọi lệnh',
    bc: kSl.length + '/' + ds.length + ' lệnh trong kỳ không có SL (tổng ' + dau(s1) + ' USDT). Không có SL thì không đo được rủi ro và lợi thế' + (s1 > 0 ? '; khoản lãi này là may rủi, chưa phải lợi thế.' : '; một lệnh xấu xóa được nhiều lệnh thắng.')}); }
  const W0 = ds.length >= 10 && t.wr > 0 && t.wr < 1 ? t.wr : .4, chuoi = Math.max(3, Math.round(Math.log(100 * W0) / -Math.log(1 - W0))), sut = 1 - (1 - q.rui_ro_lenh / 100) ** chuoi;
  if (sut >= .15) { const rMoi = Math.max(.25, Math.floor((1 - .9 ** (1 / chuoi)) * 400) / 4);
    out.push({mau: 'vang', diem: C * (sut - .1), tieu: 'Giảm rủi ro mỗi lệnh xuống ' + so(rMoi, 2) + '%',
      bc: 'Tỷ lệ thắng ' + so(W0 * 100, 0) + '%' + (ds.length >= 10 ? '' : ' (giả định)') + ' thì trong 100 lệnh gần như chắc gặp chuỗi khoảng ' + chuoi + ' lệnh thua liên tiếp: ở ' + so(q.rui_ro_lenh, 2) + '%/lệnh là mất ' + so(sut * 100, 0) + '% vốn (≈ ' + so(C * sut) + ' USDT). Ở ' + so(rMoi, 2) + '% chỉ mất khoảng 10%.',
      nut: rMoi < q.rui_ro_lenh ? ['Đặt ' + so(rMoi, 2) + '%/lệnh', () => apQt({rui_ro_lenh: rMoi}, 'rủi ro ' + so(rMoi, 2) + '% mỗi lệnh')] : null}); }
  Object.entries(PT_NHOM).forEach(([dim, [, fn]]) => {
    if (dim === 'sl') return;
    const m = new Map(); ds.forEach(l => { const [k, lb] = fn(l); if (!m.has(k)) m.set(k, {k, lb, a: []}); m.get(k).a.push(l); });
    let xau = null;
    m.forEach(g => {
      if ((BO_NHOM[dim] || []).includes(g.k) || g.a.length < 5 || ds.length - g.a.length < 3) return;
      const s1 = thongKe(g.a), e = doLoi(g.a); if (s1.tong >= 0 || e.p == null || 1 - e.p < .75) return;
      if (!xau || s1.tong < xau.s1.tong) xau = {g, s1, e};
    });
    if (!xau) return;
    const {g, s1, e} = xau;
    out.push({mau: 1 - e.p >= .95 ? 'do' : 'vang', diem: -s1.tong, tieu: HD_NHOM[dim](g),
      bc: esc(g.lb) + ': ' + g.a.length + ' lệnh, thắng ' + so(s1.wr * 100, 0) + '%, ' + dvTxt(e) + '/lệnh, tổng <b class="dn">' + dau(s1.tong) + ' USDT</b> (' + so((1 - e.p) * 100, 0) + '% khả năng là lỗ thật, không phải xui). Bỏ nhóm này thì kỳ này ' + dau(t.tong) + ' → <b>' + dau(t.tong - s1.tong) + ' USDT</b>.', nut: nutNhom(dim, g.k)});
  });
  if (ds.length >= 5) {
    const phi = ds.reduce((a, l) => a + (l.phi || 0), 0), cp = phi - ds.reduce((a, l) => a + (l.funding || 0), 0), gop = ds.reduce((a, l) => a + Math.max(0, l.pnl + (l.phi || 0) - (l.funding || 0)), 0);
    if (gop > 0 && cp / gop >= .25) out.push({mau: 'vang', diem: phi * .6, tieu: 'Giảm phí giao dịch',
      bc: 'Phí + funding ' + so(cp) + ' USDT = ' + so(cp / gop * 100, 0) + '% lãi gộp của các lệnh thắng. Vào/chốt bằng lệnh Limit (maker khoảng 0,02% thay vì taker ' + so(q.phi_taker, 3) + '%) tiết kiệm ≈ ' + so(phi * .6) + ' USDT, bớt lệnh lướt dưới 15 phút.'});
  }
  const qua = ds.filter(l => l.r != null && l.r < -1.15 && l.rui_ro > 0);
  if (qua.length >= 2) { const them = qua.reduce((a, l) => a + (-1 - l.r) * l.rui_ro, 0);
    out.push({mau: 'vang', diem: them, tieu: 'Cắt lỗ đúng SL, không dời SL', bc: qua.length + ' lệnh lỗ quá SL (tệ nhất ' + dR(Math.min(...qua.map(l => l.r))) + '), mất thêm ' + so(them) + ' USDT so với kế hoạch. Đặt lệnh Stop trên sàn ngay khi vào lệnh.'}); }
  const keR = l => (Math.abs(l.tp - l.gia_vao) * l.so_luong - (l.gia_vao + l.tp) * l.so_luong * fee) / l.rui_ro;
  const thTp = ds.filter(l => l.r > 0 && l.tp && l.sl && l.rui_ro > 0);
  if (thTp.length >= 3) { const tt = thTp.reduce((a, l) => a + l.r, 0) / thTp.length, kk = thTp.reduce((a, l) => a + keR(l), 0) / thTp.length;
    if (kk > 0 && tt / kk < .6) { const them = thTp.reduce((a, l) => a + Math.max(0, .8 * keR(l) - l.r) * l.rui_ro, 0);
      out.push({mau: 'vang', diem: them * .5, tieu: 'Để lệnh thắng chạy tới TP', bc: 'Lệnh thắng đạt TB ' + so(tt, 2) + 'R trong khi kế hoạch ' + so(kk, 2) + 'R (' + so(tt / kk * 100, 0) + '%). Nếu đạt 80% kế hoạch, kỳ này thêm ≈ ' + so(them) + ' USDT. Dời SL về hòa vốn thay vì chốt tay sớm.'}); } }
  const gi = a => a.length ? a.reduce((x, l) => x + (new Date(l.dong_luc) - new Date(l.mo_luc)) / 6e4, 0) / a.length : null, th = ds.filter(l => l.pnl > 0), tu = ds.filter(l => l.pnl < 0), gT = gi(th), gL = gi(tu);
  if (th.length >= 3 && tu.length >= 3 && gT > 0 && gL / gT >= 2) out.push({mau: 'vang', diem: 1, tieu: 'Cắt lỗ nhanh hơn, giữ lệnh thắng lâu hơn', bc: 'Lệnh thua giữ TB ' + tgian(gL) + ', lệnh thắng chỉ ' + tgian(gT) + ' (gấp ' + so(gL / gT, 1) + ' lần): dấu hiệu gồng lỗ và chốt non.'});
  const nR = ds.filter(l => l.r != null).length;
  if (nR < 30) out.push({mau: 'xam', diem: 0, tieu: 'Ghi đủ 30 lệnh có SL', bc: 'Đang có ' + nR + '/30 lệnh có SL trong kỳ. Đủ 30 lệnh mới khẳng định được bạn có lợi thế hay không với độ tin cậy 95%' + (ky !== 'all' ? '; chọn “Tất cả” ở Tổng kết để gộp toàn bộ lịch sử' : '') + '.'});
  if (!out.some(x => x.mau !== 'xam')) out.push({mau: 'xanh', diem: -1, tieu: 'Không thấy chỗ rò rỉ rõ ràng', bc: ds.length ? 'Giữ nguyên hệ thống và quy tắc; xem lại khi có thêm lệnh.' : 'Chưa có lệnh đóng trong kỳ.'});
  return out.sort((a, b) => b.diem - a.diem).slice(0, 6);
}
function thucThi(ds) {
  const fee = S.qt.phi_taker / 100, rows = [], dong = (k, v, sub, m) => '<div><span>' + k + '<small>' + sub + '</small></span><b class="' + (m || '') + '">' + v + '</b></div>';
  const tuR = ds.filter(l => l.r != null && l.r < 0);
  if (tuR.length >= 2) { const tb = tuR.reduce((a, l) => a + l.r, 0) / tuR.length, qua = tuR.filter(l => l.r < -1.15), them = qua.reduce((a, l) => a + (-1 - l.r) * (l.rui_ro || 0), 0);
    rows.push(dong('Cắt lỗ so với SL', dR(tb), 'Kế hoạch −1R mỗi lệnh thua' + (qua.length ? ' · ' + qua.length + ' lệnh lỗ quá SL, mất thêm ' + so(them) + ' USDT' : ' · đúng kế hoạch'), tb < -1.15 ? 'dn' : 'up')); }
  const thTp = ds.filter(l => l.r > 0 && l.tp && l.sl && l.rui_ro > 0);
  if (thTp.length >= 2) { const ke = thTp.reduce((a, l) => a + (Math.abs(l.tp - l.gia_vao) * l.so_luong - (l.gia_vao + l.tp) * l.so_luong * fee) / l.rui_ro, 0) / thTp.length, tt = thTp.reduce((a, l) => a + l.r, 0) / thTp.length;
    if (ke > 0) rows.push(dong('Chốt lời so với TP', so(tt, 2) + 'R / ' + so(ke, 2) + 'R', 'Lệnh thắng đạt ' + so(tt / ke * 100, 0) + '% mục tiêu kế hoạch' + (tt / ke < .6 ? ' · đang chốt non' : ''), tt / ke < .6 ? 'dn' : '')); }
  const gi = a => a.length ? a.reduce((x, l) => x + (new Date(l.dong_luc) - new Date(l.mo_luc)) / 6e4, 0) / a.length : null, th = ds.filter(l => l.pnl > 0), tu = ds.filter(l => l.pnl < 0), gT = gi(th), gL = gi(tu);
  if (th.length >= 2 && tu.length >= 2 && gT > 0) rows.push(dong('Thời gian giữ: thua / thắng', tgian(gL) + ' / ' + tgian(gT), gL / gT >= 1.5 ? 'Giữ lệnh thua lâu gấp ' + so(gL / gT, 1) + ' lần lệnh thắng: đang gồng lỗ, chốt lời sớm' : 'Cân đối', gL / gT >= 1.5 ? 'dn' : ''));
  if (ds.some(l => l.phi || l.funding)) { const phi = ds.reduce((a, l) => a + (l.phi || 0), 0), cp = phi - ds.reduce((a, l) => a + (l.funding || 0), 0), gop = ds.reduce((a, l) => a + Math.max(0, l.pnl + (l.phi || 0) - (l.funding || 0)), 0), rr = ds.filter(l => l.rui_ro > 0);
    rows.push(dong('Phí + funding', dau(-cp), so(cp / ds.length, 2) + ' USDT/lệnh' + (gop > 0 ? ' · ' + so(cp / gop * 100, 0) + '% lãi gộp lệnh thắng' : '') + (rr.length ? ' · ≈ ' + so(rr.reduce((a, l) => a + ((l.phi || 0) - (l.funding || 0)) / l.rui_ro, 0) / rr.length, 2) + 'R/lệnh' : ''), gop > 0 && cp / gop > .25 ? 'dn' : '')); }
  return rows.join('');
}
function vePhanTich(ds, ten) {
  const t = thongKe(ds), rs = t.rs, n = rs.length, q = S.qt, e = doLoi(ds), C = vonNay();
  $('ptSub').textContent = ten + ' · ' + (n ? 'R = lãi/lỗ ÷ rủi ro đặt lúc vào lệnh' : 'chưa có lệnh có SL nên tính theo USDT');
  veQd();
  const sd = n > 1 ? Math.sqrt(rs.reduce((a, x) => a + (x - t.er) ** 2, 0) / (n - 1)) : null;
  const sqn = sd ? t.er / sd * Math.sqrt(Math.min(n, 100)) : null;
  const th = rs.filter(x => x > 0), tu = rs.filter(x => x <= 0);
  const aw = th.length ? th.reduce((a, b) => a + b, 0) / th.length : null, al = tu.length ? -tu.reduce((a, b) => a + b, 0) / tu.length : null;
  const b = aw && al ? aw / al : null, W = n ? th.length / n : null, be = b ? 1 / (1 + b) : null, kelly = b ? W - (1 - W) / b : null;
  const thU = ds.filter(l => l.pnl > 0), tuU = ds.filter(l => l.pnl < 0), awU = thU.length ? thU.reduce((a, l) => a + l.pnl, 0) / thU.length : null, alU = tuU.length ? -tuU.reduce((a, l) => a + l.pnl, 0) / tuU.length : null;
  const [wl, wh] = wilson(thU.length, ds.length);
  let chuoi = 0, dai = 0; ds.forEach(l => { chuoi = l.pnl < 0 ? chuoi + 1 : 0; dai = Math.max(dai, chuoi); });
  const qL = 1 - t.wr, duKien = ds.length && t.wr > 0 && qL > 0 ? Math.max(1, Math.log(ds.length * t.wr) / -Math.log(qL)) : null;
  const fmt = x => e.dv === 'R' ? dR(x) : dau(x) + ' USDT';
  const ciE = e.p != null && e.sd > 0 ? [e.m - tcrit(e.n - 1) * e.sd / Math.sqrt(e.n), e.m + tcrit(e.n - 1) * e.sd / Math.sqrt(e.n)] : null;
  const ci = ciE ? ' (95%: ' + fmt(ciE[0]) + ' … ' + fmt(ciE[1]) + ')' : '';
  const pTxt = e.p != null ? ' Khả năng có lãi dài hạn: <b>' + so(e.p * 100, 0) + '%</b>' + (e.can && e.p < .975 ? '; giữ hiệu suất này cần khoảng ' + e.can + ' lệnh để chắc 95%' : '') + '.' : '';
  let mau, ket;
  if (e.p == null) { mau = 'xam'; ket = '<b>Chưa đủ dữ liệu.</b> Có ' + ds.length + ' lệnh đóng trong kỳ — cần ít nhất 3 để ước tính, 30 lệnh có SL để kết luận.'; }
  else if (e.dv === 'R' && e.n >= 10 && e.p >= .975) { mau = 'xanh'; ket = '<b>Có lợi thế thống kê.</b> Kỳ vọng ' + fmt(e.m) + ' mỗi lệnh' + ci + '.' + pTxt + ' Giữ đúng hệ thống; chỉ tăng rủi ro khi lợi thế vẫn còn sau thêm lệnh.'; }
  else if (e.n >= 10 && e.p <= .025) { mau = 'do'; ket = '<b>Lợi thế âm, có ý nghĩa thống kê.</b> Kỳ vọng ' + fmt(e.m) + ' mỗi lệnh' + ci + '.' + pTxt + ' Thua lỗ này không phải do xui: đổi cách vào lệnh, giảm rủi ro trong lúc thử.'; }
  else if (e.p >= .8) { mau = 'vang'; ket = '<b>Nghiêng về có lợi thế, chưa chắc.</b> Kỳ vọng ' + fmt(e.m) + ' mỗi lệnh' + ci + '.' + pTxt + ' Giữ rủi ro hiện tại, chưa tăng.'; }
  else if (e.p <= .2) { mau = 'do'; ket = '<b>Nghiêng về lợi thế âm.</b> Kỳ vọng ' + fmt(e.m) + ' mỗi lệnh' + ci + '.' + pTxt + ' Xem “Việc nên làm” bên dưới để chặn chỗ rò rỉ.'; }
  else { mau = 'xam'; ket = '<b>Chưa phân biệt được với may rủi.</b> Kỳ vọng ' + fmt(e.m) + ' mỗi lệnh' + ci + '.' + pTxt; }
  if (e.p != null && e.n < 10) ket += ' <i>Ít mẫu (' + e.n + ' lệnh) — con số còn dao động mạnh.</i>';
  if (e.dv === 'USDT' && e.p != null) ket += '<br>Đang tính theo USDT vì chưa đủ 3 lệnh có SL.';
  if (ds.length - n) ket += '<br>' + (ds.length - n) + ' lệnh không có SL nên không đo được R.';
  if (n < 30) ket += '<div class="tien"><i style="width:' + (n / 30 * 100) + '%"></i></div><span style="font-size:12px">' + n + '/30 lệnh có SL để kết luận chắc chắn</span>';
  $('ptKet').className = 'pt-ket ' + mau; $('ptKet').innerHTML = ket;
  $('ptKpi').innerHTML = [
    ['Kỳ vọng mỗi lệnh', e.m != null ? '<span class="' + cls(e.m) + '">' + fmt(e.m) + '</span>' : '—', ciE ? '95%: ' + fmt(ciE[0]) + ' … ' + fmt(ciE[1]) : ds.length ? ds.length + ' lệnh · ' + so(t.tong / ds.length / Math.max(C, 1e-9) * 100, 2) + '% vốn/lệnh' : 'Chưa có lệnh đóng'],
    ['Tỷ lệ thắng', ds.length ? so(t.wr * 100, 0) + '%' : '—', ds.length ? '95%: ' + so(wl * 100, 0) + '–' + so(wh * 100, 0) + '%' + (be != null ? ' · hòa vốn cần ' + so(be * 100, 0) + '%' : '') : ''],
    ['Lãi TB / lỗ TB', aw != null && al != null ? so(aw, 2) + 'R / ' + so(al, 2) + 'R' : awU != null || alU != null ? (awU != null ? '+' + so(awU) : '—') + ' / ' + (alU != null ? '−' + so(alU) : '—') : '—', b ? 'Mỗi lệnh thắng = ' + so(b, 2) + ' lệnh thua' : awU && alU ? 'USDT · 1 lệnh thắng = ' + so(awU / alU, 2) + ' lệnh thua' : 'Cần có cả lệnh thắng và thua'],
    ['Khả năng có lãi dài hạn', e.p != null ? '<span class="' + (e.p >= .8 ? 'up' : e.p <= .2 ? 'dn' : '') + '">' + so(e.p * 100, 0) + '%</span>' : '—', e.p == null ? 'Cần ≥ 3 lệnh đóng' : 'Kiểm định t trên ' + e.n + ' lệnh' + (e.dv === 'USDT' ? ' (USDT)' : '') + (sqn != null && n >= 10 ? ' · SQN ' + so(sqn, 1) : '')],
    ['Rủi ro tối ưu (Kelly ½)', kelly != null ? (kelly > 0 ? so(kelly * 50, 1) + '%' : '0%') : '—', 'Bạn dùng ' + so(q.rui_ro_lenh) + '%/lệnh' + (kelly == null ? ' · cần lệnh có SL' : kelly <= 0 ? ' · chưa có lợi thế' : !(e.dv === 'R' && e.p >= .975) ? ' · lợi thế chưa chắc, chưa nên tăng' : '')],
    ['Chuỗi thua dài nhất', ds.length ? dai + ' lệnh' : '—', duKien != null ? 'Với tỷ lệ thắng này, chuỗi khoảng ' + so(duKien, 0) + ' lệnh là bình thường' : ''],
  ].map(([k1, v, s1]) => '<div><span class="k">' + k1 + '</span><span class="v num">' + v + '</span><span class="s">' + s1 + '</span></div>').join('');
  VIEC = viecNenLam(ds);
  $('ptHd').innerHTML = VIEC.map((x, i) => '<div class="hd-i ' + x.mau + '"><span class="hd-n">' + (i + 1) + '</span><div><div class="hd-t">' + x.tieu + '</div><div class="hd-s">' + x.bc + '</div></div>' + (x.nut ? '<button type="button" class="ghost sm" data-hd="' + i + '">' + x.nut[0] + '</button>' : '') + '</div>').join('');
  const tt = thucThi(ds); $('ptTh').innerHTML = tt; $('ptThW').hidden = !tt;
  if (n < 20) $('ptMc').innerHTML = '<span class="note">Cần ít nhất 20 lệnh có SL trong kỳ để mô phỏng (đang có ' + n + '). Chọn “Tất cả” ở Tổng kết để dùng toàn bộ lịch sử.</span>';
  else {
    const r0 = q.rui_ro_lenh / 100, pc = x => dau((x - 1) * 100, 0) + '%', ms = [r0 / 2, r0, r0 * 2].map(r => [r, monteCarlo(rs, r)]), cur = ms[1][1];
    $('ptMc').innerHTML = '<div class="pt-r mc pt-h"><span>Rủi ro/lệnh</span><span>Trung vị</span><span>5% xấu</span><span>Sụt ≥20%</span><span>Sụt ≥50%</span></div>'
      + ms.map(([r, m]) => '<div class="pt-r mc' + (r === r0 ? ' on' : '') + '"><span>' + so(r * 100, 2) + '%' + (r === r0 ? ' <i>đang dùng</i>' : '') + '</span><span class="num ' + cls(m.p50 - 1) + '">' + pc(m.p50) + '</span><span class="num ' + cls(m.p5 - 1) + '">' + pc(m.p5) + '</span><span class="num">' + so(m.dd20 * 100, 0) + '%</span><span class="num ' + (m.dd50 >= .05 ? 'dn' : '') + '">' + so(m.dd50 * 100, 0) + '%</span></div>').join('')
      + '<div class="pt-y">Ở mức ' + so(r0 * 100, 2) + '%/lệnh: <b>' + so(cur.lo * 100, 0) + '%</b> khả năng sau 100 lệnh vốn thấp hơn hiện tại, <b>' + so(cur.dd20 * 100, 0) + '%</b> khả năng có lúc sụt từ đỉnh ≥ 20%.'
      + ' Cách tính: 2.000 chuỗi 100 lệnh, mỗi lệnh bốc ngẫu nhiên một kết quả R từ chính ' + n + ' lệnh của bạn — là phân bố kết quả nếu hiệu suất giữ như kỳ này, không phải dự báo giá.</div>';
  }
  $('ptTabs').innerHTML = Object.entries(PT_NHOM).map(([k1, [lb]]) => '<button type="button" data-pt="' + k1 + '"' + (k1 === ptK ? ' class="on"' : '') + '>' + lb + '</button>').join('');
  const m = new Map();
  ds.forEach(l => { const [k1, lb] = PT_NHOM[ptK][1](l); if (!m.has(k1)) m.set(k1, {lb, a: []}); m.get(k1).a.push(l); });
  const rows = [...m.values()].map(x => ({lb: x.lb, ...thongKe(x.a), p: doLoi(x.a).p})).sort((x, y) => y.tong - x.tong);
  $('ptNhom').innerHTML = rows.length ? '<div class="pt-r pt-h"><span>Nhóm</span><span>Lệnh</span><span>Thắng</span><span>Kỳ vọng</span><span>USDT</span></div>'
    + rows.map(r => '<div class="pt-r' + (r.n < 5 ? ' it' : '') + '"><span>' + esc(r.lb) + (r.n < 5 ? ' <i>ít mẫu</i>' : r.p != null ? ' <i>' + so(r.p * 100, 0) + '% có lãi</i>' : '') + '</span><span class="num">' + r.n + '</span><span class="num">' + so(r.wr * 100, 0) + '%</span><span class="num ' + cls(r.er) + '">' + (r.er != null ? dR(r.er) : '—') + '</span><span class="num ' + cls(r.tong) + '">' + dau(r.tong) + '</span></div>').join('')
    : '<span class="note">Chưa có lệnh đóng trong kỳ.</span>';
  const du = rows.filter(r => r.n >= 5), diem = r => r.er ?? r.tong / r.n;
  if (du.length >= 2) {
    du.sort((x, y) => diem(y) - diem(x)); const tot = du[0], xau = du[du.length - 1], f = r => esc(r.lb) + ' (' + (r.er != null ? dR(r.er) : dau(r.tong / r.n) + ' USDT/lệnh') + ', ' + r.n + ' lệnh)';
    $('ptY').innerHTML = 'Mạnh nhất: <b>' + f(tot) + '</b>. Yếu nhất: <b>' + f(xau) + '</b>.' + (diem(xau) < 0 ? ' Bỏ hoặc giảm rủi ro nhóm yếu nhất là cách tăng lợi nhuận nhanh nhất.' : '');
  } else $('ptY').textContent = rows.length ? 'Cần ≥ 5 lệnh mỗi nhóm (ít nhất 2 nhóm) để so sánh có ý nghĩa.' : '';
}
const NHOM = [[/^Rủi ro /, 'Rủi ro vượt mức'], [/^Đòn bẩy /, 'Đòn bẩy vượt giới hạn'], [/^R:R /, 'R:R thấp hơn tối thiểu'], [/^Checklist/, 'Checklist chưa đủ'], [/^Thua \d+ lệnh/, 'Vào lệnh trong giờ nghỉ'], [/^Đã đủ \d+ lệnh/, 'Vượt số lệnh mỗi ngày'], [/^Đang mở \d+ lệnh/, 'Vượt số lệnh mở cùng lúc'], [/^Đã chạm lỗ/, 'Vào lệnh sau khi chạm lỗ ngày'], [/^Đã đạt mục tiêu/, 'Vào lệnh sau khi đạt mục tiêu ngày'], [/^Ký quỹ /, 'Ký quỹ vượt số dư khả dụng']];
const nhomLoi = x => (NHOM.find(([r]) => r.test(x)) || [0, x])[1];
function nice(a, b, n) { const st = (b - a) / n, p = 10 ** Math.floor(Math.log10(st)), e = st / p, s = (e >= 5 ? 10 : e >= 2 ? 5 : e >= 1 ? 2 : 1) * p; const out = []; for (let v = Math.ceil(a / s) * s; v <= b + 1e-9; v += s) out.push(+v.toFixed(10)); return out; }
function veDuong(ds) {
  const s = $('svgVon'), W = s.clientWidth, H = s.clientHeight; if (!W || !H) return;
  if (!ds.length) { s.innerHTML = '<text x="' + W / 2 + '" y="' + H / 2 + '" text-anchor="middle">Chưa có lệnh đóng trong kỳ này</text>'; return; }
  const pts = [0]; let c = 0; ds.forEach(l => { c += l.pnl; pts.push(c); });
  const mn = Math.min(0, ...pts), mx = Math.max(0, ...pts), pd = (mx - mn) * .1 || 1, y0 = mn - pd, y1 = mx + pd;
  const m = {l: 58, r: 14, t: 14, b: 26}, iw = W - m.l - m.r, ih = H - m.t - m.b;
  const X = i => m.l + iw * i / Math.max(1, pts.length - 1), Y = v => m.t + ih * (1 - (v - y0) / (y1 - y0));
  const tk = nice(y0, y1, W < 520 ? 3 : 5), z = Y(0);
  const line = pts.map((v, i) => (i ? 'L' : 'M') + X(i).toFixed(1) + ',' + Y(v).toFixed(1)).join('');
  const area = line + 'L' + X(pts.length - 1).toFixed(1) + ',' + z + 'L' + X(0) + ',' + z + 'Z';
  const d1 = new Date(ds[0].dong_luc), d2 = new Date(ds[ds.length - 1].dong_luc);
  let h = '<defs><clipPath id="cTren"><rect x="0" y="0" width="' + W + '" height="' + z + '"/></clipPath><clipPath id="cDuoi"><rect x="0" y="' + z + '" width="' + W + '" height="' + (H - z) + '"/></clipPath></defs>';
  h += tk.map(v => '<line x1="' + m.l + '" x2="' + (W - m.r) + '" y1="' + Y(v) + '" y2="' + Y(v) + '" stroke="' + (v === 0 ? '#9AA88F' : '#EDF1E8') + '"/><text x="' + (m.l - 8) + '" y="' + (Y(v) + 4) + '" text-anchor="end">' + so(v, Math.abs(tk[1] - tk[0]) < 1 ? 2 : 0) + '</text>').join('');
  h += '<path d="' + area + '" fill="#0A9B63" fill-opacity=".16" clip-path="url(#cTren)"/><path d="' + area + '" fill="#E0344A" fill-opacity=".16" clip-path="url(#cDuoi)"/>';
  h += '<path d="' + line + '" fill="none" stroke="#13200B" stroke-width="2" stroke-linejoin="round"/>';
  if (pts.length <= 300) h += ds.map((l, i) => (l.vi_pham || []).length ? '<circle cx="' + X(i + 1) + '" cy="' + Y(pts[i + 1]) + '" r="4.5" fill="#fff" stroke="#E0344A" stroke-width="2.5"><title>' + esc(l.symbol + ' ' + dau(l.pnl)) + '</title></circle>' : '').join('');
  const lx = X(pts.length - 1), ly = Y(c);
  h += '<circle cx="' + lx + '" cy="' + ly + '" r="4" fill="#13200B"/><text x="' + (lx - 8) + '" y="' + (ly + (c >= 0 ? -10 : 18)) + '" text-anchor="end" style="font-weight:800;fill:' + (c >= 0 ? '#0A9B63' : '#E0344A') + ';paint-order:stroke;stroke:#fff;stroke-width:4px">' + dau(c) + ' USDT</text>';
  h += '<text x="' + m.l + '" y="' + (H - 6) + '">' + d1.toLocaleDateString('vi-VN') + '</text><text x="' + (W - m.r) + '" y="' + (H - 6) + '" text-anchor="end">' + d2.toLocaleDateString('vi-VN') + '</text>';
  s.innerHTML = h;
}

// ── Nhật ký ──
// Nhật ký nhóm theo ngày giao dịch (theo giờ chốt ngày): mỗi ngày một dòng tổng số lệnh, lãi/lỗ, số lệnh phá kỷ luật
const ngayLenh = l => ngayGd(new Date(l.mo_luc));
function dongNgay(k, ds) {
  const n = ds.filter(l => ngayLenh(l) === k), dong = n.filter(l => l.pnl != null), tong = dong.reduce((a, l) => a + l.pnl, 0), vp = n.filter(l => (l.vi_pham || []).length).length;
  const [y, m, d] = k.split('-').map(Number), ten = new Date(y, m - 1, d).toLocaleDateString('vi-VN', {weekday: 'long', day: '2-digit', month: '2-digit'});
  return '<tr class="nk-ng"><td colspan="9"><div class="nk-ng-i"><b>' + ten + '</b><span>' + n.length + ' lệnh' + (dong.length ? ' · <b class="' + cls(tong) + '">' + dau(tong) + ' USDT</b>' : '') + (vp ? ' · <span class="dn">⚠ ' + vp + ' phá kỷ luật</span>' : '') + '</span></div></td></tr>';
}
function veNhatKy() {
  const q = $('nSym').value.trim().toUpperCase(), tt = $('nTT').value, vp = $('nVP').value;
  const ds = S.lenh.filter(l => (!q || l.symbol.includes(q) || (l.setup || '').toUpperCase().includes(q)) && (!tt || l.trang_thai === tt) && (vp === '' || ((l.vi_pham || []).length > 0) === (vp === '1')));
  let truoc = '';
  $('tbNk').innerHTML = ds.slice(0, nkSo).map(l => {
    const v = l.vi_pham || [], k = ngayLenh(l), d = new Date(l.mo_luc), dau0 = k !== truoc ? dongNgay(k, ds) : ''; truoc = k;
    return dau0 + '<tr><td class="num a-luc" data-l="Mở lúc">' + (ngayKey(d) === k ? hm(d) : hhmm(d)) + '</td><td class="a-cap"><span class="sym">' + esc(ngan(l.symbol)) + '</span> <span class="tag ' + l.huong + '">' + (l.huong === 'long' ? 'L' : 'S') + ' ' + l.don_bay + 'x</span>' + (l.nguon === 'binance' ? ' <span class="nguon bn" title="Vào thẳng trên Binance, app tự lấy về">Sàn</span>' : l.bn_ma ? ' <span class="nguon" title="Số liệu đã khớp với Binance">✓ BN</span>' : '') + '</td>'
      + '<td class="r num a-gia" data-l="Vào → Ra">' + gia(l.symbol, l.gia_vao) + ' → ' + (l.gia_ra ? gia(l.symbol, l.gia_ra) : '<span class="mu">đang mở</span>') + '</td><td class="r num an-the">' + so(l.so_luong, 8) + '<span class="kl2d">' + so(l.so_luong * l.gia_vao, 0) + ' USDT</span></td>'
      + '<td class="r num a-pnl"><b class="' + cls(l.pnl) + '">' + (l.pnl != null ? dau(l.pnl) : '—') + '</b></td><td class="r num a-r ' + cls(l.r) + '" data-l="R">' + (l.r != null ? dau(l.r, 2) : '—') + '</td>'
      + '<td class="a-vp">' + (v.length ? '<span class="tag vp" title="' + esc(v.join('\n')) + '">⚠ ' + v.length + ' lỗi</span>' : '<span class="tag okk">Đúng</span>') + '</td>'
      + '<td class="hide-s a-set" style="max-width:260px">' + esc(l.setup || '') + (l.ghi_chu ? '<div class="mu" style="font-size:12px">' + esc(l.ghi_chu) + '</div>' : '') + (l.cam_xuc ? '<div class="mu" style="font-size:12px">Cảm xúc: ' + esc(l.cam_xuc) + '</div>' : '') + '</td>'
      + '<td class="r a-act" style="white-space:nowrap"><button class="ghost sm" data-sua="' + l.id + '">Sửa</button> <button class="x" data-xl="' + l.id + '" aria-label="Xóa lệnh">×</button></td></tr>';
  }).join('') || '<tr><td colspan="9" class="empty">Chưa có lệnh nào. Lệnh đầu tiên ghi ở khung “Lệnh mới”.</td></tr>';
  $('nkMore').innerHTML = ds.length > nkSo ? '<button class="ghost" type="button" id="bThem">Xem thêm (' + (ds.length - nkSo) + ')</button>' : '';
}

// ── Kế hoạch dài hạn: gộp lãi/lỗ trước đó (Binance) + nhật ký, theo tháng giao dịch ──
const congThang = (m, n) => { const [y, mo] = m.split('-').map(Number); const d = new Date(y, mo - 1 + n, 1); return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0'); };
const tenThang = m => m.slice(5) + '/' + m.slice(2, 4);
const thangCo = () => S.dai_han.thang || {};
const giaTriThang = m => { const x = thangCo()[m]; return x ? (x.usdm ? x.usdm.v : 0) + (x.coinm ? x.coinm.v : 0) : null; };
function tinhKh(kh) {
  const nay = thangKey(new Date()), ds = [];
  for (let i = 0; i < kh.so_thang; i++) ds.push(congThang(kh.bat_dau, i));
  const iNay = ds.indexOf(nay), daQua = iNay >= 0 ? iNay : (nay > ds[ds.length - 1] ? ds.length : 0);
  let daDat = 0; ds.forEach(m => { if (m <= nay) daDat += giaTriThang(m) || 0; });
  const conLai = Math.max(0, kh.so_thang - daQua), thieu = kh.muc_tieu_tong - daDat;
  const can = kh.muc_tieu_tong > 0 && conLai > 0 ? Math.max(0, thieu) / conLai : null;
  const tr = []; for (let i = 1; i <= 3; i++) { const v = giaTriThang(congThang(nay, -i)); if (v != null) tr.push(v); }
  const tb3 = tr.length ? tr.reduce((a, b) => a + b, 0) / tr.length : null;
  return {ds, nay, iNay, daDat, conLai, thieu, can, tb3, nTb: tr.length};
}
function veDaiHan() {
  const td = S.dai_han.tron_doi, kh = S.kh, k = tinhKh(kh), von = S.tt.von_hien_tai, thNay = giaTriThang(k.nay) || 0;
  const tat = Object.entries(thangCo()).map(([m]) => giaTriThang(m)), coLai = tat.filter(v => v > 0).length;
  const coDl = S.truoc.length || S.lenh.some(l => l.trang_thai === 'dong');
  $('dhSub').textContent = 'Lãi/lỗ trước đó từ Binance + nhật ký lệnh · ngày chốt lúc ' + String(G()).padStart(2, '0') + ':00';
  $('dhHead').innerHTML = !coDl ? 'Chưa có lãi/lỗ trước đó — bấm “+ Lãi/lỗ trước đó” để chép số từ Binance.'
    : kh.muc_tieu_tong > 0 ? 'Kế hoạch +' + so(kh.muc_tieu_tong) + ' USDT trong ' + kh.so_thang + ' tháng: đã đạt <span class="' + cls(k.daDat) + '">' + dau(k.daDat) + '</span>' + (k.conLai ? ', cần <span class="up">' + so(k.can) + ' USDT/tháng</span> trong ' + k.conLai + ' tháng còn lại' : ', đã hết thời hạn')
    : 'Trọn đời <span class="' + cls(td.tong) + '">' + dau(td.tong) + ' USDT</span>. Đặt kế hoạch để có lộ trình từng tháng.';
  const moc = l => td.moc && td.moc[l] ? ' (mốc ' + new Date(td.moc[l].ngay + 'T12:00').toLocaleDateString('vi-VN') + ')' : '';
  $('dhKpi').innerHTML = [
    ['Lãi/lỗ trọn đời', '<span class="' + cls(td.tong) + '">' + dau(td.tong) + '</span>', 'USDⓈ-M ' + dau(td.usdm) + moc('usdm') + ' · COIN-M ' + dau(td.coinm)],
    ['Tháng này', '<span class="' + cls(thNay) + '">' + dau(thNay) + '</span>', S.qt.lo_thang > 0 ? 'Khóa khi lỗ −' + so(S.tt.gioi_han_thang) : 'Khóa lỗ tháng đang tắt'],
    ['TB 3 tháng gần nhất', k.tb3 != null ? '<span class="' + cls(k.tb3) + '">' + dau(k.tb3) + '</span>' : '—', tat.length ? coLai + '/' + tat.length + ' tháng có lãi' + (k.nTb && k.nTb < 3 ? ' · TB mới tính ' + k.nTb + ' tháng' : '') : 'Chưa có số tháng nào'],
    ['Cần mỗi tháng', k.can != null ? '<span class="up">+' + so(k.can) + '</span>' : '—', k.can != null ? '= ' + so(k.can / (von || 1) * 100, 1) + '% vốn hiện tại/tháng' : 'Chưa đặt mục tiêu'],
  ].map(([a, b, c]) => '<div><span class="k">' + a + '</span><span class="v num">' + b + '</span><span class="s">' + c + '</span></div>').join('');

  const f = [];
  if (kh.muc_tieu_tong > 0 && k.can != null) {
    f.push(['', 'Tháng ' + tenThang(k.nay) + ' cần +' + so(k.can) + ', đã có ' + dau(thNay) + ' → ' + (thNay >= k.can ? 'đã đạt, nên dừng sớm giữ thành quả' : 'còn thiếu ' + so(k.can - thNay) + ' USDT')]);
    f.push([k.can / (von || 1) > 0.1 ? 'canh' : '', 'Mức cần đạt bằng ' + so(k.can / (von || 1) * 100, 1) + '% vốn mỗi tháng (vốn ' + so(von) + ' USDT).']);
    if (k.tb3 != null) f.push([k.tb3 < k.can ? 'canh' : '', 'Thực tế 3 tháng gần nhất: ' + dau(k.tb3) + '/tháng' + (k.tb3 > 0 ? ' → với nhịp này cần khoảng ' + Math.ceil(Math.max(0, k.thieu) / k.tb3) + ' tháng (kế hoạch còn ' + k.conLai + ')' : ' → nhịp hiện tại đang kéo xa mục tiêu') + '.']);
  } else f.push(['', 'Chưa có mục tiêu. Bấm “Đặt kế hoạch” để chọn số tiền và thời hạn.']);
  if (td.tong < 0) f.push(['', 'Gỡ hết lỗ trọn đời ' + so(-td.tong) + ' USDT: 12 tháng cần ' + so(-td.tong / 12) + '/tháng, 36 tháng cần ' + so(-td.tong / 36) + '/tháng.']);
  f.push([S.qt.lo_thang > 0 ? '' : 'canh', S.qt.lo_thang > 0 ? 'Tháng lỗ chạm −' + so(S.tt.gioi_han_thang) + ' USDT (' + so(S.qt.lo_thang) + '% vốn) thì khóa tới tháng sau.' : 'Chưa bật khóa lỗ tháng — bật trong Quy tắc kỷ luật.']);
  $('khTxt').innerHTML = f.map(([c, t]) => '<li class="' + c + '">' + esc(t) + '</li>').join('');

  // Lỗ tập trung 90 ngày
  const tu = ngayKey(new Date(Date.now() - 90 * 864e5)), ng = Object.entries(S.dai_han.ngay || {}).filter(([d]) => d >= tu).map(([d, x]) => [d, (x.usdm ? x.usdm.v : 0) + (x.coinm ? x.coinm.v : 0)]);
  const lo = ng.filter(x => x[1] < 0).sort((a, b) => a[1] - b[1]), tongLo = lo.reduce((a, x) => a + x[1], 0);
  if (!lo.length) $('tapTrung').innerHTML = '<li>Chưa có ngày lỗ nào trong 90 ngày có số liệu.</li>';
  else {
    const top = lo.slice(0, 3), sTop = top.reduce((a, x) => a + x[1], 0), cap = S.tt.gioi_han_lo;
    const bot = lo.reduce((a, x) => a + Math.max(0, -x[1] - cap), 0);
    $('tapTrung').innerHTML = '<li class="canh">' + top.length + ' ngày lỗ nặng nhất (' + top.map(x => x[0].slice(8) + '/' + x[0].slice(5, 7) + ' ' + so(x[1])).join('; ') + ') chiếm ' + so(sTop / tongLo * 100, 0) + '% tổng lỗ ' + so(-tongLo) + ' USDT của ' + lo.length + ' ngày lỗ.</li>'
      + (bot > 0 ? '<li>Nếu mỗi ngày dừng đúng hạn mức lỗ ngày (−' + so(cap) + ' USDT), 90 ngày qua bớt lỗ khoảng ' + so(bot) + ' USDT.</li>' : '<li>Không ngày nào lỗ vượt hạn mức lỗ ngày hiện tại (−' + so(cap) + ').</li>');
  }

  // Lộ trình
  if (kh.muc_tieu_tong > 0) {
    let cd = 0;
    $('tbLt').innerHTML = '<thead><tr><th>Tháng</th><th class="r">Thực tế</th><th class="r hide-s">Cộng dồn</th><th class="r">Mục tiêu</th><th class="r">Chênh</th></tr></thead><tbody>' + k.ds.map((m, i) => {
      const v = giaTriThang(m), qua = m <= k.nay, mt = kh.muc_tieu_tong * (i + 1) / kh.so_thang; if (qua) cd += v || 0;
      return '<tr class="' + (m === k.nay ? 'nay' : m > k.nay ? 'sau' : '') + '"><td>' + tenThang(m) + '</td><td class="r num ' + cls(v) + '">' + (qua && v != null ? dau(v) : '—') + '</td><td class="r num hide-s ' + (qua ? cls(cd) : '') + '">' + (qua ? dau(cd) : '—') + '</td><td class="r num">' + so(mt) + '</td><td class="r num ' + (qua ? cls(cd - mt) : '') + '">' + (qua ? dau(cd - mt) : '—') + '</td></tr>';
    }).join('') + '</tbody>';
  } else $('tbLt').innerHTML = '<tbody><tr><td class="empty">Đặt kế hoạch để xem lộ trình.</td></tr></tbody>';

  const ten = {ngay: 'Ngày', thang: 'Tháng', tron_doi: 'Trọn đời đến hết'};
  $('dsSum').textContent = 'Dữ liệu lãi/lỗ trước đó (' + S.truoc.length + ' mục)';
  $('tbTruoc').innerHTML = S.truoc.map(r => '<tr><td>' + (r.loai === 'usdm' ? 'USDⓈ-M' : 'COIN-M') + '</td><td>' + ten[r.ky] + '</td><td class="num">' + (r.ky === 'thang' ? r.ngay.slice(5, 7) + '/' + r.ngay.slice(0, 4) : new Date(r.ngay + 'T12:00').toLocaleDateString('vi-VN')) + '</td><td class="r num ' + cls(r.so_tien) + '">' + dau(r.so_tien) + '</td><td class="hide-s mu">' + esc(r.ghi_chu || '') + '</td><td class="r"><button class="x" type="button" data-xtr="' + r.id + '" aria-label="Xóa">×</button></td></tr>').join('') || '<tr><td colspan="6" class="empty">Chưa có mục nào.</td></tr>';
  veThang(); veKh();
}
function truc(s, lo, hi, m, H) { const pd = (hi - lo) * .12 || 1, y0 = lo - pd, y1 = hi + pd; return {y0, y1, Y: v => m.t + (H - m.t - m.b) * (1 - (v - y0) / (y1 - y0))}; }
function veThang() {
  const s = $('svgThang'), W = s.clientWidth, H = s.clientHeight; if (!W || !H) return;
  const nay = thangKey(new Date()), ms = []; for (let i = 11; i >= 0; i--) ms.push(congThang(nay, -i));
  const vs = ms.map(giaTriThang);
  if (vs.every(v => v == null)) { s.innerHTML = '<text x="' + W / 2 + '" y="' + H / 2 + '" text-anchor="middle">Chưa có số liệu theo tháng</text>'; return; }
  const can = tinhKh(S.kh).can, cap = S.qt.lo_thang > 0 ? -S.tt.gioi_han_thang : null;
  const all = vs.filter(v => v != null).concat([0, can ?? 0, cap ?? 0]);
  const m = {l: 58, r: 12, t: 22, b: 26}, {y0, y1, Y} = truc(s, Math.min(...all), Math.max(...all), m, H);
  const bw = (W - m.l - m.r) / ms.length, tk = nice(y0, y1, W < 520 ? 3 : 5), z = Y(0);
  let h = tk.map(v => '<line x1="' + m.l + '" x2="' + (W - m.r) + '" y1="' + Y(v) + '" y2="' + Y(v) + '" stroke="#EDF1E8"/><text x="' + (m.l - 8) + '" y="' + (Y(v) + 4) + '" text-anchor="end">' + so(v, 0) + '</text>').join('');
  h += '<line x1="' + m.l + '" x2="' + (W - m.r) + '" y1="' + z + '" y2="' + z + '" stroke="#9AA88F"/>';
  ms.forEach((mm, i) => {
    const v = vs[i], x = m.l + bw * i, w = Math.max(4, bw * .62), cx = x + bw / 2;
    if (v != null) {
      const y = Math.min(Y(v), z), hh = Math.max(1.5, Math.abs(Y(v) - z));
      h += '<rect x="' + (cx - w / 2) + '" y="' + y + '" width="' + w + '" height="' + hh + '" rx="3" fill="' + (v >= 0 ? '#0A9B63' : '#E0344A') + '"><title>' + tenThang(mm) + ': ' + dau(v) + '</title></rect>';
      if (bw >= 46) h += '<text x="' + cx + '" y="' + (v >= 0 ? y - 5 : y + hh + 13) + '" text-anchor="middle" style="font-size:11px;fill:' + (v >= 0 ? '#0A7A4E' : '#B9233A') + ';paint-order:stroke;stroke:#fff;stroke-width:3px">' + so(v, 0) + '</text>';
    }
    if (bw >= 34 || i % 2 === 1) h += '<text x="' + cx + '" y="' + (H - 6) + '" text-anchor="middle"' + (mm === nay ? ' style="font-weight:800;fill:#13200B"' : '') + '>' + tenThang(mm) + '</text>';
  });
  const duong = (v, mau, nhan) => '<line x1="' + m.l + '" x2="' + (W - m.r) + '" y1="' + Y(v) + '" y2="' + Y(v) + '" stroke="' + mau + '" stroke-width="1.5" stroke-dasharray="6 4"/><text x="' + (m.l + 4) + '" y="' + (Y(v) - 5) + '" style="font-size:11px;font-weight:700;fill:' + mau + ';paint-order:stroke;stroke:#fff;stroke-width:3px">' + nhan + '</text>';
  if (can) h += duong(can, '#0A7A4E', 'Cần +' + so(can, 0));
  if (cap) h += duong(cap, '#B9233A', 'Khóa ' + so(cap, 0));
  s.innerHTML = h;
}
function veKh() {
  const s = $('svgKh'), W = s.clientWidth, H = s.clientHeight; if (!W || !H) return; const kh = S.kh;
  if (!(kh.muc_tieu_tong > 0)) { s.innerHTML = '<text x="' + W / 2 + '" y="' + H / 2 + '" text-anchor="middle">Đặt mục tiêu để xem đường tiến độ</text>'; return; }
  const k = tinhKh(kh), n = kh.so_thang, tt = []; let cd = 0;
  k.ds.forEach(m => { if (m <= k.nay) { cd += giaTriThang(m) || 0; tt.push(cd); } });
  const m = {l: 58, r: 16, t: 18, b: 26}, {y0, y1, Y} = truc(s, Math.min(0, ...tt), Math.max(kh.muc_tieu_tong, ...tt), m, H);
  const X = i => m.l + (W - m.l - m.r) * i / n, tk = nice(y0, y1, W < 520 ? 3 : 4);
  let h = tk.map(v => '<line x1="' + m.l + '" x2="' + (W - m.r) + '" y1="' + Y(v) + '" y2="' + Y(v) + '" stroke="' + (v === 0 ? '#9AA88F' : '#EDF1E8') + '"/><text x="' + (m.l - 8) + '" y="' + (Y(v) + 4) + '" text-anchor="end">' + so(v, 0) + '</text>').join('');
  h += '<line x1="' + X(0) + '" y1="' + Y(0) + '" x2="' + X(n) + '" y2="' + Y(kh.muc_tieu_tong) + '" stroke="#0A7A4E" stroke-width="2" stroke-dasharray="7 5"/>';
  h += '<text x="' + X(n) + '" y="' + (Y(kh.muc_tieu_tong) - 7) + '" text-anchor="end" style="font-weight:700;fill:#0A7A4E;paint-order:stroke;stroke:#fff;stroke-width:3px">Mục tiêu +' + so(kh.muc_tieu_tong, 0) + '</text>';
  if (tt.length) {
    const pts = [[X(0), Y(0)]].concat(tt.map((v, i) => [X(i + 1), Y(v)]));
    h += '<path d="' + pts.map((p, i) => (i ? 'L' : 'M') + p[0].toFixed(1) + ',' + p[1].toFixed(1)).join('') + '" fill="none" stroke="#13200B" stroke-width="2.5" stroke-linejoin="round"/>';
    h += pts.slice(1).map(p => '<circle cx="' + p[0] + '" cy="' + p[1] + '" r="3.5" fill="#13200B"/>').join('');
    const [lx, ly] = pts[pts.length - 1], v = tt[tt.length - 1];
    h += '<text x="' + (lx + 8 > W - 90 ? lx - 8 : lx + 8) + '" y="' + (ly + (v >= 0 ? -9 : 17)) + '" text-anchor="' + (lx + 8 > W - 90 ? 'end' : 'start') + '" style="font-weight:800;fill:' + (v >= 0 ? '#0A9B63' : '#E0344A') + ';paint-order:stroke;stroke:#fff;stroke-width:4px">Đã đạt ' + dau(v, 0) + '</text>';
  }
  h += '<text x="' + X(0) + '" y="' + (H - 6) + '">' + tenThang(k.ds[0]) + '</text><text x="' + X(n) + '" y="' + (H - 6) + '" text-anchor="end">' + tenThang(k.ds[n - 1]) + '</text>';
  s.innerHTML = h;
}

// Đọc số kiểu Binance: "+321.92", "-1.12K", "-49,408.38", "4,56"
function docTien(t) {
  let s = String(t ?? '').trim().replace(/[−–]/g, '-').replace(/\s|USDT|USD|\$/gi, '').replace(/^\+/, ''), k = 1;
  const kk = s.match(/[kKmM]$/); if (kk) { k = /k/i.test(kk[0]) ? 1e3 : 1e6; s = s.slice(0, -1); }
  const ph = s.includes(','), ch = s.includes('.');
  if (ph && ch) s = s.lastIndexOf(',') > s.lastIndexOf('.') ? s.replace(/\./g, '').replace(',', '.') : s.replace(/,/g, '');
  else if (ph) s = /^-?\d{1,3}(,\d{3})+$/.test(s) ? s.replace(/,/g, '') : s.replace(',', '.');
  else if ((s.match(/\./g) || []).length > 1) s = s.replace(/\./g, '');
  if (!/^-?\d+(\.\d+)?$/.test(s)) return null;
  return {v: Math.round(parseFloat(s) * k * 1e4) / 1e4, tron: k > 1};
}
function docNgay(t, ky) {
  const now = lui(new Date()), y0 = now.getFullYear(); let y, mo, d = 1, m;
  if (ky === 'thang') {
    if ((m = t.match(/^(\d{4})[-/.](\d{1,2})$/))) { y = +m[1]; mo = +m[2]; }
    else if ((m = t.match(/^(?:T|th[aá]ng)?\s*(\d{1,2})[-/.](\d{2}|\d{4})$/i))) { mo = +m[1]; y = +m[2] < 100 ? 2000 + +m[2] : +m[2]; }
    else return null;
  } else {
    if ((m = t.match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/))) { y = +m[1]; mo = +m[2]; d = +m[3]; }
    else if ((m = t.match(/^(\d{1,2})[-/.](\d{1,2})(?:[-/.](\d{2}|\d{4}))?$/))) { d = +m[1]; mo = +m[2]; y = m[3] ? (+m[3] < 100 ? 2000 + +m[3] : +m[3]) : y0; if (!m[3] && new Date(y, mo - 1, d) > now) y--; }
    else if ((m = t.match(/^(\d{1,2})$/))) { d = +m[1]; y = y0; mo = now.getMonth() + 1; if (d > now.getDate()) { mo--; if (!mo) { mo = 12; y--; } } }
    else return null;
  }
  const dt = new Date(y, mo - 1, d); if (dt.getMonth() !== mo - 1 || dt.getDate() !== d || y < 2015) return null;
  return ngayKey(dt);
}
function docDan() {
  const ky = $('tKy').value, ok = [], loi = [];
  if (ky === 'tron_doi') {
    const t = docTien($('tTien').value), d = $('tNgay').value;
    if ($('tTien').value.trim() && !t) loi.push('Số tiền không đọc được');
    if (t && d) ok.push({ngay: d, so_tien: t.v, tron: t.tron});
    return {ok, loi};
  }
  $('tDan').value.split(/\n/).forEach((ln, i) => {
    const r = ln.trim(); if (!r) return;
    const p = r.split(/[\s\t;|]+/); const tien = docTien(p.slice(1).join('')), ngay = docNgay(p[0], ky);
    if (!tien || !ngay) loi.push('Dòng ' + (i + 1) + ': “' + r + '”'); else ok.push({ngay, so_tien: tien.v, tron: tien.tron});
  });
  return {ok, loi};
}
const HD = {
  ngay: 'Binance → PnL Hợp đồng tương lai → PNL hằng ngày. Ngày Binance chốt lúc 07:00 sáng. Số dạng 1.12K là số làm tròn — chạm vào ngày đó để xem số chính xác. Số Binance của một ngày sẽ thay cho nhật ký lệnh ngày đó.',
  thang: 'Dùng cho các tháng cũ: lùi tháng trên lịch PNL hằng ngày của Binance (◀) hoặc dùng mục Tùy chỉnh, chép tổng lãi/lỗ ròng từng tháng.',
  tron_doi: 'Chép “PnL trọn đời”. Nên chọn ngày hôm qua và lấy PnL trọn đời trừ PnL hôm nay, để từ hôm nay trở đi số được cộng từ nhật ký/ngày mà không bị trùng.',
};
function xemTruoc() {
  const ky = $('tKy').value;
  document.querySelectorAll('.tMoc').forEach(e => e.style.display = ky === 'tron_doi' ? '' : 'none');
  $('tDan').closest('label').style.display = ky === 'tron_doi' ? 'none' : '';
  $('tDan').placeholder = ky === 'thang' ? '09/2026 -1,250.40\n10/2026 +380\n11/2026 +692.16' : '01/12 +321.92\n02/12 -1.12K\n08/12 +6.2\n09/12 +4.56';
  $('tHd').textContent = HD[ky];
  const {ok, loi} = docDan(), tr = ok.filter(x => x.tron).length, sum = ok.reduce((a, x) => a + x.so_tien, 0);
  $('tPrev').innerHTML = (ok.length ? 'Đọc được <b>' + ok.length + '</b> ' + (ky === 'tron_doi' ? 'mốc' : 'dòng') + (ky !== 'tron_doi' ? ' · tổng <b class="' + cls(sum) + '">' + dau(sum) + '</b>' : ': <b class="' + cls(sum) + '">' + dau(sum) + '</b> đến hết ' + new Date(ok[0].ngay + 'T12:00').toLocaleDateString('vi-VN')) : 'Chưa có dòng hợp lệ')
    + (tr ? '<div class="mu">' + tr + ' số dạng K/M đã làm tròn — nên nhập số chính xác.</div>' : '') + (loi.length ? '<div class="err">Không đọc được: ' + loi.map(esc).join(' · ') + '</div>' : '');
  $('tOk').disabled = !ok.length || loi.length > 0;
}
function moKh() {
  const kh = S.kh; $('kBd').value = kh.bat_dau; $('kSo').value = kh.so_thang; $('kTong').value = kh.muc_tieu_tong || '';
  const td = S.dai_han.tron_doi.tong;
  $('kGoi').innerHTML = td < 0 ? '<button class="ghost sm" type="button" data-tong="' + (-td).toFixed(2) + '">Gỡ hết lỗ trọn đời: ' + so(-td) + '</button>' : '';
  xemKh(); $('dKh').showModal();
}
function xemKh() {
  const kh = {bat_dau: $('kBd').value || thangKey(new Date()), so_thang: Math.max(1, Math.round(num($('kSo').value) || 1)), muc_tieu_tong: num($('kTong').value) || 0};
  const k = tinhKh(kh), von = S.tt.von_hien_tai;
  $('kPrev').innerHTML = k.can != null ? 'Cần <b class="up">+' + so(k.can) + ' USDT/tháng</b> trong ' + k.conLai + ' tháng còn lại = ' + so(k.can / (von || 1) * 100, 1) + '% vốn/tháng'
    + (k.tb3 != null ? '<div class="mu">3 tháng gần nhất thực tế: ' + dau(k.tb3) + '/tháng</div>' : '') : 'Nhập mục tiêu để xem số cần đạt mỗi tháng';
}

// Setup hay dùng: 5 setup ghi nhiều nhất trong 150 lệnh gần nhất, kèm kỳ vọng R trung bình khi đã đóng ≥ 5 lệnh — chạm để điền
function veSetupGy() {
  const m = new Map();
  S.lenh.slice(0, 150).forEach(l => {
    const t = (l.setup || '').trim(); if (!t) return; const k = t.toLowerCase(), x = m.get(k) || {t, n: 0, d: 0, th: 0, r: 0, nr: 0};
    x.n++; if (l.trang_thai === 'dong') { x.d++; if (l.pnl > 0) x.th++; if (l.r != null) { x.r += +l.r; x.nr++; } } m.set(k, x);
  });
  const ds = [...m.values()].sort((a, b) => b.n - a.n).slice(0, 5), el = $('fSetupGy');
  el.hidden = !ds.length;
  ghi(el, ds.length ? '<span>Hay dùng:</span>' + ds.map(x => {
    const tb = x.nr >= 5 ? x.r / x.nr : null;
    return '<button type="button" data-setup="' + esc(x.t) + '" title="' + esc(x.t) + ' · ' + x.n + ' lệnh' + (x.d ? ' · thắng ' + so(x.th / x.d * 100, 0) + '%' : '') + (tb != null ? ' · TB ' + dau(tb, 2) + 'R/lệnh' : '') + '">' + esc(x.t.length > 32 ? x.t.slice(0, 31) + '…' : x.t)
      + (tb != null ? '<small class="' + cls(tb) + '">' + dau(tb, 1) + 'R</small>' : '') + '</button>';
  }).join('') : '');
}
// Khối thu gọn: máy tính mở hết; điện thoại mặc định chỉ mở phần ngắn. Lựa chọn của bạn được nhớ trên máy này.
const GP_MO = ['kl', 'loi'];
let GP = {}; try { GP = JSON.parse(localStorage.getItem('fx_gp') || '{}') || {}; } catch (e) { GP = {}; }
function datGp() { document.querySelectorAll('details.gp').forEach(d => { const k = d.dataset.gp, v = GP[(DT.matches ? 'm_' : 'd_') + k]; d.open = v != null ? v : !DT.matches || GP_MO.includes(k); }); }
document.addEventListener('click', e => {
  const sm = e.target.closest('details.gp>summary'); if (!sm) return;
  const d = sm.parentElement; setTimeout(() => { GP[(DT.matches ? 'm_' : 'd_') + d.dataset.gp] = d.open; try { localStorage.setItem('fx_gp', JSON.stringify(GP)); } catch (x) {} });
});
function veTatCa() { S.lenh.forEach(l => l.symbol = chuanCap(l.symbol)); veSetupGy(); dungBangGia(); veChecklist(); vePanel(); veMo(); tinhLenh(); veTongKet(); veDaiHan(); veNhatKy(); veBnNut(); if ($('dLai').open) veLai(); if ($('dPnl').open) vePnl(); }

// ── Hộp thoại đóng / sửa ──
function giaNay(s) { const p = P[s]; return p ? (p.c || p.mark) : null; }
function moDong(id) {
  const l = S.lenh.find(x => x.id === id); if (!l) return; dongId = id;
  $('dDongT').textContent = 'Đóng ' + l.symbol + ' ' + (l.huong === 'long' ? 'Long' : 'Short');
  const g = giaNay(l.symbol); $('dRa').value = g ? g.toFixed(pDec(l.symbol, g)) : '';
  $('dLuc').value = dongMd = dLocal(new Date()); $('dPhi').value = ''; $('dFund').value = +fundOf(l).toFixed(4); $('dThuc').value = ''; $('dCx').value = ''; $('dNote').value = '';
  const f = FUND[l.id]; $('dFundQ').innerHTML = f && f.tay ? 'Số funding đã sửa tay · bấm Binance để tính lại' : f && !f.loi && f.t ? 'Tự lấy từ Binance: ' + f.n + ' kỳ funding từ lúc mở' : f && f.loi ? 'Chưa tải được lịch sử funding — bấm Binance để thử lại' : 'Số đã lưu · bấm Binance để tính lại';
  $('dVp').innerHTML = S.vi_pham_dong.map(x => '<label class="ck"><input type="checkbox" value="' + esc(x) + '"><span>' + esc(x) + '</span></label>').join('');
  xemDong(); $('dDong').showModal();
}
function xemDong() {
  const l = S.lenh.find(x => x.id === dongId); if (!l) return; const ra = num($('dRa').value);
  if (!ra) { $('dPrev').textContent = 'Nhập giá ra để xem lãi/lỗ'; return; }
  const uoc = (l.gia_vao + ra) * l.so_luong * S.qt.phi_taker / 100, fund0 = num($('dFund').value) || 0;
  const k = khopThuc(l, ra, num($('dPhi').value) ?? uoc, fund0, num($('dThuc').value)), p = k.pnl;
  $('dPrev').innerHTML = 'Lãi/lỗ ròng <b class="' + cls(p) + '">' + dau(p) + ' USDT</b>' + (l.rui_ro ? ' · <b class="' + cls(p) + '">' + dau(p / l.rui_ro, 2) + 'R</b>' : '') + (k.thuc ? ' <span class="nguon bn">theo Binance</span>' : '')
    + '<br><span class="mu">Lãi theo giá ' + dau(k.gop, 4) + ' · phí ' + (k.phi ? '−' + so(k.phi, 4) : '0') + ' · funding ' + dau(k.fund, 4) + '</span>' + lechThuc(k, uoc, fund0);
}
// Giống máy chủ: có lãi/lỗ ròng chép từ Binance thì giữ đúng số đó, chênh lệch dồn vào phí (không âm), dư thì vào funding
function khopThuc(l, ra, phi, fund, thuc) {
  const gop = (l.huong === 'long' ? ra - l.gia_vao : l.gia_vao - ra) * l.so_luong;
  if (thuc == null) return {gop, phi, fund, pnl: gop - phi + fund, thuc: false};
  let ph = gop + fund - thuc, fu = fund; if (ph < 0) { fu -= ph; ph = 0; }
  return {gop, phi: ph, fund: fu, pnl: thuc, thuc: true};
}
// Số thực tế lệch xa so với giá vào/ra (phí > 3 lần phí ước tính hoặc phải đẩy dư vào funding) -> nhắc kiểm tra
function lechThuc(k, phiUoc, fund) {
  if (!k.thuc || (k.phi <= phiUoc * 3 + .01 && Math.abs(k.fund - fund) <= .01)) return '';
  return '<br><b class="dn">Chênh ' + dau(k.pnl - (k.gop - phiUoc + fund)) + ' USDT so với giá vào/ra: kiểm tra lại giá, kích thước, funding trước khi lưu.</b>';
}
// Nút "Binance" cạnh ô funding: tính funding từ lúc mở tới lúc đóng theo lịch sử funding công khai
async function fundTuBinance(o) {
  const dong = o === 'd', l = S.lenh.find(x => x.id === (dong ? dongId : suaId)), s = dong ? l?.symbol : capSua();
  const tu = dong ? (l && new Date(l.mo_luc).getTime()) : new Date($('sMo').value).getTime(), den = new Date($(dong ? 'dLuc' : 'sDongLuc').value || Date.now()).getTime();
  const qty = dong ? l?.so_luong : klSua(), h = dong ? l?.huong : $('sHuong').value, q = $(o + 'FundQ');
  if (!s || !qty || !(tu < den)) { q.textContent = 'Cần cặp, kích thước, giờ mở và giờ đóng'; return; }
  q.textContent = 'Đang tải lịch sử funding…';
  try {
    const k = await layFunding(s, h, qty, tu, den, (num($(dong ? 'dRa' : 'sRa').value) || (dong ? l.gia_vao : num($('sVao').value))));
    $(o + 'Fund').value = +k.v.toFixed(4); $(o + 'Fund').dispatchEvent(new Event('input', {bubbles: true}));
    q.textContent = k.n ? 'Tính từ ' + k.n + ' kỳ funding trong lúc giữ lệnh' : 'Không qua kỳ funding nào: funding = 0';
  } catch (e) { q.textContent = 'Không tải được từ Binance — nhập tay theo Lịch sử giao dịch → Funding'; }
}
// Ô cặp khi ghi/sửa lệnh: chọn trong bảng giá + các cặp đã từng đánh; cặp khác thì gõ tên coin (tự thêm USDT)
function datCapSua(s0) {
  const c0 = chuanCap(s0), ds = [...new Set([...syms(), ...S.lenh.map(l => l.symbol), c0].filter(Boolean))];
  $('sSym').innerHTML = ds.map(s => '<option value="' + esc(s) + '">' + esc(ngan(s)) + (s.endsWith('USDC') ? ' (USDC)' : '') + (TEN_TS[s] ? ' · ' + esc(TEN_TS[s]) : '') + '</option>').join('') + '<option value="*">+ Cặp khác…</option>';
  $('sSym').value = c0 || ds[0] || '*'; khacCap();
}
function khacCap() { const k = $('sSym').value === '*'; $('sSymK').hidden = !k; $('sSymK').required = k; if (!k) $('sSymK').value = ''; }
const capSua = () => chuanCap($('sSym').value === '*' ? $('sSymK').value : $('sSym').value);
function moSua(id) {
  const l = id ? S.lenh.find(x => x.id === id) : null; suaId = id || null;
  $('dSuaT').textContent = l ? 'Sửa lệnh ' + l.symbol : 'Ghi lệnh cũ (đã đóng)';
  $('sBnNote').hidden = !(l && l.bn_ma);
  if (l && l.bn_ma) $('sBnNote').textContent = (l.nguon === 'binance' ? 'Lệnh này app lấy từ Binance (vào thẳng trên sàn).' : 'Lệnh đã khớp với Binance.') + ' Lần đồng bộ sau, giá, khối lượng, lãi/lỗ sẽ theo lại số trên sàn; setup, ghi chú, SL/TP bạn ghi được giữ.';
  const dong = !l || l.trang_thai === 'dong';
  document.querySelectorAll('.sDong').forEach(e => e.style.display = dong ? '' : 'none');
  $('sRa').required = dong;
  const set = (i, v) => $(i).value = v ?? '';
  datCapSua(l ? l.symbol : $('fSym').value); set('sHuong', l ? l.huong : 'long'); set('sVao', l?.gia_vao); set('sKl', l ? +(l.so_luong * l.gia_vao / (l.don_bay || 1)).toFixed(2) : ''); suaKl0 = $('sKl').value; set('sSl', l?.sl); set('sTp', l?.tp); set('sLev', l ? l.don_bay : 5);
  set('sMo', dLocal(l ? new Date(l.mo_luc) : new Date(Date.now() - 36e5))); set('sRa', l?.gia_ra); set('sDongLuc', dLocal(l && l.dong_luc ? new Date(l.dong_luc) : new Date()));
  set('sPhi', l ? l.phi : ''); set('sFund', l ? l.funding : 0); set('sThuc', ''); set('sSetup', l?.setup); set('sNote', l?.ghi_chu); $('sFundQ').textContent = ''; xemThuc();
  const co = new Set(l ? l.vi_pham || [] : []);
  $('sVp').innerHTML = S.vi_pham_dong.map(x => '<label class="ck"><input type="checkbox" value="' + esc(x) + '"' + (co.has(x) ? ' checked disabled' : '') + '><span>' + esc(x) + '</span></label>').join('');
  xemSuaKl(); $('dSua').showModal();
}
// Số coin = ký quỹ × đòn bẩy ÷ giá vào. Chưa đụng tới ô ký quỹ và giá vào thì giữ đúng số coin cũ
function klSua() {
  const l = suaId ? S.lenh.find(x => x.id === suaId) : null, g = num($('sVao').value);
  if (l && $('sKl').value === suaKl0 && g === l.gia_vao) return l.so_luong;
  return quyKl((num($('sKl').value) || 0) * (num($('sLev').value) || 1), g, capSua());
}
function xemThuc() {
  const l = suaId ? S.lenh.find(x => x.id === suaId) : null, ra = num($('sRa').value), vao = num($('sVao').value), qty = klSua(), thuc = num($('sThuc').value);
  if (!ra || !vao || !qty) { $('sThucQ').textContent = l && l.pnl != null ? 'Đang ghi ' + dau(l.pnl) + ' USDT' : ''; return; }
  const uoc = (vao + ra) * qty * S.qt.phi_taker / 100, fund0 = num($('sFund').value) || 0, ll = {huong: $('sHuong').value, gia_vao: vao, so_luong: qty}, k = khopThuc(ll, ra, num($('sPhi').value) ?? uoc, fund0, thuc);
  $('sThucQ').innerHTML = (thuc == null ? 'App tính <b class="' + cls(k.pnl) + '">' + dau(k.pnl) + '</b>' : '→ phí ' + so(k.phi, 4) + ' · funding ' + dau(k.fund, 4)) + (l && l.pnl != null && thuc == null ? ' · đang ghi ' + dau(l.pnl) : '') + lechThuc(k, uoc, fund0);
}
function xemSuaKl(e) {
  const l = suaId ? S.lenh.find(x => x.id === suaId) : null, s = capSua(), g = num($('sVao').value), lev = num($('sLev').value) || 1;
  // Chỉ sửa đòn bẩy của lệnh cũ: giữ số coin, ký quỹ tự tính lại
  if (e && e.target && e.target.id === 'sLev' && l && $('sKl').value === suaKl0 && g === l.gia_vao) $('sKl').value = suaKl0 = String(+(l.so_luong * g / lev).toFixed(2));
  const q = klSua();
  $('sKlQ').innerHTML = q ? '= <b>' + so(q, 8) + ' ' + esc(ngan(s) || 'coin') + '</b> · vị thế ' + so(q * g) + ' USDT' : num($('sKl').value) && g ? 'Quá nhỏ so với bước khối lượng' : 'Nhập giá vào, đòn bẩy và ký quỹ';
}

// ── Chi tiết lãi/lỗ lệnh đang mở (chạm vào ô lãi/lỗ) ──
let laiId = null;
function moLai(id) {
  const l = S.lenh.find(x => x.id === id && x.trang_thai === 'mo'); if (!l) return; laiId = id;
  $('laiT').textContent = ngan(l.symbol) + ' ' + (l.huong === 'long' ? 'Long' : 'Short') + ' ' + l.don_bay + 'x · lãi/lỗ tạm tính';
  $('laiFund').value = +fundOf(l).toFixed(4); veLai(); $('dLai').showModal();
  if (!FUND[id] || FUND[id].loi) capFunding(id).then(() => { if ($('dLai').open && laiId === id && !$('laiFund').matches(':focus')) { $('laiFund').value = +fundOf(l).toFixed(4); veLai(); } });
}
function veLai() {
  const l = S.lenh.find(x => x.id === laiId && x.trang_thai === 'mo'); if (!l) { $('dLai').close(); return; }
  const p = P[l.symbol] || {}, g = p.mark || p.c, fee = S.qt.phi_taker / 100, f = FUND[l.id], fd = fundOf(l);
  const pm = l.gia_vao * l.so_luong * fee, gl = g ? laiGia(l, g) : null, pd = g ? g * l.so_luong * fee : null, kq = l.gia_vao * l.so_luong / l.don_bay;
  const rong = gl != null ? gl - pm - pd + fd : null;
  const dong = (k, v, sub, c) => '<div' + (c ? ' class="' + c + '"' : '') + '><span>' + k + (sub ? '<small>' + sub + '</small>' : '') + '</span><b class="' + (typeof v === 'number' ? cls(v) : '') + '">' + (typeof v === 'number' ? dau(v, Math.abs(v) < 1 ? 4 : 2) : v) + '</b></div>';
  $('laiCt').innerHTML = dong('Giá vào → giá mark', gia(l.symbol, l.gia_vao) + ' → ' + gia(l.symbol, g), so(l.so_luong, 8) + ' ' + esc(ngan(l.symbol)) + ' · ký quỹ ' + so(kq) + ' USDT')
    + dong('Lãi/lỗ theo giá', gl ?? '—', 'Bằng “Lãi/lỗ chưa thực hiện” trên Binance' + (gl != null ? ' · ROI ' + dau(gl / kq * 100) + '%' : ''))
    + dong('Phí mở', -pm, 'Binance đã trừ vào ví lúc vào lệnh')
    + dong('Funding', fd, f && f.tay ? 'Đã sửa tay · tự tính lại sau kỳ funding tới' : f && f.t && !f.loi ? f.n + ' kỳ từ lúc mở · cập nhật ' + new Date(f.t).toLocaleTimeString('vi-VN', {hour: '2-digit', minute: '2-digit'}) : f && f.loi ? 'Chưa tải được từ Binance · số đã lưu' : 'Đang tải lịch sử funding…')
    + dong('Phí đóng ước tính', pd != null ? -pd : '—', 'Taker ' + so(S.qt.phi_taker, 3) + '% theo giá mark')
    + dong('Ròng nếu đóng bây giờ', rong ?? '—', l.rui_ro && rong != null ? dau(rong / l.rui_ro, 2) + 'R · rủi ro ' + so(l.rui_ro) + ' USDT' : '', 'tong');
  const ft = p.ft && p.fr != null ? 'Kỳ tới sau ' + dem(p.ft - Date.now()) + ', rate ' + dau(p.fr * 100, 4) + '% → ' + ((l.huong === 'long' ? -p.fr : p.fr) * (g || l.gia_vao) * l.so_luong >= 0 ? 'nhận ' : 'trả ') + so(Math.abs(p.fr * (g || l.gia_vao) * l.so_luong), 4) + ' USDT' : '';
  $('laiFundQ').innerHTML = 'Tự tính từ lịch sử funding Binance mỗi kỳ. ' + ft;
}
$('laiFundBn').addEventListener('click', async () => {
  $('laiFundQ').textContent = 'Đang tải lịch sử funding…'; await capFunding(laiId);
  const l = S.lenh.find(x => x.id === laiId); if (!l) return; $('laiFund').value = +fundOf(l).toFixed(4); veLai();
  if (FUND[laiId] && FUND[laiId].loi) $('laiFundQ').textContent = 'Không tải được từ Binance — nhập tay theo Lịch sử giao dịch → Funding';
});
$('laiSua').addEventListener('click', () => { const id = laiId; $('dLai').close(); moSua(id); });
$('laiDong').addEventListener('click', () => { const id = laiId; $('dLai').close(); moDong(id); });
$('fLai').addEventListener('submit', async e => {
  if (e.submitter && e.submitter.value !== 'ok') return; e.preventDefault();
  const v = num($('laiFund').value); if (v == null) { toast('Nhập số funding', true); return $('laiFund').focus(); }
  const l = S.lenh.find(x => x.id === laiId), p = l && P[l.symbol] || {};
  try {
    await api('PUT', '/lenh/' + laiId + '/funding', {funding: v});
    // Giữ số nhập tay tới kỳ funding sau rồi mới tự tính lại
    FUND[laiId] = {...(FUND[laiId] || {}), v, loi: false, tay: true, han: p.ft > Date.now() ? p.ft + 6e4 : Date.now() + 18e5};
    $('dLai').close(); toast('Đã lưu funding ' + dau(v, 4) + ' USDT');
  } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});

// ── Đối chiếu lãi/lỗ hôm nay / tháng này với Binance (chạm vào ô chỉ số) ──
let pnlKy = 'ngay';
const ngayVn = d => d.slice(8, 10) + '/' + d.slice(5, 7);
const gioVn = s => s ? new Date(s).toLocaleString('vi-VN', {day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit'}) : '';
function moPnl(k) { pnlKy = k; $('pnlBn').value = ''; vePnl(); $('dPnl').showModal(); }
function vePnl() {
  const t = S.tt, nay = ngayGd(new Date()), th = nay.slice(0, 7), ngay = pnlKy === 'ngay';
  const kyKey = ngay ? nay : th + '-01', rows = (S.truoc || []).filter(r => r.ky === pnlKy && (ngay ? r.ngay === nay : r.ngay.slice(0, 7) === th));
  const cur = ngay ? t.pnl_hom_nay : t.pnl_thang, u = rows.find(r => r.loai === 'usdm');
  const dong = (k, v, sub, c, x) => '<div' + (c ? ' class="' + c + '"' : '') + '><span>' + k + (sub ? '<small>' + sub + '</small>' : '') + '</span><span><b class="' + cls(v) + '">' + dau(v) + '</b>' + (x || '') + '</span></div>';
  $('pnlT').textContent = ngay ? 'Lãi/lỗ hôm nay (' + ngayVn(nay) + ')' : 'Lãi/lỗ tháng ' + th.slice(5) + '/' + th.slice(0, 4);
  let h = '';
  if (rows.length) {
    const dh = ngay ? ((S.dai_han.ngay || {})[nay] || {}) : ((S.dai_han.thang || {})[th] || {});
    rows.forEach(r => { const sau = (dh[r.loai] || {}).sau || 0; h += dong('Số Binance' + (r.loai === 'coinm' ? ' COIN-M' : '') + ' đã nhập', r.so_tien, 'Nhập lúc ' + gioVn(r.updated_at) + (r.ghi_chu ? ' · ' + esc(r.ghi_chu) : ''), '', ' <button type="button" class="ghost sm" data-xtr2="' + r.id + '">Bỏ</button>') + (sau ? dong('Lệnh đóng sau lúc nhập', sau, 'Cộng thêm từ nhật ký') : ''); });
  } else if (ngay) h += dong('Tổng lệnh đã đóng hôm nay', cur, 'Theo nhật ký lệnh của app');
  else {
    const g = {bn: [0, 0], nk: [0, 0]};
    Object.entries(S.dai_han.ngay || {}).forEach(([d, x]) => { if (d.slice(0, 7) === th) Object.values(x).forEach(v => { const o = g[v.n === 'binance' ? 'bn' : 'nk']; o[0] += v.v; o[1]++; }); });
    if (g.bn[1]) h += dong('Số Binance nhập theo ngày', g.bn[0], g.bn[1] + ' ngày · xem từng ngày bên dưới');
    h += dong('Từ nhật ký lệnh', g.nk[0], g.nk[1] + ' ngày có lệnh đóng');
  }
  h += dong('App đang tính', cur, ngay ? 'Hạn mức lỗ ngày −' + so(t.gioi_han_lo) + ' (' + so(S.qt.lo_ngay) + '% vốn đầu ngày ' + so(t.von_dau_ngay) + ')' : S.qt.lo_thang > 0 ? 'Hạn mức lỗ tháng −' + so(t.gioi_han_thang) + ' (' + so(S.qt.lo_thang) + '% vốn đầu tháng ' + so(t.von_dau_thang) + ')' : 'Khóa lỗ tháng đang tắt', 'tong');
  const ms = mo(), pm = t.phi_mo || 0, fm = t.funding_mo || 0;
  if (ms.length && (pm >= .005 || Math.abs(fm) >= .005)) h += '<div><span><small>Binance tính luôn phí mở −' + so(pm) + (Math.abs(fm) >= .005 ? ' và funding ' + dau(fm) : '') + ' của ' + ms.length + ' lệnh đang mở vào PnL ' + (ngay ? 'ngày' : 'tháng') + '; app chỉ chốt các khoản này khi đóng lệnh.</small></span><span></span></div>';
  $('pnlCt').innerHTML = h;

  // Danh sách nguồn: lệnh hôm nay / các ngày trong tháng
  let ds = '';
  if (ngay) {
    const tu = dauGd(new Date());
    const ls = S.lenh.filter(l => l.trang_thai === 'dong' && new Date(l.dong_luc) >= tu).sort((a, b) => new Date(b.dong_luc) - new Date(a.dong_luc));
    $('pnlH').textContent = ls.length ? 'Lệnh đã đóng hôm nay — chạm để sửa theo Binance' : '';
    ds = ls.map(l => '<div><span><b>' + esc(ngan(l.symbol)) + '</b> ' + (l.huong === 'long' ? 'Long' : 'Short') + ' <span class="mu">' + new Date(l.dong_luc).toLocaleTimeString('vi-VN', {hour: '2-digit', minute: '2-digit'}) + ' · phí ' + so(l.phi, 3) + (l.funding ? ' · funding ' + dau(l.funding, 3) : '') + '</span></span><b class="num ' + cls(l.pnl) + '">' + dau(l.pnl) + '</b><button type="button" class="ghost sm" data-sua="' + l.id + '">Sửa</button></div>').join('');
  } else {
    const ng = Object.entries(S.dai_han.ngay || {}).filter(([d]) => d.slice(0, 7) === th).sort((a, b) => b[0] < a[0] ? -1 : 1), boQua = rows.length > 0;
    const soBn = (S.truoc || []).filter(r => r.ky === 'ngay' && r.ngay.slice(0, 7) === th).length;
    $('pnlH').innerHTML = ng.length ? 'Từng ngày trong tháng' + (boQua ? ' (không dùng vì đã nhập số cả tháng)' : '') + (soBn > 1 ? ' <button type="button" class="ghost sm" data-xhet="' + th + '">Xóa hết ' + soBn + ' số Binance</button>' : '') : '';
    ds = ng.flatMap(([d, x]) => Object.entries(x).map(([loai, v]) => {
      const r = v.n === 'binance' && (S.truoc || []).find(r => r.ky === 'ngay' && r.ngay === d && r.loai === loai);
      return '<div class="' + (boQua ? 'bo' : '') + '"><span><b>' + ngayVn(d) + '</b>' + (loai === 'coinm' ? ' COIN-M' : '') + ' <span class="nguon' + (r ? ' bn' : '') + '">' + (r ? 'Binance' : 'Nhật ký') + '</span>' + (v.sau ? ' <span class="mu">gồm ' + dau(v.sau) + ' lệnh đóng sau</span>' : '') + '</span><b class="num ' + cls(v.v) + '">' + dau(v.v) + '</b>'
        + (r ? '<button type="button" class="ghost sm" data-xtr2="' + r.id + '">Xóa</button>' : '<span></span>') + '</div>';
    })).join('');
  }
  $('pnlDs').innerHTML = ds; $('pnlDs').hidden = !ds;
  $('pnlLb').textContent = ngay ? '“PNL hôm nay” trên Binance (USDT)' : 'PnL tháng ' + th.slice(5) + ' trên Binance (USDT)';
  $('pnlBn').placeholder = u ? 'Đang dùng ' + so(u.so_tien) : 'Ví dụ ' + so(cur);
  $('pnlHd').innerHTML = (ngay ? 'Binance: Hợp đồng tương lai → Phân tích PnL → “PNL hôm nay” (ngày chốt 07:00).' : 'Binance: Phân tích PnL → lịch PNL hằng ngày → tổng của tháng.')
    + ' Lưu xong, ' + (ngay ? 'hạn mức và khóa ngày' : 'khóa lỗ tháng') + ' tính theo số này; lệnh đóng sau lúc lưu được cộng thêm. Muốn vốn hiện tại khớp ví thì dùng “Khớp với số dư Binance”.';
  xemPnl();
}
function xemPnl() {
  const x = num($('pnlBn').value), cur = pnlKy === 'ngay' ? S.tt.pnl_hom_nay : S.tt.pnl_thang;
  $('pnlQ').innerHTML = x == null ? '' : 'Chênh với app: <b class="' + cls(x - cur) + '">' + dau(x - cur) + ' USDT</b>' + (Math.abs(x - cur) < .005 ? ' · đã khớp' : '');
  $('pnlOk').disabled = x == null;
}
$('pnlBn').addEventListener('input', xemPnl);
$('pnlDs').addEventListener('click', e => { const b = e.target.closest('[data-sua]'); if (b) moSua(+b.dataset.sua); });
$('dPnl').addEventListener('click', async e => {
  const b = e.target.closest('[data-xtr2]'); if (!b || !confirm('Bỏ số Binance này? Kỳ đó sẽ tính lại theo nhật ký lệnh.')) return;
  try { await api('DELETE', '/pnl-truoc/' + b.dataset.xtr2); toast('Đã bỏ — đang tính theo nhật ký'); } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});
$('pnlH').addEventListener('click', async e => {
  const b = e.target.closest('[data-xhet]'); if (!b) return;
  const ds = (S.truoc || []).filter(r => r.ky === 'ngay' && r.ngay.slice(0, 7) === b.dataset.xhet);
  if (!confirm('Xóa ' + ds.length + ' số Binance theo ngày của tháng này? Các ngày đó sẽ tính lại theo nhật ký lệnh.')) return;
  try { for (const r of ds) await api('DELETE', '/pnl-truoc/' + r.id); toast('Đã xóa ' + ds.length + ' số Binance'); } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});
$('fPnl').addEventListener('submit', async e => {
  if (e.submitter && e.submitter.value !== 'ok') return; e.preventDefault();
  const x = num($('pnlBn').value); if (x == null) return $('pnlBn').focus();
  const nay = ngayGd(new Date()), ngay = pnlKy === 'ngay';
  try {
    await api('POST', '/pnl-truoc', {muc: [{loai: 'usdm', ky: pnlKy, ngay: ngay ? nay : nay.slice(0, 7) + '-01', so_tien: x}], ghi_chu: 'Khớp tay từ Binance'});
    $('pnlBn').value = ''; vePnl(); toast('Đã dùng số Binance: ' + dau(x) + ' USDT');
  } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});

// ── Điện thoại: tab dưới đáy ──
// cuon: false = giữ nguyên chỗ đang xem, 'giu' = về đúng chỗ đã cuộn lần trước ở tab đó, còn lại = lên đầu
const viTri = {};
function chuyenTab(v, cuon) {
  if (!document.querySelector('#bnav [data-go="' + v + '"]')) v = 'tq';
  if (daChay && DT.matches) viTri[tab] = scrollY;
  tab = v; try { localStorage.setItem('fx_tab', v); } catch (e) {}
  document.querySelectorAll('[data-v]').forEach(e => e.classList.toggle('v-an', !e.dataset.v.split(' ').includes(v)));
  document.querySelectorAll('#bnav [data-go]').forEach(b => { const on = b.dataset.go === v; b.classList.toggle('on', on); if (on) b.setAttribute('aria-current', 'page'); else b.removeAttribute('aria-current'); });
  if (cuon !== false && DT.matches) window.scrollTo(0, cuon === 'giu' ? viTri[v] || 0 : 0);
  if (daChay) veNhip();
}
// Đi tới một mục: điện thoại đổi tab, máy tính cuộn tới mục đầu tiên của nhóm đó
function diToi(v) {
  if (DT.matches) { if (v === tab) window.scrollTo({top: 0, behavior: 'smooth'}); else chuyenTab(v, 'giu'); return; }
  const el = document.querySelector('.in [data-v~="' + v + '"]'); if (el) el.scrollIntoView({behavior: 'smooth', block: 'start'});
}
$('dnav').addEventListener('click', e => { const b = e.target.closest('[data-go]'); if (b) diToi(b.dataset.go); });
// Tô sáng mục đang xem trên thanh máy tính theo vị trí cuộn
let henMuc = false;
function toMuc() {
  henMuc = false; if (DT.matches) return;
  let on = 'tq';
  document.querySelectorAll('.in [data-v]').forEach(el => { if (el.getBoundingClientRect().top <= 96) on = el.dataset.v.split(' ')[0]; });
  if (innerHeight + scrollY >= document.documentElement.scrollHeight - 4) on = 'nk';
  document.querySelectorAll('#dnav [data-go]').forEach(b => b.classList.toggle('on', b.dataset.go === on));
}
addEventListener('scroll', () => { if (!henMuc) { henMuc = true; requestAnimationFrame(toMuc); } }, {passive: true});
// Phím 1–6: chuyển mục (khi không gõ trong ô nhập, không mở hộp thoại)
const PHIM = ['tq', 'lenh', 'sim', 'tk', 'dh', 'nk'];
document.addEventListener('keydown', e => {
  if (e.ctrlKey || e.metaKey || e.altKey || e.isComposing || !/^[1-6]$/.test(e.key)) return;
  if (e.target.closest('input, textarea, select, [contenteditable]') || document.querySelector('dialog[open]')) return;
  e.preventDefault(); diToi(PHIM[+e.key - 1]);
});
$('bnav').addEventListener('click', e => { const b = e.target.closest('[data-go]'); if (b) diToi(b.dataset.go); });
$('mst').addEventListener('click', () => chuyenTab('tq'));
// Enter trên bàn phím điện thoại chỉ sang ô kế tiếp — không vô tình ghi lệnh khi đang gõ giá
document.addEventListener('keydown', e => {
  const el = e.target, f = el.form;
  if (e.key !== 'Enter' || e.isComposing || !f || el.tagName !== 'INPUT' || el.type === 'checkbox' || f.id === 'fThem') return;
  if (f.id !== 'fLenh' && !CHAM.matches) return;
  e.preventDefault();
  const ds = [...f.elements].filter(x => /^(INPUT|SELECT|TEXTAREA)$/.test(x.tagName) && x.type !== 'checkbox' && !x.disabled && x.offsetParent);
  const sau = ds[ds.indexOf(el) + 1]; if (sau) sau.focus(); else el.blur();
});
// Nút ± cho ô có thể âm (bàn phím số của iPhone không có dấu trừ)
document.addEventListener('click', e => { const b = e.target.closest('[data-pm]'); if (!b) return; const i = $(b.dataset.pm), v = i.value.trim(); i.value = v.startsWith('-') ? v.slice(1) : '-' + v; i.dispatchEvent(new Event('input', {bubbles: true})); });

// ── Sự kiện ──
$('fHuong').addEventListener('click', e => { const b = e.target.closest('button'); if (!b) return; huong = b.dataset.h; $('fHuong').querySelectorAll('button').forEach(x => x.classList.toggle('on', x === b)); tinhLenh(); });
['fVao', 'fSl', 'fTp', 'fLev', 'fRui', 'fSetup'].forEach(i => $(i).addEventListener('input', tinhLenh));
$('fSetupGy').addEventListener('click', e => { const b = e.target.closest('[data-setup]'); if (!b) return; $('fSetup').value = b.dataset.setup; tinhLenh(); });
$('fKl').addEventListener('input', () => { klTay = $('fKl').value !== ''; tinhLenh(); });
$('fSym').addEventListener('change', () => { try { localStorage.setItem('fx_sym', $('fSym').value); } catch (e) {} $('fVao').value = ''; $('fSl').value = ''; $('fTp').value = ''; klTay = false; veGia(true); tinhLenh(); });
$('ckl').addEventListener('change', tinhLenh);
$('bLayGia').addEventListener('click', () => { const s = $('fSym').value, g = giaNay(s); if (g) { $('fVao').value = g.toFixed(pDec(s, g)); tinhLenh(); } else toast('Chưa có giá ' + s, true); });
$('fLenh').addEventListener('submit', e => { e.preventDefault(); tinhLenh(); if (!lenhCho || !lenhCho.d.gia_vao) return toast('Chưa có giá vào', true); if (!lenhCho.d.so_luong) return toast('Chưa có khối lượng', true); if (lenhCho.v.length) moPha(lenhCho.v); else guiLenh(false); });
$('dPha').addEventListener('close', () => { clearInterval(phaT); if ($('dPha').returnValue === 'ok') guiLenh(true); });
$('tbGia').addEventListener('click', e => {
  const x = e.target.closest('[data-xoa]'); if (x) { e.stopPropagation(); if (confirm('Bỏ ' + x.dataset.xoa + ' khỏi bảng giá?')) luuDs(S.qt.watchlist.filter(s => s !== x.dataset.xoa)); return; }
  const tr = e.target.closest('tr[data-s]'); if (!tr) return;
  if ($('fSym').value !== tr.dataset.s) { $('fSym').value = tr.dataset.s; $('fSym').dispatchEvent(new Event('change')); }
  if (DT.matches) chuyenTab('lenh'); else $('fLenh').scrollIntoView({behavior: 'smooth', block: 'nearest'});
});
$('fThem').addEventListener('submit', e => {
  e.preventDefault(); let s = $('iThem').value.trim().toUpperCase().replace(/[^A-Z0-9]/g, ''); if (!s) return;
  if (!/USDT$|USDC$/.test(s) && Object.keys(SAN).length && !SAN[s] && SAN[s + 'USDT']) s += 'USDT';
  if (Object.keys(SAN).length && !SAN[s]) return toast('Không có hợp đồng vĩnh cửu ' + s + ' trên Binance Futures', true);
  if (S.qt.watchlist.includes(s)) return toast(s + ' đã có trong bảng');
  $('iThem').value = ''; luuDs([...S.qt.watchlist, s]);
});
async function luuDs(ds) {
  if (!ds.length) return toast('Bảng giá cần ít nhất 1 cặp', true);
  try { await api('POST', '/quy-tac', {...S.qt, ...(S.cho ? S.cho.gia_tri : {}), watchlist: ds}); } catch (e) { if (e.message !== 'auth') toast(loiTxt(e), true); }
}
const banDo = e => { const d = e.target.closest('[data-dong]'), s = e.target.closest('[data-sua]'), x = e.target.closest('[data-xl]'), lai = e.target.closest('[data-lai]');
  if (d) moDong(+d.dataset.dong); else if (s) moSua(+s.dataset.sua); else if (lai) moLai(+lai.dataset.lai);
  else if (x && confirm('Xóa lệnh này khỏi nhật ký? Không hoàn tác được.')) api('DELETE', '/lenh/' + x.dataset.xl).then(() => toast('Đã xóa lệnh')).catch(er => toast(loiTxt(er), true)); };
$('tbMo').addEventListener('click', banDo); giuKhiCham($('tbMo')); giuKhiCham($('meters')); $('tbNk').addEventListener('click', banDo);
['dRa', 'dPhi', 'dFund', 'dThuc'].forEach(i => $(i).addEventListener('input', xemDong));
['sRa', 'sPhi', 'sFund', 'sThuc', 'sVao', 'sKl', 'sHuong', 'sLev'].forEach(i => $(i).addEventListener('input', xemThuc));
document.addEventListener('click', e => { const b = e.target.closest('[data-fbn]'); if (b) fundTuBinance(b.dataset.fbn); });
$('dRaGia').addEventListener('click', () => { const l = S.lenh.find(x => x.id === dongId); const g = l && giaNay(l.symbol); if (g) { $('dRa').value = g.toFixed(pDec(l.symbol, g)); xemDong(); } });
$('fDong').addEventListener('submit', async e => {
  if (e.submitter && e.submitter.value !== 'ok') return; e.preventDefault();
  const body = {gia_ra: num($('dRa').value), phi: num($('dPhi').value), funding: num($('dFund').value) || 0, pnl_thuc: num($('dThuc').value), dong_luc: $('dLuc').value === dongMd ? null : isoTu($('dLuc').value), cam_xuc: $('dCx').value || null, ghi_chu: $('dNote').value.trim() || null, vi_pham_dong: [...$('dVp').querySelectorAll('input:checked')].map(i => i.value)};
  try { await api('POST', '/lenh/' + dongId + '/dong', body); $('dDong').close(); toast('Đã đóng lệnh'); } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});
$('fSua').addEventListener('submit', async e => {
  if (e.submitter && e.submitter.value !== 'ok') return; e.preventDefault();
  const l = suaId ? S.lenh.find(x => x.id === suaId) : null, dong = !l || l.trang_thai === 'dong';
  const body = {symbol: capSua(), huong: $('sHuong').value, gia_vao: num($('sVao').value), so_luong: klSua(), sl: num($('sSl').value), tp: num($('sTp').value), don_bay: num($('sLev').value), mo_luc: isoTu($('sMo').value), setup: $('sSetup').value.trim() || null, ghi_chu: $('sNote').value.trim() || null};
  if (dong) Object.assign(body, {gia_ra: num($('sRa').value), dong_luc: isoTu($('sDongLuc').value), phi: num($('sPhi').value), funding: num($('sFund').value) || 0, pnl_thuc: num($('sThuc').value), vi_pham_dong: [...$('sVp').querySelectorAll('input:checked:not(:disabled)')].map(i => i.value)});
  try { if (l) await api('PUT', '/lenh/' + l.id, body); else await api('POST', '/lenh', {...body, lich_su: true}); $('dSua').close(); toast(l ? 'Đã lưu' : 'Đã ghi lệnh cũ'); } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});
$('bNhapCu').addEventListener('click', () => moSua(null));
$('atr').addEventListener('click', e => {
  const t = e.target.closest('[data-tf]');
  if (t) { tfAtr = t.dataset.tf; try { localStorage.setItem('fx_atr', tfAtr); } catch (er) {} tinhLenh(); veMo(); return; }
  const b = e.target.closest('[data-slatr]'); if (!b) return;
  const d = docLenh(), a = atrOf(d.symbol); if (!a || !d.gia_vao) return toast('Chưa có số liệu biến động', true);
  const k = +b.dataset.slatr; $('fSl').value = (d.huong === 'long' ? d.gia_vao - k * a : d.gia_vao + k * a).toFixed(pDec(d.symbol, d.gia_vao)); tinhLenh();
});
// Mô phỏng
$('fSim').addEventListener('submit', e => e.preventDefault());
['mpVao', 'mpLev', 'mpKl', 'mpSl', 'mpTp'].forEach(i => $(i).addEventListener('input', () => { mpGoiY = ''; veSim(); }));
$('mpSym').addEventListener('change', () => { try { localStorage.setItem('fx_mpsym', $('mpSym').value); } catch (e) {} ['mpVao', 'mpSl', 'mpTp'].forEach(i => $(i).value = ''); mpGoiY = ''; veSim(); });
$('mpHuong').addEventListener('click', e => { const b = e.target.closest('[data-h]'); if (!b) return; mpH = b.dataset.h; $('mpHuong').querySelectorAll('button').forEach(x => x.classList.toggle('on', x === b)); veSim(); });
$('mpLevQ').addEventListener('click', e => { const b = e.target.closest('[data-lev]'); if (!b) return; $('mpLev').value = b.dataset.lev; veSim(); });
const veLqNut = () => { const b = $('mpLqBtn'); b.classList.toggle('on', lqVe); b.setAttribute('aria-pressed', String(lqVe)); };
$('mpLqBtn').addEventListener('click', () => { lqVe = !lqVe; try { localStorage.setItem('fx_lqv', lqVe ? '1' : '0'); } catch (e) {} veLqNut(); veSim(); });
$('lqTomBtn').addEventListener('click', () => scrollTo({top: $('cLq').getBoundingClientRect().top + scrollY - (DT.matches ? 8 : 74), behavior: 'smooth'}));
veLqNut();
$('mpLayGia').addEventListener('click', () => { const s = $('mpSym').value, g = giaNay(s); if (g) { $('mpVao').value = g.toFixed(pDec(s, g)); veSim(); } else toast('Chưa có giá ' + s, true); });
$('mpTf').addEventListener('click', e => { const b = e.target.closest('[data-tf]'); if (!b) return; mpTf = b.dataset.tf; try { localStorage.setItem('fx_mptf', mpTf); } catch (er) {} $('mpTf').querySelectorAll('button').forEach(x => x.classList.toggle('on', x === b)); veSim(); });
$('mpCham').addEventListener('click', e => { const b = e.target.closest('[data-c]'); if (!b) return; mpCham = b.dataset.c; $('mpCham').querySelectorAll('button').forEach(x => x.classList.toggle('on', x === b)); });
$('mpGia').addEventListener('click', e => { const b = e.target.closest('button[data-s]'); if (!b || b.dataset.s === $('mpSym').value) return; $('mpSym').value = b.dataset.s; $('mpSym').dispatchEvent(new Event('change')); });
$('mpDg').addEventListener('click', e => { const b = e.target.closest('[data-mpfix]'); if (b) suaSim(b.dataset.mpfix); });
{ const e = $('mpDg'); e.addEventListener('pointerdown', () => e._giu = true); ['pointerup', 'pointercancel', 'pointerleave'].forEach(t => e.addEventListener(t, () => setTimeout(() => e._giu = false, 400))); }
$('mpTu').addEventListener('click', goiYLenh);
$('mpAiBtn').addEventListener('click', aiCham);
$('mpAi').addEventListener('click', e => {
  if (e.target.closest('[data-aicham]')) return aiCham();
  if (!e.target.closest('[data-aivao]') || !mpAi || !mpAi.kq || !mpAi.kq.diem_vao) return;
  const v = mpAi.kq.diem_vao, d = docSim();
  if (d.s !== mpAi.sym || d.h !== mpAi.huong) return toast('AI chấm cho ' + ngan(mpAi.sym) + ' ' + (mpAi.huong === 'long' ? 'Long' : 'Short') + ' — đổi lại cặp/hướng trước', true);
  const x = datLenh(v.gia_vao, v.sl, v.tp, v.kieu === 'thi_truong'); if (!x) return;
  mpGoiY = '<b>Điểm vào AI:</b> ' + esc(v.ly_do) + ' · đòn bẩy ' + x.L + 'x, ký quỹ ' + so(x.ky) + ' USDT theo rủi ro đề xuất';
  $('mpDg')._giu = false; veSim(); toast('Đã dùng điểm vào AI đề xuất');
});
$('mpVv').addEventListener('click', e => { const b = e.target.closest('[data-vv]'); if (b) dungVv(+b.dataset.vv); });
{ const e = $('mpVv'); e.addEventListener('pointerdown', () => e._giu = true); ['pointerup', 'pointercancel', 'pointerleave'].forEach(t => e.addEventListener(t, () => setTimeout(() => e._giu = false, 400))); }
{
  let x0 = null;
  $('mpCv').addEventListener('pointerdown', e => { x0 = [e.clientX, e.clientY]; });
  $('mpCv').addEventListener('pointerup', e => {
    if (!x0 || Math.hypot(e.clientX - x0[0], e.clientY - x0[1]) > 8 || !mpTruc) return; x0 = null;
    const t = mpTruc, r = $('mpCv').getBoundingClientRect(), yy = e.clientY - r.top; if (yy < t.pt || yy > t.pt + t.ph) return;
    const v = t.hi - (yy - t.pt) / t.ph * (t.hi - t.lo), txt = v.toFixed(pDec(t.s, v)).replace('.', ',');
    $({sl: 'mpSl', tp: 'mpTp', vao: 'mpVao'}[mpCham]).value = txt; veSim();
    toast({sl: 'Stop Loss', tp: 'Take Profit', vao: 'Giá vào'}[mpCham] + ': ' + gia(t.s, v));
  });
}
$('mpDemo').addEventListener('click', vaoDemo);
$('mpDi').addEventListener('click', diLenhThat);
$('mpDs').addEventListener('click', e => {
  const c = e.target.closest('[data-dmd]'), x = e.target.closest('[data-dmx]');
  if (c) { const d = DEMO.find(z => String(z.id) === c.dataset.dmd), g = d && (P[d.s] || {}).c; if (!d) return; if (d.tt === 'cho') { DEMO = DEMO.filter(z => z !== d); toast('Đã hủy lệnh chờ'); } else if (g) { dongDemo(d, g, 'tay', Date.now()); toast('Đóng demo ' + dau(d.pnl) + ' USDT'); } else return toast('Chưa có giá', true); luuDemo(); veDemo(); }
  else if (x) { DEMO = DEMO.filter(z => String(z.id) !== x.dataset.dmx); luuDemo(); veDemo(); }
});
$('ptHd').addEventListener('click', e => { const b = e.target.closest('[data-hd]'); const x = b && VIEC[+b.dataset.hd]; if (x && x.nut) x.nut[1](); });
document.addEventListener('click', e => {
  const b = e.target.closest('[data-dungr]'); if (!b) return;
  $('fRui').value = String(b.dataset.dungr).replace('.', ','); klTay = false; tinhLenh(); veQd();
  if (DT.matches) chuyenTab('lenh'); else $('cLenh').scrollIntoView({behavior: 'smooth', block: 'start'});
  toast('Rủi ro lệnh mới: ' + so(+b.dataset.dungr, 2) + '% = ' + so(vonNay() * b.dataset.dungr / 100) + ' USDT');
});
$('ptTabs').addEventListener('click', e => { const b = e.target.closest('[data-pt]'); if (!b) return; ptK = b.dataset.pt; try { localStorage.setItem('fx_pt', ptK); } catch (er) {} veTongKet(); });
['sKl', 'sVao', 'sSymK', 'sLev'].forEach(i => $(i).addEventListener('input', xemSuaKl));
$('sSym').addEventListener('change', () => { khacCap(); if ($('sSym').value === '*') $('sSymK').focus(); xemSuaKl(); });
$('bTruoc').addEventListener('click', () => {
  $('tNgay').value = ngayKey(new Date(lui(new Date()).getTime() - 864e5)); $('tTien').value = ''; $('tDan').value = ''; $('tNote').value = '';
  xemTruoc(); $('dTruoc').showModal();
});
['tKy', 'tLoai', 'tNgay', 'tTien', 'tDan'].forEach(i => $(i).addEventListener('input', xemTruoc));
$('fTruoc').addEventListener('submit', async e => {
  if (e.submitter && e.submitter.value !== 'ok') return; e.preventDefault();
  const {ok, loi} = docDan(); if (!ok.length || loi.length) return;
  const ky = $('tKy').value, loai = $('tLoai').value;
  try { await api('POST', '/pnl-truoc', {muc: ok.map(x => ({loai, ky, ngay: x.ngay, so_tien: x.so_tien})), ghi_chu: $('tNote').value.trim() || null}); $('dTruoc').close(); toast('Đã lưu ' + ok.length + ' mục'); } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});
$('tbTruoc').addEventListener('click', e => { const b = e.target.closest('[data-xtr]'); if (b && confirm('Xóa mục lãi/lỗ này?')) api('DELETE', '/pnl-truoc/' + b.dataset.xtr).then(() => toast('Đã xóa')).catch(er => toast(loiTxt(er), true)); });
$('bKh').addEventListener('click', moKh);
['kBd', 'kSo', 'kTong'].forEach(i => $(i).addEventListener('input', xemKh));
$('kGoi').addEventListener('click', e => { const b = e.target.closest('[data-tong]'); if (b) { $('kTong').value = b.dataset.tong; xemKh(); } });
$('fKh').addEventListener('submit', async e => {
  if (e.submitter && e.submitter.value !== 'ok') return; e.preventDefault();
  try { await api('POST', '/ke-hoach', {bat_dau: $('kBd').value, so_thang: Math.round(num($('kSo').value)), muc_tieu_tong: num($('kTong').value) || 0}); $('dKh').close(); toast('Đã lưu kế hoạch'); } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});
document.addEventListener('click', e => { const b = e.target.closest('[data-close]'); if (b) b.closest('dialog').close('cancel'); });
function moQt(khop) {
  const f = $('fQt'), q = {...S.qt, ...(S.cho ? S.cho.gia_tri : {})};
  for (const el of f.elements) if (el.name) el.value = el.name === 'checklist' ? q.checklist.join('\n') : q[el.name];
  const vi0 = khop && S.bn && S.bn.co && S.bn.so_du != null ? String(S.bn.so_du) : '';
  $('qtVi').value = vi0; xemVon(!!vi0); $('dQt').showModal();
  if (khop) $('qtVi').focus();
}
// Vốn hiện tại = vốn gốc + lãi/lỗ đã chốt − phí mở của lệnh đang mở. Nhập số dư ví -> tính ngược vốn gốc.
function xemVon(tuVi) {
  const t = S.tt, f = $('fQt'), vi = num($('qtVi').value), pm = t.phi_mo || 0, nr = t.nap_rong || 0, fm = t.funding_mo || 0;
  if (tuVi && vi != null) f.von.value = +(vi - nr - t.tong_pnl + pm - fm).toFixed(2);
  const g = num(f.von.value), nay = g != null ? g + nr + t.tong_pnl - pm + fm : null;
  $('qtVonQ').innerHTML = nay == null ? '' : 'Vốn hiện tại sẽ là <b' + (nay <= 0 ? ' class="dn"' : '') + '>' + so(nay) + ' USDT</b>'
    + (t.tong_pnl || pm || nr || fm ? ' = ban đầu ' + so(g) + (nr ? ' · nạp ròng ' + dau(nr) : '') + ' · đã chốt ' + dau(t.tong_pnl) + (pm >= .005 ? ' · phí mở −' + so(pm) : '') + (Math.abs(fm) >= .005 ? ' · funding ' + dau(fm) : '') : '');
}
$('bQuyTac').addEventListener('click', () => moQt(false));
// ───────── Nạp / rút vốn ─────────
let napLoai = 'nap';
function moNap() {
  napLoai = 'nap'; $('nTien').value = ''; $('nNote').value = ''; $('nLuc').value = dLocal(new Date());
  xemNap(); veNapDs(); $('dNap').showModal(); if (!CHAM.matches) $('nTien').focus();
}
function xemNap() {
  $('nLoai').querySelectorAll('button').forEach(b => b.classList.toggle('on', b.dataset.l === napLoai));
  $('nOk').textContent = napLoai === 'nap' ? 'Ghi nạp vốn' : 'Ghi rút vốn';
  const t = S.tt, x = num($('nTien').value), d = x > 0 ? (napLoai === 'nap' ? x : -x) : 0, sau = t.von_hien_tai + d, rr = S.qt.rui_ro_lenh / 100;
  let h = 'Vốn hiện tại: <b>' + so(t.von_hien_tai) + '</b>' + (d ? ' → <b class="' + (sau <= 0 ? 'dn' : 'up') + '">' + so(sau) + ' USDT</b>' : ' USDT')
    + '<br>Rủi ro tối đa mỗi lệnh (' + so(S.qt.rui_ro_lenh) + '%): ' + so(t.von_hien_tai * rr) + (d ? ' → <b>' + so(Math.max(0, sau) * rr) + ' USDT</b>' : ' USDT')
    + (d ? '<br><span class="mu">Hạn mức lỗ hôm nay giữ nguyên ' + so(t.gioi_han_lo) + ' USDT (tính theo vốn đầu ngày), đổi từ ngày giao dịch sau.</span>' : '');
  if (napLoai === 'nap' && d && t.pnl_hom_nay < 0) h += '<div class="cb-i vang" style="margin-top:8px">Hôm nay bạn đang lỗ ' + so(-t.pnl_hom_nay) + ' USDT. Nạp thêm để gỡ là sai lầm hay gặp nhất: tiền mới không nâng hạn mức lỗ hôm nay.</div>';
  if (napLoai === 'rut' && d && sau <= 0) h += '<div class="cb-i do" style="margin-top:8px">Số rút lớn hơn vốn hiện tại.</div>';
  $('nPrev').innerHTML = h;
}
function veNapDs() {
  const ds = S.nap_rut || [], tg = l => ds.filter(x => x.loai === l).reduce((a, x) => a + x.so_tien, 0), tn = tg('nap'), tr = tg('rut');
  $('nDs').innerHTML = (ds.length ? '<div class="note">Ban đầu ' + so(S.tt.von_ban_dau) + ' · nạp ' + so(tn) + ' · rút ' + so(tr) + ' → đã bỏ vào ' + so(S.tt.von_goc) + ' USDT</div>' : '<div class="note">Chưa có lần nạp/rút nào. Vốn ban đầu ' + so(S.tt.von_ban_dau) + ' USDT.</div>')
    + ds.slice(0, 30).map(x => '<div class="nr"><span class="num ' + (x.loai === 'nap' ? 'up' : 'dn') + '">' + (x.loai === 'nap' ? '+' : '−') + so(x.so_tien) + '</span><span class="mu">' + hhmm(new Date(x.luc)) + (x.ghi_chu ? ' · ' + esc(x.ghi_chu) : '') + '</span><button type="button" class="ghost sm" data-xnap="' + x.id + '">Xóa</button></div>').join('');
}
$('nLoai').addEventListener('click', e => { const b = e.target.closest('[data-l]'); if (!b) return; napLoai = b.dataset.l; xemNap(); });
$('nTien').addEventListener('input', xemNap);
$('nDs').addEventListener('click', async e => {
  const b = e.target.closest('[data-xnap]'); if (!b || !confirm('Xóa lần nạp/rút này? Vốn hiện tại sẽ tính lại.')) return;
  try { await api('DELETE', '/nap-rut/' + b.dataset.xnap); veNapDs(); xemNap(); toast('Đã xóa'); } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});
$('fNap').addEventListener('submit', async e => {
  if (e.submitter && e.submitter.value !== 'ok') return; e.preventDefault();
  const x = num($('nTien').value); if (!(x > 0)) { toast('Nhập số tiền lớn hơn 0', true); return $('nTien').focus(); }
  const loai = napLoai;
  try {
    await api('POST', '/nap-rut', {loai, so_tien: x, luc: isoTu($('nLuc').value), ghi_chu: $('nNote').value.trim() || null});
    $('dNap').close(); toast((loai === 'nap' ? 'Đã ghi nạp ' : 'Đã ghi rút ') + so(x) + ' USDT · vốn hiện tại ' + so(S.tt.von_hien_tai) + ' USDT');
  } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});
function bamChiSo(e) {
  if (e.target.closest('[data-khop]')) return moQt(true);
  if (e.target.closest('[data-nap]')) return moNap();
  const m = e.target.closest('[data-pnl]'); if (!m) return;
  if (m.dataset.pnl !== 'mo') return moPnl(m.dataset.pnl);
  const ms = mo(); if (ms.length === 1) return moLai(ms[0].id);
  chuyenTab('tq', false); $('cMo').scrollIntoView({behavior: 'smooth', block: 'start'});
}
$('meters').addEventListener('click', bamChiSo);
$('meters').addEventListener('keydown', e => { if ((e.key === 'Enter' || e.key === ' ') && e.target.matches('[data-pnl]')) { e.preventDefault(); bamChiSo(e); } });
$('qtVi').addEventListener('input', () => xemVon(true));
$('fQt').von.addEventListener('input', () => { $('qtVi').value = ''; xemVon(false); });
$('fQt').addEventListener('submit', async e => {
  if (e.submitter && e.submitter.value !== 'ok') return; e.preventDefault();
  const b = {watchlist: S.qt.watchlist}; for (const el of $('fQt').elements) if (el.name) b[el.name] = el.name === 'checklist' ? el.value.split('\n').map(x => x.trim()).filter(Boolean) : el.name === 'ky_quy' ? el.value : num(el.value);
  try { await api('POST', '/quy-tac', b); $('dQt').close(); toast(S.cho ? 'Đã lưu. Phần nới lỏng áp dụng từ 00:00 ngày mai' : 'Đã lưu quy tắc'); } catch (er) { if (er.message !== 'auth') toast(loiTxt(er), true); }
});
$('tabs').addEventListener('click', e => { const b = e.target.closest('button'); if (!b) return; ky = b.dataset.k; $('tabs').querySelectorAll('button').forEach(x => x.classList.toggle('on', x === b)); veTongKet(); });
['nSym', 'nTT', 'nVP'].forEach(i => $(i).addEventListener('input', () => { nkSo = 40; veNhatKy(); }));
$('nkMore').addEventListener('click', e => { if (e.target.id === 'bThem') { nkSo += 40; veNhatKy(); } });
$('bCsv').addEventListener('click', () => {
  const h = ['id', 'symbol', 'huong', 'trang_thai', 'mo_luc', 'dong_luc', 'gia_vao', 'sl', 'tp', 'gia_ra', 'so_luong', 'don_bay', 'rui_ro', 'phi', 'funding', 'pnl', 'r', 'setup', 'cam_xuc', 'ghi_chu', 'vi_pham'];
  const q = v => '"' + String(v ?? '').replace(/"/g, '""') + '"';
  const rows = S.lenh.map(l => h.map(k => q(k === 'vi_pham' ? (l.vi_pham || []).join(' | ') : l[k])).join(','));
  const a = document.createElement('a'); a.href = URL.createObjectURL(new Blob(['﻿' + [h.join(','), ...rows].join('\n')], {type: 'text/csv'}));
  a.download = 'nhat-ky-futures-' + ngayKey(new Date()) + '.csv'; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 1000);
});
const roVon = new ResizeObserver(() => veDuong(locKy(ky))); roVon.observe($('svgVon'));
const roDh = new ResizeObserver(() => { veThang(); veKh(); }); roDh.observe($('svgThang')); roDh.observe($('svgKh'));

// ── Đồng bộ Binance (khóa chỉ đọc): kết nối → xem trước → áp dụng; sau đó tự đồng bộ ~5 phút/lần khi trang mở ──
const BN_TU = [['0', 'Hôm nay'], ['7', '7 ngày qua'], ['30', '30 ngày qua'], ['89', '3 tháng qua (tối đa)']];
const ngayStr = d => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
function veBnNut() {
  const b = S.bn || {}, e = $('bBn');
  e.classList.toggle('loi', !!(b.co && (b.loi || b.hong)));
  chu(e, !b.co ? 'Kết nối Binance' : b.hong || b.loi ? '⚠ Binance' : bnDang ? '⟳ Đang đồng bộ…' : !b.xac_nhan ? 'Binance: chờ duyệt' : '⟳ Binance' + (b.luc ? ' ' + hm(b.luc) : ''));
}
const bnDong = (x, phu) => '<div><span><b>' + esc(ngan(x.symbol)) + '</b> <span class="tag ' + x.huong + '">' + (x.huong === 'long' ? 'Long' : 'Short') + '</span>' + (x.trang_thai === 'mo' ? ' <span class="mu">đang mở</span>' : '') + '</span>'
  + '<b class="num ' + cls(x.pnl) + '">' + (x.pnl != null ? dau(x.pnl) : '') + '</b><span class="mu">' + hhmm(new Date(x.mo_luc)) + (x.dong_luc ? ' → ' + hhmm(new Date(x.dong_luc)) : '') + ' · ' + so(x.so_luong, 8) + ' @ ' + gia(x.symbol, x.gia_vao) + (x.gia_ra ? ' → ' + gia(x.symbol, x.gia_ra) : '') + (phu ? '<br>' + phu : '') + '</span></div>';
function veKqBn(k, xem) {
  const h = [];
  h.push('<div class="bn-tk"><div><b>' + k.them.length + '</b>' + (xem ? 'sẽ thêm' : 'đã thêm') + ' (vào thẳng trên sàn)</div><div><b>' + k.cap_nhat.length + '</b>' + (xem ? 'sẽ cập nhật' : 'đã cập nhật') + ' theo số Binance</div><div><b>' + k.giu + '</b>đã khớp, không đổi</div></div>');
  if (k.them.length) h.push('<div class="bn-h">Lệnh vào thẳng trên Binance</div><div class="bn-ds">' + k.them.map(x => bnDong(x, (x.vi_pham || []).length ? '⚠ ' + esc(x.vi_pham.join(' · ')) : '')).join('') + '</div>');
  if (k.cap_nhat.length) h.push('<div class="bn-h">Lệnh trong app chỉnh theo Binance</div><div class="bn-ds">' + k.cap_nhat.map(x => bnDong(x, esc((x.thay || []).join(' · ')))).join('') + '</div>');
  if (k.khong_thay.length) h.push('<details class="bn-kt"' + (k.khong_thay.length <= 3 ? ' open' : '') + '><summary class="bn-h">Có trong app nhưng không thấy trên Binance (' + k.khong_thay.length + ') — xem lại, xóa nếu ghi nhầm</summary><div class="bn-ds">' + k.khong_thay.map(x => bnDong(x, esc(x.ly))).join('') + '</div></details>');
  (k.canh_bao || []).forEach(c => h.push('<p class="note">⚠ ' + esc(c) + '</p>'));
  return h.join('');
}
function veBn(che) {
  const b = S.bn || {};
  che = che || (!b.co || b.hong ? 'form' : !b.xac_nhan ? (bnKq && !bnKq.ap_dung ? 'xem' : 'cho') : 'tt');
  const noi = $('bnNoi'), foot = $('bnFoot'); let h = '', f = '';
  if (che === 'form') {
    $('bnT').textContent = 'Kết nối Binance (chỉ đọc)';
    h = (b.hong ? '<div class="bn-loi">Khóa đã lưu không đọc được nữa — nhập lại khóa.</div>' : '')
      + '<ol><li>Trên Binance vào <b>Tài khoản › Quản lý API › Tạo API</b>, chọn loại <b>Do hệ thống tạo</b>.</li>'
      + '<li>Chỉ để <b>Enable Reading</b> (cho phép đọc). <b>Không</b> bật Futures, Spot, Rút tiền — app sẽ từ chối khóa có các quyền đó.</li>'
      + '<li>Nên chọn <b>Chỉ IP tin cậy</b> và thêm IP máy chủ của web: <span class="bn-ip"><code id="bnIp">' + (bnIp ? esc(bnIp) : 'đang lấy…') + '</code><button type="button" class="ghost sm" data-bn="ip">Chép</button></span></li>'
      + '<li>Dán API Key và Secret Key vào đây.</li></ol>'
      + '<div class="fg"><label class="f full">API Key<input id="bnKey" autocomplete="off" autocapitalize="off" autocorrect="off" spellcheck="false" maxlength="140"></label>'
      + '<label class="f full">Secret Key<input id="bnSec" type="password" autocomplete="new-password" autocapitalize="off" autocorrect="off" spellcheck="false" maxlength="140"></label>'
      + '<label class="f full">Lấy lệnh từ<select id="bnTu">' + BN_TU.map(([v, t]) => '<option value="' + v + '"' + (v === '30' ? ' selected' : '') + '>' + t + '</option>').join('') + '</select><span class="klq">Binance chỉ giữ lịch sử khớp lệnh 3 tháng. Lệnh ghi tay trùng sẽ được ghép, không tạo thêm.</span></label></div>'
      + '<p class="note">Secret Key được mã hóa trên máy chủ và không hiển thị lại. Lần đầu app chỉ <b>xem trước</b> — bạn duyệt rồi mới ghi vào nhật ký.</p>';
    f = '<button class="btn" type="button" data-bn="noi">Kết nối & xem trước</button>' + (b.co ? '<button class="ghost" type="button" data-bn="tt">Quay lại</button>' : '<button class="ghost" type="button" data-close>Hủy</button>');
    if (bnIp == null) { bnIp = ''; api('GET', '/binance/ip').then(j => { bnIp = j.ip || 'không lấy được'; const e = $('bnIp'); if (e) e.textContent = bnIp; }).catch(() => { bnIp = null; }); }
  } else if (che === 'xem' || che === 'cho') {
    $('bnT').textContent = 'Xem trước đồng bộ Binance';
    h = che === 'cho' ? '<p class="note">Đã kết nối khóa …' + esc(b.duoi || '') + '. Bấm “Xem trước” để xem app sẽ thêm/sửa những lệnh nào trước khi ghi.</p>'
      : '<p class="note">Chưa ghi gì. Kiểm tra danh sách rồi bấm <b>Áp dụng</b>. Lệnh ghép được giữ setup, ghi chú, SL kế hoạch; giá, khối lượng, phí, funding, lãi/lỗ theo Binance.</p>'
        + veKqBn(bnKq, true) + (bnKq.so_du != null ? '<p class="note">Số dư ví Futures trên Binance: <b>' + so(bnKq.so_du) + ' USDT</b>.</p>' : '');
    f = (che === 'xem' ? '<button class="btn" type="button" data-bn="ap">Áp dụng</button>' : '<button class="btn" type="button" data-bn="xem">Xem trước</button>')
      + '<button class="ghost" type="button" data-close>Để sau</button><button class="ghost" type="button" data-bn="ngat">Ngắt kết nối</button>';
  } else {
    $('bnT').textContent = 'Đồng bộ Binance';
    const lech = b.so_du != null ? b.so_du - S.tt.von_hien_tai : null;
    h = (b.loi ? '<div class="bn-loi">Lần đồng bộ gần nhất lỗi' + (b.loi_luc ? ' (' + hhmm(new Date(b.loi_luc)) + ')' : '') + ': ' + esc(b.loi) + '</div>' : '')
      + '<div class="bn-tt"><div>Khóa …' + esc(b.duoi || '') + ' · lấy lệnh từ ' + (b.tu ? new Date(b.tu).toLocaleDateString('vi-VN') : '—') + (b.han_ip ? ' · có giới hạn IP' : ' · <span class="dn">chưa giới hạn IP</span>') + '</div>'
      + '<div class="mu">Đồng bộ lúc ' + (b.luc ? hhmm(new Date(b.luc)) : '—') + ' · tự đồng bộ khoảng 5 phút/lần khi trang đang mở</div>'
      + (b.so_du != null ? '<div>Ví Futures trên Binance <b>' + so(b.so_du) + ' USDT</b> · app tính <b>' + so(S.tt.von_hien_tai) + '</b>' + (Math.abs(lech) >= .01 ? ' · lệch <b class="' + cls(lech) + '">' + dau(lech) + '</b> <button type="button" class="ghost sm" data-bn="khop">Khớp vốn</button>' : ' ✓') + '</div>' : '') + '</div>'
      + (bnKq && bnKq.ap_dung ? veKqBn(bnKq, false) : b.tom_tat ? '<p class="note">Lần gần nhất: thêm ' + b.tom_tat.them + ', cập nhật ' + b.tom_tat.cap_nhat + (b.tom_tat.khong_thay ? ', ' + b.tom_tat.khong_thay + ' lệnh trong app không thấy trên sàn' : '') + '.</p>' : '');
    f = '<button class="btn" type="button" data-bn="chay">Đồng bộ ngay</button><button class="ghost" type="button" data-bn="form">Kết nối lại</button><button class="ghost" type="button" data-bn="ngat">Ngắt kết nối</button>';
  }
  noi.innerHTML = h; foot.innerHTML = f; $('dBn')._che = che;
}
function bnBan(on, txt) {
  $('dBn')._ban = on; $('bnChay').hidden = !on; $('bnChay').textContent = txt || '';
  $('bnFoot').querySelectorAll('button').forEach(x => x.disabled = on);
}
function bnBao(k) {
  const n = k.them.length, c = k.cap_nhat.length;
  return n || c ? 'Binance: ' + [n ? 'thêm ' + n + ' lệnh' : '', c ? 'cập nhật ' + c + ' lệnh' : ''].filter(Boolean).join(', ') : 'Binance: số liệu đã khớp';
}
async function bnGoi(m, path, body, txt) {
  bnBan(true, txt); bnDang = true; veBnNut();
  try { return await api(m, path, body); }
  catch (er) {
    if (er.j && er.j.bn) { S.bn = er.j.bn; }
    if (er.message !== 'auth') { $('bnNoi').querySelectorAll('.bn-loi.tam').forEach(x => x.remove()); $('bnNoi').insertAdjacentHTML('afterbegin', '<div class="bn-loi tam" role="alert">' + esc(loiTxt(er)) + '</div>'); }
    return null;
  } finally { bnDang = false; bnBan(false); veBnNut(); }
}
$('bBn').addEventListener('click', () => { veBn(); $('dBn').showModal(); });
$('bnFoot').addEventListener('click', bnBam);
$('bnNoi').addEventListener('click', bnBam);
async function bnBam(e) {
  const b = e.target.closest('[data-bn]'); if (!b || $('dBn')._ban) return;
  const v = b.dataset.bn;
  if (v === 'form' || v === 'tt') return veBn(v);
  if (v === 'ip') { if (bnIp) navigator.clipboard?.writeText(bnIp).then(() => toast('Đã chép IP ' + bnIp)); return; }
  if (v === 'khop') { $('dBn').close(); return moQt(true); }
  if (v === 'noi') {
    const key = $('bnKey').value.trim(), sec = $('bnSec').value.trim();
    if (!key || !sec) return toast('Dán đủ API Key và Secret Key', true);
    const tu = new Date(Date.now() - (+$('bnTu').value) * 864e5);
    const j = await bnGoi('POST', '/binance', {api_key: key, api_secret: sec, tu: ngayStr(tu)}, 'Đang kiểm khóa và đọc lịch sử lệnh trên Binance… lần đầu có thể mất 10–40 giây.');
    if (!j) return;
    bnKq = j.dong_bo || null;
    if (j.loi_dong_bo) { veBn('cho'); $('bnNoi').insertAdjacentHTML('afterbegin', '<div class="bn-loi">' + esc(j.loi_dong_bo) + '</div>'); }
    else veBn('xem');
    (j.canh_bao_khoa || []).forEach(c => $('bnNoi').insertAdjacentHTML('afterbegin', '<div class="bn-loi">' + esc(c) + '</div>'));
    return;
  }
  if (v === 'xem') { const j = await bnGoi('POST', '/binance/dong-bo', {ap_dung: false}, 'Đang đọc lịch sử lệnh trên Binance…'); if (j) { bnKq = j.dong_bo; veBn('xem'); } return; }
  if (v === 'ap' || v === 'chay') {
    const j = await bnGoi('POST', '/binance/dong-bo', {ap_dung: true}, v === 'ap' ? 'Đang ghi vào nhật ký…' : 'Đang đồng bộ…');
    if (j) { bnKq = j.dong_bo; veBn('tt'); toast(bnBao(bnKq)); }
    return;
  }
  if (v === 'ngat') {
    if (!confirm('Ngắt kết nối Binance? Khóa bị xóa khỏi máy chủ; các lệnh đã lấy về vẫn giữ trong nhật ký.')) return;
    const j = await bnGoi('DELETE', '/binance', null, 'Đang ngắt…');
    if (j) { bnKq = null; veBn('form'); toast('Đã ngắt kết nối Binance'); }
  }
}
async function bnTuDong() {
  const b = S.bn;
  if (!b || !b.co || !b.xac_nhan || b.hong || bnDang || document.hidden || ($('dBn').open && $('dBn')._ban)) return;
  if (b.luc && Date.now() - new Date(b.luc).getTime() < 270000) return;
  if (b.loi_luc && Date.now() - new Date(b.loi_luc).getTime() < 270000) return;
  bnDang = true; veBnNut();
  try {
    const j = await api('POST', '/binance/dong-bo', {});
    bnKq = j.dong_bo;
    if (bnKq.them.length || bnKq.cap_nhat.length) toast(bnBao(bnKq));
  } catch (er) { if (er.j && er.j.bn) S.bn = er.j.bn; }
  finally { bnDang = false; veBnNut(); if ($('dBn').open && !$('dBn')._ban && $('dBn')._che === 'tt') veBn('tt'); }
}
setTimeout(bnTuDong, 1500);
setInterval(bnTuDong, 60000);
document.addEventListener('visibilitychange', () => { if (!document.hidden) bnTuDong(); });

// Mỗi giây: đếm ngược khóa/funding. Mỗi phút: lấy lại trạng thái từ máy chủ (qua ngày, hết giờ nghỉ…).
setInterval(() => {
  hen();
  if (ws && cuoi && Date.now() - cuoi > 20000) { cuoi = 0; moWs(); }
}, 1000);
setInterval(() => api('GET', '/du-lieu').catch(() => {}), 60000);
document.addEventListener('visibilitychange', () => { if (!document.hidden) { api('GET', '/du-lieu').catch(() => {}); if (!ws && !restT) moWs(); } });

chuyenTab(tab, false);
DT.addEventListener('change', () => { datGp(); veTatCa(); hen(); });
datGp();
$('fRui').value = S.qt.rui_ro_lenh;
$('fLev').value = Math.min(5, S.qt.don_bay_max);
$('mpLev').value = Math.min(10, S.qt.don_bay_max);
if (!DT.matches) $('mpDt2').open = true;
$('mpTf').querySelectorAll('button').forEach(b => b.classList.toggle('on', b.dataset.tf === mpTf));
veTatCa();
veDemo();
daChay = true; if (simHien()) veSim(); toMuc();
moWs();
napSan();
soatDemo();
setTimeout(capFunding, 1500);
setInterval(capFunding, 60000);
}
</script>
</body>
</html>
