@extends('layouts.app')
@section('title', 'Rekam Medis')

@section('content')
@php
  $user = auth()->user();
  $kataCari = request('q');
  $teksKosong = $kataCari ? 'Tidak ada rekam medis yang cocok dengan pencarian "'.$kataCari.'"' : 'Belum ada rekam medis';
@endphp

<x-page-header title="Rekam Medis" subtitle="Riwayat pemeriksaan, diagnosa, dan resep." />

<div class="row row-cards mb-3">
  <div class="col-sm-6 col-lg-4">
    <x-mini-stat label="Total Rekam Medis" :value="\App\Models\MedicalRecord::whereHas('visit', fn ($q) => $q->dapatDilihat($user))->count()" icon="file-text" />
  </div>
  <div class="col-sm-6 col-lg-4">
    <x-mini-stat label="Bulan Ini" :value="\App\Models\MedicalRecord::whereHas('visit', fn ($q) => $q->dapatDilihat($user))->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count()" icon="calendar-month" tone="blue" />
  </div>
  <div class="col-sm-6 col-lg-4">
    <x-mini-stat label="Dengan Resep Obat" :value="\App\Models\MedicalRecord::whereHas('visit', fn ($q) => $q->dapatDilihat($user))->has('prescriptions')->count()" icon="pill" tone="green" />
  </div>
</div>


<div class="card">
  <div class="card-body border-bottom py-3">
    <form method="GET" action="{{ route('medical-records.index') }}" class="d-flex gap-2">
      <div class="input-icon flex-fill">
        <span class="input-icon-addon"><i class="ti ti-search"></i></span>
        <input type="search" name="q" value="{{ $kataCari }}" class="form-control" placeholder="Cari diagnosa, nama, atau No. RM pasien…">
      </div>
      <x-sort-button :options="['tanggal' => 'Tanggal', 'pasien' => 'Pasien', 'dokter' => 'Dokter', 'diagnosa' => 'Diagnosa']" />
      <button type="submit" class="btn">Cari</button>
      @if($kataCari)
        <a href="{{ route('medical-records.index') }}" class="btn btn-link">Reset</a>
      @endif
    </form>
  </div>

  @if($records->count())
    @php $bulanLalu = null; @endphp
    <div class="timeline">
      @foreach($records as $r)
        @php
          $tgl = $r->visit->tanggal->locale('id');
          $bulan = $tgl->translatedFormat('F Y');
        @endphp
        @if($bulan !== $bulanLalu)
          <div class="tl-month"><span>{{ $bulan }}</span></div>
          @php $bulanLalu = $bulan; @endphp
        @endif
        <div class="tl-item">
          <span class="date-chip tl-date">
            <span class="date-chip-m">{{ $tgl->translatedFormat('M') }}</span>
            <span class="date-chip-d">{{ $tgl->translatedFormat('j') }}</span>
          </span>
          <div class="tl-card">
            <div class="tl-head">
              <x-avatar-name :name="$r->visit->patient->nama" :sub="$r->visit->patient->no_rm" />
              <div class="btn-list flex-nowrap tl-actions">
                <a href="{{ route('medical-records.show', $r) }}" class="btn btn-sm btn-icon" title="Lihat" aria-label="Lihat"><i class="ti ti-eye"></i></a>
                @if($user->hasRole('dokter') && $user->doctor?->id === $r->visit->doctor_id)
                  <a href="{{ route('medical-records.edit', $r) }}" class="btn btn-sm btn-icon" title="Ubah" aria-label="Ubah"><i class="ti ti-pencil"></i></a>
                @endif
              </div>
            </div>
            <div class="tl-diag">
              <span class="tl-label">Diagnosa</span>
              <a href="{{ route('medical-records.show', $r) }}" class="tl-diag-text">{{ $r->diagnosa }}</a>
            </div>
            <div class="tl-foot">
              <span><i class="ti ti-stethoscope"></i>{{ $r->visit->doctor->nama }}</span>
              @if($r->prescriptions_count)
                <span class="badge bg-green-lt"><i class="ti ti-pill me-1"></i>{{ $r->prescriptions_count }} obat diresepkan</span>
              @else
                <span class="text-secondary">Tanpa resep</span>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="card-body"><x-empty-state :text="$teksKosong" icon="file-text" /></div>
  @endif

  @if($records->total() > 0)
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="text-secondary small">
        Menampilkan {{ $records->firstItem() }}-{{ $records->lastItem() }} dari {{ $records->total() }} rekam medis
      </div>
      @if($records->hasPages())
        <div>{{ $records->links() }}</div>
      @endif
    </div>
  @endif
</div>
@endsection
