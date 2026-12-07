  </div>
</div>
</div>
<script>
/* Ô tiền (input[data-tien], mọi trang POD admin, cả dòng thêm sau bằng JS): gõ tới đâu chấm nghìn tới đó (10.000.000),
   giữ vị trí con trỏ; data-am cho phép số âm; máy chủ bỏ dấu chấm trước khi kiểm. */
(function () {
  function dinh(inp) {
    var v = inp.value, c = inp.selectionStart == null ? v.length : inp.selectionStart;
    var am = inp.hasAttribute('data-am') && /^\s*[-−]/.test(v);
    var soTruoc = v.slice(0, c).replace(/\D/g, '').length;
    var so = v.replace(/\D/g, '').replace(/^0+(?=\d)/, '');
    var ra = (am ? '-' : '') + so.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    if (inp.value === ra) return;
    inp.value = ra;
    var p = am ? 1 : 0, dem = 0;
    while (p < ra.length && dem < soTruoc) { if (/\d/.test(ra[p])) dem++; p++; }
    if (document.activeElement === inp) inp.setSelectionRange(p, p);
  }
  document.addEventListener('input', function (e) { if (e.target.matches && e.target.matches('input[data-tien]')) dinh(e.target); }, true);
  document.querySelectorAll('input[data-tien]').forEach(dinh);
})();
</script>
</body>
</html>
