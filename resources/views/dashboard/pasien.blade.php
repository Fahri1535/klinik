@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php $u = fn ($r) => Route::has($r) ? route($r) : '#'; @endphp

<x-dashboard-banner :name="auth()->user()->name" subtitle="Daftar kunjungan baru atau lihat riwayat pemeriksaan Anda.">
  <a href="{{ $u('visits.create') }}" class="btn btn-lg btn-light"><i class="ti ti-calendar-plus me-2"></i>Daftar Kunjungan</a>
</x-dashboard-banner>

<div class="row row-cards mb-4">
  <div class="col-sm-6">
    @if($kunjunganBerikutnya)
      <x-stat-card label="Kunjungan Berikutnya" size="sm"
                   :value="$kunjunganBerikutnya['tanggal']->locale('id')->translatedFormat('D, j M')"
                   icon="calendar-event"
                   :note="$kunjunganBerikutnya['dokter'].', antrian no. '.$kunjunganBerikutnya['no_antrian']" />
    @else
      <x-stat-card label="Kunjungan Berikutnya" size="sm" value="Belum ada" icon="calendar-event" note="Daftar kunjungan untuk membuat jadwal" />
    @endif
  </div>
  <div class="col-sm-6"><x-stat-card label="Total Kunjungan" size="sm" :value="$totalKunjungan" icon="history" /></div>
</div>

<div class="quick-title-bar">Akses cepat</div>
<div class="row row-cards mb-4">
  <div class="col-sm-6"><x-quick-link :href="$u('visits.create')" icon="calendar-plus" title="Daftar Kunjungan" desc="Buat antrian baru" tone="teal" /></div>
  <div class="col-sm-6"><x-quick-link :href="$u('schedules.index')" icon="calendar-time" title="Jadwal Praktik" desc="Jam praktik dokter" tone="amber" /></div>
  <div class="col-sm-6"><x-quick-link :href="$u('medical-records.index')" icon="file-text" title="Rekam Medis" desc="Diagnosa dan resep" tone="green" /></div>
  <div class="col-sm-6"><x-quick-link :href="$u('profile.edit')" icon="user-circle" title="Profil Saya" desc="Data akun dan pasien" tone="purple" /></div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Riwayat kunjungan saya</h3>
    <div class="card-actions"><a href="{{ $u('visits.index') }}" class="link-more"><span>Lihat semua</span><i class="ti ti-chevron-right"></i></a></div>
  </div>
  <div class="row-list is-flush">
    @forelse($riwayat as $r)
      @php
        $tgl = $r['tanggal']->locale('id');
        $akanDatang = in_array($r['status'], ['menunggu', 'diperiksa']);
      @endphp
      <div class="row-item is-mini cols-hist is-{{ $r['status'] }}">
        <span class="date-chip {{ $akanDatang ? '' : 'is-past' }}">
          <span class="date-chip-m">{{ $tgl->translatedFormat('M') }}</span>
          <span class="date-chip-d">{{ $tgl->translatedFormat('j') }}</span>
        </span>
        <div class="ri-patient"><x-avatar-name :name="$r['dokter']" :sub="$tgl->translatedFormat('l, j F Y').' · Antrian no. '.$r['no_antrian']" /></div>
        <div class="ri-status"><x-status-badge :status="$r['status']" /></div>
        <div class="ri-aksi">
          @if($r['status'] === 'selesai')
            <a href="{{ $u('medical-records.index') }}" class="btn btn-sm btn-aksi">Lihat</a>
          @else
            <span class="text-secondary">-</span>
          @endif
        </div>
      </div>
    @empty
      <div class="p-3">
        <x-empty-state text="Anda belum pernah berkunjung" icon="clipboard-list">
          <a href="{{ $u('visits.create') }}" class="btn btn-primary">Daftar Kunjungan</a>
        </x-empty-state>
      </div>
    @endforelse
  </div>
</div>
@endsection
