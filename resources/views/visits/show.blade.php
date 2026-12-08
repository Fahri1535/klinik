@extends('layouts.app')
@section('title', 'Detail Kunjungan')

@section('content')
@php $user = auth()->user(); @endphp

<x-page-header title="Detail Kunjungan" :subtitle="'Antrian #'.$visit->no_antrian.' · '.$visit->tanggal->locale('id')->translatedFormat('j F Y')">
  <a href="{{ route('visits.index') }}" class="btn">Kembali</a>
  @include('visits._status_buttons', ['visit' => $visit, 'kecil' => false])
  @if($visit->bisaDiperiksaOleh($user))
    <a href="{{ route('medical-records.create', ['visit' => $visit->id]) }}" class="btn btn-primary">
      <i class="ti ti-stethoscope me-1"></i>Periksa
    </a>
  @endif
  @role('admin')
    <a href="{{ route('visits.edit', $visit) }}" class="btn">Ubah</a>
    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapus-kunjungan"><i class="ti ti-trash me-1"></i>Hapus</button>
  @endrole
</x-page-header>

<div class="row row-cards">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data kunjungan</h3>
        <div class="card-actions"><x-status-badge :status="$visit->status" /></div>
      </div>
      <div class="card-body">
        <div class="datagrid">
          <div class="datagrid-item">
            <div class="datagrid-title">Pasien</div>
            <div class="datagrid-content">{{ $visit->patient->nama }} <span class="text-secondary">({{ $visit->patient->no_rm }})</span></div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">Dokter</div>
            <div class="datagrid-content">{{ $visit->doctor->nama }}<div class="text-secondary small">{{ $visit->doctor->spesialisasi }}</div></div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">Tanggal</div>
            <div class="datagrid-content">{{ $visit->tanggal->locale('id')->translatedFormat('l, j F Y') }}</div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">Jadwal praktik</div>
            <div class="datagrid-content">{{ $visit->schedule->hari }}, {{ $visit->schedule->jam_label }}</div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">Nomor antrian</div>
            <div class="datagrid-content">#{{ $visit->no_antrian }}</div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">Didaftarkan</div>
            <div class="datagrid-content">{{ $visit->created_at->locale('id')->translatedFormat('j F Y, H:i') }}</div>
          </div>
          <div class="datagrid-item" style="grid-column: 1 / -1">
            <div class="datagrid-title">Keluhan</div>
            <div class="datagrid-content">{{ $visit->keluhan ?: '-' }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Rekam medis</h3></div>
      <div class="card-body">
        @if($visit->medicalRecord)
          <div class="text-secondary small mb-1">Diagnosa</div>
          <div class="mb-3">{{ \Illuminate\Support\Str::limit($visit->medicalRecord->diagnosa, 120) }}</div>
          <a href="{{ route('medical-records.show', $visit->medicalRecord) }}" class="btn btn-primary w-100">Lihat rekam medis</a>
        @else
          <x-empty-state text="Belum ada rekam medis" icon="file-text" />
        @endif
      </div>
    </div>
  </div>
</div>

@include('visits._batal_modal', ['visit' => $visit])

@role('admin')
  <x-delete-modal id="hapus-kunjungan" :action="route('visits.destroy', $visit)" :name="'kunjungan '.$visit->patient->nama" />
@endrole
@endsection
