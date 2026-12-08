<header class="navbar navbar-expand-md d-print-none topbar">
  <div class="container-xl">
    <button type="button" id="sidebar-toggle" class="sidebar-toggle" aria-label="Buka atau tutup menu"
            aria-controls="sidebar-menu" aria-expanded="true">
      <i class="ti ti-menu-2"></i>
    </button>
    <div class="d-none d-md-flex align-items-center text-secondary">
      <i class="ti ti-calendar me-2"></i>{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}
    </div>
    <div class="navbar-nav flex-row ms-auto align-items-center">
      @include('partials.notif-bell')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link d-flex lh-1 text-reset topbar-user" data-bs-toggle="dropdown" aria-label="Menu pengguna">
          <div class="pe-2 text-end">
            <div class="fw-medium">{{ $namaAktif }}</div>
            <div class="mt-1 small text-secondary">{{ ucfirst($roleAktif) }}</div>
          </div>
          @php $fotoTopbar = auth()->user()?->foto_url; @endphp
          <span class="avatar avatar-sm" @if($fotoTopbar) style="background-image: url('{{ $fotoTopbar }}')" @endif>{{ $fotoTopbar ? '' : mb_strtoupper(mb_substr($namaAktif, 0, 1)) }}</span>
        </a>
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
          <a href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}" class="dropdown-item">
            <i class="ti ti-user me-2"></i>Profil
          </a>
          <a href="{{ Route::has('about') ? route('about') : '#' }}" class="dropdown-item">
            <i class="ti ti-info-circle me-2"></i>Tentang
          </a>
          <div class="dropdown-divider"></div>
          @if(Route::has('logout'))
            <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-keluar"><i class="ti ti-logout me-2"></i>Keluar</button>
          @else
            <a href="#" class="dropdown-item disabled"><i class="ti ti-logout me-2"></i>Keluar</a>
          @endif
        </div>
      </div>
      <span class="topbar-divider" aria-hidden="true"></span>
      <div class="nav-item">
        <button type="button" id="theme-toggle" class="theme-toggle" aria-label="Ganti ke mode gelap" title="Ganti ke mode gelap">
          <i class="ti ti-sun theme-ico-sun" aria-hidden="true"></i>
          <i class="ti ti-moon theme-ico-moon" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </div>
</header>
