@extends('layouts.app')
@section('title', 'User & Role')

@push('styles')
<style>
  /* Tabel user: ringkas, warna netral */
  .tabel-user-wrap > table.tabel-user { min-width: 0; width: 100%; }
  .tabel-user-wrap .tabel-user thead th { padding: .7rem .9rem; font-size: .72rem; font-weight: 600; letter-spacing: .05em; text-transform: uppercase;
    background: #F3F4F6; color: #4B5563; border-bottom: 1px solid #E5E7EB; }
  .tabel-user tbody td { padding: .4rem .9rem; border-bottom: 1px solid #F0F1F3; }
  .tabel-user tbody tr:hover td { background: #F9FAFB; }
  .tabel-user tbody tr:hover td:first-child { box-shadow: none; }
  .table-flag.tabel-user tr.row-active td { background-color: #F9FAFB; }
  .table-flag.tabel-user tr.row-active td:first-child { border-left-color: #94A3B8; }
  .tabel-user .no-col { width: 1%; white-space: nowrap; color: #6B7280; font-size: .85rem; text-align: center; }
  .tabel-user .nama-user { font-size: .9rem; color: #111827; }
  .tabel-user .avatar-mini { display: inline-flex; align-items: center; justify-content: center; width: 1.4rem; height: 1.4rem; border-radius: 50%;
    font-size: .6rem; font-weight: 700; line-height: 1; background: #E5E7EB; color: #374151; flex: none; }
  .tabel-user .badge-anda { font-size: .65rem; font-weight: 600; padding: .15rem .5rem; border-radius: 999px; background: #E5E7EB; color: #374151; }
  .tabel-user td.email-col { color: #6B7280; font-size: .875rem; }
  .tabel-user .role-pill { border-radius: 999px; padding: .3rem .75rem; font-weight: 600; font-size: .75rem; }
  .tabel-user .role-pill.bg-teal-lt { background: #E0E7FF; color: #3730A3; }
  .tabel-user .role-pill.bg-azure-lt { background: #DBEAFE; color: #1E40AF; }
  .tabel-user .role-pill.bg-secondary-lt { background: #F3F4F6; color: #374151; }
  .tabel-user th.aksi-head, .tabel-user td.aksi-col { text-align: right; width: 1%; white-space: nowrap; }
  .tabel-user .btn-icon { width: 2rem; height: 2rem; border-radius: .6rem; }
  .tabel-user .btn-spacer { visibility: hidden; pointer-events: none; }

  :root[data-bs-theme="dark"] .tabel-user-wrap .tabel-user thead th { background: #1A2426; color: #A9B6B8; border-bottom-color: #2A3638; }
  :root[data-bs-theme="dark"] .tabel-user tbody td { border-bottom-color: #1F2B2D; }
  :root[data-bs-theme="dark"] .tabel-user tbody tr:hover td,
  :root[data-bs-theme="dark"] .table-flag.tabel-user tr.row-active td { background: #162022; }
  :root[data-bs-theme="dark"] .tabel-user .avatar-mini { background: #2A3638; color: #D5DEE0; }
  :root[data-bs-theme="dark"] .tabel-user .nama-user { color: #F2F5F6; }
  :root[data-bs-theme="dark"] .tabel-user .no-col { color: #9AA8AA; }
  :root[data-bs-theme="dark"] .tabel-user .badge-anda { background: #2A3638; color: #D5DEE0; }
  :root[data-bs-theme="dark"] .tabel-user td.email-col { color: #9AA8AA; }
  :root[data-bs-theme="dark"] .tabel-user .role-pill.bg-teal-lt { background: rgba(129,140,248,.18); color: #C7D2FE; }
  :root[data-bs-theme="dark"] .tabel-user .role-pill.bg-azure-lt { background: rgba(96,165,250,.18); color: #BFDBFE; }
  :root[data-bs-theme="dark"] .tabel-user .role-pill.bg-secondary-lt { background: #2A3638; color: #D5DEE0; }
</style>
@endpush

@section('content')
@php
  $kataCari = request('q');
  $roleFilter = request('role');
  $warnaRole = ['admin' => 'bg-teal-lt', 'dokter' => 'bg-azure-lt', 'pasien' => 'bg-secondary-lt'];
  $teksKosong = ($kataCari || $roleFilter) ? 'Tidak ada user yang cocok dengan pencarian' : 'Belum ada data user';
@endphp

<x-page-header title="User & Role" subtitle="Kelola akun login dan hak akses.">
  <a href="{{ route('users.create') }}" class="btn btn-primary">
    <i class="ti ti-plus me-1"></i>Tambah User
  </a>
</x-page-header>

<div class="row row-cards mb-3">
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Total User" :value="\App\Models\User::count()" icon="users" />
  </div>
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Admin" :value="\App\Models\User::role('admin')->count()" icon="shield-lock" tone="teal" />
  </div>
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Dokter" :value="\App\Models\User::role('dokter')->count()" icon="stethoscope" tone="azure" />
  </div>
  <div class="col-sm-6 col-lg-3">
    <x-mini-stat label="Pasien" :value="\App\Models\User::role('pasien')->count()" icon="user-heart" tone="green" />
  </div>
</div>


<div class="card">
  <div class="card-body border-bottom py-3">
    <form method="GET" action="{{ route('users.index') }}" class="d-flex flex-wrap gap-2">
      <div class="input-icon flex-fill">
        <span class="input-icon-addon"><i class="ti ti-search"></i></span>
        <input type="search" name="q" value="{{ $kataCari }}" class="form-control" placeholder="Cari nama atau email…">
      </div>
      <select name="role" class="form-select w-auto">
        <option value="">Semua role</option>
        @foreach(\App\Http\Requests\UserRequest::ROLES as $r)
          <option value="{{ $r }}" @selected($roleFilter === $r)>{{ ucfirst($r) }}</option>
        @endforeach
      </select>
      <x-sort-button :options="['name' => 'Nama', 'email' => 'Email', 'role' => 'Role']" />
      <button type="submit" class="btn">Cari</button>
      @if($kataCari || $roleFilter)
        <a href="{{ route('users.index') }}" class="btn btn-link">Reset</a>
      @endif
    </form>
  </div>

  <div class="table-responsive tabel-user-wrap">
    <table class="table table-vcenter card-table table-flag tabel-user">
      <thead>
        <tr>
          <th class="no-col">No</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Role</th>
          <th class="aksi-head">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $u)
          @php $nama = $u->roles->first()?->name; @endphp
          <tr class="{{ $u->id === auth()->id() ? 'row-active' : '' }}">
            <td class="no-col">{{ $users->firstItem() + $loop->index }}</td>
            <td>
              @php
                $kata = preg_split('/\s+/', trim(preg_replace('/^(drg|dr)\.?\s+/i', '', (string) $u->name)));
                $inisial = mb_strtoupper(mb_substr($kata[0] ?? '', 0, 1).mb_substr($kata[1] ?? '', 0, 1));
              @endphp
              <div class="d-flex align-items-center gap-2">
                <span class="fw-medium nama-user">{{ $u->name }}</span>
                <span class="avatar-mini" aria-hidden="true">{{ $inisial ?: '?' }}</span>
                @if($u->id === auth()->id())<span class="badge-anda">Anda</span>@endif
              </div>
            </td>
            <td class="email-col">{{ $u->email }}</td>
            <td>
              @if($nama)
                <span class="badge role-pill {{ $warnaRole[$nama] ?? 'bg-secondary-lt' }}"><i class="ti ti-{{ ['admin' => 'shield-lock', 'dokter' => 'stethoscope', 'pasien' => 'user-heart'][$nama] ?? 'user' }} me-1"></i>{{ ucfirst($nama) }}</span>
              @else
                <span class="text-secondary">-</span>
              @endif
            </td>
            <td class="aksi-col">
              <div class="btn-list flex-nowrap justify-content-end">
              <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-icon btn-ghost-secondary" title="Ubah" aria-label="Ubah"><i class="ti ti-pencil"></i></a>
              @if($u->id !== auth()->id())
                <button type="button" class="btn btn-sm btn-icon btn-ghost-danger"
                        data-bs-toggle="modal" data-bs-target="#hapus-{{ $u->id }}" title="Hapus" aria-label="Hapus"><i class="ti ti-trash"></i></button>
              @else
                <span class="btn btn-sm btn-icon btn-spacer" aria-hidden="true"></span>
              @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">
              <x-empty-state :text="$teksKosong" icon="users" />
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($users->total() > 0)
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="text-secondary small">
        Menampilkan {{ $users->firstItem() }}-{{ $users->lastItem() }} dari {{ $users->total() }} user
      </div>
      @if($users->hasPages())
        <div>{{ $users->links() }}</div>
      @endif
    </div>
  @endif
</div>

@foreach($users as $u)
  @if($u->id !== auth()->id())
    <x-delete-modal :id="'hapus-'.$u->id" :action="route('users.destroy', $u)" :name="$u->name" />
  @endif
@endforeach
@endsection
