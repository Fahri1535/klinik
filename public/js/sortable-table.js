/* Urutkan tabel kecil di browser: <table data-sortable>. Kolom "Aksi" (th.w-1) dilewati.
   Nilai urut diambil dari data-sort-value pada <td>, atau teks selnya. */
(function () {
  var BULAN = { jan: 0, feb: 1, mar: 2, apr: 3, mei: 4, jun: 5, jul: 6, agu: 7, ags: 7, sep: 8, okt: 9, nov: 10, des: 11 };

  function nilai(td) {
    var raw = td.hasAttribute('data-sort-value') ? td.getAttribute('data-sort-value') : td.textContent;
    raw = raw.replace(/\s+/g, ' ').trim();
    var t = raw.toLowerCase();
    var m = t.match(/^(\d{1,2}) ([a-z]{3})[a-z]* (\d{4})$/);
    if (m && BULAN[m[2]] !== undefined) return { n: new Date(+m[3], BULAN[m[2]], +m[1]).getTime(), t: t };
    if (/^#?-?\d+([.,]\d+)?( \D.*)?$/.test(t)) return { n: parseFloat(t.replace('#', '').replace(',', '.')), t: t };
    var rp = t.match(/^rp\.? ?([\d.]+)(,\d+)?$/);
    if (rp) return { n: parseFloat(rp[1].replace(/\./g, '')), t: t };
    return { n: null, t: t };
  }

  function bandingkan(a, b) {
    if (a.n !== null && b.n !== null) return a.n - b.n;
    return a.t.localeCompare(b.t, 'id', { numeric: true, sensitivity: 'base' });
  }

  function pasang(tabel) {
    var ths = Array.prototype.slice.call(tabel.querySelectorAll('thead th'));
    ths.forEach(function (th, idx) {
      if (th.classList.contains('w-1') || !th.textContent.trim()) return;
      var label = th.textContent.trim();
      th.classList.add('th-sort');
      th.innerHTML = '<button type="button" class="sort-link" title="Urutkan ' + label + '"><span></span><i class="ti ti-arrows-sort sort-ico"></i></button>';
      th.querySelector('span').textContent = label;
      th.querySelector('button').addEventListener('click', function () {
        var naik = th.getAttribute('aria-sort') !== 'ascending';
        var tbody = tabel.tBodies[0];
        var baris = Array.prototype.slice.call(tbody.rows).filter(function (r) { return !r.querySelector('td[colspan]'); });
        if (baris.length < 2) return;
        var kunci = baris.map(function (r, i) { return { r: r, v: nilai(r.cells[idx]), i: i }; });
        kunci.sort(function (x, y) { return (naik ? 1 : -1) * bandingkan(x.v, y.v) || x.i - y.i; });
        kunci.forEach(function (k) { tbody.appendChild(k.r); });
        ths.forEach(function (o) {
          o.removeAttribute('aria-sort'); o.classList.remove('is-sorted');
          var ic = o.querySelector('.sort-ico'); if (ic) ic.className = 'ti ti-arrows-sort sort-ico';
        });
        th.setAttribute('aria-sort', naik ? 'ascending' : 'descending');
        th.classList.add('is-sorted');
        th.querySelector('.sort-ico').className = 'ti ' + (naik ? 'ti-arrow-up' : 'ti-arrow-down') + ' sort-ico';
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('table[data-sortable]').forEach(pasang);
  });
})();
