/* Perbarui lonceng notifikasi otomatis (tiap 45 detik, hanya saat tab terlihat). */
(function () {
  var wrap = document.getElementById('notif-wrap');
  if (!wrap || !window.fetch) return;
  var url = wrap.getAttribute('data-url');
  var badge = document.getElementById('notif-badge');
  var list = document.getElementById('notif-list');
  var readAll = document.getElementById('notif-readall');
  var tombol = wrap.querySelector('.notif-toggle');
  var terakhir = badge && !badge.hidden ? parseInt(badge.textContent, 10) || 0 : 0;

  function atur(n, html) {
    var teks = n > 9 ? '9+' : String(n);
    badge.textContent = teks; badge.hidden = n < 1;
    if (readAll) readAll.hidden = n < 1;
    tombol.classList.toggle('has-unread', n > 0);
    document.querySelectorAll('.nav-notif-badge').forEach(function (el) { el.textContent = teks; el.hidden = n < 1; });
    if (html != null && !wrap.querySelector('.dropdown-menu.show')) list.innerHTML = html;
    if (n > terakhir) { // ada notifikasi baru -> lonceng bergoyang lagi
      var i = tombol.querySelector('i'); i.style.animation = 'none'; void i.offsetWidth; i.style.animation = '';
    }
    terakhir = n;
  }

  function muat() {
    if (document.hidden) return;
    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) { if (d) atur(d.belum, d.html); })
      .catch(function () {});
  }

  setInterval(muat, 45000);
  document.addEventListener('visibilitychange', function () { if (!document.hidden) muat(); });
})();
