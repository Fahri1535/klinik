{{-- Lonceng notifikasi di topbar (kiri nama profil). Butuh $notifBelumDibaca & $notifTerbaru dari layout. --}}
@if(auth()->check() && Route::has('notifications.index'))
<div class="nav-item dropdown notif" id="notif-wrap" data-url="{{ route('notifications.ringkas') }}">
  <button type="button" class="notif-toggle {{ $notifBelumDibaca ? 'has-unread' : '' }}" data-bs-toggle="dropdown" data-bs-auto-close="outside"
          aria-label="Notifikasi" aria-expanded="false" title="Notifikasi">
    <i class="ti ti-bell" aria-hidden="true"></i>
    <span class="notif-badge" id="notif-badge" @if(! $notifBelumDibaca) hidden @endif>{{ $notifBelumDibaca > 9 ? '9+' : $notifBelumDibaca }}</span>
  </button>
  <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notif-menu">
    <div class="notif-head">
      <div class="notif-head-title">Notifikasi</div>
      <form method="POST" action="{{ route('notifications.baca-semua') }}" id="notif-readall" @if(! $notifBelumDibaca) hidden @endif>
        @csrf
        <button type="submit" class="notif-readall"><i class="ti ti-checks"></i>Tandai semua dibaca</button>
      </form>
    </div>
    <div class="notif-scroll" id="notif-list">
      @include('partials.notif-list', ['items' => $notifTerbaru])
    </div>
    <a href="{{ route('notifications.index') }}" class="notif-foot"><span>Lihat semua notifikasi</span><i class="ti ti-chevron-right"></i></a>
  </div>
</div>
@endif
