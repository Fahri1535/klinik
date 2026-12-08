@extends('layouts.app')
@section('title', 'Tambah Jadwal')

@section('content')
<x-page-header title="Tambah Jadwal Praktik" subtitle="Tentukan hari, jam, dan kuota pasien.">
  <a href="{{ route('schedules.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('schedules.store') }}" novalidate>
    @csrf
    <div class="card-body">
      @include('schedules._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('schedules.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
@endsection
