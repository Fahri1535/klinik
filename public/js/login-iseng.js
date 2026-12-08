/* Login "Mode Iseng": deteksi kursor, pecah, geser (username) dan patah (password). Langkah D2 - D7; klik 3-6 tombol patah dua.
   E4: email didiamkan -> tali menarik kolom ke atas, huruf menyusul terbang berurutan.
   E3: email diketik cepat -> huruf tersedot ke pojok kanan-tengah, kolom dibanting ke kanan, pecah, hilang 2 dtk, muncul lagi. */
(function () {
  var KEY = 'klinik.login.iseng';              // 'off' = dimatikan pengguna

  /* Mode normal: tekan Ctrl untuk memunculkan tombol "Nyalakan mode iseng" (pojok kanan bawah). */
  function pasangPemicuNyala() {
    var nyala = document.createElement('button');
    nyala.type = 'button'; nyala.id = 'iseng-nyala'; nyala.className = 'btn iseng-reset';
    nyala.setAttribute('aria-hidden', 'true'); nyala.tabIndex = -1;
    nyala.innerHTML = '<i class="ti ti-sparkles" aria-hidden="true"></i>Nyalakan mode iseng';
    document.body.appendChild(nyala);
    var pewaktu = null;
    function sembunyi() { nyala.classList.remove('tampil'); nyala.setAttribute('aria-hidden', 'true'); nyala.tabIndex = -1; }
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Control' || e.repeat || e.shiftKey || e.altKey || e.metaKey) return;
      nyala.classList.add('tampil'); nyala.removeAttribute('aria-hidden'); nyala.tabIndex = 0;
      clearTimeout(pewaktu);
      pewaktu = setTimeout(function () { if (!nyala.matches(':hover') && document.activeElement !== nyala) sembunyi(); }, 6000);
    });
    nyala.addEventListener('click', function () {
      try { localStorage.removeItem(KEY); } catch (e) {}
      location.reload();
    });
  }
  try {
    if (/[?&]iseng=1/.test(location.search)) localStorage.removeItem(KEY); // hidupkan lagi
    if (localStorage.getItem(KEY) === 'off') { console.info('[iseng] MODE ISENG MATI (localStorage). Buka halaman dengan ?iseng=1 untuk menyalakan.'); pasangPemicuNyala(); return; }
  } catch (e) {}

  var CFG = {
    cepatPx: 1.6,       // px/ms: kursor lebih cepat dari ini = "terlalu cepat"
    lambatMs: 1500,     // kursor menggantung di atas kolom lebih dari ini = "terlalu lama"
    ketikCepatMs: 260,  // jeda rata-rata antar tombol di bawah ini = mengetik "terlalu cepat" (kecepatan sedang ke atas)
    diamMs: 4000,       // diam di kolom password lebih dari ini = kolom menghilang
    percobaan: 10,      // login baru lolos di klik ke-10
    jedaMs: 3000,       // jeda aman setelah satu efek selesai (tidak langsung terpicu lagi)
    debug: /[?&]debug=1/.test(location.search)   // ?debug=1 -> cetak kecepatan di konsol
  };

  var mati = false;
  var form = document.querySelector('form[action*="login"]');
  var email = document.getElementById('email');
  var pass = document.getElementById('password');
  var tombol = form ? form.querySelector('button[type="submit"]') : null;
  if (!form || !email || !pass || !tombol) { console.info('[iseng] BERHENTI: elemen tidak ketemu', { form: !!form, email: !!email, password: !!pass, tombol: !!tombol }); return; }
  console.info('[iseng] aktif - efek email v5 (+ ketik cepat: sedot, banting, pecah)');
  // Mode kurangi animasi: efek gerak (D4-D8) dimatikan; tombol 5 klik dan tombol reset tetap ada, tanpa berpindah tempat.
  var reduksi = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

  var sibuk = false, jedaSampai = 0;
  function rnd(a, b) { return a + Math.random() * (b - a); }
  function selesai() { sibuk = false; jedaSampai = performance.now() + CFG.jedaMs; }
  function pembungkus(el) { return el.closest('.auth-input'); }

  /* Jalankan animasi CSS lewat kelas, lepas kelas saat selesai (ada cadangan waktu). */
  function mainkan(wrap, kelas, cadanganMs, sesudah) {
    var beres = false;
    function tutup() {
      if (beres) return; beres = true;
      wrap.classList.remove(kelas); wrap.removeEventListener('animationend', saat);
      if (sesudah) sesudah();
    }
    function saat(e) { if (e.target === wrap) tutup(); }
    wrap.addEventListener('animationend', saat);
    wrap.classList.add(kelas);
    setTimeout(tutup, cadanganMs);
  }

  /* ===== D4: kecepatan kursor ===== */
  var sampel = [], waktuMasuk = 0;
  function pangkas(t) { while (sampel.length && t - sampel[0].t > 150) sampel.shift(); }

  document.addEventListener('pointermove', function (e) {
    if (reduksi || mati || e.pointerType !== 'mouse') return;
    var t = performance.now();
    sampel.push({ x: e.clientX, y: e.clientY, t: t });
    pangkas(t);
  });

  function kecepatan() {          // px/ms selama 150 ms terakhir (0 bila kursor sudah diam)
    pangkas(performance.now());
    if (sampel.length < 2) return 0;
    var jarak = 0;
    for (var i = 1; i < sampel.length; i++) {
      jarak += Math.hypot(sampel[i].x - sampel[i - 1].x, sampel[i].y - sampel[i - 1].y);
    }
    var dt = sampel[sampel.length - 1].t - sampel[0].t;
    return dt > 0 ? jarak / dt : 0;
  }

  email.addEventListener('pointerenter', function (e) {
    if (!reduksi && e.pointerType === 'mouse') waktuMasuk = performance.now();
  });

  email.addEventListener('pointerdown', function (e) {
    if (reduksi || mati || e.pointerType !== 'mouse' || sibuk || performance.now() < jedaSampai) return;
    var v = kecepatan(), diam = performance.now() - waktuMasuk;
    if (CFG.debug) console.log('[iseng] kecepatan', v.toFixed(2), 'px/ms | menggantung', Math.round(diam), 'ms');
    if (v > CFG.cepatPx) pecah(email);
    else if (diam > CFG.lambatMs) geser(email);
  });

  /* ===== D5: pecah (username) ===== */
  function pecah(el) {
    var wrap = pembungkus(el); if (!wrap) return;
    sibuk = true;
    var W = wrap.offsetWidth, K = 6, R = 2, pts = [], r, c;
    for (r = 0; r <= R; r++) {
      pts[r] = [];
      for (c = 0; c <= K; c++) {
        var x = c / K * 100, y = r / R * 100;
        if (c > 0 && c < K) x += rnd(-6, 6);
        if (r > 0 && r < R) y += rnd(-18, 18);
        pts[r][c] = [x, y];
      }
    }
    var layer = document.createElement('div');
    layer.className = 'iseng-serpihan';
    function potong(segitiga) {
      var cx = 0, cy = 0, poli = segitiga.map(function (p) { cx += p[0] / 3; cy += p[1] / 3; return p[0].toFixed(1) + '% ' + p[1].toFixed(1) + '%'; });
      var p = document.createElement('span'), i = document.createElement('i');
      p.className = 'p'; i.className = 'v' + Math.floor(rnd(0, 4));
      i.style.setProperty('--cp', 'polygon(' + poli.join(',') + ')');
      p.style.setProperty('--dx', ((cx - 50) / 50 * W * 0.35 + rnd(-30, 30)).toFixed(0) + 'px');
      p.style.setProperty('--dy', rnd(60, 170).toFixed(0) + 'px');
      p.style.setProperty('--rot', rnd(-70, 70).toFixed(0) + 'deg');
      p.style.setProperty('--dl', rnd(0, 0.12).toFixed(2) + 's');
      p.appendChild(i); layer.appendChild(p);
    }
    for (r = 0; r < R; r++) {
      for (c = 0; c < K; c++) {
        var A = pts[r][c], B = pts[r][c + 1], C = pts[r + 1][c + 1], D = pts[r + 1][c];
        potong([A, B, C]); potong([A, C, D]);
      }
    }
    wrap.classList.add('iseng-pecah');
    wrap.appendChild(layer);
    setTimeout(function () {
      layer.remove();
      wrap.classList.remove('iseng-pecah');
      mainkan(wrap, 'iseng-menyatu', 600, function () {
        try { el.focus({ preventScroll: true }); } catch (e) { el.focus(); }
        selesai();
      });
    }, 1200);
  }

  /* ===== D6: geser (username) ===== */
  function geser(el) {
    var wrap = pembungkus(el); if (!wrap) return;
    sibuk = true;
    mainkan(wrap, 'iseng-geser', 1000, function () {
      try { el.focus({ preventScroll: true }); } catch (e) { el.focus(); }
      selesai();
    });
  }

  /* ===== D7: patah (password: terlalu cepat = patah dua, isi kolom terhapus, hilang 1,5 dtk, muncul lagi kosong) ===== */
  var ketuk = [], terakhir = 0;
  var ABAIKAN = { Shift: 1, Control: 1, Alt: 1, Meta: 1, Tab: 1, CapsLock: 1, Escape: 1, Enter: 1 };

  pass.addEventListener('keydown', function (e) {
    if (reduksi || mati || sibuk || e.repeat || ABAIKAN[e.key]) return;
    var t = performance.now();
    if (t - terakhir > 800) ketuk = [];           // jeda panjang = mulai hitung dari awal
    terakhir = t; ketuk.push(t);
    if (ketuk.length > 6) ketuk.shift();
    if (ketuk.length === 6) {
      var rata = (ketuk[5] - ketuk[0]) / 5;
      if (CFG.debug) console.log('[iseng] jeda ketik rata-rata', rata.toFixed(0), 'ms');
      if (rata < CFG.ketikCepatMs) { ketuk = []; retak(pass); }
    }
  });

  /* Salinan tampilan persis sebuah elemen (gaya komputasi disalin ke tiap simpul), untuk dibelah jadi dua. */
  function klonGaya(src) {
    if (src.nodeType !== 1) return src.cloneNode(false);
    var cs = getComputedStyle(src), k = src.cloneNode(false), i;
    k.removeAttribute('id'); k.removeAttribute('name');
    for (i = 0; i < cs.length; i++) k.style.setProperty(cs[i], cs.getPropertyValue(cs[i]));
    k.style.cssText += ';visibility:visible;animation:none;transition:none;pointer-events:none;';
    if (k.tagName === 'INPUT') { k.value = src.value; k.readOnly = true; k.tabIndex = -1; }
    if (k.tagName === 'BUTTON') { k.type = 'button'; k.tabIndex = -1; }
    for (i = 0; i < src.childNodes.length; i++) k.appendChild(klonGaya(src.childNodes[i]));
    ['::before', '::after'].forEach(function (pe) {   // ikon font (::before/::after) ikut disalin
      try {
        var ps = getComputedStyle(src, pe), c = ps.content;
        if (!c || c === 'none' || c === 'normal') return;
        var sp = document.createElement('span'), q;
        for (q = 0; q < ps.length; q++) sp.style.setProperty(ps[q], ps.getPropertyValue(ps[q]));
        var mm = /^"([\s\S]*)"$/.exec(c), tx = mm ? mm[1] : '';
        tx = tx.replace(/\\([0-9a-fA-F]{1,6})\s?/g, function (_, h) { return String.fromCodePoint(parseInt(h, 16)); });
        sp.textContent = tx;
        if (pe === '::before') k.insertBefore(sp, k.firstChild); else k.appendChild(sp);
      } catch (e) {}
    });
    return k;
  }

  function retak(el) {                            // nama lama dipertahankan; sekarang efeknya "patah", bukan retak
    var wrap = pembungkus(el); if (!wrap) return;
    sibuk = true;
    var r = wrap.getBoundingClientRect(), W = r.width, H = r.height;
    var box = document.createElement('div');
    box.className = 'iseng-patah-pw'; box.setAttribute('aria-hidden', 'true');
    box.style.cssText = 'position:fixed;left:' + r.left + 'px;top:' + r.top + 'px;width:' + W + 'px;height:' + H +
      'px;margin:0;padding:0;pointer-events:none;z-index:2147483000;filter:drop-shadow(0 8px 10px rgba(5,47,49,.28));';
    // patahan bergerigi (sama dengan gaya tombol Masuk), titik sedikit diacak tiap kali
    var m = rnd(46, 54), a = rnd(40, 48), b = rnd(52, 60), c = rnd(40, 48);
    var Z = ['polygon(0 0,' + (m + 6) + '% 0,' + a + '% 22%,' + b + '% 44%,' + c + '% 66%,' + (m + 6) + '% 100%,0 100%)',
             'polygon(' + (m + 6) + '% 0,100% 0,100% 100%,' + (m + 6) + '% 100%,' + c + '% 66%,' + b + '% 44%,' + a + '% 22%)'];
    var sisi = Z.map(function (klip) {
      var h = document.createElement('div');
      h.style.cssText = 'position:absolute;left:0;top:0;width:100%;height:100%;transform-origin:50% 50%;will-change:transform,opacity;' +
        'clip-path:' + klip + ';-webkit-clip-path:' + klip + ';';
      var k = klonGaya(wrap);
      k.style.cssText += ';position:absolute;left:0;top:0;width:' + W + 'px;height:' + H + 'px;margin:0;transform:none;opacity:1;';
      h.appendChild(k); box.appendChild(h);
      return h;
    });
    document.body.appendChild(box);

    el.readOnly = true;                           // tombol yang ditekan saat patah ikut "hilang"
    el.value = '';                                // semua isi kolom terhapus
    try { el.dispatchEvent(new Event('input', { bubbles: true })); } catch (e) {}
    wrap.classList.add('iseng-patah-hilang');

    var dur = 1300, g = 'cubic-bezier(.6,0,.9,.5)', e1 = 'ease-in-out';
    var sx = .2 * W, jatuh = Math.max(H * 4, 160);
    var A = [
      { transform: 'translate(0,0) rotate(0deg)', opacity: 1, offset: 0, easing: 'cubic-bezier(.2,.7,.3,1)' },
      { transform: 'translate(' + (-sx) + 'px,-6px) rotate(-5deg)', opacity: 1, offset: .35, easing: e1 },
      { transform: 'translate(' + (-sx) + 'px,-6px) rotate(-5deg)', opacity: 1, offset: .5, easing: g },
      { transform: 'translate(' + (-sx * 1.5) + 'px,' + jatuh + 'px) rotate(-28deg)', opacity: 0, offset: 1 }
    ];
    var B = [
      { transform: 'translate(0,0) rotate(0deg)', opacity: 1, offset: 0, easing: 'cubic-bezier(.2,.7,.3,1)' },
      { transform: 'translate(' + sx + 'px,6px) rotate(5deg)', opacity: 1, offset: .35, easing: e1 },
      { transform: 'translate(' + sx + 'px,6px) rotate(5deg)', opacity: 1, offset: .5, easing: g },
      { transform: 'translate(' + (sx * 1.5) + 'px,' + (jatuh * 1.15) + 'px) rotate(28deg)', opacity: 0, offset: 1 }
    ];
    var opt = { duration: dur, fill: 'both', easing: 'linear' };
    var anim = [sisi[0].animate(A, opt), sisi[1].animate(B, opt)];
    var beres = false;
    function lepas() {
      if (beres) return; beres = true;
      anim.forEach(function (x) { try { x.cancel(); } catch (e2) {} });
      box.remove();
      setTimeout(function () {                    // hilang 1,5 detik sesudah patah, lalu muncul lagi (kosong)
        wrap.classList.remove('iseng-patah-hilang');
        el.readOnly = false;
        try { el.focus({ preventScroll: true }); } catch (e3) { el.focus(); }
        mainkan(wrap, 'iseng-muncul', 600, selesai);
      }, 1500);
    }
    anim[1].onfinish = lepas;
    setTimeout(lepas, dur + 300);
  }

  /* ===== D7b: huruf kadang kelihatan (tidak tersamar), tetap kelihatan sampai tombol mata diklik ===== */
  var membuka = false;
  function setTipe(tipe) {
    var a = pass.selectionStart, z = pass.selectionEnd;
    pass.type = tipe;
    try { pass.setSelectionRange(a, z); } catch (e) {}
  }
  function intipHuruf() {
    if (membuka || pass.type !== 'password') return;
    membuka = true;
    setTipe('text');
  }
  // Klik tombol mata saat huruf sedang kelihatan: langsung tersamar lagi (bisa berulang).
  // Fase tangkap + stopImmediatePropagation supaya pengalih bawaan tidak membalik jadi "kelihatan" lagi.
  document.addEventListener('click', function (e) {
    if (!membuka || mati || !e.target.closest) return;
    var mata = e.target.closest('.auth-input-toggle');
    var wp = pembungkus(pass);
    if (!mata || !wp || !wp.contains(mata)) return;
    e.preventDefault(); e.stopImmediatePropagation();
    membuka = false;
    setTipe('password');
    try { pass.focus({ preventScroll: true }); } catch (e2) {}
  }, true);

  /* ===== D7c: mengetik lambat (jeda >= 0,5 dtk per huruf, 3 kali beruntun) = SEMUA isi kolom lenyap ===== */
  var terakhirIsi = 0, lambat = 0;
  function hapusHuruf() {
    var wrap = pembungkus(pass); if (!wrap) return;
    var nilai = pass.value, n = nilai.length;
    if (!n) return;
    sibuk = true;
    var cs = getComputedStyle(pass), cv = (hapusHuruf.cv = hapusHuruf.cv || document.createElement('canvas').getContext('2d'));
    cv.font = cs.fontWeight + ' ' + cs.fontSize + ' ' + cs.fontFamily;
    var tampak = pass.type !== 'password';
    var wr = wrap.getBoundingClientRect(), pr = pass.getBoundingClientRect();
    var dasar = (pr.left - wr.left) + parseFloat(cs.paddingLeft) - pass.scrollLeft;
    var atas = (pr.top - wr.top + pr.height / 2).toFixed(1);
    var kiriMaks = (pr.left - wr.left) + pr.width;
    var hantu = [], i;
    wrap.classList.add('iseng-huruf-aktif');
    for (i = 0; i < n; i++) {
      var teks = tampak ? nilai.slice(0, i) : new Array(i + 1).join('\u2022');
      var kiri = dasar + cv.measureText(teks).width;
      if (kiri > kiriMaks) break;                 // huruf yang sudah tergeser keluar kolom tidak digambar
      var g = document.createElement('span');
      g.className = 'iseng-huruf'; g.setAttribute('aria-hidden', 'true');
      g.textContent = tampak ? nilai.charAt(i) : '\u2022';
      g.style.cssText = 'left:' + kiri.toFixed(1) + 'px;top:' + atas + 'px;font:' + cv.font + ';animation-delay:' + Math.min(i * 0.04, 0.5).toFixed(2) + 's;animation-fill-mode:both;';
      wrap.appendChild(g); hantu.push(g);
    }
    pass.value = '';                               // semua yang sudah diinput terhapus
    try { pass.setSelectionRange(0, 0); } catch (e) {}
    try { pass.dispatchEvent(new Event('input', { bubbles: true })); } catch (e) {}
    setTimeout(function () {
      hantu.forEach(function (x) { x.remove(); });
      wrap.classList.remove('iseng-huruf-aktif'); selesai();
    }, 700 + Math.min(n * 40, 500));
  }

  pass.addEventListener('input', function (e) {
    if (reduksi || mati || e.inputType !== 'insertText') return;
    var t = performance.now(), jeda = t - terakhirIsi;
    terakhirIsi = t;
    lambat = (jeda >= 500 && jeda < 3000) ? lambat + 1 : 0;
    if (sibuk) return;
    if (lambat >= 3 && t >= jedaSampai && pass.selectionStart > 0) {
      lambat = 0;
      hapusHuruf();
      return;
    }
    if (Math.random() < .22) intipHuruf();
  });

  /* ===== E1-E2: efek kolom email =====
     E1: isi otomatis (klik saran email dari browser) -> isi kolom lenyap sebagian demi sebagian sampai habis,
         kolom hilang 2 dtk, lalu muncul lagi kosong. (Tempel/paste juga memicu efek yang sama.)
     E2: mengetik lambat (jeda >= 0,5 dtk per huruf, 3 kali beruntun) -> kolom terbalik (mirror), lalu 1-5 karakter acak terhapus sekaligus. */
  var sendiriEmail = false, terakhirKetikEmail = -1e9, terakhirIsiEmail = 0, lambatEmail = 0;

  function isiEmail(nilai, fokus) {                // ubah isi kolom lewat kode, tanpa memicu efek lagi
    sendiriEmail = true;
    nilaiPantau = nilai;
    email.value = nilai;
    try { email.setSelectionRange(nilai.length, nilai.length); } catch (e) {}
    try { email.dispatchEvent(new Event('input', { bubbles: true })); } catch (e) {}
    sendiriEmail = false;
    if (fokus) { try { email.focus({ preventScroll: true }); } catch (e) { email.focus(); } }
  }

  /* Huruf-huruf "hantu" di posisi aslinya; mengembalikan satu simpul per karakter (null bila di luar kolom). */
  function hantuEmail(wrap, nilai) {
    var cs = getComputedStyle(email), cv = (hantuEmail.cv = hantuEmail.cv || document.createElement('canvas').getContext('2d'));
    cv.font = cs.fontWeight + ' ' + cs.fontSize + ' ' + cs.fontFamily;
    var wr = wrap.getBoundingClientRect(), pr = email.getBoundingClientRect();
    var batasKiri = (pr.left - wr.left) + parseFloat(cs.paddingLeft);
    var dasar = batasKiri - email.scrollLeft;
    var atas = (pr.top - wr.top + pr.height / 2).toFixed(1);
    var kiriMaks = (pr.left - wr.left) + pr.width - parseFloat(cs.paddingRight);
    var hasil = [], i;
    for (i = 0; i < nilai.length; i++) {
      var kiri = dasar + cv.measureText(nilai.slice(0, i)).width;
      if (kiri < batasKiri - 1 || kiri > kiriMaks) { hasil.push(null); continue; }
      var g = document.createElement('span');
      g.className = 'iseng-huruf-email'; g.setAttribute('aria-hidden', 'true');
      g.textContent = nilai.charAt(i);
      g.style.cssText = 'left:' + kiri.toFixed(1) + 'px;top:' + atas + 'px;font:' + cv.font + ';color:' + cs.color + ';';
      wrap.appendChild(g); hasil.push(g);
    }
    return hasil;
  }

  /* E1: lenyap bertahap */
  function hapusBertahap() {
    var wrap = pembungkus(email); if (!wrap) return;
    var nilai = email.value, n = nilai.length;
    if (!n) return;
    sibuk = true;
    var idx = [], i, j, t;
    for (i = 0; i < n; i++) idx.push(i);
    for (i = n - 1; i > 0; i--) { j = Math.floor(Math.random() * (i + 1)); t = idx[i]; idx[i] = idx[j]; idx[j] = t; }
    var K = Math.max(1, Math.min(n, 3 + Math.floor(Math.random() * 2)));   // 3-4 tahap
    var kelompok = [];
    for (i = 0; i < K; i++) kelompok.push([]);
    idx.forEach(function (v, k) { kelompok[k % K].push(v); });

    var hantu = hantuEmail(wrap, nilai);
    wrap.classList.add('iseng-email-hapus');       // teks asli disamarkan, yang tampak huruf hantu
    email.readOnly = true;
    var tahap = 0, JEDA = 320;
    function langkah() {
      if (mati) return;
      kelompok[tahap].forEach(function (v) { if (hantu[v]) hantu[v].classList.add('lenyap'); });
      tahap++;
      if (tahap < K) { setTimeout(langkah, JEDA); return; }
      setTimeout(function () {                     // semua habis -> kosongkan, kolom hilang 1,5 dtk, muncul lagi
        hantu.forEach(function (x) { if (x) x.remove(); });
        isiEmail('', false);
        wrap.classList.remove('iseng-email-hapus');
        wrap.classList.add('iseng-email-hilang');
        setTimeout(function () {
          if (mati) return;
          wrap.classList.remove('iseng-email-hilang');
          email.readOnly = false;
          try { email.focus({ preventScroll: true }); } catch (e) { email.focus(); }
          mainkan(wrap, 'iseng-muncul', 600, selesai);
        }, 2000);
      }, 450);
    }
    setTimeout(langkah, 250);
  }

  /* E2: kolom terbalik, lalu 1-5 karakter acak terhapus */
  function cerminHapusAcak() {
    var wrap = pembungkus(email); if (!wrap) return;
    var nilai = email.value, n = nilai.length;
    if (!n) return;
    sibuk = true;
    wrap.classList.add('iseng-cermin');
    setTimeout(function () {
      if (mati) return;
      var cur = email.value, m = cur.length;
      if (m) {
        var banyak = Math.min(m, 1 + Math.floor(Math.random() * 5));          // 1 sampai 5 karakter
        var pos = [], i, j, t;
        for (i = 0; i < m; i++) pos.push(i);
        for (i = m - 1; i > 0; i--) { j = Math.floor(Math.random() * (i + 1)); t = pos[i]; pos[i] = pos[j]; pos[j] = t; }
        var hapus = pos.slice(0, banyak);
        var hantu = hantuEmail(wrap, cur);
        hapus.forEach(function (v) { if (hantu[v]) hantu[v].classList.add('terbang'); });
        var baru = cur.split('').filter(function (_, k) { return hapus.indexOf(k) < 0; }).join('');
        isiEmail(baru, false);
        setTimeout(function () { hantu.forEach(function (x) { if (x) x.remove(); }); }, 800);
      }
      setTimeout(function () {                     // tahan sebentar, lalu balik normal
        if (mati) return;
        wrap.classList.remove('iseng-cermin');
        setTimeout(selesai, 450);
      }, 1000);
    }, 500);
  }

  email.addEventListener('keydown', function () { terakhirKetikEmail = performance.now(); });

  var menungguIsi = false, nilaiPantau = email.value, terakhirInputEmail = -1e9;
  function cekIsiOtomatis(coba) {
    if (reduksi || mati || !email.value) return;
    if (sibuk) {                                   // efek lain (pecah/geser/dll) masih jalan: tunggu giliran, jangan dibuang
      if (menungguIsi && !coba) return;
      if ((coba || 0) > 40) { menungguIsi = false; return; }
      menungguIsi = true;
      setTimeout(function () { cekIsiOtomatis((coba || 0) + 1); }, 250);
      return;
    }
    menungguIsi = false;
    if (CFG.debug) console.log('[iseng] isi otomatis email terdeteksi');
    hapusBertahap();
  }
  email.addEventListener('input', function (e) {
    if (reduksi || mati || sendiriEmail) return;
    var jenis = e.inputType;
    // klik saran dari browser: tidak ada ketukan tombol, jenisnya kosong / penggantian teks
    if (!jenis || jenis === 'insertReplacementText' || jenis === 'insertFromYank' || jenis === 'insertFromPaste' || jenis === 'insertFromDrop') { cekIsiOtomatis(); return; }
    terakhirInputEmail = performance.now();
    if (jenis !== 'insertText') return;
    var t = performance.now(), jeda = t - terakhirIsiEmail;
    terakhirIsiEmail = t;
    lambatEmail = (jeda >= 500 && jeda < 3000) ? lambatEmail + 1 : 0;   // jeda >= 0,5 dtk per huruf, 3 kali beruntun
    if (CFG.debug) console.log('[iseng] email jeda', Math.round(jeda), 'ms | hitungan', lambatEmail, '| sibuk', sibuk);
    if (sibuk) return;
    if (lambatEmail >= 3 && t >= jedaSampai && email.value.length > 0) {   // jangan pakai selectionStart: null pada input type=email
      lambatEmail = 0;
      cerminHapusAcak();
    }
  });
  // Cadangan: isi kolom berubah tanpa ada ketikan/tempel (isi otomatis browser yang tidak mengirim event input yang dikenali)
  setInterval(function () {
    var v = email.value;
    if (v === nilaiPantau) return;
    nilaiPantau = v;
    if (!v || sendiriEmail || mati || reduksi) return;
    var t = performance.now();
    if (t - terakhirKetikEmail > 700 && t - terakhirInputEmail > 700) cekIsiOtomatis();
  }, 150);
  email.addEventListener('change', function () {   // cadangan: beberapa browser hanya mengirim "change" saat mengisi otomatis
    if (sendiriEmail || performance.now() - terakhirKetikEmail < 600) return;
    cekIsiOtomatis();
  });
  email.addEventListener('animationstart', function (e) {   // cadangan: pemicu :-webkit-autofill dari CSS
    if (e.animationName === 'iseng-autofill') cekIsiOtomatis();
  });

  /* ===== E3: email diketik terlalu cepat (pemicu sama dengan password) =====
     huruf-huruf tersedot keluar kolom ke pojok kanan-tengah halaman login -> kolom email dibanting ke tepi kanan,
     pecah berkeping-keping -> hilang, tunggu 2 dtk -> muncul lagi kosong. */
  var ketukEmail = [], terakhirEmailKetuk = 0, batalSedotEmail = null;
  var SEDOT_MS = 1650, BANTING_MS = 700, SERPIH_MS = 1300, TUNGGU_MUNCUL_MS = 2000;

  email.addEventListener('keydown', function (e) {
    if (reduksi || mati || sibuk || e.repeat || ABAIKAN[e.key]) return;
    var t = performance.now();
    if (t - terakhirEmailKetuk > 800) ketukEmail = [];   // jeda panjang = mulai hitung dari awal (sama dengan password)
    terakhirEmailKetuk = t; ketukEmail.push(t);
    if (ketukEmail.length > 6) ketukEmail.shift();
    if (ketukEmail.length === 6) {
      var rata = (ketukEmail[5] - ketukEmail[0]) / 5;
      if (CFG.debug) console.log('[iseng] email jeda ketik rata-rata', rata.toFixed(0), 'ms');
      if (rata < CFG.ketikCepatMs) { ketukEmail = []; lambatEmail = 0; sedotBanting(); }
    }
  });

  function sedotBanting() {
    var wrap = pembungkus(email); if (!wrap) return;
    var nilai = email.value; if (!nilai) return;
    sibuk = true;
    email.readOnly = true;                          // tombol yang sedang ditekan ikut tidak masuk

    var timers = [], elemen = [], anims = [], beres = false, sudahBentur = false;
    function tunda(fn, ms) { timers.push(setTimeout(function () { if (!beres) fn(); }, ms)); }
    function tambah(el) { document.body.appendChild(el); elemen.push(el); return el; }
    function bersih() {                             // hentikan semua, kembalikan kolom seperti semula
      beres = true;
      timers.forEach(clearTimeout);
      anims.forEach(function (a) { try { a.cancel(); } catch (x) {} });
      elemen.forEach(function (x) { x.remove(); });
      wrap.classList.remove('iseng-email-hapus', 'iseng-email-lenyap');
      email.readOnly = false;
      batalSedotEmail = null;
    }
    batalSedotEmail = bersih;

    /* --- Tahap 1: huruf tersedot ke pojok kanan-tengah halaman login --- */
    var cs = getComputedStyle(email);
    var cv = (sedotBanting.cv = sedotBanting.cv || document.createElement('canvas').getContext('2d'));
    cv.font = cs.fontWeight + ' ' + cs.fontSize + ' ' + cs.fontFamily;
    var pr = email.getBoundingClientRect();
    var batasKiri = pr.left + parseFloat(cs.paddingLeft) || pr.left;
    var batasKanan = pr.right - (parseFloat(cs.paddingRight) || 0);
    var dasar = batasKiri - email.scrollLeft;
    var yTengah = pr.top + pr.height / 2;

    var panel = document.querySelector('.auth-panel');
    var pn = panel ? panel.getBoundingClientRect() : { right: window.innerWidth, top: 0, bottom: window.innerHeight };
    var tx = Math.min(pn.right, window.innerWidth) - 14;
    var ty = jepit((Math.max(pn.top, 0) + Math.min(pn.bottom, window.innerHeight)) / 2, 24, window.innerHeight - 24);

    var warna = cs.color, fontHuruf = cv.font;      // diambil SEBELUM teks asli disamarkan (kalau tidak, warnanya transparan)
    wrap.classList.add('iseng-email-hapus');        // teks asli disamarkan, yang tampak huruf hantu
    var lubang = document.createElement('div');
    lubang.className = 'iseng-lubang'; lubang.setAttribute('aria-hidden', 'true');
    lubang.style.left = tx + 'px'; lubang.style.top = ty + 'px';
    tambah(lubang);
    anims.push(lubang.animate([
      { transform: 'scale(0) rotate(0deg)', opacity: 0, offset: 0 },
      { transform: 'scale(1) rotate(160deg)', opacity: 1, offset: .15 },
      { transform: 'scale(1.2) rotate(900deg)', opacity: 1, offset: .85 },
      { transform: 'scale(0) rotate(1200deg)', opacity: 0, offset: 1 }
    ], { duration: SEDOT_MS, easing: 'linear', fill: 'both' }));

    var i;
    for (i = 0; i < nilai.length; i++) {
      var x = dasar + cv.measureText(nilai.slice(0, i)).width;
      if (x < batasKiri - 1 || x > batasKanan) continue;       // huruf yang tergulir keluar kolom tidak digambar
      var g = document.createElement('span');
      g.className = 'iseng-huruf-sedot'; g.setAttribute('aria-hidden', 'true');
      g.textContent = nilai.charAt(i);
      g.style.cssText = 'left:' + x.toFixed(1) + 'px;top:' + yTengah.toFixed(1) + 'px;margin-top:-.5em;font:' + fontHuruf + ';color:' + warna + ';text-shadow:0 0 6px rgba(31,181,168,.6);';
      tambah(g);
      var dx = tx - x, dy = ty - yTengah, jar = Math.hypot(dx, dy) || 1;
      var ang = Math.atan2(dy, dx) * 180 / Math.PI;
      var belok = rnd(-70, 70), px = -dy / jar * belok, py = dx / jar * belok;   // lengkung seperti pusaran
      anims.push(g.animate([
        { transform: 'translate(0px,0px) rotate(0deg) scale(1,1)', opacity: 1, offset: 0, easing: 'ease-out' },
        { transform: 'translate(-7px,-4px) rotate(-8deg) scale(1.3,.9)', opacity: 1, offset: .18, easing: 'cubic-bezier(.55,0,.9,.5)' },
        { transform: 'translate(' + (dx * .55 + px).toFixed(0) + 'px,' + (dy * .55 + py).toFixed(0) + 'px) rotate(' + ang.toFixed(0) + 'deg) scale(2.1,.5)', opacity: 1, offset: .7, easing: 'cubic-bezier(.4,0,1,.6)' },
        { transform: 'translate(' + dx.toFixed(0) + 'px,' + dy.toFixed(0) + 'px) rotate(' + ang.toFixed(0) + 'deg) scale(.1,.1)', opacity: 0, offset: 1 }
      ], { duration: rnd(900, 1150), delay: rnd(0, 350), fill: 'both' }));
    }

    tunda(banting, SEDOT_MS);

    /* --- Tahap 2: kolom email dibanting ke tepi kanan halaman --- */
    function banting() {
      elemen.slice().forEach(function (x) { x.remove(); });    // huruf & pusaran sudah selesai
      elemen.length = 0;
      wrap.classList.remove('iseng-email-hapus');
      isiEmail('', false);                                     // isi kolom kosong (tetap readOnly)

      var r = wrap.getBoundingClientRect(), W = r.width, H = r.height;
      var dasarKlon = klonGaya(wrap);                          // salinan tampilan kolom (diambil sebelum disembunyikan)
      dasarKlon.style.cssText += ';position:absolute;left:0;top:0;width:' + W + 'px;height:' + H + 'px;margin:0;transform:none;opacity:1;';
      wrap.classList.add('iseng-email-lenyap');                // kolom asli tak kelihatan; salinannya yang terbang
      try { email.blur(); } catch (x) {}

      var jarak = Math.max((window.innerWidth - 2) - r.right, 40), sudut = 5;
      var box = document.createElement('div');
      box.className = 'iseng-banting'; box.setAttribute('aria-hidden', 'true');
      box.style.cssText = 'position:fixed;left:' + r.left + 'px;top:' + r.top + 'px;width:' + W + 'px;height:' + H +
        'px;margin:0;padding:0;pointer-events:none;z-index:2147483000;transform-origin:50% 50%;will-change:transform;' +
        'filter:drop-shadow(0 8px 10px rgba(5,47,49,.28));';
      box.appendChild(dasarKlon); tambah(box);
      var ab = box.animate([
        { transform: 'translate(0px,0px) rotate(0deg)', offset: 0, easing: 'cubic-bezier(.2,.7,.3,1)' },
        { transform: 'translate(-34px,-4px) rotate(-3deg)', offset: .28, easing: 'cubic-bezier(.6,0,1,.5)' },   // ancang-ancang
        { transform: 'translate(' + jarak.toFixed(0) + 'px,-6px) rotate(' + sudut + 'deg)', offset: 1 }          // hantam ke kanan
      ], { duration: BANTING_MS, fill: 'both' });
      anims.push(ab);
      ab.onfinish = function () { bentur(); };
      tunda(bentur, BANTING_MS + 80);

      /* --- Tahap 3: benturan -> pecah berkeping --- */
      function bentur() {
        if (sudahBentur || beres) return; sudahBentur = true;
        box.remove();
        var kilat = document.createElement('div');
        kilat.className = 'iseng-benturan'; kilat.setAttribute('aria-hidden', 'true');
        tambah(kilat);
        anims.push(kilat.animate([{ opacity: 0, offset: 0 }, { opacity: 1, offset: .15 }, { opacity: 0, offset: 1 }],
          { duration: 520, easing: 'ease-out', fill: 'both' }));

        var layer = document.createElement('div');
        layer.className = 'iseng-serpih-email'; layer.setAttribute('aria-hidden', 'true');
        layer.style.cssText = 'position:fixed;left:' + (r.left + jarak) + 'px;top:' + (r.top - 6) + 'px;width:' + W + 'px;height:' + H +
          'px;margin:0;pointer-events:none;z-index:2147483000;transform-origin:50% 50%;transform:rotate(' + sudut + 'deg);';
        tambah(layer);

        var K = 6, R = 3, pts = [], a, b;
        for (a = 0; a <= R; a++) {
          pts[a] = [];
          for (b = 0; b <= K; b++) {
            var px2 = b / K * 100, py2 = a / R * 100;
            if (b > 0 && b < K) px2 += rnd(-5, 5);
            if (a > 0 && a < R) py2 += rnd(-14, 14);
            pts[a][b] = [px2, py2];
          }
        }
        function serpih(tri) {
          var cx = 0, cy = 0;
          var poli = tri.map(function (p) { cx += p[0] / 3; cy += p[1] / 3; return p[0].toFixed(1) + '% ' + p[1].toFixed(1) + '%'; });
          var klip = 'polygon(' + poli.join(',') + ')';
          var d = document.createElement('div');
          d.style.cssText = 'position:absolute;left:0;top:0;width:100%;height:100%;will-change:transform,opacity;clip-path:' + klip + ';-webkit-clip-path:' + klip + ';';
          d.appendChild(dasarKlon.cloneNode(true));
          layer.appendChild(d);
          var jauh = (100 - cx) / 100;                          // 0 = menempel tepi kanan, 1 = paling jauh dari tepi
          var vx = -(W * (.25 + jauh * .55)) * rnd(.6, 1.25) - rnd(10, 60);   // terpental ke kiri dari "dinding"
          var vy = (cy - 50) / 50 * H * rnd(.8, 1.6);
          var naik = rnd(25, 70), jatuh = rnd(110, 260), rot = rnd(-110, 110);
          anims.push(d.animate([
            { transform: 'translate(0px,0px) rotate(0deg)', opacity: 1, offset: 0, easing: 'cubic-bezier(.1,.7,.3,1)' },
            { transform: 'translate(' + (vx * .75).toFixed(0) + 'px,' + (vy - naik).toFixed(0) + 'px) rotate(' + (rot * .5).toFixed(0) + 'deg)', opacity: 1, offset: .4, easing: 'cubic-bezier(.5,0,.9,.6)' },
            { transform: 'translate(' + vx.toFixed(0) + 'px,' + (vy + jatuh).toFixed(0) + 'px) rotate(' + rot.toFixed(0) + 'deg)', opacity: 0, offset: 1 }
          ], { duration: 1150, delay: rnd(0, 90), fill: 'both' }));
        }
        for (a = 0; a < R; a++) {
          for (b = 0; b < K; b++) {
            var A = pts[a][b], B = pts[a][b + 1], C = pts[a + 1][b + 1], D = pts[a + 1][b];
            serpih([A, B, C]); serpih([A, C, D]);
          }
        }

        /* serpihan habis -> kolom tetap hilang 2 dtk -> muncul lagi kosong */
        tunda(function () {
          layer.remove();
          tunda(function () {
            bersih();                                          // kolom asli tampil lagi, readOnly dilepas
            try { email.focus({ preventScroll: true }); } catch (x) { email.focus(); }
            mainkan(wrap, 'iseng-muncul', 600, selesai);
          }, TUNGGU_MUNCUL_MS);
        }, SERPIH_MS);
      }
    }
  }

  /* ===== E4: email didiamkan (fokus, tanpa mengetik) -> tali turun, nyambung ke kolom, kolom ditarik ke atas
     pelan lalu makin cepat sampai hilang; huruf tetap di tempat, lalu ikut terbang ke atas satu per satu
     setelah kolom sampai separuh jalan. Kolom muncul lagi saat ada gerakan/ketikan (seperti kolom password). ===== */
  var TARIK_MS = 2600, pewaktuDiamEmail = null, emailTertarik = false, bolehMuncul = 0, batalTali = null;
  var wrapEmail = pembungkus(email);

  function mulaiDiamEmail() {
    clearTimeout(pewaktuDiamEmail);
    if (reduksi || mati || emailTertarik) return;
    pewaktuDiamEmail = setTimeout(function () {
      if (mati || emailTertarik || document.activeElement !== email) return;
      if (sibuk) { mulaiDiamEmail(); return; }       // efek lain sedang jalan: tunda
      tarikTali();
    }, CFG.diamMs);
  }
  email.addEventListener('focus', mulaiDiamEmail);
  email.addEventListener('blur', function () { clearTimeout(pewaktuDiamEmail); });
  email.addEventListener('input', function () { if (!emailTertarik) mulaiDiamEmail(); });
  email.addEventListener('keydown', function () { if (!emailTertarik) mulaiDiamEmail(); });
  if (document.activeElement === email) mulaiDiamEmail();

  function munculEmail() {                           // ada gerakan / ketikan: kolom kembali (kosong)
    if (!emailTertarik || mati || sibuk || performance.now() < bolehMuncul) return;
    emailTertarik = false; batalTali = null;
    wrapEmail.classList.remove('iseng-email-lenyap');
    email.readOnly = false;
    mainkan(wrapEmail, 'iseng-muncul', 600);
  }
  document.addEventListener('pointermove', munculEmail);
  document.addEventListener('pointerdown', munculEmail);
  document.addEventListener('keydown', munculEmail);

  function tarikTali() {
    var wrap = wrapEmail; if (!wrap) return;
    sibuk = true; emailTertarik = true;
    var nilai = email.value;
    var timers = [], elemen = [], anims = [], beres = false, raf = 0, sudahTerbang = false;
    function tunda(fn, ms) { timers.push(setTimeout(function () { if (!beres) fn(); }, ms)); }
    function tambah(el) { document.body.appendChild(el); elemen.push(el); return el; }
    function hapusElemen() {
      timers.forEach(clearTimeout); timers.length = 0;
      anims.forEach(function (a) { try { a.cancel(); } catch (x) {} }); anims.length = 0;
      elemen.forEach(function (x) { x.remove(); }); elemen.length = 0;
      if (raf) cancelAnimationFrame(raf);
    }
    batalTali = function () {                        // dipakai tombol "Kembali normal"
      beres = true; hapusElemen();
      wrap.classList.remove('iseng-email-lenyap');
      email.readOnly = false; emailTertarik = false; batalTali = null;
    };

    /* ukur semuanya SEBELUM kolom disembunyikan / teks disamarkan */
    var cs = getComputedStyle(email);
    var cv = (tarikTali.cv = tarikTali.cv || document.createElement('canvas').getContext('2d'));
    cv.font = cs.fontWeight + ' ' + cs.fontSize + ' ' + cs.fontFamily;
    var warna = cs.color, fontHuruf = cv.font;
    var r = wrap.getBoundingClientRect(), W = r.width, H = r.height, pr = email.getBoundingClientRect();
    var batasKiri = pr.left + (parseFloat(cs.paddingLeft) || 0);
    var batasKanan = pr.right - (parseFloat(cs.paddingRight) || 0);
    var dasar = batasKiri - email.scrollLeft, yTengah = pr.top + pr.height / 2;
    var posHuruf = [], i;
    for (i = 0; i < nilai.length; i++) {
      var xh = dasar + cv.measureText(nilai.slice(0, i)).width;
      if (xh < batasKiri - 1 || xh > batasKanan) continue;
      posHuruf.push({ c: nilai.charAt(i), x: xh });
    }

    var dasarKlon = klonGaya(wrap);                  // salinan kolom (dipakai ikut terbang)
    dasarKlon.style.cssText += ';position:absolute;left:0;top:0;width:' + W + 'px;height:' + H + 'px;margin:0;transform:none;';
    var inp = dasarKlon.querySelector('input');
    if (inp) { inp.value = ''; if (nilai) inp.removeAttribute('placeholder'); }   // huruf tinggal di tempat, tidak ikut kolom
    dasarKlon.style.opacity = '0';                   // baru tampak saat tali sudah nyambung

    var L = Math.max(r.top, 24);                     // panjang tali: dari tepi atas halaman sampai kolom
    var box = document.createElement('div');
    box.className = 'iseng-tali-box'; box.setAttribute('aria-hidden', 'true');
    box.style.cssText = 'left:' + r.left + 'px;top:' + r.top + 'px;width:' + W + 'px;height:' + H + 'px;transform-origin:50% 50%;';
    var tali = document.createElement('div');
    tali.className = 'iseng-tali';
    tali.style.cssText = 'left:' + (W / 2 - 1.5) + 'px;top:' + (-L) + 'px;height:' + L + 'px;';
    box.appendChild(dasarKlon); box.appendChild(tali); tambah(box);

    /* 1) tali turun dari atas halaman dan nyambung ke kolom */
    anims.push(tali.animate([
      { transform: 'translateY(' + (-L - 14) + 'px)', offset: 0 },
      { transform: 'translateY(0px)', offset: 1 }
    ], { duration: 750, easing: 'cubic-bezier(.3,.8,.35,1.15)', fill: 'both' }));
    tunda(tarik, 750 + 300);

    /* 2) kolom ditarik ke atas: pelan, makin lama makin cepat */
    var tMulai = 0;
    function tarik() {
      dasarKlon.style.opacity = '1';
      wrap.classList.add('iseng-email-lenyap');      // kolom asli tak kelihatan; salinannya yang ditarik
      email.readOnly = true;
      try { email.blur(); } catch (x) {}
      var huruf = posHuruf.map(function (h) {        // huruf tetap di tempat lama (di atas salinan kolom)
        var g = document.createElement('span');
        g.className = 'iseng-huruf-tarik'; g.setAttribute('aria-hidden', 'true'); g.textContent = h.c;
        g.style.cssText = 'left:' + h.x.toFixed(1) + 'px;top:' + yTengah.toFixed(1) + 'px;margin-top:-.5em;font:' + fontHuruf + ';color:' + warna + ';';
        tambah(g); return g;
      });
      var dTarik = r.top + H + 40;
      tMulai = performance.now();
      anims.push(box.animate([
        { transform: 'translate(0px,0px) rotate(0deg)', offset: 0 },
        { transform: 'translate(0px,' + (-dTarik * .3).toFixed(0) + 'px) rotate(-1.2deg)', offset: .3 },
        { transform: 'translate(0px,' + (-dTarik * .6).toFixed(0) + 'px) rotate(1deg)', offset: .6 },
        { transform: 'translate(0px,' + (-dTarik).toFixed(0) + 'px) rotate(0deg)', offset: 1 }
      ], { duration: TARIK_MS, easing: 'cubic-bezier(.7,0,.95,.55)', fill: 'both' }));

      /* 3) saat kolom sudah di tengah antara posisi asli dan tepi atas halaman, huruf ikut terbang berurutan */
      var ambang = Math.max(r.top / 2, 30);
      function pantau() {
        if (beres || sudahTerbang) return;
        if (box.getBoundingClientRect().top <= r.top - ambang) { terbang(); return; }
        raf = requestAnimationFrame(pantau);
      }
      raf = requestAnimationFrame(pantau);
      tunda(terbang, TARIK_MS * .75);                // cadangan kalau pemantau tidak jalan

      function terbang() {
        if (sudahTerbang || beres) return; sudahTerbang = true;
        var n = huruf.length, jeda = Math.min(110, 1500 / Math.max(n, 1)), durH = 1000;
        huruf.forEach(function (g, k) {
          var dy = -(yTengah + 90), dx = rnd(-16, 16), rot = rnd(-28, 28);
          anims.push(g.animate([
            { transform: 'translate(0px,0px) rotate(0deg) scale(1,1)', opacity: 1, offset: 0, easing: 'ease-out' },
            { transform: 'translate(0px,8px) rotate(' + (rot * .3).toFixed(0) + 'deg) scale(1.15,1.15)', opacity: 1, offset: .18, easing: 'cubic-bezier(.55,0,.9,.5)' },
            { transform: 'translate(' + dx.toFixed(0) + 'px,' + dy.toFixed(0) + 'px) rotate(' + rot.toFixed(0) + 'deg) scale(.85,.85)', opacity: 1, offset: .92 },
            { transform: 'translate(' + dx.toFixed(0) + 'px,' + dy.toFixed(0) + 'px) rotate(' + rot.toFixed(0) + 'deg) scale(.85,.85)', opacity: 0, offset: 1 }
          ], { duration: durH, delay: k * jeda, fill: 'both' }));
        });
        var sisaKolom = Math.max(0, TARIK_MS - (performance.now() - tMulai));
        tunda(akhir, Math.max(sisaKolom + 100, (n - 1) * jeda + durH + 100));
      }
    }

    /* 4) semua sudah hilang: isi dikosongkan, kolom tetap hilang sampai ada gerakan / ketikan */
    function akhir() {
      hapusElemen();
      isiEmail('', false);
      bolehMuncul = performance.now() + 1000;
      selesai();
    }
  }

  /* ===== F1: password terisi otomatis / ditempel -> kolom menghitam dari kiri & kanan ke tengah, digit muncrat keluar, kolom hilang 2 dtk, muncul lagi kosong ===== */
  var sendiriPass = false, terakhirKetikPass = -1e9, terakhirInputPass = -1e9, menungguPass = false, nilaiPantauPass = pass.value;

  function hancurPass(coba) {
    if (reduksi || mati || !pass.value) return;
    if (sibuk) {                                   // efek lain masih jalan: tunggu giliran
      if (menungguPass && !coba) return;
      if ((coba || 0) > 40) { menungguPass = false; return; }
      menungguPass = true;
      setTimeout(function () { hancurPass((coba || 0) + 1); }, 250);
      return;
    }
    menungguPass = false;
    var wrap = pembungkus(pass); if (!wrap) return;
    sibuk = true;
    var nilai = pass.value, n = nilai.length;
    var rad = getComputedStyle(wrap).borderRadius;
    var kiri = document.createElement('div'), kanan = document.createElement('div');
    kiri.className = 'iseng-gelap kiri'; kanan.className = 'iseng-gelap kanan';
    kiri.style.borderRadius = rad.split(' ')[0] + ' 0 0 ' + rad.split(' ')[0];
    kanan.style.borderRadius = '0 ' + rad.split(' ')[0] + ' ' + rad.split(' ')[0] + ' 0';
    wrap.classList.add('iseng-email-hapus');       // posisi relatif untuk lapisan
    pass.readOnly = true;
    wrap.appendChild(kiri); wrap.appendChild(kanan);
    void kiri.offsetWidth;

    /* --- Tahap 0 (BARU): bola-bola hitam sebesar huruf muncul di sekeliling kolom, tersedot ke tepi kiri/kanan kolom
           = "mengisi daya" lapisan hitam. Setelah semua tersedot, baru menghitam penuh ke tengah. --- */
    var ukuranBola = Math.max(8, parseFloat(getComputedStyle(pass).fontSize) || 16);
    var wr0 = wrap.getBoundingClientRect();
    var JML_BOLA = 18, CHARGE_MS = 0, bola = [], isiKiri = 0, isiKanan = 0;
    var langkah = (wr0.width * 0.14) / (JML_BOLA / 2);   // tiap bola yang masuk menambah lebar lapisan hitam
    kiri.style.transition = 'width .22s ease-out'; kanan.style.transition = 'width .22s ease-out';
    for (var b = 0; b < JML_BOLA; b++) (function (b) {
      var sisi = Math.floor(rnd(0, 4)), sx, sy;       // 0 atas, 1 bawah, 2 kiri, 3 kanan
      if (sisi === 0)      { sx = rnd(wr0.left - 60, wr0.right + 60); sy = wr0.top - rnd(30, 90); }
      else if (sisi === 1) { sx = rnd(wr0.left - 60, wr0.right + 60); sy = wr0.bottom + rnd(30, 90); }
      else if (sisi === 2) { sx = wr0.left - rnd(40, 110); sy = rnd(wr0.top - 40, wr0.bottom + 40); }
      else                 { sx = wr0.right + rnd(40, 110); sy = rnd(wr0.top - 40, wr0.bottom + 40); }
      var kekiri = (b % 2 === 0);                      // separuh bola ke kiri, separuh ke kanan (seimbang)
      var tx = kekiri ? wr0.left + 3 : wr0.right - 3;
      var ty = wr0.top + wr0.height / 2 + rnd(-wr0.height * .25, wr0.height * .25);
      var el = document.createElement('span');
      el.className = 'iseng-bola-pw'; el.setAttribute('aria-hidden', 'true');
      el.style.cssText = 'left:' + (sx - ukuranBola / 2).toFixed(1) + 'px;top:' + (sy - ukuranBola / 2).toFixed(1) + 'px;width:' + ukuranBola + 'px;height:' + ukuranBola + 'px;';
      document.body.appendChild(el); bola.push(el);
      var dx = tx - sx, dy = ty - sy, tunda = rnd(0, 750), dur = rnd(650, 900);
      var fx = rnd(-10, 10), fy = rnd(-10, 10);        // melayang sedikit sebelum tersedot
      el.animate([
        { transform: 'translate(0,0) scale(0)', opacity: 0, offset: 0, easing: 'ease-out' },
        { transform: 'translate(' + fx.toFixed(0) + 'px,' + fy.toFixed(0) + 'px) scale(1)', opacity: 1, offset: .28, easing: 'cubic-bezier(.6,0,.95,.5)' },
        { transform: 'translate(' + dx.toFixed(0) + 'px,' + dy.toFixed(0) + 'px) scale(.25)', opacity: 1, offset: .97 },
        { transform: 'translate(' + dx.toFixed(0) + 'px,' + dy.toFixed(0) + 'px) scale(0)', opacity: 0, offset: 1 }
      ], { duration: dur + 350, delay: tunda, fill: 'both' });
      CHARGE_MS = Math.max(CHARGE_MS, tunda + dur + 350);
      setTimeout(function () {                         // bola masuk -> lapisan hitam di sisi itu bertambah
        if (mati) return;
        if (kekiri) { isiKiri++; kiri.style.width = (isiKiri * langkah).toFixed(1) + 'px'; }
        else { isiKanan++; kanan.style.width = (isiKanan * langkah).toFixed(1) + 'px'; }
      }, tunda + dur + 330);
    })(b);

    setTimeout(function () {                         // charge selesai -> menghitam penuh ke tengah
      if (mati) return;
      bola.forEach(function (e) { e.remove(); });
      kiri.style.transition = ''; kanan.style.transition = '';
      kiri.style.width = ''; kanan.style.width = '';
      kiri.classList.add('penuh'); kanan.classList.add('penuh');
    }, 2050);

    setTimeout(function () {                       // gelap bertemu di tengah -> digit muncrat
      if (mati) return;
      var cs = getComputedStyle(pass), cv = (hancurPass.cv = hancurPass.cv || document.createElement('canvas').getContext('2d'));
      cv.font = cs.fontWeight + ' ' + cs.fontSize + ' ' + cs.fontFamily;
      var tampak = pass.type !== 'password';
      var wr = wrap.getBoundingClientRect(), pr = pass.getBoundingClientRect();
      var dasar = (pr.left - wr.left) + parseFloat(cs.paddingLeft) - pass.scrollLeft;
      var atas = (pr.top - wr.top + pr.height / 2).toFixed(1);
      var kiriMaks = (pr.left - wr.left) + pr.width;
      var hantu = [], i;
      for (i = 0; i < n; i++) {
        var teks = tampak ? nilai.slice(0, i) : new Array(i + 1).join('\u2022');
        var x = dasar + cv.measureText(teks).width;
        if (x > kiriMaks) break;
        var g = document.createElement('span');
        g.className = 'iseng-huruf-pw'; g.setAttribute('aria-hidden', 'true');
        g.textContent = tampak ? nilai.charAt(i) : '\u2022';
        g.style.cssText = 'position:fixed;left:' + (wr.left + x).toFixed(1) + 'px;top:' + (pr.top + pr.height / 2).toFixed(1) + 'px;font:' + cv.font + ';';
        document.body.appendChild(g); hantu.push(g);
        // mental ke atas pelan (1,2 dtk), jatuh ke halaman (0,8 dtk), diam di halaman 1 dtk, lalu memudar
        var ux = rnd(-1, 1) * rnd(120, 520), uy = rnd(220, 520), rt = rnd(-540, 540);
        var mendarat = Math.min(rnd(30, 200), Math.max(10, window.innerHeight - (pr.top + pr.height / 2) - 24));
        var pos = function (px, py, rot, sk) { return 'translate(' + px.toFixed(0) + 'px,' + py.toFixed(0) + 'px) scale(' + sk + ') rotate(' + rot.toFixed(0) + 'deg)'; };
        g.animate([
          { transform: 'translate(0,-50%) scale(1.3) rotate(0deg)', opacity: 1, offset: 0, easing: 'cubic-bezier(.1,.8,.3,1)' },
          { transform: pos(ux * .7, -uy, rt * .6, 1.6), opacity: 1, offset: 1200 / 3300, easing: 'cubic-bezier(.5,0,.9,.6)' },
          { transform: pos(ux, mendarat, rt, 1), opacity: 1, offset: 2000 / 3300 },
          { transform: pos(ux, mendarat, rt, 1), opacity: 1, offset: 3000 / 3300 },
          { transform: pos(ux, mendarat, rt, 1), opacity: 0, offset: 1 }
        ], { duration: 3300, delay: rnd(0, 120), fill: 'both' });
      }
      sendiriPass = true;
      pass.value = '';
      try { pass.dispatchEvent(new Event('input', { bubbles: true })); } catch (e) {}
      sendiriPass = false; nilaiPantauPass = '';
      setTimeout(function () { hantu.forEach(function (x2) { x2.remove(); }); }, 3500);
      setTimeout(function () {                     // digit sudah hilang -> kolom hilang 2 dtk, lalu muncul lagi
        if (mati) return;
        wrap.classList.remove('iseng-email-hapus');
        wrap.classList.add('iseng-email-hilang');
        setTimeout(function () { kiri.remove(); kanan.remove(); }, 350);
        setTimeout(function () {
          if (mati) return;
          wrap.classList.remove('iseng-email-hilang');
          pass.readOnly = false;
          try { pass.focus({ preventScroll: true }); } catch (e) { pass.focus(); }
          mainkan(wrap, 'iseng-muncul', 600, selesai);
        }, 2000);
      }, 1500);
    }, 2050 + 750);
  }

  pass.addEventListener('keydown', function () { terakhirKetikPass = performance.now(); });
  pass.addEventListener('input', function (e) {
    if (reduksi || mati || sendiriPass) return;
    var j = e.inputType;
    if (!j || j === 'insertReplacementText' || j === 'insertFromYank' || j === 'insertFromPaste' || j === 'insertFromDrop') { hancurPass(); return; }
    terakhirInputPass = performance.now();
  });
  setInterval(function () {                        // cadangan: isi otomatis browser tanpa event input yang dikenali
    var v = pass.value;
    if (v === nilaiPantauPass) return;
    nilaiPantauPass = v;
    if (!v || sendiriPass || mati || reduksi) return;
    var t = performance.now();
    if (t - terakhirKetikPass > 700 && t - terakhirInputPass > 700) hancurPass();
  }, 150);
  pass.addEventListener('animationstart', function (e) { if (e.animationName === 'iseng-autofill') hancurPass(); });
  pass.addEventListener('change', function () {
    if (sendiriPass || performance.now() - terakhirKetikPass < 600) return;
    hancurPass();
  });

  /* ===== D8: hilang (password, terlalu lama diam) ===== */
  var pewaktuDiam = null, tersembunyi = false, tahanSampai = 0;
  var wrapPass = pembungkus(pass);

  /* Tangan kartun (SVG). kiriTangan=true: tangan kiri, jari menghadap ke kanan; false: dicerminkan untuk sisi kanan. */
  function buatTangan(kiriTangan) {
    var d = document.createElement('div');
    d.style.cssText = 'position:absolute;width:52px;height:44px;will-change:transform,opacity;';
    var kulit = 'fill="#F2C9A0" stroke="#B98558" stroke-width="1"';
    d.innerHTML = '<svg viewBox="0 0 52 44" width="52" height="44" style="display:block;overflow:visible;' + (kiriTangan ? '' : 'transform:scaleX(-1);') + '">' +
      '<rect x="-60" y="13" width="72" height="18" rx="7" fill="#0B7A7C"/>' +                       // lengan baju
      '<rect x="6" y="7" width="24" height="30" rx="9" ' + kulit + '/>' +                            // telapak
      '<rect x="22" y="8" width="24" height="7" rx="3.5" ' + kulit + '/>' +                          // empat jari menggenggam
      '<rect x="22" y="15.5" width="25" height="7" rx="3.5" ' + kulit + '/>' +
      '<rect x="22" y="23" width="25" height="7" rx="3.5" ' + kulit + '/>' +
      '<rect x="22" y="30.5" width="23" height="6.5" rx="3.2" ' + kulit + '/>' +
      '<rect x="10" y="2" width="22" height="9" rx="4.5" ' + kulit + '/></svg>';                     // jempol
    return d;
  }

  /* D8 (baru): kolom password didiamkan terlalu lama -> dua tangan datang dari kiri & kanan, menggenggam tepi kolom,
     menarik sampai kolom putus lurus di agak tengah (bukan pas tengah), tiap belahan terseret keluar,
     lalu isi yang sudah diinput jatuh ke bawah satu per satu (berurutan). Kolom lalu menghilang sampai ada gerakan/ketikan. */
  function tarikPutus() {
    var wrap = wrapPass; if (!wrap) return;
    sibuk = true;
    var r = wrap.getBoundingClientRect(), W = r.width, H = r.height;
    var potong = rnd(36, 41);                      // persen dari kiri: agak ke tengah, tidak pas tengah
    var D = 2200, TARIK = 1300;                    // durasi total belahan, saat kolom putus
    var box = document.createElement('div');
    box.className = 'iseng-tarik-pw'; box.setAttribute('aria-hidden', 'true');
    box.style.cssText = 'position:fixed;left:0;top:0;width:100%;height:100%;margin:0;padding:0;pointer-events:none;z-index:2147483000;';

    // patahan bergerigi seperti saat ketik cepat (dua belahan pas satu sama lain), titik sedikit diacak tiap kali
    var ta = potong + 4, ja = potong - rnd(4, 8), jb = potong + rnd(4, 8), jc = potong - rnd(4, 8), jd = potong + rnd(3, 6);
    var klip = ['polygon(0 0,' + ta + '% 0,' + ja + '% 20%,' + jb + '% 40%,' + jc + '% 60%,' + jd + '% 80%,' + ta + '% 100%,0 100%)',
                'polygon(' + ta + '% 0,100% 0,100% 100%,' + ta + '% 100%,' + jd + '% 80%,' + jc + '% 60%,' + jb + '% 40%,' + ja + '% 20%)'];
    var belahan = klip.map(function (kp) {
      var h = document.createElement('div');
      h.style.cssText = 'position:fixed;left:' + r.left + 'px;top:' + r.top + 'px;width:' + W + 'px;height:' + H + 'px;will-change:transform,opacity;' +
        'clip-path:' + kp + ';-webkit-clip-path:' + kp + ';filter:drop-shadow(0 6px 8px rgba(5,47,49,.25));';
      var k = klonGaya(wrap);
      k.style.cssText += ';position:absolute;left:0;top:0;width:' + W + 'px;height:' + H + 'px;margin:0;transform:none;opacity:1;';
      Array.prototype.forEach.call(k.querySelectorAll('input'), function (i) {   // isi dilepas jadi huruf terpisah
        i.style.color = 'transparent'; i.style.webkitTextFillColor = 'transparent'; i.style.caretColor = 'transparent'; i.style.textShadow = 'none';
      });
      h.appendChild(k); box.appendChild(h);
      return h;
    });

    // lintasan tarikan: [ms, besar geser (px), jarak awal tangan, easing]
    var mukaTangan = 70, geserSobek = 16;
    var P = [
      [0, 0, mukaTangan, 'cubic-bezier(.2,.8,.3,1)'], [450, 0, 0, 'linear'], [620, 0, 0, 'ease-in-out'],
      [850, 6, 0, 'ease-in-out'], [960, 3, 0, 'ease-in-out'], [1150, 12, 0, 'ease-in-out'],
      [1230, 9, 0, 'ease-in-out'], [TARIK, geserSobek, 0, 'cubic-bezier(.1,.9,.3,1)'],
      [1420, 36, 0, 'cubic-bezier(.4,0,.9,.6)'], [D, W * .5 + 90, 0, 'linear']
    ];
    var jatuhBelahan = Math.max(H * 5, 220);
    function bingkai(arah, tambahTangan) {
      return P.map(function (q) {
        var x = arah * (q[1] + (tambahTangan ? q[2] : 0)), y = 0, rot = 0;
        var op = tambahTangan ? (q[0] === 0 || q[0] === D ? 0 : 1) : (q[0] >= D ? 0 : 1);
        var ease = q[3];
        if (!tambahTangan && q[0] >= 1420) {          // setelah putus: belahan miring dan jatuh seperti patah saat ketik cepat
          if (q[0] === 1420) { x = arah * 30; y = 8; rot = arah * 7; ease = 'cubic-bezier(.6,0,.9,.5)'; }
          else { x = arah * (W * .3 + 40); y = jatuhBelahan; rot = arah * 30; }
        }
        return { transform: 'translate(' + x.toFixed(1) + 'px,' + y.toFixed(0) + 'px) rotate(' + rot + 'deg)', opacity: op, offset: q[0] / D, easing: ease };
      });
    }
    var opt = { duration: D, fill: 'both', easing: 'linear' };
    belahan[0].animate(bingkai(-1, false), opt);
    belahan[1].animate(bingkai(1, false), opt);

    // tangan kiri memegang tepi kiri kolom, tangan kanan tepi kanan; ikut tertarik keluar
    var cy = r.top + H / 2;
    var tKiri = buatTangan(true), tKanan = buatTangan(false);
    tKiri.style.left = (r.left - 52 + 24) + 'px'; tKanan.style.left = (r.right - 24) + 'px';
    tKiri.style.top = tKanan.style.top = (cy - 22) + 'px';
    box.appendChild(tKiri); box.appendChild(tKanan);
    tKiri.animate(bingkai(-1, true), opt);
    tKanan.animate(bingkai(1, true), opt);
    document.body.appendChild(box);

    // isi yang sudah diinput: dilepas dari kolom, jatuh satu per satu mulai saat kolom putus
    var cs = getComputedStyle(pass), cv = (tarikPutus.cv = tarikPutus.cv || document.createElement('canvas').getContext('2d'));
    cv.font = cs.fontWeight + ' ' + cs.fontSize + ' ' + cs.fontFamily;
    var nilai = pass.value, n = nilai.length, tampak = pass.type !== 'password';
    var pr = pass.getBoundingClientRect();
    var dasar = (pr.left - r.left) + parseFloat(cs.paddingLeft) - pass.scrollLeft;
    var kiriMaks = (pr.left - r.left) + pr.width, kiriMin = (pr.left - r.left);
    var fs = parseFloat(cs.fontSize) || 16;
    var langkahJatuh = n > 0 ? Math.min(140, 1700 / n) : 0;
    var akhir = D, i;
    for (i = 0; i < n; i++) {
      var teks = tampak ? nilai.slice(0, i) : new Array(i + 1).join('\u2022');
      var x = dasar + cv.measureText(teks).width;
      if (x > kiriMaks) break;
      if (x < kiriMin - 2) continue;
      var g = document.createElement('span');
      g.setAttribute('aria-hidden', 'true');
      g.textContent = tampak ? nilai.charAt(i) : '\u2022';
      g.style.cssText = 'position:fixed;left:' + (r.left + x).toFixed(1) + 'px;top:' + (cy - fs / 2).toFixed(1) + 'px;font:' + cv.font +
        ';line-height:1;white-space:pre;color:' + cs.color + ';will-change:transform,opacity;';
      box.appendChild(g);
      var arah = (x < W * potong / 100) ? -1 : 1;          // ikut belahan kiri atau kanan sampai kolom putus
      var ts = TARIK + 120 + i * langkahJatuh;               // giliran jatuh: berurutan dari huruf pertama
      var jatuhMs = rnd(750, 950);
      var jarak = Math.max(90, Math.min(window.innerHeight - cy - 24, 420)) + rnd(-10, 25);
      var drift = rnd(-14, 14), putar = rnd(-60, 60);
      var total = ts + jatuhMs;
      var kf = [];
      P.forEach(function (q) { if (q[0] <= TARIK) kf.push({ transform: 'translate(' + (arah * q[1]).toFixed(1) + 'px,0) rotate(0deg)', opacity: 1, offset: q[0] / (total + 160), easing: q[3] }); });
      kf.push({ transform: 'translate(' + (arah * geserSobek) + 'px,0) rotate(0deg)', opacity: 1, offset: ts / (total + 160), easing: 'cubic-bezier(.55,0,1,.45)' });
      kf.push({ transform: 'translate(' + (arah * geserSobek + drift).toFixed(1) + 'px,' + jarak.toFixed(0) + 'px) rotate(' + putar.toFixed(0) + 'deg)', opacity: 1, offset: total / (total + 160), easing: 'linear' });
      kf.push({ transform: 'translate(' + (arah * geserSobek + drift).toFixed(1) + 'px,' + jarak.toFixed(0) + 'px) rotate(' + putar.toFixed(0) + 'deg)', opacity: 1, offset: 1 });
      g.animate(kf, { duration: total + 160, fill: 'both', easing: 'linear' });
      akhir = Math.max(akhir, total + 160);
    }

    wrap.classList.add('iseng-patah-hilang');      // kolom asli disembunyikan, yang kelihatan hanya salinannya
    pass.readOnly = true;
    if (n) {
      sendiriPass = true; pass.value = '';
      try { pass.dispatchEvent(new Event('input', { bubbles: true })); } catch (e) {}
      sendiriPass = false; nilaiPantauPass = '';
    }

    setTimeout(function () {
      if (mati) { box.remove(); return; }           // huruf yang jatuh tetap tergeletak selama 2 detik
      setTimeout(function () {                      // dibersihkan bersamaan dengan kolom kembali normal
        try { box.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 250, fill: 'forwards' }); } catch (e) {}
        setTimeout(function () { box.remove(); }, 260);
      }, 1750);
      wrap.style.transition = 'none';              // langsung transparan, tanpa kedip
      wrap.classList.add('iseng-hilang');
      wrap.classList.remove('iseng-patah-hilang');
      void wrap.offsetWidth; wrap.style.transition = '';
      tersembunyi = true;
      tahanSampai = performance.now() + 2000;      // kolom hilang 2 detik, lalu otomatis normal lagi
      selesai();
      setTimeout(function () {
        if (mati) return;
        tahanSampai = 0;
        munculkan();
        pass.readOnly = false;
        try { pass.focus({ preventScroll: true }); } catch (e) { pass.focus(); }
      }, 2000);
    }, akhir + 80);
  }

  function mulaiDiam() {
    clearTimeout(pewaktuDiam);
    if (reduksi || mati) return;
    pewaktuDiam = setTimeout(function () {
      if (mati) return;
      if (sibuk) { mulaiDiam(); return; }         // sedang efek lain: tunda
      tarikPutus();
    }, CFG.diamMs);
  }

  function munculkan() {
    if (!tersembunyi || performance.now() < tahanSampai) return;
    tersembunyi = false;
    wrapPass.classList.remove('iseng-hilang');
    mainkan(wrapPass, 'iseng-muncul', 600);
    if (document.activeElement === pass) mulaiDiam();
  }

  pass.addEventListener('focus', mulaiDiam);
  pass.addEventListener('blur', function () { clearTimeout(pewaktuDiam); });
  pass.addEventListener('input', function () { if (tersembunyi) munculkan(); else if (document.activeElement === pass) mulaiDiam(); });
  pass.addEventListener('keydown', function () { if (tersembunyi) munculkan(); else if (!mati) mulaiDiam(); });
  wrapPass.addEventListener('pointermove', munculkan);
  wrapPass.addEventListener('pointerdown', munculkan);
  document.addEventListener('keydown', function () { if (!mati) munculkan(); });

  /* ===== D9: tombol Masuk, baru lolos di klik ke-5 ===== */
  // Tiap klik 1..9 memindahkan tombol: posisi tujuan (pecahan layar), skala, putaran, dan komentar.
  // rel = [dx, dy] dalam px dari tempat asal (untuk tipuan "hampir").
  var LANGKAH = [
    { fx: .90, fy: .10, sx: 1,    sy: 1,    r: 0 },
    { fx: .86, fy: .86, sx: .55,  sy: .55,  r: -6 },
    { fx: .78, fy: .62, sx: 1, sy: 1, r: 0, anim: 'kupu' },     // klik 3: patah dua, kepak seperti kupu-kupu
    { fx: .12, fy: .40, sx: 1, sy: 1, r: 0, anim: 'gunting' },  // klik 4: patah atas-bawah, menggunting
    { fx: .14, fy: .90, sx: 1, sy: 1, r: 0, anim: 'zigzag' },   // klik 5: patah bergerigi, jungkir balik lalu menyatu
    { fx: .50, fy: .07, sx: 1, sy: 1, r: 0, anim: 'orbit' },    // klik 6: dua belahan saling mengorbit
    { fx: .08, fy: .10, sx: 1, sy: 1, r: 0, anim: 'loncat' },    // klik 7: melompat berbusur, mendarat gepeng
    { fx: .92, fy: .50, sx: 1, sy: 1, r: 0, anim: 'teleport' },  // klik 8: mengecil lenyap, muncul di tempat baru
    { rel: [0, 80],     sx: .9,   sy: .9,   r: -4 }
  ];
  var klik = 0;
  tombol.classList.add('iseng-tombol');

  function kotakAsal() {            // posisi tombol tanpa transform (untuk menjaga tetap di dalam layar)
    var t = tombol.style.transform;
    tombol.style.transition = 'none'; tombol.style.transform = 'none';
    var r = tombol.getBoundingClientRect();
    tombol.style.transform = t; void tombol.offsetWidth; tombol.style.transition = '';
    return r;
  }

  function jepit(v, lo, hi) { return lo > hi ? (lo + hi) / 2 : Math.max(lo, Math.min(v, hi)); }

  var root = document.documentElement;
  var desktop = window.matchMedia ? window.matchMedia('(min-width: 992px)') : { matches: true };

  /* Area gerak = bagian panel login yang kelihatan:
     - desktop + banner kiri terbuka: separuh kanan saja (51,22% dari kiri, sama dengan CSS .auth-split)
     - banner ditutup / layar kecil: seluruh panel. Selalu dijepit ke dalam layar. */
  function areaGerak(tutup) {
    var W = window.innerWidth, H = window.innerHeight;
    var panel = document.querySelector('.auth-panel');
    var pr = panel ? panel.getBoundingClientRect() : { left: 0, top: 0, right: W, bottom: H, width: W };
    var kiri = pr.left;
    if (desktop.matches && !tutup) kiri = pr.left + pr.width * (1.05 / 2.05);
    return {
      aL: Math.max(kiri, 0) + 8, aR: Math.min(pr.right, W) - 8,
      aT: Math.max(pr.top, 0) + 8, aB: Math.min(pr.bottom, H) - 8
    };
  }

  /* ===== Klik 3-6: ukuran kembali normal, tombol patah jadi dua dan tiap belahan bergerak sendiri ===== */
  var batalPatah = null;                           // terisi selama animasi patah berjalan

  function ambilGeser(t) {
    var m = /translate\(\s*(-?[\d.]+)px,\s*(-?[\d.]+)px\)/.exec(t || '');
    return m ? [parseFloat(m[1]), parseFloat(m[2])] : [0, 0];
  }
  function T(x, y, r, sx, sy) {
    return 'translate(' + Math.round(x) + 'px, ' + Math.round(y) + 'px) rotate(' + r + 'deg) scale(' + sx + ', ' + sy + ')';
  }

  function klonTombol() {                          // salinan tombol yang tampilannya sama persis
    var cs = getComputedStyle(tombol), k = tombol.cloneNode(true), i;
    k.removeAttribute('id'); k.removeAttribute('name'); k.type = 'button'; k.tabIndex = -1;
    k.setAttribute('aria-hidden', 'true');
    k.classList.remove('iseng-tombol', 'iseng-goyang');
    for (i = 0; i < cs.length; i++) k.style.setProperty(cs[i], cs.getPropertyValue(cs[i]));
    k.style.cssText += ';position:absolute;left:0;top:0;width:100%;height:100%;margin:0;transform:none;transition:none;' +
      'animation:none;visibility:visible;opacity:1;pointer-events:none;clip-path:none;';
    return k;
  }

  function rencana(jenis, W, H, awal, akhir, mx, my, dx, dy) {
    var A = [], B = [], i, t, N, e = 'ease-in-out';
    var box = [{ transform: awal, easing: e }, { transform: T(mx, my, 0, 1.08, 1.08), offset: .5, easing: e }, { transform: akhir }];
    if (jenis === 'kupu') {                        // kiri naik, kanan turun seperti puzzle geser, lalu kembali rapat
      var ey = 'cubic-bezier(.45,0,.2,1)', gy = Math.max(H * .9, 30);
      A = [{ transform: 'translateY(0)', easing: ey }, { transform: 'translateY(' + (-gy).toFixed(0) + 'px)', offset: .4, easing: ey },
           { transform: 'translateY(' + (-gy).toFixed(0) + 'px)', offset: .6, easing: ey }, { transform: 'translateY(0)' }];
      B = [{ transform: 'translateY(0)', easing: ey }, { transform: 'translateY(' + gy.toFixed(0) + 'px)', offset: .4, easing: ey },
           { transform: 'translateY(' + gy.toFixed(0) + 'px)', offset: .6, easing: ey }, { transform: 'translateY(0)' }];
      box = [{ transform: awal, easing: e }, { transform: T(mx, my - 40, 0, 1.04, 1.04), offset: .5, easing: e }, { transform: akhir }];
      return { clip: ['inset(0 50% 0 0)', 'inset(0 0 0 50%)'], dur: 1100, box: box, A: A, B: B };
    }
    if (jenis === 'gunting') {                     // atas-bawah, tiap belahan menipis ke tengah bergantian seperti kartu dibalik
      var ef = 'ease-in-out';
      A = [{ transform: 'scaleX(1)', offset: 0, easing: ef }, { transform: 'scaleX(.02)', offset: .3, easing: ef },
           { transform: 'scaleX(1)', offset: .6 }, { transform: 'scaleX(1)', offset: 1 }];
      B = [{ transform: 'scaleX(1)', offset: 0 }, { transform: 'scaleX(1)', offset: .25, easing: ef }, { transform: 'scaleX(.02)', offset: .55, easing: ef },
           { transform: 'scaleX(1)', offset: .85 }, { transform: 'scaleX(1)', offset: 1 }];
      return { clip: ['inset(0 0 50% 0)', 'inset(50% 0 0 0)'], dur: 1200, box: box, A: A, B: B };
    }
    if (jenis === 'zigzag') {                      // patahan bergerigi: menarik pelan ke kiri-kanan, lalu menutup dengan pantulan kecil
      A = [
        { transform: 'translate(0,0) rotate(0deg)', offset: 0, easing: 'cubic-bezier(.2,.7,.3,1)' },
        { transform: 'translate(' + (-.2 * W) + 'px,-6px) rotate(-5deg)', offset: .4, easing: 'ease-in-out' },
        { transform: 'translate(' + (-.2 * W) + 'px,-6px) rotate(-5deg)', offset: .6, easing: 'cubic-bezier(.6,0,.9,.5)' },
        { transform: 'translate(' + (.02 * W) + 'px,0) rotate(1deg)', offset: .86, easing: 'ease-out' },
        { transform: 'translate(0,0) rotate(0deg)', offset: 1 }
      ];
      B = [
        { transform: 'translate(0,0) rotate(0deg)', offset: 0, easing: 'cubic-bezier(.2,.7,.3,1)' },
        { transform: 'translate(' + (.2 * W) + 'px,6px) rotate(5deg)', offset: .4, easing: 'ease-in-out' },
        { transform: 'translate(' + (.2 * W) + 'px,6px) rotate(5deg)', offset: .6, easing: 'cubic-bezier(.6,0,.9,.5)' },
        { transform: 'translate(' + (-.02 * W) + 'px,0) rotate(-1deg)', offset: .86, easing: 'ease-out' },
        { transform: 'translate(0,0) rotate(0deg)', offset: 1 }
      ];
      box = [{ transform: awal, easing: 'ease-in-out' }, { transform: T(mx, my, 0, 1.04, 1.04), offset: .5, easing: 'ease-in-out' }, { transform: akhir }];
      var Z = ['polygon(0 0,56% 0,46% 22%,58% 44%,44% 66%,56% 100%,0 100%)',
               'polygon(56% 0,100% 0,100% 100%,56% 100%,44% 66%,58% 44%,46% 22%)'];
      return { clip: Z, dur: 1300, box: box, A: A, B: B };
    }
    if (jenis === 'loncat' || jenis === 'teleport') {
      var s0 = ambilGeser(awal), I = [{ transform: 'none' }, { transform: 'none' }], ez = 'ease-in-out';
      if (jenis === 'loncat') {
        var atas = Math.min(s0[1], dy) - 130;
        box = [{ transform: awal, offset: 0, easing: 'ease-out' },
               { transform: T(mx, atas, 0, .92, 1.12), offset: .5, easing: 'ease-in' },
               { transform: T(dx, dy, 0, 1.18, .82), offset: .82, easing: 'ease-out' },
               { transform: T(dx, dy, 0, .96, 1.05), offset: .92, easing: ez },
               { transform: akhir, offset: 1 }];
        return { clip: ['inset(0 50% 0 0)', 'inset(0 0 0 50%)'], dur: 900, box: box, A: I, B: I };
      }
      box = [{ transform: awal, offset: 0, easing: 'ease-in' },
             { transform: T(s0[0], s0[1], 0, .02, .02), offset: .38, easing: 'linear' },
             { transform: T(dx, dy, 0, .02, .02), offset: .45, easing: 'ease-out' },
             { transform: T(dx, dy, 0, 1.12, 1.12), offset: .8, easing: ez },
             { transform: akhir, offset: 1 }];
      return { clip: ['inset(0 50% 0 0)', 'inset(0 0 0 50%)'], dur: 900, box: box, A: I, B: I };
    }
    // orbit: dua belahan berputar saling mengelilingi lalu bergabung lagi
    N = 24;
    var Rx = W * .45, Ry = Math.max(H * 1.6, 70);
    for (i = 0; i <= N; i++) {
      t = i / N;
      var env = Math.sin(Math.PI * t), th = 4 * Math.PI * t;
      A.push({ transform: 'translate(' + (Rx * env * Math.cos(th)).toFixed(1) + 'px,' + (Ry * env * Math.sin(th)).toFixed(1) + 'px) rotate(' + (720 * t).toFixed(1) + 'deg)' });
      B.push({ transform: 'translate(' + (Rx * env * Math.cos(th + Math.PI)).toFixed(1) + 'px,' + (Ry * env * Math.sin(th + Math.PI)).toFixed(1) + 'px) rotate(' + (-720 * t).toFixed(1) + 'deg)' });
    }
    return { clip: ['inset(0 50% 0 0)', 'inset(0 0 0 50%)'], dur: 1700, box: box, A: A, B: B };
  }

  function patahTombol(jenis, dx, dy, r0) {
    if (batalPatah) batalPatah();
    if (batalRoket) batalRoket();
    var awal = tombol.style.transform;
    if (!awal || awal === 'none') awal = T(0, 0, 0, 1, 1);
    var s0 = ambilGeser(awal), akhir = T(dx, dy, 0, 1, 1);
    var rc = rencana(jenis, r0.width, r0.height, awal, akhir, (s0[0] + dx) / 2, (s0[1] + dy) / 2, dx, dy);

    var box = document.createElement('div');
    box.className = 'iseng-patah'; box.setAttribute('aria-hidden', 'true');
    box.style.cssText = 'position:fixed;left:' + r0.left + 'px;top:' + r0.top + 'px;width:' + r0.width + 'px;height:' + r0.height +
      'px;margin:0;padding:0;pointer-events:none;z-index:2147483000;transform-origin:50% 50%;will-change:transform;' +
      'filter:drop-shadow(0 8px 10px rgba(5,47,49,.28));transform:' + awal + ';';
    var sisi = rc.clip.map(function (klip) {
      var h = document.createElement('div');
      h.style.cssText = 'position:absolute;left:0;top:0;width:100%;height:100%;transform-origin:50% 50%;will-change:transform;' +
        'clip-path:' + klip + ';-webkit-clip-path:' + klip + ';';
      h.appendChild(klonTombol()); box.appendChild(h);
      return h;
    });
    document.body.appendChild(box);
    tombol.style.visibility = 'hidden';

    var daftar = [], beres = false;
    function tutup() {
      if (beres) return; beres = true; batalPatah = null;
      daftar.forEach(function (a) { try { a.cancel(); } catch (e) {} });
      box.remove();
      tombol.style.transition = 'none'; tombol.style.transform = akhir; tombol.style.visibility = '';
      void tombol.offsetWidth; tombol.style.transition = '';
    }
    batalPatah = tutup;
    var opt = { duration: rc.dur, fill: 'both', easing: 'linear' };
    var aBox = box.animate(rc.box, opt);
    daftar.push(aBox, sisi[0].animate(rc.A, opt), sisi[1].animate(rc.B, opt));
    aBox.onfinish = tutup;
    setTimeout(tutup, rc.dur + 300);
  }

  /* opsi.tutup : keadaan banner yang dituju (bawaan: keadaan sekarang)
     opsi.geser : selisih px tempat asal tombol (form ikut bergeser saat banner dibuka/ditutup) */
  function pindahTombol(n, opsi) {
    var L = LANGKAH[(n - 1) % LANGKAH.length];
    if (reduksi) return;                           // tanpa gerak: hanya hitungan
    opsi = opsi || {};
    if (opsi.instan && batalPatah) batalPatah();
    var tutup = opsi.tutup !== undefined ? opsi.tutup : root.classList.contains('auth-hero-closed');
    var r0 = kotakAsal(), dx, dy;
    var r = { left: r0.left + (opsi.geser || 0), top: r0.top, width: r0.width, height: r0.height };
    var A = areaGerak(tutup), aL = A.aL, aR = A.aR, aT = A.aT, aB = A.aB;
    if (L.rel) { dx = L.rel[0]; dy = L.rel[1]; }   // tipuan dekat tempat asal
    else {
      var tegak = Math.abs(L.r % 180) === 90;      // diputar 90 derajat: lebar dan tinggi tertukar
      var hw = (tegak ? r.height * Math.abs(L.sy) : r.width * Math.abs(L.sx)) / 2;
      var hh = (tegak ? r.width * Math.abs(L.sx) : r.height * Math.abs(L.sy)) / 2;
      var tx = jepit(aL + L.fx * (aR - aL), aL + hw, aR - hw), ty = jepit(aT + L.fy * (aB - aT), aT + hh, aB - hh);
      dx = tx - (r.left + r.width / 2); dy = ty - (r.top + r.height / 2);
    }
    if (L.anim && !opsi.instan) patahTombol(L.anim, dx, dy, r0);
    else tombol.style.transform = 'translate(' + Math.round(dx) + 'px, ' + Math.round(dy) + 'px) rotate(' + L.r + 'deg) scale(' + L.sx + ', ' + L.sy + ')';
    if (n === CFG.percobaan - 1) {                 // setelah klik ke-9: tanda "sekali lagi"
      setTimeout(function () { if (!mati) mainkan(tombol, 'iseng-goyang', 800); }, 520);
    }
  }

  /* Tombol ikut pindah saat banner kiri dibuka/ditutup atau ukuran layar berubah.
     Pendengar fase tangkap: berjalan sebelum skrip layout mengganti kelas, jadi posisi lama masih terbaca. */
  function sedangPindah() { return !mati && !reduksi && klik >= 1 && klik < CFG.percobaan; }

  document.addEventListener('click', function (e) {
    if (!sedangPindah() || !e.target.closest || !e.target.closest('#auth-hero-toggle')) return;
    var tutup = !root.classList.contains('auth-hero-closed');       // keadaan sesudah diklik
    var split = document.querySelector('.auth-split'), geser = 0;
    if (desktop.matches && split) geser = (tutup ? -1 : 1) * 0.2561 * split.getBoundingClientRect().width; // 25,61% lebar halaman
    pindahTombol(klik, { tutup: tutup, geser: geser, instan: true });
  }, true);

  var pewaktuUkur = null;
  window.addEventListener('resize', function () {
    if (!sedangPindah()) return;
    clearTimeout(pewaktuUkur);
    pewaktuUkur = setTimeout(function () { if (sedangPindah()) pindahTombol(klik, { instan: true }); }, 150);
  });

  form.addEventListener('submit', function (e) {
    if (mati) return;
    if (batalPatah) { e.preventDefault(); return; }   // tombol sedang patah: abaikan
    // Email atau password masih kosong: langsung kirim ke server supaya pesan validasinya tampil
    // ("Email wajib diisi." / "Password wajib diisi."). Tombol tidak kabur dan tidak dihitung sebagai klik.
    if (kosongIsi(email) || kosongIsi(pass)) return;
    klik++;
    if (klik < CFG.percobaan) {
      e.preventDefault();
      pindahTombol(klik);
    } else {
      tombol.style.transform = 'none';             // klik ke-5: form dikirim seperti biasa
    }
  });

  /* ===== G1: kolom email DAN password masih kosong lalu klik Masuk ->
     semua elemen halaman login pecah berhamburan, roket menghantam dari pojok kanan atas, halaman jadi gosong, lalu pulih. ===== */
  var batalRoket = null, sedangRoket = false;
  var SVG_ROKET = '<svg viewBox="-4 0 44 105" width="44" height="105">' +
    '<g class="api"><path d="M12 66 Q18 108 24 66 Z" fill="#FFB020"/><path d="M14.5 66 Q18 92 21.5 66 Z" fill="#FF5A1F"/></g>' +
    '<path d="M8 50 L-3 72 L8 64 Z" fill="#E5484D" stroke="#8E2A2E" stroke-width="1"/><path d="M28 50 L39 72 L28 64 Z" fill="#E5484D" stroke="#8E2A2E" stroke-width="1"/>' +
    '<path d="M18 2 C28 18 30 40 28 62 L8 62 C6 40 8 18 18 2 Z" fill="#F4F6F8" stroke="#8C99A3" stroke-width="1"/>' +
    '<path d="M18 2 C23 9 26 15 27 22 L9 22 C10 15 13 9 18 2 Z" fill="#E5484D"/>' +
    '<circle cx="18" cy="38" r="5.5" fill="#5BC0EB" stroke="#4A5B66" stroke-width="1.5"/>' +
    '<rect x="12" y="62" width="12" height="5" rx="1.5" fill="#55606B"/></svg>';

  function kosongIsi(el) { return !el.value || !el.value.trim(); }

  tombol.addEventListener('click', function (e) {
    if (reduksi || mati || sibuk || sedangRoket) return;
    if (!kosongIsi(email) || !kosongIsi(pass)) return;   // hanya bila dua-duanya kosong
    e.preventDefault(); e.stopImmediatePropagation();
    roketGosong();
  }, true);

  function roketGosong() {
    sibuk = true; sedangRoket = true;
    var W = window.innerWidth, H = window.innerHeight;
    var tms = [], raf = 0, beres = false;
    function tunggu(fn, ms) { tms.push(setTimeout(fn, ms)); }
    function jp(v, a, b) { return Math.max(a, Math.min(b, v)); }
    try { if (document.activeElement && document.activeElement.blur) document.activeElement.blur(); } catch (e) {}
    email.readOnly = true; pass.readOnly = true;

    var panel = document.querySelector('.auth-panel') || form.closest('.auth-box') || form.parentElement || document.body;
    var fr = form.getBoundingClientRect();
    var ocx = fr.left + fr.width / 2, ocy = fr.top + fr.height / 2;

    /* --- pilih elemen yang akan pecah --- */
    var pilih = [];
    Array.prototype.forEach.call(panel.querySelectorAll('.auth-input, button, a, label, h1, h2, h3, h4, h5, h6, p, small, img, svg, .form-check, .alert'), function (el) {
      for (var j = 0; j < pilih.length; j++) if (pilih[j].contains(el)) return;
      var r = el.getBoundingClientRect();
      if (r.width < 8 || r.height < 8 || r.bottom < 0 || r.top > H || r.right < 0 || r.left > W) return;
      var cs = getComputedStyle(el);
      if (cs.visibility === 'hidden' || cs.display === 'none' || +cs.opacity === 0) return;
      pilih.push(el);
    });
    var adaTombol = pilih.some(function (el) { return el === tombol || el.contains(tombol); });
    if (!adaTombol) pilih.push(tombol);
    if (pilih.length > 30) pilih.length = 30;

    var layer = document.createElement('div');
    layer.className = 'iseng-roket-lapis'; layer.setAttribute('aria-hidden', 'true');
    var serp = document.createElement('div');
    serp.style.cssText = 'position:absolute;left:0;top:0;width:100%;height:100%;';
    layer.appendChild(serp);

    /* --- tahap 1: tiap elemen dipecah jadi serpihan segitiga lalu berhamburan ke seluruh halaman --- */
    var asli = [], total = 0;
    pilih.forEach(function (el) {
      var r = el.getBoundingClientRect(), w = r.width, h = r.height;
      var base = klonGaya(el);
      base.style.cssText += ';position:absolute;left:0;top:0;width:' + w + 'px;height:' + h + 'px;margin:0;transform:none;opacity:1;visibility:visible;';
      var cols = jp(Math.round(w / 60), 2, 7), rows = jp(Math.round(h / 36), 1, 3);
      if (total + cols * rows * 2 > 280) { cols = 2; rows = 1; }
      var cw = w / cols, ch = h / rows, V = [], i, j;
      for (j = 0; j <= rows; j++) {
        V[j] = [];
        for (i = 0; i <= cols; i++) {
          var vx = i * cw, vy = j * ch;
          if (i > 0 && i < cols) vx += rnd(-.32, .32) * cw;
          if (j > 0 && j < rows) vy += rnd(-.32, .32) * ch;
          V[j][i] = [vx, vy];
        }
      }
      function serpih(t) {
        var pts = t.map(function (p) { return p[0].toFixed(1) + 'px ' + p[1].toFixed(1) + 'px'; }).join(',');
        var cx = (t[0][0] + t[1][0] + t[2][0]) / 3, cy = (t[0][1] + t[1][1] + t[2][1]) / 3;
        var s = document.createElement('div');
        s.style.cssText = 'position:absolute;left:' + r.left + 'px;top:' + r.top + 'px;width:' + w + 'px;height:' + h + 'px;' +
          'clip-path:polygon(' + pts + ');-webkit-clip-path:polygon(' + pts + ');transform-origin:' + cx.toFixed(1) + 'px ' + cy.toFixed(1) + 'px;will-change:transform;';
        s.appendChild(base.cloneNode(true));
        serp.appendChild(s);
        var gx = r.left + cx, gy = r.top + cy;
        var sudut = Math.atan2(gy - ocy, gx - ocx) + rnd(-.9, .9), jarak = rnd(140, 560);
        var tx = jp(gx + Math.cos(sudut) * jarak, 24, W - 24) - gx;
        var ty = jp(gy + Math.sin(sudut) * jarak + rnd(0, 120), 24, H - 24) - gy;
        var rot = rnd(-540, 540), naik = rnd(30, 90);
        s.animate([
          { transform: 'translate(0,0) rotate(0deg)', offset: 0, easing: 'cubic-bezier(.15,.8,.3,1)' },
          { transform: 'translate(' + (tx * .75).toFixed(0) + 'px,' + (ty * .75 - naik).toFixed(0) + 'px) rotate(' + (rot * .6).toFixed(0) + 'deg)', offset: .4, easing: 'cubic-bezier(.5,0,.9,.6)' },
          { transform: 'translate(' + tx.toFixed(0) + 'px,' + ty.toFixed(0) + 'px) rotate(' + rot.toFixed(0) + 'deg)', offset: 1 }
        ], { duration: 1150, delay: rnd(0, 220), fill: 'both' });
        total++;
      }
      for (j = 0; j < rows; j++) for (i = 0; i < cols; i++) {
        var a = V[j][i], b = V[j][i + 1], c = V[j + 1][i + 1], d = V[j + 1][i];
        (Math.random() < .5 ? [[a, b, c], [a, c, d]] : [[a, b, d], [b, c, d]]).forEach(serpih);
      }
      asli.push({ el: el, v: el.style.visibility });
    });
    asli.forEach(function (o) { o.el.style.visibility = 'hidden'; });   // asli disembunyikan, yang kelihatan serpihannya
    document.body.appendChild(layer);

    function bersihkan(normal) {
      if (beres) return; beres = true;
      tms.forEach(clearTimeout); cancelAnimationFrame(raf);
      asli.forEach(function (o) { o.el.style.visibility = o.v; });
      layer.remove();
      email.readOnly = false; pass.readOnly = false;
      sedangRoket = false; batalRoket = null;
      if (normal) { selesai(); try { email.focus({ preventScroll: true }); } catch (e) {} } else sibuk = false;
      // Halaman sudah pulih dan dua kolom masih kosong: kirim ke server supaya kedua pesan validasi tampil.
      if (normal && !mati) form.submit();
    }
    batalRoket = function () { bersihkan(false); };

    /* --- tahap 2: roket meluncur dari pojok kanan atas ke tengah halaman login --- */
    var T_ROKET = 1550, D_ROKET = 1000, BAKAR_MS = 1400, TAHAN_MS = 2400;
    var mulai = { x: W + 90, y: -110 };
    var px = jp(ocx, W * .2, W * .8), py = jp(ocy, H * .25, H * .8);
    var vx = px - mulai.x, vy = py - mulai.y, len = Math.hypot(vx, vy), ux = vx / len, uy = vy / len;
    var derajat = Math.atan2(vy, vx) * 180 / Math.PI + 90;
    var rok = document.createElement('div');
    rok.className = 'iseng-roket'; rok.innerHTML = SVG_ROKET; rok.style.visibility = 'hidden';
    rok.style.transform = 'translate(' + mulai.x + 'px,' + mulai.y + 'px) rotate(' + derajat.toFixed(1) + 'deg)';
    layer.appendChild(rok);

    function asap(x, y) {
      var api = Math.random() < .5, dd = api ? rnd(8, 14) : rnd(14, 24);
      var p = document.createElement('div'); p.className = 'iseng-puff';
      p.style.cssText = 'left:' + (x - dd / 2).toFixed(1) + 'px;top:' + (y - dd / 2).toFixed(1) + 'px;width:' + dd.toFixed(1) + 'px;height:' + dd.toFixed(1) + 'px;background:' +
        (api ? 'radial-gradient(circle,#fff3b0,#ff8a1f 60%,rgba(255,80,0,0))' : 'radial-gradient(circle,rgba(190,190,190,.85),rgba(120,120,120,.5) 60%,rgba(120,120,120,0))') + ';';
      layer.appendChild(p);
      var an = p.animate([{ transform: 'scale(.6)', opacity: .95 }, { transform: 'scale(' + (api ? 2.2 : 3.6) + ')', opacity: 0 }], { duration: api ? 400 : 850, easing: 'ease-out', fill: 'forwards' });
      an.onfinish = function () { p.remove(); };
    }

    var t0 = 0, lastPuff = 0;
    function langkah(now) {
      if (beres) return;
      var t = jp((now - t0) / D_ROKET, 0, 1), e = t * t;
      var x = mulai.x + vx * e, y = mulai.y + vy * e;
      rok.style.transform = 'translate(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px) rotate(' + derajat.toFixed(1) + 'deg)';
      if (now - lastPuff > 26) { lastPuff = now; asap(x - ux * 46, y - uy * 46); }
      if (t < 1) raf = requestAnimationFrame(langkah); else tabrak();
    }
    tunggu(function () { rok.style.visibility = ''; t0 = performance.now(); raf = requestAnimationFrame(langkah); }, T_ROKET);

    /* --- tahap 3: tabrakan -> kilat, gelombang kejut, serpihan hangus, halaman gosong menyebar dari titik tabrak --- */
    function tabrak() {
      if (beres) return;
      rok.remove();
      var R = Math.hypot(Math.max(px, W - px), Math.max(py, H - py)) + 40;
      function div(css) { var d = document.createElement('div'); d.style.cssText = css; layer.appendChild(d); return d; }

      serp.style.transition = 'filter .9s ease'; serp.style.filter = 'brightness(.12) sepia(.6)';
      serp.animate([{ transform: 'translate(0,0)' }, { transform: 'translate(-9px,6px)' }, { transform: 'translate(8px,-7px)' }, { transform: 'translate(-6px,-4px)' }, { transform: 'translate(4px,3px)' }, { transform: 'translate(0,0)' }], { duration: 480 });

      var gos = div('position:absolute;left:0;top:0;width:100%;height:100%;');
      gos.className = 'iseng-gosong';
      gos.style.setProperty('--px', px + 'px'); gos.style.setProperty('--py', py + 'px');
      gos.animate([{ clipPath: 'circle(0px at ' + px + 'px ' + py + 'px)' }, { clipPath: 'circle(' + R + 'px at ' + px + 'px ' + py + 'px)' }], { duration: BAKAR_MS, easing: 'cubic-bezier(.2,.7,.35,1)', fill: 'forwards' });

      var kilat = div('position:absolute;left:0;top:0;width:100%;height:100%;background:radial-gradient(circle at ' + px + 'px ' + py + 'px,#fff 0,#ffe2a0 14%,rgba(255,130,30,.75) 38%,rgba(255,80,0,0) 70%);');
      kilat.animate([{ opacity: 0 }, { opacity: 1, offset: .15 }, { opacity: 0 }], { duration: 650 }).onfinish = function () { kilat.remove(); };
      var cincin = div('left:' + (px - 20) + 'px;top:' + (py - 20) + 'px;width:40px;height:40px;position:absolute;box-sizing:border-box;border-radius:50%;border:6px solid rgba(255,200,110,.95);box-shadow:0 0 24px 6px rgba(255,140,30,.8);');
      cincin.animate([{ transform: 'scale(.2)', opacity: 1 }, { transform: 'scale(' + (R / 20).toFixed(1) + ')', opacity: 0 }], { duration: 900, easing: 'cubic-bezier(.2,.7,.3,1)' }).onfinish = function () { cincin.remove(); };

      var k, ang, rad, ex, ey, tunda, el2;
      for (k = 0; k < 40; k++) {                   // bara api beterbangan
        ang = rnd(0, 6.283); rad = Math.sqrt(Math.random()) * R * .8;
        ex = px + Math.cos(ang) * rad; ey = py + Math.sin(ang) * rad;
        if (ex < 0 || ex > W || ey < 0 || ey > H) continue;
        tunda = rad / R * BAKAR_MS; var ds = rnd(3, 6);
        el2 = div('position:absolute;left:' + ex.toFixed(0) + 'px;top:' + ey.toFixed(0) + 'px;width:' + ds.toFixed(1) + 'px;height:' + ds.toFixed(1) + 'px;border-radius:50%;background:#FF9A2E;box-shadow:0 0 8px 2px rgba(255,120,20,.9);opacity:0;');
        el2.animate([{ transform: 'translate(0,0)', opacity: 0 }, { opacity: 1, offset: .2 }, { transform: 'translate(' + rnd(-40, 40).toFixed(0) + 'px,' + (-rnd(80, 260)).toFixed(0) + 'px)', opacity: 0 }], { duration: rnd(1400, 2600), delay: tunda, fill: 'both' });
      }
      for (k = 0; k < 8; k++) {                    // asap tebal naik
        ang = rnd(0, 6.283); rad = Math.sqrt(Math.random()) * R * .5;
        ex = px + Math.cos(ang) * rad; ey = py + Math.sin(ang) * rad; tunda = rad / R * BAKAR_MS;
        var db = rnd(120, 220);
        el2 = div('position:absolute;left:' + (ex - db / 2).toFixed(0) + 'px;top:' + (ey - db / 2).toFixed(0) + 'px;width:' + db.toFixed(0) + 'px;height:' + db.toFixed(0) + 'px;border-radius:50%;background:radial-gradient(circle,rgba(40,40,40,.6),rgba(40,40,40,0) 70%);opacity:0;');
        el2.animate([{ transform: 'translateY(0) scale(1)', opacity: 0 }, { opacity: .85, offset: .3 }, { transform: 'translateY(' + (-rnd(120, 300)).toFixed(0) + 'px) scale(1.8)', opacity: 0 }], { duration: 2400, delay: tunda, fill: 'both' });
      }

      tunggu(function () {                         // sudah gosong cukup lama -> halaman pulih
        gos.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 1000, fill: 'forwards' });
        serp.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 800, fill: 'forwards' });
        asli.forEach(function (o) {
          o.el.style.visibility = o.v;
          try { o.el.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 800 }); } catch (e) {}
        });
        tunggu(function () { bersihkan(true); }, 1100);
      }, BAKAR_MS + TAHAN_MS);
    }
  }

  /* ===== D10: tombol "Kembali normal" (pojok kanan bawah), dimunculkan dengan tombol Ctrl ===== */
  var reset = document.createElement('button');
  reset.type = 'button'; reset.id = 'iseng-reset'; reset.className = 'btn iseng-reset';
  reset.setAttribute('aria-hidden', 'true'); reset.tabIndex = -1;
  reset.innerHTML = '<i class="ti ti-rotate" aria-hidden="true"></i>Kembali normal';
  document.body.appendChild(reset);

  var pewaktuReset = null;
  function sembunyikanReset() {
    reset.classList.remove('tampil'); reset.setAttribute('aria-hidden', 'true'); reset.tabIndex = -1;
  }
  function tampilkanReset() {
    reset.classList.add('tampil'); reset.removeAttribute('aria-hidden'); reset.tabIndex = 0;
    clearTimeout(pewaktuReset);
    pewaktuReset = setTimeout(function () {
      if (!reset.matches(':hover') && document.activeElement !== reset) sembunyikanReset();
    }, 6000);
  }

  document.addEventListener('keydown', function (e) {
    if (mati || e.key !== 'Control' || e.repeat || e.shiftKey || e.altKey || e.metaKey) return;
    tampilkanReset();
  });

  function toast(teks) {
    var t = document.createElement('div');
    t.className = 'iseng-toast'; t.setAttribute('role', 'status'); t.textContent = teks;
    document.body.appendChild(t);
    setTimeout(function () { t.classList.add('keluar'); }, 2200);
    setTimeout(function () { t.remove(); }, 2700);
  }

  reset.addEventListener('click', function () {
    try { localStorage.setItem(KEY, 'off'); } catch (e) {}
    mati = true;
    clearTimeout(pewaktuDiam); clearTimeout(pewaktuReset);
    document.querySelectorAll('.iseng-serpihan, .iseng-patah-pw, .iseng-tarik-pw').forEach(function (el) { el.remove(); });
    document.querySelectorAll('.auth-input').forEach(function (w) {
      ['iseng-pecah', 'iseng-geser', 'iseng-hilang', 'iseng-menyatu', 'iseng-muncul', 'iseng-patah-hilang', 'iseng-huruf-aktif', 'iseng-email-hapus', 'iseng-email-hilang', 'iseng-email-lenyap', 'iseng-cermin'].forEach(function (k) { w.classList.remove(k); });
    });
    pass.readOnly = false; email.readOnly = false;
    if (batalSedotEmail) batalSedotEmail();
    if (batalTali) batalTali();
    clearTimeout(pewaktuDiamEmail);
    document.querySelectorAll('.iseng-huruf-email, .iseng-huruf-pw, .iseng-gelap, .iseng-huruf-sedot, .iseng-lubang, .iseng-banting, .iseng-serpih-email, .iseng-benturan, .iseng-tali-box, .iseng-huruf-tarik, .iseng-bola-pw').forEach(function (el) { el.remove(); });
    if (membuka) { membuka = false; pass.type = 'password'; }
    document.querySelectorAll('.iseng-huruf').forEach(function (el) { el.remove(); });
    if (batalPatah) batalPatah();
    tombol.style.visibility = '';
    tombol.style.transform = 'none';
    tombol.classList.remove('iseng-tombol', 'iseng-goyang');
    sembunyikanReset();
    setTimeout(function () { reset.remove(); }, 400);
    toast('Mode normal aktif');
  });
})();
