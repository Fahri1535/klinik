@extends('layouts.app')
@section('title', 'Rekam Medis')

@section('content')
@php
  $user = auth()->user();
  $visit = $record->visit;
  $milikDokter = $user->hasRole('dokter') && $user->doctor?->id === $visit->doctor_id;
@endphp

<style>
  @media print {
    .navbar, .navbar-vertical, .no-print { display: none !important; }
    .page-wrapper { margin: 0 !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: 0 !important; }
    body { background: #fff !important; }
  }
</style>

<x-page-header title="Rekam Medis" :subtitle="$visit->patient->nama.' · '.$visit->tanggal->locale('id')->translatedFormat('j F Y')">
  <div class="no-print d-flex flex-wrap gap-2">
    <a href="{{ route('medical-records.index') }}" class="btn">Kembali</a>
    <button type="button" class="btn" onclick="window.print()"><i class="ti ti-printer me-1"></i>Cetak</button>
    @if($milikDokter)
      <a href="{{ route('medical-records.edit', $record) }}" class="btn btn-primary">Ubah</a>
      <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapus-rm"><i class="ti ti-trash me-1"></i>Hapus</button>
    @endif
  </div>
</x-page-header>

<div class="card mb-3">
  <div class="card-body">
    <div class="text-center mb-4 d-none d-print-block">
      <h2 class="mb-0">Klinik Sehat</h2>
      <div class="text-secondary">Rekam Medis Pasien</div>
    </div>

    <div class="datagrid mb-4">
      <div class="datagrid-item">
        <div class="datagrid-title">Pasien</div>
        <div class="datagrid-content">{{ $visit->patient->nama }} <span class="text-secondary">({{ $visit->patient->no_rm }})</span></div>
      </div>
      <div class="datagrid-item">
        <div class="datagrid-title">Umur / Jenis kelamin</div>
        <div class="datagrid-content">{{ $visit->patient->umur }} tahun · {{ $visit->patient->jenis_kelamin_label }}</div>
      </div>
      <div class="datagrid-item">
        <div class="datagrid-title">Dokter</div>
        <div class="datagrid-content">{{ $visit->doctor->nama }}</div>
      </div>
      <div class="datagrid-item">
        <div class="datagrid-title">Tanggal kunjungan</div>
        <div class="datagrid-content">{{ $visit->tanggal->locale('id')->translatedFormat('j F Y') }} · Antrian #{{ $visit->no_antrian }}</div>
      </div>
      <div class="datagrid-item" style="grid-column: 1 / -1">
        <div class="datagrid-title">Keluhan</div>
        <div class="datagrid-content">{{ $visit->keluhan ?: '-' }}</div>
      </div>
      <div class="datagrid-item" style="grid-column: 1 / -1">
        <div class="datagrid-title">Diagnosa</div>
        <div class="datagrid-content">{!! nl2br(e($record->diagnosa)) !!}</div>
      </div>
      <div class="datagrid-item">
        <div class="datagrid-title">Tindakan</div>
        <div class="datagrid-content">{!! $record->tindakan ? nl2br(e($record->tindakan)) : '-' !!}</div>
      </div>
      <div class="datagrid-item">
        <div class="datagrid-title">Catatan</div>
        <div class="datagrid-content">{!! $record->catatan ? nl2br(e($record->catatan)) : '-' !!}</div>
      </div>
    </div>

    <h4>Resep obat</h4>
    @if($record->prescriptions->isEmpty())
      <div class="text-secondary">Tidak ada resep obat.</div>
    @else
      <div class="rx-list">
        @foreach($record->prescriptions as $p)
          <div class="rx-item">
            <span class="stat-icon"><i class="ti ti-pill"></i></span>
            <div class="rx-main">
              <div class="rx-name">{{ $p->medicine->nama }}</div>
              <div class="rx-use"><i class="ti ti-clock-hour-4"></i>{{ $p->aturan_pakai ?: 'Aturan pakai tidak dicatat' }}</div>
            </div>
            <span class="rx-qty">{{ $p->jumlah }} <small>{{ $p->medicine->satuan }}</small></span>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</div>

@if($milikDokter)
  <x-delete-modal id="hapus-rm" :action="route('medical-records.destroy', $record)"
                  :name="'rekam medis '.$visit->patient->nama" />
@endif
@endsection
