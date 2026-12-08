<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script>
    /* Terapkan tema (terang/gelap) sebelum halaman digambar agar tidak berkedip */
    try { document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') === 'dark' ? 'dark' : 'light'); } catch (e) {}
    /* Panel kiri: ingat apakah terakhir ditutup */
    try { if (localStorage.getItem('klinik.auth.hero') === 'closed') document.documentElement.classList.add('auth-hero-closed'); } catch (e) {}
  </script>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Masuk') | Klinik Sehat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.7.5/dist/css/tabler.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.34.0/dist/tabler-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/klinik.css') . '?v=' . filemtime(public_path('css/klinik.css')) }}">
  @stack('styles')
</head>
<body>
  <div class="auth-split">
    <section class="auth-hero" id="auth-hero">
      <div class="hero-inner">
        <a href="{{ url('/') }}" class="auth-brand">
          @include('partials.brand-mark')
          <span class="brand-name">Klinik Sehat</span>
        </a>

        <div class="hero-body">
          <h1>Pendaftaran, pemeriksaan, dan resep dalam satu alur.</h1>
          <p>Admin, dokter, dan pasien bekerja dari data yang sama, jadi antrian dan rekam medis selalu terbaru.</p>
          <ul class="hero-roles">
            <li>
              <span class="role-icon"><i class="ti ti-settings"></i></span>
              <div><strong>Admin</strong> mengelola data pasien, dokter, jadwal praktik, dan stok obat.</div>
            </li>
            <li>
              <span class="role-icon"><i class="ti ti-stethoscope"></i></span>
              <div><strong>Dokter</strong> memeriksa pasien, mengisi rekam medis, dan menulis resep.</div>
            </li>
            <li>
              <span class="role-icon"><i class="ti ti-user"></i></span>
              <div><strong>Pasien</strong> mendaftar kunjungan dan melihat riwayat pemeriksaan sendiri.</div>
            </li>
          </ul>
        </div>

        <svg class="hero-ecg" viewBox="0 0 640 120" aria-hidden="true">
          <path pathLength="1" d="M0 78 H150 L170 78 L182 62 L196 78 H250 L262 90 L284 14 L308 106 L322 66 L334 78 H420 C440 48 470 48 490 78 H640"/>
        </svg>
      </div>
    </section>

    <main class="auth-panel">
      <div class="auth-top">
        <button type="button" class="auth-hero-toggle" id="auth-hero-toggle" aria-controls="auth-hero" aria-expanded="true"
                aria-label="Tutup panel kiri" title="Tutup panel kiri">
          <i class="ti ti-layout-sidebar-left-collapse ico-open" aria-hidden="true"></i>
          <i class="ti ti-layout-sidebar-left-expand ico-closed" aria-hidden="true"></i>
        </button>
        <a href="{{ url('/') }}" class="auth-top-brand">
          @include('partials.brand-mark')
          <span class="brand-name">Klinik Sehat</span>
        </a>
        <span class="auth-top-right">@yield('top')</span>
      </div>
      <div class="auth-box">
        @include('partials.alerts', ['tampilkanError' => false])
        @yield('content')
        @hasSection('below')
          <div class="auth-below">@yield('below')</div>
        @endif
      </div>
      <div class="auth-foot">&copy; {{ date('Y') }} Klinik Sehat &middot; Sistem Informasi Klinik</div>
    </main>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.7.5/dist/js/tabler.min.js"></script>
  <script>
    /* Tombol mata: tampilkan / sembunyikan isi password */
    document.querySelectorAll('.auth-input-toggle').forEach(function (tombol) {
      tombol.addEventListener('click', function () {
        const input = tombol.parentElement.querySelector('input');
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        tombol.querySelector('i').className = tampil ? 'ti ti-eye-off' : 'ti ti-eye';
        tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
      });
    });
  </script>
  <script>
    /* Buka / tutup panel kiri */
    (function () {
      const root = document.documentElement, tombol = document.getElementById('auth-hero-toggle');
      function tampil() {
        const tutup = root.classList.contains('auth-hero-closed');
        const teks = tutup ? 'Buka panel kiri' : 'Tutup panel kiri';
        tombol.setAttribute('aria-expanded', tutup ? 'false' : 'true');
        tombol.setAttribute('aria-label', teks);
        tombol.setAttribute('title', teks);
      }
      tombol.addEventListener('click', function () {
        const tutup = root.classList.toggle('auth-hero-closed');
        root.classList.add('auth-hero-moving');
        clearTimeout(tombol._t);
        tombol._t = setTimeout(function () { root.classList.remove('auth-hero-moving'); }, 600);
        try { localStorage.setItem('klinik.auth.hero', tutup ? 'closed' : 'open'); } catch (e) {}
        tampil();
      });
      tampil();
    })();
  </script>
  @stack('scripts')
</body>
</html>
