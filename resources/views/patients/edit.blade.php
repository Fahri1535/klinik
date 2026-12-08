@extends('layouts.app')
@section('title', 'Ubah Pasien')

@section('content')
<x-page-header title="Ubah Pasien" :subtitle="$patient->no_rm.' · '.$patient->nama">
  <a href="{{ route('patients.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('patients.update', $patient) }}" novalidate>
    @csrf
    @method('PUT')
    <div class="card-body">
      @include('patients._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('patients.show', $patient) }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
    </div>
  </form>
</div>
@endsection
