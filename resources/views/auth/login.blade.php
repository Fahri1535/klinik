@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
<span class="auth-eyebrow"><i class="ti ti-heartbeat" aria-hidden="true"></i>Selamat datang</span>
<h2>Masuk ke akun Anda</h2>
<p class="auth-sub">Gunakan email dan password yang terdaftar.</p>

<form method="POST" action="{{ route('login') }}" novalidate>
  @csrf
  <x-auth-input name="email" label="Email" icon="mail" type="email" placeholder="email@contoh.com" autocomplete="username" autofocus />
  <x-auth-input name="password" label="Password" icon="lock" type="password" placeholder="Password" autocomplete="current-password" />

  <div class="mb-4">
    <label class="form-check mb-0">
      <input type="checkbox" name="remember" class="form-check-input">
      <span class="form-check-label">Ingat saya</span>
    </label>
  </div>

  <button type="submit" class="btn btn-primary w-100">Masuk <i class="ti ti-arrow-right" aria-hidden="true"></i></button>
</form>

<p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar <i class="ti ti-arrow-right" aria-hidden="true"></i></a></p>

<div class="demo-panel">
  <div class="demo-head">
    <span class="demo-head-ico"><i class="ti ti-flask" aria-hidden="true"></i></span>
    <div>
      <div class="demo-head-title">Akun demo untuk penilai</div>
      <div class="demo-head-sub">Pilih satu peran untuk mengisi email dan password otomatis.</div>
    </div>
  </div>
  <div class="demo-list">
    @foreach([['Admin', 'settings', 'admin@klinik.test'], ['Dokter', 'stethoscope', 'dokter@klinik.test'], ['Pasien', 'user', 'pasien@klinik.test']] as [$r, $ikon, $e])
      <button type="button" class="demo-item" data-demo="{{ $e }}">
        <span class="demo-ico"><i class="ti ti-{{ $ikon }}" aria-hidden="true"></i></span>
        <span class="demo-info"><strong>{{ $r }}</strong><small>{{ $e }}</small></span>
        <span class="demo-go"><span class="demo-go-text">Isi otomatis</span><i class="ti ti-arrow-right" aria-hidden="true"></i></span>
      </button>
    @endforeach
  </div>
  <div class="demo-pass"><i class="ti ti-key" aria-hidden="true"></i><span>Password semua akun: <code>password123</code></span></div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/login-iseng.css') . '?v=' . filemtime(public_path('css/login-iseng.css')) }}">
@endpush

@push('scripts')
<script src="{{ asset('js/login-iseng.js') . '?v=' . filemtime(public_path('js/login-iseng.js')) }}"></script>
<script>
  const tombolDemo = document.querySelectorAll('[data-demo]');
  tombolDemo.forEach(function (b) {
    b.addEventListener('click', function () {
      document.getElementById('email').value = b.dataset.demo;
      document.getElementById('password').value = 'password123';
      tombolDemo.forEach(function (x) {
        const pilih = x === b;
        x.classList.toggle('is-terpilih', pilih);
        x.querySelector('.demo-go-text').textContent = pilih ? 'Terisi' : 'Isi otomatis';
        x.querySelector('.demo-go i').className = pilih ? 'ti ti-check' : 'ti ti-arrow-right';
      });
    });
  });
</script>
@endpush
