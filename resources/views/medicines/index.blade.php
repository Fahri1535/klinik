@extends('layouts.app')
@section('title', 'Data Obat')

@section('content')
@php
  $kataCari = request('q');
  $menipis = request('stok') === 'menipis';
  $teksKosong = ($kataCari || $menipis) ? 'Tidak ada obat yang cocok dengan pencarian' : 'Belum ada data obat';
@endphp

<x-page-header title="Data Obat" subtitle="Stok obat klinik. Stok di bawah {{ \App\Models\Medicine::STOK_MENIPIS }} ditandai merah.">
  @role('admin')
    <a href="{{ route('medicines.create') }}" class="btn btn-primary">
      <i class="ti ti-plus me-1"></i>Tambah Obat
    </a>
  @endrole
</x-page-header>

<div class="row row-cards mb-3">
  <div class="col-sm-6 col-lg-4">
    <x-mini-stat label="Jenis Obat" :value="\App\Models\Medicine::count()" icon="pill" />
  </div>
  <div class="col-sm-6 col-lg-4">
    <x-mini-stat label="Total Stok" :value="number_format(\App\Models\Medicine::sum('stok'), 0, ',', '.')" icon="packages" tone="blue" />
  </div>
  <div class="col-sm-6 col-lg-4">
    <x-mini-stat label="Stok Menipis" :value="\App\Models\Medicine::menipis()->count()" icon="alert-triangle" tone="red" note="Perlu diisi ulang" />
  </div>
</div>


<div class="card">
  <div class="card-body border-bottom py-3">
    <form method="GET" action="{{ route('medicines.index') }}" class="d-flex flex-wrap gap-2">
      <div class="input-icon flex-fill">
        <span class="input-icon-addon"><i class="ti ti-search"></i></span>
        <input type="search" name="q" value="{{ $kataCari }}" class="form-control" placeholder="Cari kode, nama, atau jenis obat…">
      </div>
      <select name="stok" class="form-select w-auto">
        <option value="">Semua stok</option>
        <option value="menipis" @selected($menipis)>Stok menipis</option>
      </select>
      <x-sort-button :options="['kode' => 'Kode', 'nama' => 'Nama Obat', 'jenis' => 'Jenis', 'satuan' => 'Satuan', 'stok' => 'Stok', 'harga' => 'Harga']" />
      <button type="submit" class="btn">Cari</button>
      @if($kataCari || $menipis)
        <a href="{{ route('medicines.index') }}" class="btn btn-link">Reset</a>
      @endif
    </form>
  </div>

  @if($medicines->count())
    <div class="entity-grid is-compact">
      @foreach($medicines as $m)
        @php
          $level  = $m->stok <= 5 ? 'is-critical' : ($m->menipis ? 'is-low' : 'is-ok');
          $persen = max(6, min(100, $m->stok / 50 * 100));   // bar penuh = 50
        @endphp
        <article class="entity-card med-card {{ $level }}">
          <div class="med-top">
            <span class="stat-icon"><i class="ti ti-pill"></i></span>
            <div class="med-title">
              <div class="entity-name">{{ $m->nama }}</div>
              <div class="text-secondary small">{{ $m->kode }}@if($m->jenis) &middot; {{ $m->jenis }}@endif</div>
            </div>
          </div>
          <div class="med-stock">
            <div class="d-flex align-items-baseline justify-content-between">
              <span class="small text-secondary">Stok tersedia</span>
              <span class="med-qty">{{ $m->stok }} <small>{{ $m->satuan }}</small></span>
            </div>
            <div class="stock-bar"><span style="width: {{ $persen }}%"></span></div>
            @if($m->menipis)
              <div class="med-warn"><i class="ti ti-alert-triangle"></i>{{ $level === 'is-critical' ? 'Hampir habis' : 'Perlu diisi ulang' }}</div>
            @endif
          </div>
          <div class="entity-foot med-foot">
            <div class="me-auto">
              <div class="med-price">{{ $m->harga_format }}</div>
              <div class="text-secondary small">per {{ $m->satuan }}</div>
            </div>
            @role('admin')
              <a href="{{ route('medicines.edit', $m) }}" class="btn btn-sm btn-icon" title="Ubah" aria-label="Ubah"><i class="ti ti-pencil"></i></a>
              <button type="button" class="btn btn-sm btn-icon btn-outline-danger"
                      data-bs-toggle="modal" data-bs-target="#hapus-{{ $m->id }}" title="Hapus" aria-label="Hapus"><i class="ti ti-trash"></i></button>
            @endrole
          </div>
        </article>
      @endforeach
    </div>
  @else
    <div class="card-body"><x-empty-state :text="$teksKosong" icon="pill">
      @role('admin')
        @if(! $kataCari && ! $menipis)
          <a href="{{ route('medicines.create') }}" class="btn btn-primary">Tambah Obat</a>
        @endif
      @endrole
    </x-empty-state></div>
  @endif

  @if($medicines->total() > 0)
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="text-secondary small">
        Menampilkan {{ $medicines->firstItem() }}-{{ $medicines->lastItem() }} dari {{ $medicines->total() }} obat
      </div>
      @if($medicines->hasPages())
        <div>{{ $medicines->links() }}</div>
      @endif
    </div>
  @endif
</div>

@role('admin')
  @foreach($medicines as $m)
    <x-delete-modal :id="'hapus-'.$m->id" :action="route('medicines.destroy', $m)" :name="$m->nama" />
  @endforeach
@endrole
@endsection
