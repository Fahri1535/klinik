/* Tombol mode terang/gelap. Ikon matahari = sedang mode terang, ikon bulan = sedang mode gelap. */
(function () {
  var root = document.documentElement;
  var tombol = document.getElementById('theme-toggle');
  if (!tombol) return;

  function tema() { return root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light'; }

  function tampilkan() {
    var gelap = tema() === 'dark';
    var teks = gelap ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';
    tombol.setAttribute('aria-label', teks);
    tombol.setAttribute('title', teks);
    tombol.setAttribute('aria-pressed', gelap ? 'true' : 'false');
  }

  function atur(nilai) {
    root.setAttribute('data-bs-theme', nilai);
    try { localStorage.setItem('theme', nilai); } catch (e) {}
    tampilkan();
  }

  tombol.addEventListener('click', function () {
    tombol.classList.remove('is-spin'); void tombol.offsetWidth; tombol.classList.add('is-spin');
    atur(tema() === 'dark' ? 'light' : 'dark');
  });

  // Sinkron antar tab
  window.addEventListener('storage', function (e) {
    if (e.key === 'theme' && (e.newValue === 'dark' || e.newValue === 'light')) {
      root.setAttribute('data-bs-theme', e.newValue); tampilkan();
    }
  });

  tampilkan();
})();
