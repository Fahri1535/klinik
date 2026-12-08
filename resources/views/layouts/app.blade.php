@php
  // Role aktif. Jika Spatie sudah terpasang -> ambil dari user login.
  // Sebelum Spatie (Fase 1) -> pakai ?role=admin|dokter|pasien untuk uji tampilan.
  $userAktif = auth()->user();
  $roleAktif = ($userAktif && method_exists($userAktif, 'getRoleNames'))
      ? ($userAktif->getRoleNames()->first() ?? 'pasien')
      : request('role', 'admin');
  if (! in_array($roleAktif, ['admin', 'dokter', 'pasien'])) { $roleAktif = 'admin'; }
  $namaAktif = $userAktif->name ?? 'Pengguna Uji';

  // Notifikasi (aman bila tabel notifications belum dimigrasi)
  $notifBelumDibaca = 0;
  $notifTerbaru = collect();
  if ($userAktif && method_exists($userAktif, 'unreadNotifications')) {
      try {
          $notifBelumDibaca = $userAktif->unreadNotifications()->count();
          $notifTerbaru = $userAktif->notifications()->limit(6)->get();
      } catch (\Throwable $e) {}
  }
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script>
    /* Terapkan tema (terang/gelap) sebelum halaman digambar agar tidak berkedip */
    try { document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') === 'dark' ? 'dark' : 'light'); } catch (e) {}
  </script>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Beranda') | Klinik Sehat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.7.5/dist/css/tabler.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.34.0/dist/tabler-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/klinik.css') . '?v=' . filemtime(public_path('css/klinik.css')) }}">
  <link rel="stylesheet" href="{{ asset('css/notifikasi.css') . '?v=' . filemtime(public_path('css/notifikasi.css')) }}">
  <script>
    /* Pulihkan status sidebar sebelum halaman digambar (mencegah kedip) */
    try { if (localStorage.getItem('sidebar') === 'collapsed') document.documentElement.classList.add('sidebar-collapsed'); } catch (e) {}
  </script>
  @stack('styles')
</head>
<body>
  <div class="page">
    @include('partials.sidebar')
    <div class="page-wrapper">
      @include('partials.topbar')
      <div class="page-body">
        <div class="container-xl">
          @include('partials.alerts')
          @yield('content')
        </div>
      </div>
      @include('partials.footer')
    </div>
  </div>
  @include('partials.logout-modal')
  <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.7.5/dist/js/tabler.min.js"></script>
  <script src="{{ asset('js/theme-toggle.js') . '?v=' . filemtime(public_path('js/theme-toggle.js')) }}"></script>
  <script src="{{ asset('js/notifikasi.js') . '?v=' . filemtime(public_path('js/notifikasi.js')) }}"></script>
  <script src="{{ asset('js/sortable-table.js') . '?v=' . filemtime(public_path('js/sortable-table.js')) }}"></script>
  <script>
    (function () {
      var btn = document.getElementById('sidebar-toggle');
      if (!btn) return;
      var desktop = window.matchMedia('(min-width: 992px)');
      var root = document.documentElement;
      btn.setAttribute('aria-expanded', root.classList.contains('sidebar-collapsed') ? 'false' : 'true');
      btn.addEventListener('click', function () {
        if (desktop.matches) {
          var tertutup = root.classList.toggle('sidebar-collapsed');
          btn.setAttribute('aria-expanded', tertutup ? 'false' : 'true');
          try { localStorage.setItem('sidebar', tertutup ? 'collapsed' : 'open'); } catch (e) {}
        } else {
          var t = document.querySelector('aside.navbar-vertical .navbar-toggler');
          if (t) t.click();
        }
      });
    })();
  </script>
  @stack('scripts')
</body>
</html>
