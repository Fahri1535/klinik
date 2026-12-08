@extends('layouts.app')
@section('title', 'Periksa Pasien')

@section('content')
<x-page-header title="Periksa Pasien" subtitle="Isi diagnosa, tindakan, dan resep. Kunjungan menjadi selesai setelah disimpan.">
  <a href="{{ route('visits.show', $visit) }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('medical-records.store') }}" novalidate>
    @csrf
    <input type="hidden" name="visit_id" value="{{ $visit->id }}">
    <div class="card-body">
      @include('medical_records._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('visits.show', $visit) }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan rekam medis</button>
    </div>
  </form>
</div>
@endsection
