@extends('layouts.app')
@section('title', 'Data Pasien')

@section('content')
@php
  $kataCari = request('q');
  $teksKosong = $kataCari ? 'Tidak ada pasien yang cocok dengan pencarian "'.$kataCari.'"' : (auth()->user()->hasRole('admin') ? 'Belum ada data pasien' : 'Belum ada pasien yang Anda layani');
@endphp

<x-page-header title="Data Pasien" subtitle="{{ auth()->user()->hasRole('admin') ? 'Daftar pasien yang terdaftar di klinik.' : 'Daftar pasien yang pernah Anda layani.' }}">
  @role('admin')
    <a href="{{ route('patients.create') }}" class="btn btn-primary">
      <i class="ti ti-plus me-1"></i>Tambah Pasien
    </a>
  @endrole
</x-page-header>

<div class="row row-cards mb-3">
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Total Pasien" :value="\App\Models\Patient::dapatDilihat(auth()->user())->count()" icon="users" />
  </div>
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Laki-laki" :value="\App\Models\Patient::dapatDilihat(auth()->user())->where('jenis_kelamin', 'L')->count()" icon="gender-male" tone="blue" />
  </div>
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Perempuan" :value="\App\Models\Patient::dapatDilihat(auth()->user())->where('jenis_kelamin', 'P')->count()" icon="gender-female" tone="pink" />
  </div>
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Punya Akun Login" :value="\App\Models\Patient::dapatDilihat(auth()->user())->whereNotNull('user_id')->count()" icon="user-check" tone="green" />
  </div>
</div>


<div class="card">
  <div class="card-body border-bottom py-3">
    <form method="GET" action="{{ route('patients.index') }}" class="d-flex gap-2">
      <div class="input-icon flex-fill">
        <span class="input-icon-addon"><i class="ti ti-search"></i></span>
        <input type="search" name="q" value="{{ $kataCari }}" class="form-control" placeholder="Cari nama, No. RM, atau NIK…">
      </div>
      <x-sort-button :options="['no_rm' => 'No. RM', 'nama' => 'Nama', 'jenis_kelamin' => 'Jenis Kelamin', 'tanggal_lahir' => 'Tanggal Lahir', 'no_hp' => 'No. HP']" />
      <button type="submit" class="btn">Cari</button>
      @if($kataCari)
        <a href="{{ route('patients.index') }}" class="btn btn-link">Reset</a>
      @endif
    </form>
  </div>

  @if($patients->count())
    <div class="entity-grid">
      @foreach($patients as $p)
        <article class="entity-card">
          <div class="entity-cover">
            <i class="ti ti-heart-rate-monitor entity-cover-ico" aria-hidden="true"></i>
            <span class="entity-chip"><i class="ti ti-id"></i>{{ $p->no_rm }}</span>
          </div>
          <div class="entity-body">
            <x-initial-avatar :name="$p->nama" class="entity-avatar" />
            <a href="{{ route('patients.show', $p) }}" class="entity-name">{{ $p->nama }}</a>
            <div class="entity-sub">
              <span class="gender-dot {{ $p->jenis_kelamin === 'L' ? 'is-male' : 'is-female' }}"><i class="ti ti-gender-{{ $p->jenis_kelamin === 'L' ? 'male' : 'female' }}"></i></span>
              {{ $p->jenis_kelamin_label }} &middot; {{ $p->umur }} th
            </div>
            <ul class="entity-meta">
              <li><i class="ti ti-cake"></i><span>{{ $p->tanggal_lahir->locale('id')->translatedFormat('j F Y') }}</span></li>
              <li><i class="ti ti-phone"></i><span>{{ $p->no_hp ?: '-' }}</span></li>
              <li class="{{ $p->user_id ? 'is-ok' : '' }}"><i class="ti ti-{{ $p->user_id ? 'user-check' : 'user-off' }}"></i><span>{{ $p->user_id ? 'Punya akun login' : 'Belum punya akun' }}</span></li>
            </ul>
          </div>
          <div class="entity-foot">
            <a href="{{ route('patients.show', $p) }}" class="btn btn-sm flex-fill"><i class="ti ti-eye me-1"></i>Lihat</a>
            @role('admin')
              <a href="{{ route('patients.edit', $p) }}" class="btn btn-sm btn-icon" title="Ubah" aria-label="Ubah"><i class="ti ti-pencil"></i></a>
              <button type="button" class="btn btn-sm btn-icon btn-outline-danger"
                      data-bs-toggle="modal" data-bs-target="#hapus-{{ $p->id }}" title="Hapus" aria-label="Hapus"><i class="ti ti-trash"></i></button>
            @endrole
          </div>
        </article>
      @endforeach
    </div>
  @else
    <div class="card-body"><x-empty-state :text="$teksKosong" icon="users">
      @role('admin')
        @unless($kataCari)
          <a href="{{ route('patients.create') }}" class="btn btn-primary">Tambah Pasien</a>
        @endunless
      @endrole
    </x-empty-state></div>
  @endif

  @if($patients->total() > 0)
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="text-secondary small">
        Menampilkan {{ $patients->firstItem() }}-{{ $patients->lastItem() }} dari {{ $patients->total() }} pasien
      </div>
      @if($patients->hasPages())
        <div>{{ $patients->links() }}</div>
      @endif
    </div>
  @endif
</div>

{{-- Modal konfirmasi hapus (di luar tabel agar HTML valid) --}}
@role('admin')
  @foreach($patients as $p)
    <x-delete-modal :id="'hapus-'.$p->id" :action="route('patients.destroy', $p)" :name="$p->nama" />
  @endforeach
@endrole
@endsection
