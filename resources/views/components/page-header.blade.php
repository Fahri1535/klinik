{{-- Header halaman bergaya banner dashboard. Pakai: <x-page-header title="..." subtitle="..." [icon="users"] [label="Layanan"]> tombol aksi </x-page-header>
     Ikon dan label otomatis mengikuti nama route bila tidak diisi. --}}
@props(['title', 'subtitle' => null, 'icon' => null, 'label' => null])
@php
  $nama  = request()->route()?->getName() ?? '';
  $awal  = \Illuminate\Support\Str::before($nama, '.');
  $akhir = \Illuminate\Support\Str::after($nama, '.');
  $peta = [
    'notifications'   => ['bell',           'Akun'],
    'statistics'      => ['chart-bar',      'Utama'],
    'patients'        => ['users',          'Layanan'],
    'visits'          => ['clipboard-list', 'Layanan'],
    'medical-records' => ['file-text',      'Layanan'],
    'doctors'         => ['stethoscope',    'Data klinik'],
    'schedules'       => ['calendar-time',  'Data klinik'],
    'medicines'       => ['pill',           'Data klinik'],
    'users'           => ['shield-lock',    'Administrasi'],
    'profile'         => ['user-circle',    'Akun'],
    'about'           => ['info-circle',    'Informasi'],
  ];
  $ikon  = $icon ?? ($peta[$awal][0] ?? 'layout-dashboard');
  $grup  = $label ?? ($peta[$awal][1] ?? 'Klinik Sehat');
  $aksi  = ['create' => 'Tambah', 'edit' => 'Ubah', 'show' => 'Detail'][$akhir] ?? null;
@endphp
<div class="page-hero d-print-none mb-4">
  <div class="page-hero-icon" aria-hidden="true"><i class="ti ti-{{ $ikon }}"></i></div>
  <div class="page-hero-text">
    <div class="hero-date">{{ $grup }}@if($aksi) · {{ $aksi }}@endif</div>
    <h2 class="page-title">{{ $title }}</h2>
    @if($subtitle)<p>{{ $subtitle }}</p>@endif
  </div>
  @if(! $slot->isEmpty())
    <div class="page-hero-actions d-flex flex-wrap gap-2">{{ $slot }}</div>
  @endif
  <svg class="banner-ecg" viewBox="0 0 640 120" aria-hidden="true">
    <path d="M0 78 H150 L170 78 L182 62 L196 78 H250 L262 90 L284 14 L308 106 L322 66 L334 78 H420 C440 48 470 48 490 78 H640"/>
  </svg>
</div>
