@extends('layouts.app')
@section('title', 'Tambah Pasien')

@section('content')
<x-page-header title="Tambah Pasien" subtitle="No. RM dibuat otomatis setelah data disimpan.">
  <a href="{{ route('patients.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('patients.store') }}" novalidate>
    @csrf
    <div class="card-body">
      @include('patients._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('patients.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
@endsection
