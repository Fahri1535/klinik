@extends('layouts.app')
@section('title', 'Tambah User')

@section('content')
<x-page-header title="Tambah User" subtitle="Buat akun baru dan tentukan role-nya.">
  <a href="{{ route('users.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('users.store') }}" novalidate>
    @csrf
    <div class="card-body">
      @include('users._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('users.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
@endsection
