@extends('layouts.app')
@section('title', 'Ubah Rekam Medis')

@section('content')
<x-page-header title="Ubah Rekam Medis" :subtitle="$visit->patient->nama.' · '.$visit->tanggal->locale('id')->translatedFormat('j F Y')">
  <a href="{{ route('medical-records.show', $record) }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('medical-records.update', $record) }}" novalidate>
    @csrf
    @method('PUT')
    <div class="card-body">
      @include('medical_records._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('medical-records.show', $record) }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
    </div>
  </form>
</div>
@endsection
