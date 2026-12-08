@extends('layouts.app')
@section('title', 'Statistik')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/statistik.css') . '?v=' . filemtime(public_path('css/statistik.css')) }}">
@endpush

@section('content')
@php
  $maks     = max(1, max(array_column($grafik, 'jumlah')));
  $padat    = $rentang > 7;                       // 30/90 hari: angka di atas batang disembunyikan
  $selesaiP = $total ? round($status['selesai'] / $total * 100) : 0;
  $batalP   = $total ? round($status['batal'] / $total * 100) : 0;
  $warna    = ['menunggu' => 'yellow', 'diperiksa' => 'blue', 'selesai' => 'green', 'batal' => 'red'];
  $totalGender = $gender['L'] + $gender['P'];
  $awalTxt  = $awal->copy()->locale('id')->translatedFormat('j M Y');
  $akhirTxt = $akhir->copy()->locale('id')->translatedFormat('j M Y');
@endphp

<x-page-header title="Statistik" subtitle="Ringkasan kunjungan, dokter, diagnosa, dan pemakaian obat." icon="chart-bar" label="Utama" />

<div class="card mb-3">
  <div class="card-body py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="text-secondary small"><i class="ti ti-calendar-stats me-1"></i>Periode {{ $awalTxt }} - {{ $akhirTxt }}</div>
    <div class="btn-group range-switch" role="group" aria-label="Rentang waktu">
      @foreach(\App\Http\Controllers\StatisticController::RENTANG as $r)
        <a href="{{ route('statistics.index', ['rentang' => $r]) }}"
           class="btn btn-sm {{ $rentang === $r ? 'active' : '' }}" @if($rentang === $r) aria-current="true" @endif>{{ $r }} hari</a>
      @endforeach
    </div>
  </div>
</div>

<div class="row row-cards mb-3">
  <div class="col-sm-6 col-lg-3"><x-mini-stat label="Total Kunjungan" :value="$total" icon="clipboard-list" :note="'Rata-rata '.str_replace('.', ',', $rataRata).' per hari'" /></div>
  <div class="col-sm-6 col-lg-3"><x-mini-stat label="Selesai" :value="$selesaiP.'%'" icon="circle-check" tone="green" :note="$status['selesai'].' kunjungan'" /></div>
  <div class="col-sm-6 col-lg-3"><x-mini-stat label="Dibatalkan" :value="$batalP.'%'" icon="circle-x" tone="red" :note="$status['batal'].' kunjungan'" /></div>
  <div class="col-sm-6 col-lg-3"><x-mini-stat label="Pasien Baru" :value="$pasienBaru" icon="user-plus" tone="blue" :note="$tersibuk && $tersibuk['jumlah'] ? 'Tersibuk: '.$tersibuk['tanggal'] : 'Belum ada kunjungan'" /></div>
</div>

<div class="row row-cards mb-3">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header"><h3 class="card-title">Kunjungan per hari</h3></div>
      <div class="card-body">
        <div class="bar-chart stat-chart {{ $padat ? 'is-dense' : '' }}" role="img" aria-label="Grafik jumlah kunjungan {{ $rentang }} hari terakhir">
          @foreach($grafik as $g)
            <div class="bar-col {{ $loop->last ? 'is-today' : '' }}" title="{{ $g['tanggal'] }}: {{ $g['jumlah'] }} kunjungan">
              <div class="bar-val">{{ $g['jumlah'] }}</div>
              <div class="bar" style="height: {{ round($g['jumlah'] / $maks * 100) }}%"></div>
              <div class="bar-lbl {{ $padat && ! ($loop->last || $loop->iteration % ($rentang > 30 ? 10 : 5) === 1) ? 'is-hidden' : '' }}">{{ $g['label'] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header"><h3 class="card-title">Status kunjungan</h3></div>
      <div class="card-body">
        @if($total)
          <div class="stat-split mb-3" role="img" aria-label="Komposisi status kunjungan">
            @foreach($status as $s => $n)
              @if($n)<span class="seg tone-{{ $warna[$s] }}" style="flex: {{ $n }}" title="{{ ucfirst($s) }}: {{ $n }}"></span>@endif
            @endforeach
          </div>
          <div class="stat-legend">
            @foreach($status as $s => $n)
              <div class="stat-legend-row">
                <span class="dot tone-{{ $warna[$s] }}"></span>
                <span class="flex-fill">{{ ucfirst($s) }}</span>
                <strong>{{ $n }}</strong>
                <span class="text-secondary small stat-pct">{{ round($n / $total * 100) }}%</span>
              </div>
            @endforeach
          </div>
          @if($totalGender)
            <hr class="my-3">
            <div class="subheader mb-2">Pasien yang berkunjung</div>
            <div class="stat-split mb-2">
              @if($gender['L'])<span class="seg tone-blue" style="flex: {{ $gender['L'] }}" title="Laki-laki: {{ $gender['L'] }}"></span>@endif
              @if($gender['P'])<span class="seg tone-teal" style="flex: {{ $gender['P'] }}" title="Perempuan: {{ $gender['P'] }}"></span>@endif
            </div>
            <div class="d-flex justify-content-between small">
              <span><span class="dot tone-blue"></span> Laki-laki <strong>{{ $gender['L'] }}</strong></span>
              <span><span class="dot tone-teal"></span> Perempuan <strong>{{ $gender['P'] }}</strong></span>
            </div>
          @endif
        @else
          <x-empty-state text="Belum ada kunjungan pada periode ini" icon="chart-pie" />
        @endif
      </div>
    </div>
  </div>
</div>

<div class="row row-cards">
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header">
        <h3 class="card-title">Dokter tersibuk</h3>
        <div class="card-actions"><a href="{{ route('doctors.index') }}" class="link-more"><span>Semua dokter</span><i class="ti ti-chevron-right"></i></a></div>
      </div>
      <div class="list-group list-group-flush">
        @forelse($perDokter as $d)
          <div class="list-group-item rank-item">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <x-avatar-name :name="$d['nama']" :sub="$d['spesial']" />
              <div class="text-end lh-sm"><div class="rank-num">{{ $d['jumlah'] }}</div><div class="text-secondary small">{{ $d['selesai'] }} selesai</div></div>
            </div>
            <div class="rank-bar"><span style="width: {{ round($d['jumlah'] / $perDokter[0]['jumlah'] * 100) }}%"></span></div>
          </div>
        @empty
          <div class="p-3"><x-empty-state text="Belum ada data" icon="stethoscope" /></div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header"><h3 class="card-title">Diagnosa terbanyak</h3></div>
      <div class="list-group list-group-flush">
        @forelse($diagnosa as $d)
          <div class="list-group-item rank-item">
            <div class="d-flex align-items-center gap-3 mb-2">
              <span class="rank-no">{{ $loop->iteration }}</span>
              <div class="flex-fill fw-medium text-truncate" title="{{ $d['nama'] }}">{{ $d['nama'] }}</div>
              <div class="rank-num">{{ $d['jumlah'] }}<small>kasus</small></div>
            </div>
            <div class="rank-bar"><span style="width: {{ round($d['jumlah'] / $diagnosa[0]['jumlah'] * 100) }}%"></span></div>
          </div>
        @empty
          <div class="p-3"><x-empty-state text="Belum ada rekam medis" icon="file-text" /></div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header">
        <h3 class="card-title">Obat paling diresepkan</h3>
        <div class="card-actions"><a href="{{ route('medicines.index') }}" class="link-more"><span>Kelola obat</span><i class="ti ti-chevron-right"></i></a></div>
      </div>
      <div class="list-group list-group-flush">
        @forelse($obat as $o)
          <div class="list-group-item rank-item tone-amber">
            <div class="d-flex align-items-center gap-3 mb-2">
              <span class="rank-no"><i class="ti ti-pill"></i></span>
              <div class="flex-fill fw-medium text-truncate" title="{{ $o['nama'] }}">{{ $o['nama'] }}</div>
              <div class="rank-num">{{ $o['jumlah'] }}<small>{{ $o['satuan'] }}</small></div>
            </div>
            <div class="rank-bar"><span style="width: {{ round($o['jumlah'] / $obat[0]['jumlah'] * 100) }}%"></span></div>
          </div>
        @empty
          <div class="p-3"><x-empty-state text="Belum ada resep" icon="pill" /></div>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
