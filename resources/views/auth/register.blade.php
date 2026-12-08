@extends('layouts.auth')
@section('title', 'Daftar')

@section('top')
  Sudah punya akun? <a href="{{ route('login') }}" class="btn btn-sm">Masuk</a>
@endsection

@section('content')
<span class="auth-eyebrow"><i class="ti ti-user-plus" aria-hidden="true"></i>Pasien baru</span>
<h2>Daftar sebagai pasien</h2>
<p class="auth-sub">Buat akun untuk mendaftar kunjungan dan melihat riwayat pemeriksaan Anda.</p>

<form method="POST" action="{{ route('register') }}" novalidate>
  @csrf
  <x-auth-input name="name" label="Nama lengkap" icon="user" placeholder="Nama sesuai identitas" required autocomplete="name" autofocus />
  <x-auth-input name="email" label="Email" icon="mail" type="email" placeholder="email@contoh.com" required autocomplete="username" />
  <x-auth-input name="password" label="Password" icon="lock" type="password" placeholder="Buat password" help="Minimal 8 karakter." required autocomplete="new-password" />
  <x-auth-input name="password_confirmation" label="Konfirmasi password" icon="lock" type="password" placeholder="Ulangi password" required autocomplete="new-password" />

  <div class="auth-note">
    <i class="ti ti-info-circle" aria-hidden="true"></i>
    <div>Akun baru otomatis berperan sebagai <strong>Pasien</strong>. Data diri lengkap bisa diisi nanti di halaman Profil.</div>
  </div>

  <button type="submit" class="btn btn-primary w-100 mt-3">Buat akun <i class="ti ti-arrow-right" aria-hidden="true"></i></button>
</form>
@endsection
