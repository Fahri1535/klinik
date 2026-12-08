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
  <title>@yield('title', 'Masuk') | Klinik Sehat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.7.5/dist/css/tabler.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.34.0/dist/tabler-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/klinik.css') . '?v=' . filemtime(public_path('css/klinik.css')) }}">
  @stack('styles')
</head>
<body class="d-flex flex-column">
  <div class="page page-center">
    <div class="container container-tight py-4">
      <div class="text-center mb-4">
        <a href="{{ url('/') }}" class="d-inline-flex align-items-center text-decoration-none">
          @include('partials.brand-mark')
          <span class="brand-name fs-2">Klinik Sehat</span>
        </a>
      </div>
      <div class="card card-md">
        <div class="card-body">
          @include('partials.alerts', ['tampilkanError' => false])
          @yield('content')
        </div>
      </div>
      @hasSection('below')
        <div class="text-center text-secondary mt-3">@yield('below')</div>
      @endif
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.7.5/dist/js/tabler.min.js"></script>
  @stack('scripts')
</body>
</html>
