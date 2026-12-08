@extends('layouts.app')
@section('title', 'Ubah Kunjungan')

@section('content')
<x-page-header title="Ubah Kunjungan" :subtitle="'Antrian '.$visit->no_antrian.' · '.$visit->tanggal->locale('id')->translatedFormat('j F Y')">
  <a href="{{ route('visits.show', $visit) }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('visits.update', $visit) }}" novalidate>
    @csrf
    @method('PUT')
    <div class="card-body">
      @include('visits._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('visits.show', $visit) }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
    </div>
  </form>
</div>
@endsection
