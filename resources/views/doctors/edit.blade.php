@extends('layouts.app')
@section('title', 'Ubah Dokter')

@section('content')
<x-page-header title="Ubah Dokter" :subtitle="$doctor->nama">
  <a href="{{ route('doctors.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('doctors.update', $doctor) }}" novalidate>
    @csrf
    @method('PUT')
    <div class="card-body">
      @include('doctors._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('doctors.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
    </div>
  </form>
</div>
@endsection
