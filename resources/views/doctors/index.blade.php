@extends('layouts.app')
@section('title', 'Data Dokter')

@section('content')
@php
  $kataCari = request('q');
  $pasienSaja = auth()->user()->hasRole('pasien') && ! auth()->user()->hasRole('admin');
  $teksKosong = $kataCari ? 'Tidak ada dokter yang cocok dengan pencarian "'.$kataCari.'"' : ($pasienSaja ? 'Belum ada dokter yang melayani Anda' : 'Belum ada data dokter');
@endphp

<x-page-header title="Data Dokter" subtitle="{{ $pasienSaja ? 'Dokter yang pernah melayani Anda.' : 'Daftar dokter yang praktik di klinik.' }}">
  @role('admin')
    <a href="{{ route('schedules.index') }}" class="btn">
      <i class="ti ti-calendar-time me-1"></i>Jadwal Praktik
    </a>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary">
      <i class="ti ti-plus me-1"></i>Tambah Dokter
    </a>
  @endrole
</x-page-header>

<div class="row row-cards mb-3">
  <div class="col-sm-6 col-lg-4">
    <x-mini-stat label="Total Dokter" :value="\App\Models\Doctor::dapatDilihat(auth()->user())->count()" icon="stethoscope" />
  </div>
  <div class="col-sm-6 col-lg-4">
    <x-mini-stat label="Jadwal Praktik" :value="\App\Models\Schedule::whereIn('doctor_id', \App\Models\Doctor::dapatDilihat(auth()->user())->select('id'))->count()" icon="calendar-time" tone="blue" />
  </div>
  <div class="col-sm-6 col-lg-4">
    <x-mini-stat label="Spesialisasi" :value="\App\Models\Doctor::dapatDilihat(auth()->user())->distinct()->count('spesialisasi')" icon="heart-rate-monitor" tone="green" />
  </div>
</div>


<div class="card">
  <div class="card-body border-bottom py-3">
    <form method="GET" action="{{ route('doctors.index') }}" class="d-flex gap-2">
      <div class="input-icon flex-fill">
        <span class="input-icon-addon"><i class="ti ti-search"></i></span>
        <input type="search" name="q" value="{{ $kataCari }}" class="form-control" placeholder="Cari nama, spesialisasi, atau No. STR…">
      </div>
      <x-sort-button :options="array_merge(['nama' => 'Nama', 'spesialisasi' => 'Spesialisasi', 'no_str' => 'No. STR', 'no_hp' => 'No. HP'], auth()->user()->hasRole('admin') ? ['akun' => 'Akun Login'] : [])" />
      <button type="submit" class="btn">Cari</button>
      @if($kataCari)
        <a href="{{ route('doctors.index') }}" class="btn btn-link">Reset</a>
      @endif
    </form>
  </div>

  @if($doctors->count())
    <div class="entity-grid">
      @foreach($doctors as $d)
        <article class="entity-card">
          <div class="entity-cover">
            <i class="ti ti-stethoscope entity-cover-ico" aria-hidden="true"></i>
            <span class="entity-chip"><i class="ti ti-heart-rate-monitor"></i>{{ $d->spesialisasi }}</span>
          </div>
          <div class="entity-body">
            <x-initial-avatar :name="$d->nama" class="entity-avatar" />
            <div class="entity-name">{{ $d->nama }}</div>
            <div class="entity-sub">Dokter {{ $d->spesialisasi }}</div>
            <ul class="entity-meta">
              <li><i class="ti ti-certificate"></i><span>STR {{ $d->no_str ?: '-' }}</span></li>
              <li><i class="ti ti-phone"></i><span>{{ $d->no_hp ?: '-' }}</span></li>
              @role('admin')
                <li class="{{ $d->user ? 'is-ok' : '' }}"><i class="ti ti-{{ $d->user ? 'user-check' : 'user-off' }}"></i><span>{{ $d->user?->email ?? 'Akun belum dihubungkan' }}</span></li>
              @endrole
            </ul>
          </div>
          @role('admin')
            <div class="entity-foot">
              <a href="{{ route('schedules.index', ['doctor_id' => $d->id]) }}" class="btn btn-sm flex-fill"><i class="ti ti-calendar-time me-1"></i>Jadwal</a>
              <a href="{{ route('doctors.edit', $d) }}" class="btn btn-sm btn-icon" title="Ubah" aria-label="Ubah"><i class="ti ti-pencil"></i></a>
              <button type="button" class="btn btn-sm btn-icon btn-outline-danger"
                      data-bs-toggle="modal" data-bs-target="#hapus-{{ $d->id }}" title="Hapus" aria-label="Hapus"><i class="ti ti-trash"></i></button>
            </div>
          @endrole
        </article>
      @endforeach
    </div>
  @else
    <div class="card-body"><x-empty-state :text="$teksKosong" icon="stethoscope">
      @role('admin')
        @unless($kataCari)
          <a href="{{ route('doctors.create') }}" class="btn btn-primary">Tambah Dokter</a>
        @endunless
      @endrole
    </x-empty-state></div>
  @endif

  @if($doctors->total() > 0)
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="text-secondary small">
        Menampilkan {{ $doctors->firstItem() }}-{{ $doctors->lastItem() }} dari {{ $doctors->total() }} dokter
      </div>
      @if($doctors->hasPages())
        <div>{{ $doctors->links() }}</div>
      @endif
    </div>
  @endif
</div>

@role('admin')
  @foreach($doctors as $d)
    <x-delete-modal :id="'hapus-'.$d->id" :action="route('doctors.destroy', $d)" :name="$d->nama" />
  @endforeach
@endrole
@endsection
