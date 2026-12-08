@extends('layouts.app')
@section('title', 'Tambah Obat')

@section('content')
<x-page-header title="Tambah Obat" subtitle="Daftarkan obat baru ke stok klinik.">
  <a href="{{ route('medicines.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('medicines.store') }}" novalidate>
    @csrf
    <div class="card-body">
      @include('medicines._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('medicines.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
@endsection
