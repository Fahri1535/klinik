@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php $u = fn ($r) => Route::has($r) ? route($r) : '#'; @endphp

<x-dashboard-banner :name="auth()->user()->name" subtitle="Pantau antrian pasien dan isi rekam medis dari daftar di bawah." />

<div class="row row-cards mb-4">
  <div class="col-sm-4"><x-stat-card label="Pasien Hari Ini" :value="$pasienHariIni" icon="users-group" /></div>
  <div class="col-sm-4"><x-stat-card label="Menunggu" :value="$menunggu" icon="hourglass-high" tone="amber" /></div>
  <div class="col-sm-4"><x-stat-card label="Selesai" :value="$selesai" icon="clipboard-check" tone="green" /></div>
</div>

<div class="quick-title-bar">Akses cepat</div>
<div class="row row-cards mb-4">
  <div class="col-sm-6"><x-quick-link :href="$u('visits.index')" icon="calendar-check" title="Kunjungan" desc="Antrian pasien Anda" tone="teal" /></div>
  <div class="col-sm-6"><x-quick-link :href="$u('medical-records.index')" icon="file-text" title="Rekam Medis" desc="Riwayat pemeriksaan" tone="green" /></div>
  <div class="col-sm-6"><x-quick-link :href="$u('patients.index')" icon="users-group" title="Data Pasien" desc="Lihat data pasien" tone="blue" /></div>
  <div class="col-sm-6"><x-quick-link :href="$u('schedules.index')" icon="calendar-time" title="Jadwal Praktik" desc="Lihat jam praktik" tone="amber" /></div>
</div>

<div class="row row-cards">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Antrian hari ini</h3>
        <div class="card-actions"><a href="{{ $u('visits.index') }}" class="link-more"><span>Lihat semua</span><i class="ti ti-chevron-right"></i></a></div>
      </div>
      @php $persenSelesai = $pasienHariIni > 0 ? round($selesai / $pasienHariIni * 100) : 0; @endphp
      <div class="queue-progress">
        <div class="queue-progress-text"><span><strong>{{ $selesai }}</strong> dari {{ $pasienHariIni }} pasien selesai</span><span class="queue-progress-pct">{{ $persenSelesai }}%</span></div>
        <div class="meter"><span style="width: {{ $persenSelesai }}%"></span></div>
      </div>
      <div class="row-list is-flush">
        @forelse($antrian as $a)
          <div class="row-item is-mini cols-queue is-{{ $a['status'] }}">
            <span class="queue-no is-{{ $a['status'] }}" title="Nomor antrian">{{ $a['no'] }}</span>
            <div class="ri-patient"><x-avatar-name :name="$a['pasien']" /></div>
            <div class="ri-note" title="{{ $a['keluhan'] }}">{{ $a['keluhan'] ?: 'Keluhan tidak dicatat' }}</div>
            <div class="ri-status"><x-status-badge :status="$a['status']" /></div>
            <div class="ri-aksi">
              @if($a['status'] === 'selesai')
                <a href="{{ $u('medical-records.index') }}" class="btn btn-sm btn-aksi">Lihat</a>
              @elseif($a['status'] === 'batal')
                <span class="text-secondary">-</span>
              @else
                <a href="{{ $u('medical-records.create') }}" class="btn btn-sm btn-primary btn-aksi">Periksa</a>
              @endif
            </div>
          </div>
        @empty
          <div class="p-3"><x-empty-state text="Belum ada antrian hari ini" icon="clipboard-list" /></div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Jadwal praktik minggu ini</h3>
        <div class="card-actions"><a href="{{ $u('schedules.index') }}" class="link-more"><span>Lihat semua</span><i class="ti ti-chevron-right"></i></a></div>
      </div>
      <div class="day-body">
        @forelse($jadwal as $j)
          @php $hariIniAktif = strcasecmp($j['hari'], $hariIni) === 0; @endphp
          <div class="slot slot-mini {{ $hariIniAktif ? 'is-today' : '' }}">
            <div class="slot-day">{{ $j['hari'] }}@if($hariIniAktif)<span class="sched-today">Hari ini</span>@endif</div>
            <div class="slot-time mb-0"><i class="ti ti-clock"></i>{{ $j['jam'] }}</div>
          </div>
        @empty
          <div class="day-off"><i class="ti ti-moon-stars"></i>Belum ada jadwal praktik</div>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
