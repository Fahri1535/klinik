@php
  $semua = ['admin', 'dokter', 'pasien'];
  // Setiap grup: label (null = tanpa label) dan item [label, ikon, route, pola aktif, role]
  $grup = [
    ['Utama', [
      ['Dashboard', 'home', 'dashboard', 'dashboard', $semua],
      ['Statistik', 'chart-bar', 'statistics.index', 'statistics.*', ['admin']],
    ]],
    ['Layanan', [
      ['Pasien',      'users',          'patients.index',        'patients.*',        ['admin', 'dokter']],
      ['Kunjungan',   'clipboard-list', 'visits.index',          'visits.*',          $semua],
      ['Rekam Medis', 'file-text',      'medical-records.index', 'medical-records.*', $semua],
    ]],
    ['Data klinik', [
      ['Dokter',         'stethoscope',   'doctors.index',   'doctors.*',   $semua],
      ['Jadwal Praktik', 'calendar-time', 'schedules.index', 'schedules.*', $semua],
      ['Obat',           'pill',          'medicines.index', 'medicines.*', ['admin', 'dokter']],
    ]],
    ['Administrasi', [
      ['User & Role', 'shield-lock', 'users.index', 'users.*', ['admin']],
    ]],
    ['Akun', [
      ['Notifikasi', 'bell', 'notifications.index', 'notifications.*', $semua],
      ['Profil Saya', 'user-circle', 'profile.edit', 'profile.*', $semua],
    ]],
    ['Informasi', [
      ['Tentang Aplikasi', 'info-circle', 'about', 'about', $semua],
    ]],
  ];
  // Mode uji (tanpa login): pertahankan ?role= di tautan
  $roleQuery = (! auth()->check() && request()->has('role')) ? ['role' => $roleAktif] : [];
@endphp
<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
            aria-controls="sidebar-menu" aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <h1 class="navbar-brand navbar-brand-autodark">
      <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" class="d-flex align-items-center">
        @include('partials.brand-mark')
        <span class="brand-name">Klinik Sehat</span>
      </a>
    </h1>
    <div class="collapse navbar-collapse" id="sidebar-menu">
      <ul class="navbar-nav pt-lg-2" id="nav-utama">
        @foreach($grup as [$namaGrup, $items])
          @php $tampil = array_filter($items, fn ($i) => in_array($roleAktif, $i[4])); @endphp
          @if(count($tampil))
            @php
              $idGrup = $namaGrup ? 'grup-'.\Illuminate\Support\Str::slug($namaGrup) : null;
              $ikonGrup = ['Utama' => 'layout-grid', 'Layanan' => 'heartbeat', 'Data klinik' => 'database', 'Administrasi' => 'settings', 'Akun' => 'user-cog', 'Informasi' => 'info-hexagon'][$namaGrup] ?? 'folder';
            @endphp
            <li class="nav-group">
              @if($namaGrup)
                <button type="button" class="nav-section nav-section-toggle" data-bs-toggle="collapse"
                        data-bs-target="#{{ $idGrup }}" aria-expanded="true" aria-controls="{{ $idGrup }}">
                  <span class="nav-section-main">
                    <i class="ti ti-{{ $ikonGrup }} nav-section-icon" aria-hidden="true"></i>
                    <span class="nav-section-label">{{ $namaGrup }}</span>
                  </span>
                  <span class="nav-section-end">
                    <span class="nav-chevron-wrap"><i class="ti ti-chevron-down nav-chevron" aria-hidden="true"></i></span>
                  </span>
                </button>
              @endif
              <ul class="nav-sub {{ $namaGrup ? 'collapse show' : '' }}" @if($idGrup) id="{{ $idGrup }}" @endif>
                @foreach($tampil as [$label, $ikon, $rute, $pola])
                  @php
                    $aktif = request()->routeIs($pola);
                    $href = Route::has($rute) ? route($rute, $roleQuery) : '#';
                  @endphp
                  <li class="nav-item {{ $aktif ? 'active' : '' }}">
                    <a class="nav-link {{ $aktif ? 'active' : '' }}" href="{{ $href }}" @if($aktif) aria-current="page" @endif>
                      <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-{{ $ikon }}"></i></span>
                      <span class="nav-link-title">{{ $label }}</span>
                      @if($rute === 'notifications.index')
                        <span class="nav-notif-badge" @if(! $notifBelumDibaca) hidden @endif>{{ $notifBelumDibaca > 9 ? '9+' : $notifBelumDibaca }}</span>
                      @endif
                    </a>
                  </li>
                @endforeach
                @if($namaGrup === 'Akun')
                  <li class="nav-item">
                    @if(Route::has('logout'))
                      <button type="button" class="nav-link nav-link-logout" data-bs-toggle="modal" data-bs-target="#modal-keluar">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-logout"></i></span>
                        <span class="nav-link-title">Keluar</span>
                      </button>
                    @else
                      <a href="#" class="nav-link disabled" aria-disabled="true">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-logout"></i></span>
                        <span class="nav-link-title">Keluar</span>
                      </a>
                    @endif
                  </li>
                @endif
              </ul>
            </li>
          @endif
        @endforeach
      </ul>
      <script>
        // Ingat kategori menu yang ditutup (grup yang berisi halaman aktif selalu terbuka)
        (function () {
          var KEY = 'klinik.nav.closed', nav = document.getElementById('nav-utama');
          function baca() { try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; } }
          function simpan() {
            var tutup = [].map.call(nav.querySelectorAll('ul.nav-sub[id]'), function (u) { return u; })
              .filter(function (u) { return !u.classList.contains('show'); })
              .map(function (u) { return u.id; });
            try { localStorage.setItem(KEY, JSON.stringify(tutup)); } catch (e) {}
          }
          baca().forEach(function (id) {
            var u = document.getElementById(id);
            var tombol = nav.querySelector('[data-bs-target="#' + id + '"]');
            if (u && tombol && !u.querySelector('.nav-link.active')) {
              u.classList.remove('show'); tombol.classList.add('collapsed'); tombol.setAttribute('aria-expanded', 'false');
            }
          });
          nav.addEventListener('shown.bs.collapse', simpan);
          nav.addEventListener('hidden.bs.collapse', simpan);
        })();
      </script>
    </div>
  </div>
  <div class="sidebar-foot d-none d-lg-block" aria-hidden="true">
    <svg viewBox="0 0 240 40">
      <path pathLength="1" d="M0 24 H70 L78 24 L84 14 L92 24 H112 L118 30 L128 4 L138 36 L145 20 L151 24 H190 C198 12 212 12 220 24 H240"/>
    </svg>
    <div class="sidebar-foot-title">Klinik Sehat</div>
    <div class="sidebar-foot-sub">Sistem Informasi Klinik</div>
  </div>
</aside>
