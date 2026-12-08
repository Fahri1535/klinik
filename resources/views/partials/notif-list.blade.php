@forelse($items as $n)
  @include('partials.notif-item', ['n' => $n, 'hapus' => false])
@empty
  <div class="notif-empty">
    <span class="notif-empty-ico"><i class="ti ti-bell-check"></i></span>
    <div class="fw-medium">Belum ada notifikasi</div>
    <div class="text-secondary small">Kabar terbaru akan muncul di sini.</div>
  </div>
@endforelse
