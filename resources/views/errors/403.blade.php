@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', 'Akses ditolak')
@section('content')
<div class="empty">
  <div class="empty-header">403</div>
  <p class="empty-title">Akses ditolak</p>
  <p class="empty-subtitle text-secondary">Anda tidak punya akses ke halaman ini.</p>
  <div class="empty-action">
    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" class="btn btn-primary">
      <i class="ti ti-arrow-left me-1"></i>Kembali ke Dashboard
    </a>
  </div>
</div>
@endsection
