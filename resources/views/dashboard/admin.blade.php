@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
  .bar-chart { display: flex; align-items: flex-end; gap: .6rem; height: 190px; padding-top: 1.25rem; }
  .bar-col { flex: 1; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; min-width: 0; }
  .bar-col .bar-val { font-size: .8125rem; font-weight: 600; margin-bottom: .25rem; }
  .bar-col .bar { width: 100%; max-width: 44px; border-radius: 8px 8px 3px 3px; background: #BFE3DF; min-height: 4px; }
  .bar-col.is-today .bar { background: #0B7A7C; }
  .bar-col .bar-lbl { font-size: .8125rem; color: #6B7280; margin-top: .4rem; }
  .bar-col { cursor: default; }
  .bar-col .bar { transform-origin: bottom center; transition: transform .22s cubic-bezier(.34, 1.56, .64, 1), background-color .2s ease, box-shadow .2s ease; }
  .bar-col .bar-val { transition: transform .22s cubic-bezier(.34, 1.56, .64, 1), color .2s ease; }
  .bar-col:hover .bar { transform: scale(1.12, 1.05); background: #7FD6C2; box-shadow: 0 6px 14px -6px rgba(11, 122, 124, .55); }
  .bar-col.is-today:hover .bar { background: #0B7A7C; box-shadow: 0 6px 14px -6px rgba(11, 122, 124, .75); }
  .bar-col:hover .bar-val { transform: translateY(-3px); color: #0B7A7C; }
  :root[data-bs-theme="dark"] .bar-col:hover .bar { background: rgba(127, 214, 194, .55); box-shadow: 0 6px 14px -6px rgba(0, 0, 0, .6); }
  :root[data-bs-theme="dark"] .bar-col.is-today:hover .bar { background: #2BA3A5; }
  :root[data-bs-theme="dark"] .bar-col:hover .bar-val { color: #7FD6C2; }
  @media (prefers-reduced-motion: reduce) { .bar-col .bar, .bar-col .bar-val { transition: none; } .bar-col:hover .bar, .bar-col:hover .bar-val { transform: none; } }
</style>
@endpush

@section('content')
@php $u = fn ($r) => Route::has($r) ? route($r) : '#'; @endphp

<x-dashboard-banner :name="auth()->user()->name" subtitle="Ringkasan aktivitas klinik hari ini." />

<div class="row row-cards mb-4">
  <div class="col-sm-6 col-lg-3"><x-stat-card label="Total Pasien" :value="$totalPasien" icon="users-group" note="Total terdaftar" /></div>
  <div class="col-sm-6 col-lg-3"><x-stat-card label="Total Dokter" :value="$totalDokter" icon="stethoscope" /></div>
  <div class="col-sm-6 col-lg-3"><x-stat-card label="Kunjungan Hari Ini" :value="$kunjunganHariIni" icon="calendar-check" /></div>
  <div class="col-sm-6 col-lg-3"><x-stat-card label="Stok Obat Menipis" :value="count($obatMenipis)" icon="pill" tone="amber" note="Stok di bawah 10" /></div>
</div>

<div class="quick-title-bar">Akses cepat</div>
<div class="row row-cards mb-4">
  <div class="col-sm-6"><x-quick-link :href="$u('visits.index')" icon="calendar-check" title="Kunjungan" desc="Pantau semua antrian" tone="teal" /></div>
  <div class="col-sm-6"><x-quick-link :href="$u('patients.index')" icon="users-group" title="Data Pasien" desc="Kelola data pasien" tone="blue" /></div>
  <div class="col-sm-6"><x-quick-link :href="$u('medicines.index')" icon="pill" title="Data Obat" desc="Cek stok dan harga" tone="amber" /></div>
  <div class="col-sm-6"><x-quick-link :href="$u('users.index')" icon="shield-lock" title="User & Role" desc="Atur akun dan hak akses" tone="purple" /></div>
</div>

<div class="row row-cards">
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header">
        <h3 class="card-title">Kunjungan terbaru</h3>
        <div class="card-actions"><a href="{{ $u('visits.index') }}" class="link-more"><span>Lihat semua</span><i class="ti ti-chevron-right"></i></a></div>
      </div>
      <div class="row-list is-flush">
        @forelse($kunjunganTerbaru as $k)
          @php $tgl = $k['tanggal']->locale('id'); @endphp
          <div class="row-item is-{{ $k['status'] }} is-mini">
            <span class="date-chip {{ in_array($k['status'], ['menunggu', 'diperiksa']) ? '' : 'is-past' }}">
              <span class="date-chip-m">{{ $tgl->translatedFormat('M') }}</span>
              <span class="date-chip-d">{{ $tgl->translatedFormat('j') }}</span>
            </span>
            <div class="ri-patient"><x-avatar-name :name="$k['pasien']" :sub="'dengan '.$k['dokter']" /></div>
            <div class="ri-status"><x-status-badge :status="$k['status']" /></div>
          </div>
        @empty
          <div class="p-3"><x-empty-state text="Belum ada kunjungan" icon="calendar-check" /></div>
        @endforelse
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Kunjungan 7 hari terakhir</h3>
        <div class="card-actions"><a href="{{ $u('statistics.index') }}" class="link-more"><span>Statistik lengkap</span><i class="ti ti-chevron-right"></i></a></div>
      </div>
      <div class="card-body">
        @php $maks = max(1, max(array_column($grafik, 'jumlah'))); @endphp
        <div class="bar-chart" role="img" aria-label="Grafik jumlah kunjungan 7 hari terakhir">
          @foreach($grafik as $i => $g)
            <div class="bar-col {{ $loop->last ? 'is-today' : '' }}" title="{{ $g['label'] }}: {{ $g['jumlah'] }} kunjungan">
              <div class="bar-val">{{ $g['jumlah'] }}</div>
              <div class="bar" style="height: {{ round($g['jumlah'] / $maks * 100) }}%"></div>
              <div class="bar-lbl">{{ $g['label'] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Obat stok menipis</h3>
        <div class="card-actions"><a href="{{ $u('medicines.index') }}" class="link-more"><span>Kelola obat</span><i class="ti ti-chevron-right"></i></a></div>
      </div>
      <div class="list-group list-group-flush">
        @forelse($obatMenipis as $o)
          @php
            $level = $o['stok'] <= 5 ? 'is-critical' : 'is-low';
            $persen = max(8, min(100, $o['stok'] / 10 * 100));
          @endphp
          <div class="list-group-item stock-item {{ $level }}">
            <span class="stock-icon"><i class="ti ti-pill"></i></span>
            <div class="stock-info">
              <div class="stock-name">{{ $o['nama'] }}</div>
              <div class="stock-sub">Satuan: {{ $o['satuan'] }}</div>
            </div>
            <div class="stock-qty">
              <div class="stock-num">{{ $o['stok'] }}<small>tersisa</small></div>
              <div class="stock-bar"><span style="width: {{ $persen }}%"></span></div>
            </div>
          </div>
        @empty
          <div class="p-3"><x-empty-state text="Semua stok aman" icon="circle-check" /></div>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
