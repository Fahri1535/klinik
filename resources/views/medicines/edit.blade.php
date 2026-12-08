@extends('layouts.app')
@section('title', 'Ubah Obat')

@section('content')
<x-page-header title="Ubah Obat" :subtitle="$medicine->kode.' · '.$medicine->nama">
  <a href="{{ route('medicines.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('medicines.update', $medicine) }}" novalidate>
    @csrf
    @method('PUT')
    <div class="card-body">
      @include('medicines._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('medicines.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
    </div>
  </form>
</div>
@endsection
