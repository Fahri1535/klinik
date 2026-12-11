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
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/login-iseng.css') . '?v=' . filemtime(public_path('css/login-iseng.css')) }}">
@endpush

@push('scripts')
<script src="{{ asset('js/login-iseng.js') . '?v=' . filemtime(public_path('js/login-iseng.js')) }}"></script>
@endpush
