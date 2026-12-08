{{-- Satu notifikasi. Pakai: @include('partials.notif-item', ['n' => $notif, 'hapus' => false]) --}}
@php
  $d = $n->data;
  $baru = is_null($n->read_at);
@endphp
<div class="notif-item tone-{{ $d['tone'] ?? 'teal' }} {{ $baru ? 'is-unread' : '' }}">
  <a href="{{ route('notifications.buka', $n->id) }}" class="notif-link">
    <span class="notif-ico"><i class="ti ti-{{ $d['ikon'] ?? 'bell' }}"></i></span>
    <span class="notif-body">
      <span class="notif-title">{{ $d['judul'] ?? 'Notifikasi' }}</span>
      <span class="notif-msg">{{ $d['pesan'] ?? '' }}</span>
      <span class="notif-time"><i class="ti ti-clock"></i>{{ $n->created_at->locale('id')->diffForHumans() }}</span>
    </span>
    @if($baru)<span class="notif-dot" title="Belum dibaca"></span>@endif
  </a>
  @if(! empty($hapus))
    <form method="POST" action="{{ route('notifications.hapus', $n->id) }}" class="notif-del">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-sm btn-icon" title="Hapus" aria-label="Hapus notifikasi"><i class="ti ti-x"></i></button>
    </form>
  @endif
</div>
