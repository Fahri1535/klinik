@extends('layouts.app')
@section('title', 'Jadwal Praktik')

@section('content')
@php $filter = request('hari') || (! $hanyaSendiri && request('doctor_id')); @endphp

<x-page-header title="Jadwal Praktik" :subtitle="$hanyaSendiri ? 'Jadwal praktik Anda per hari.' : 'Jadwal praktik dokter per hari.'">
  @role('admin')
    <a href="{{ route('schedules.create') }}" class="btn btn-primary">
      <i class="ti ti-plus me-1"></i>Tambah Jadwal
    </a>
  @endrole
</x-page-header>

<div class="card mb-3">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('schedules.index') }}" class="row g-2 align-items-center">
      @unless($hanyaSendiri)
      <div class="col-md-5">
        <select name="doctor_id" class="form-select">
          <option value="">Semua dokter</option>
          @foreach($semuaDokter as $d)
            <option value="{{ $d->id }}" @selected((string) request('doctor_id') === (string) $d->id)>{{ $d->nama }}</option>
          @endforeach
        </select>
      </div>
      @endunless
      <div class="{{ $hanyaSendiri ? 'col-md-9' : 'col-md-4' }}">
        <select name="hari" class="form-select">
          <option value="">Semua hari</option>
          @foreach(\App\Models\Schedule::HARI as $h)
            <option value="{{ $h }}" @selected(request('hari') === $h)>{{ $h }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn">Terapkan</button>
        @if($filter)<a href="{{ route('schedules.index') }}" class="btn btn-link">Reset</a>@endif
      </div>
    </form>
  </div>
</div>

@php
  $hariIni = \App\Models\Schedule::hariDari(today());
  $papan = collect(\App\Models\Schedule::HARI)->mapWithKeys(fn ($h) => [$h => collect()]);
  foreach ($doctors as $d) {
    foreach ($d->schedules as $s) { $papan[$s->hari]->push(['d' => $d, 's' => $s]); }
  }
  $papan = $papan->map(fn ($l) => $l->sortBy(fn ($x) => $x['s']->jam_mulai)->values());
  if (request('hari')) { $papan = $papan->only([request('hari')]); }
  $adaJadwal = $papan->flatten(1)->isNotEmpty();
@endphp

@if($adaJadwal)
  @php $awalMinggu = today()->startOfWeek(); @endphp
  <div class="agenda">
    @foreach($papan as $hari => $slots)
      @php
        $tglHari = $awalMinggu->copy()->addDays(array_search($hari, \App\Models\Schedule::HARI))->locale('id');
        $hariIniAktif = $hari === $hariIni;
      @endphp
      <section class="agenda-row {{ $hariIniAktif ? 'is-today' : '' }} {{ $slots->isEmpty() ? 'is-empty' : '' }}">
        <header class="agenda-day">
          <span class="agenda-abbr">{{ mb_strtoupper(mb_substr($hari, 0, 3)) }}</span>
          <div class="agenda-label">
            <div class="agenda-name">{{ $hari }}</div>
            <div class="agenda-date">{{ $tglHari->translatedFormat('j M') }}</div>
          </div>
          @if($hariIniAktif)<span class="agenda-now">Hari ini</span>@endif
        </header>

        <div class="agenda-slots">
          @forelse($slots as $x)
            @php
              $mulai = (int) substr($x['s']->jam_mulai, 0, 2);
              $ikon  = $mulai < 12 ? 'sun' : ($mulai < 17 ? 'sunset-2' : 'moon');
              $waktu = $mulai < 12 ? 'Pagi' : ($mulai < 17 ? 'Siang' : 'Malam');
            @endphp
            <div class="sess tone-{{ $ikon }}">
              <div class="sess-time">
                <i class="ti ti-{{ $ikon }}" title="{{ $waktu }}"></i>
                <div>
                  <div class="sess-start">{{ $x['s']->jam_mulai_hm }}</div>
                  <div class="sess-end">s/d {{ $x['s']->jam_selesai_hm }}</div>
                </div>
              </div>
              <div class="sess-main">
                <x-initial-avatar :name="$x['d']->nama" size="sm" />
                <div class="min-w-0">
                  <div class="sess-doc">{{ $x['d']->nama }}</div>
                  <div class="sess-spec">{{ $x['d']->spesialisasi }}</div>
                </div>
              </div>
              <div class="sess-quota" title="Kuota pasien">
                <i class="ti ti-users"></i><strong>{{ $x['s']->kuota }}</strong><small>pasien</small>
              </div>
              @role('admin')
                <div class="btn-list flex-nowrap sess-actions">
                  <a href="{{ route('schedules.edit', $x['s']) }}" class="btn btn-sm btn-icon" title="Ubah" aria-label="Ubah"><i class="ti ti-pencil"></i></a>
                  <button type="button" class="btn btn-sm btn-icon btn-outline-danger"
                          data-bs-toggle="modal" data-bs-target="#hapus-{{ $x['s']->id }}" title="Hapus" aria-label="Hapus"><i class="ti ti-trash"></i></button>
                </div>
              @endrole
            </div>
          @empty
            <div class="agenda-off"><i class="ti ti-moon-stars"></i>Tidak ada praktik</div>
          @endforelse
        </div>
      </section>
    @endforeach
  </div>
@else
  <div class="card">
    <div class="card-body">
      <x-empty-state :text="$filter ? 'Tidak ada jadwal yang cocok dengan filter' : 'Belum ada jadwal praktik'" icon="calendar-time" />
    </div>
  </div>
@endif

@role('admin')
  @foreach($doctors as $d)
    @foreach($d->schedules as $s)
      <x-delete-modal :id="'hapus-'.$s->id" :action="route('schedules.destroy', $s)" :name="'jadwal '.$s->hari.' '.$d->nama" />
    @endforeach
  @endforeach
@endrole
@endsection
