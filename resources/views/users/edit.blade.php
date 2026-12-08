@extends('layouts.app')
@section('title', 'Ubah User')

@section('content')
<x-page-header title="Ubah User" :subtitle="$user->name.' · '.$user->email">
  <a href="{{ route('users.index') }}" class="btn">Kembali</a>
</x-page-header>

<div class="card">
  <form method="POST" action="{{ route('users.update', $user) }}" novalidate>
    @csrf
    @method('PUT')
    <div class="card-body">
      @include('users._form')
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a href="{{ route('users.index') }}" class="btn">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
    </div>
  </form>
</div>
@endsection
