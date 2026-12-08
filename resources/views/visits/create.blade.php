@extends('layouts.app')
@section('title', 'Daftar Kunjungan')

@section('content')
<x-page-header title="Daftar Kunjungan" subtitle="Nomor antrian dibuat otomatis setelah pendaftaran disimpan.">
  <a href="{{ route('visits.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('visits.store') }}" novalidate>
    @csrf
    <div class="card-body">
      @include('visits._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('visits.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Daftar</button>
    </div>
  </form>
</div>
@endsection
