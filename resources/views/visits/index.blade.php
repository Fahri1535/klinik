@extends('layouts.app')
@section('title', 'Kunjungan')

@section('content')
@php
  $user = auth()->user();
  $kataCari = request('q');
  $filter = $kataCari || request('tanggal') || request('status');
  $teksKosong = $filter ? 'Tidak ada kunjungan yang cocok dengan filter' : 'Belum ada data kunjungan';
@endphp

<x-page-header title="Kunjungan" subtitle="Pendaftaran, nomor antrian, dan status kunjungan.">
  @hasanyrole('admin|pasien')
    <a href="{{ route('visits.create') }}" class="btn btn-primary">
      <i class="ti ti-plus me-1"></i>Daftar Kunjungan
    </a>
  @endhasanyrole
</x-page-header>

<div class="row row-cards mb-3">
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Hari Ini" :value="\App\Models\Visit::dapatDilihat($user)->whereDate('tanggal', today())->count()" icon="calendar-event" />
  </div>
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Menunggu" :value="\App\Models\Visit::dapatDilihat($user)->where('status', 'menunggu')->count()" icon="clock" tone="yellow" />
  </div>
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Diperiksa" :value="\App\Models\Visit::dapatDilihat($user)->where('status', 'diperiksa')->count()" icon="stethoscope" tone="blue" />
  </div>
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Selesai" :value="\App\Models\Visit::dapatDilihat($user)->where('status', 'selesai')->count()" icon="circle-check" tone="green" />
  </div>
</div>


<div class="card">
  <div class="card-body border-bottom py-3">
    <form method="GET" action="{{ route('visits.index') }}" class="d-flex flex-wrap gap-2">
      @php $tanpaCari = auth()->user()->hasRole('pasien'); @endphp
      @unlessrole('pasien')
        <div class="input-icon flex-fill">
          <span class="input-icon-addon"><i class="ti ti-search"></i></span>
          <input type="search" name="q" value="{{ $kataCari }}" class="form-control" placeholder="Cari nama atau No. RM pasien…">
        </div>
      @endunlessrole
      <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control w-auto {{ $tanpaCari ? 'flex-fill' : '' }}">
      <select name="status" class="form-select w-auto {{ $tanpaCari ? 'flex-fill' : '' }}">
        <option value="">Semua status</option>
        @foreach(\App\Models\Visit::STATUS as $st)
          <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
        @endforeach
      </select>
      <x-sort-button :options="['no_antrian' => 'Antrian', 'tanggal' => 'Tanggal', 'pasien' => 'Pasien', 'dokter' => 'Dokter', 'keluhan' => 'Keluhan', 'status' => 'Status']" />
      <button type="submit" class="btn">Terapkan</button>
      @if($filter)<a href="{{ route('visits.index') }}" class="btn btn-link">Reset</a>@endif
    </form>
  </div>

  @if($visits->count())
    <div class="row-list" style="--aksi-w: {{ $user->hasRole('admin') ? '11.5rem' : '7.5rem' }}">
      @foreach($visits as $v)
        @php $tgl = $v->tanggal->locale('id'); @endphp
        <div class="row-item is-{{ $v->status }}">
          <span class="queue-no is-{{ $v->status }}" title="Nomor antrian">{{ $v->no_antrian }}</span>
          <div class="ri-patient"><x-avatar-name :name="$v->patient->nama" :sub="$v->patient->no_rm" /></div>
          <div class="ri-info">
            <div class="ri-doctor"><i class="ti ti-stethoscope"></i>{{ $v->doctor->nama }}</div>
            <div class="ri-note" title="{{ $v->keluhan }}">{{ $v->keluhan ?: 'Keluhan tidak dicatat' }}</div>
          </div>
          <div class="ri-date">
            <span class="date-chip {{ $v->status === 'menunggu' || $v->status === 'diperiksa' ? '' : 'is-past' }}">
              <span class="date-chip-m">{{ $tgl->translatedFormat('M') }}</span>
              <span class="date-chip-d">{{ $tgl->translatedFormat('j') }}</span>
            </span>
            <span class="ri-year">{{ $tgl->translatedFormat('Y') }}</span>
          </div>
          <div class="ri-status"><x-status-badge :status="$v->status" /></div>
          <div class="btn-list flex-nowrap ri-actions">
            <a href="{{ route('visits.show', $v) }}" class="btn btn-sm btn-icon" title="Lihat" aria-label="Lihat"><i class="ti ti-eye"></i></a>
            @role('admin')
              <a href="{{ route('visits.edit', $v) }}" class="btn btn-sm btn-icon" title="Ubah" aria-label="Ubah"><i class="ti ti-pencil"></i></a>
              <button type="button" class="btn btn-sm btn-icon btn-outline-danger"
                      data-bs-toggle="modal" data-bs-target="#hapus-{{ $v->id }}" title="Hapus" aria-label="Hapus"><i class="ti ti-trash"></i></button>
            @endrole
            @if($v->bisaDiperiksaOleh($user))
              <a href="{{ route('medical-records.create', ['visit' => $v->id]) }}" class="btn btn-sm btn-icon btn-primary" title="Periksa" aria-label="Periksa"><i class="ti ti-stethoscope"></i></a>
            @endif
            @include('visits._status_buttons', ['visit' => $v, 'kecil' => true])
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="card-body"><x-empty-state :text="$teksKosong" icon="clipboard-list">
      @hasanyrole('admin|pasien')
        @unless($filter)
          <a href="{{ route('visits.create') }}" class="btn btn-primary">Daftar Kunjungan</a>
        @endunless
      @endhasanyrole
    </x-empty-state></div>
  @endif

  @if($visits->total() > 0)
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="text-secondary small">
        Menampilkan {{ $visits->firstItem() }}-{{ $visits->lastItem() }} dari {{ $visits->total() }} kunjungan
      </div>
      @if($visits->hasPages())
        <div>{{ $visits->links() }}</div>
      @endif
    </div>
  @endif
</div>

@foreach($visits as $v)
  @include('visits._batal_modal', ['visit' => $v])
@endforeach

@role('admin')
  @foreach($visits as $v)
    <x-delete-modal :id="'hapus-'.$v->id" :action="route('visits.destroy', $v)"
                    :name="'kunjungan '.$v->patient->nama.' ('.$v->tanggal->format('d/m/Y').')'" />
  @endforeach
@endrole
@endsection
