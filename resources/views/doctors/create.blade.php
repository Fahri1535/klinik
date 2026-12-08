@extends('layouts.app')
@section('title', 'Tambah Dokter')

@section('content')
<x-page-header title="Tambah Dokter" subtitle="Isi data dokter praktik.">
  <a href="{{ route('doctors.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('doctors.store') }}" novalidate>
    @csrf
    <div class="card-body">
      @include('doctors._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('doctors.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
@endsection
