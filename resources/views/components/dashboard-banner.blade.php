{{-- Pakai: <x-dashboard-banner :name="auth()->user()->name" subtitle="Kalimat pendek" /> ; slot = tombol aksi (opsional) --}}
@props(['name', 'subtitle' => null])
@php
  $jam = now('Asia/Jakarta')->hour;
  $sapa = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));
@endphp
<div class="hero-banner mb-4">
  <div>
    <div class="hero-date">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}</div>
    <h2>{{ $sapa }}, {{ $name }}</h2>
    @if($subtitle)<p>{{ $subtitle }}</p>@endif
  </div>
  @if(! $slot->isEmpty())<div class="d-flex gap-2">{{ $slot }}</div>@endif
  <svg class="banner-ecg" viewBox="0 0 640 120" aria-hidden="true">
    <path d="M0 78 H150 L170 78 L182 62 L196 78 H250 L262 90 L284 14 L308 106 L322 66 L334 78 H420 C440 48 470 48 490 78 H640"/>
  </svg>
</div>
