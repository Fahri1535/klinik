@extends('layouts.app')
@section('title', 'Ubah Jadwal')

@section('content')
<x-page-header title="Ubah Jadwal Praktik" :subtitle="$schedule->doctor->nama.' · '.$schedule->hari">
  <a href="{{ route('schedules.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('schedules.update', $schedule) }}" novalidate>
    @csrf
    @method('PUT')
    <div class="card-body">
      @include('schedules._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('schedules.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
    </div>
  </form>
</div>
@endsection
