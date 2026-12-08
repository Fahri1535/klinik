@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<x-page-header title="Profil Saya" subtitle="Ubah data akun dan password Anda." />

<div class="row g-3">
  {{-- Data akun --}}
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header"><h3 class="card-title">Data akun</h3></div>

      {{-- Foto profil --}}
      <div class="profile-photo">
        <div class="profile-photo-avatar">
          <span class="avatar avatar-xl" @if($user->foto_url) style="background-image: url('{{ $user->foto_url }}')" @endif>
            {{ $user->foto_url ? '' : mb_strtoupper(mb_substr($user->name, 0, 1)) }}
          </span>
          <form method="POST" action="{{ route('profile.foto') }}" enctype="multipart/form-data" id="form-foto">
            @csrf
            <input type="file" name="foto" id="input-foto" accept="image/jpeg,image/png,image/webp" hidden onchange="this.form.submit()">
            <label for="input-foto" class="profile-photo-btn" title="{{ $user->foto_url ? 'Ganti foto' : 'Unggah foto' }}" aria-label="{{ $user->foto_url ? 'Ganti foto' : 'Unggah foto' }}">
              <i class="ti ti-camera"></i>
            </label>
          </form>
        </div>
        <div class="profile-photo-info">
          <div class="fw-semibold">Foto profil</div>
          <div class="text-secondary small">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
          @error('foto')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
          <div class="d-flex gap-2 mt-2">
            <label for="input-foto" class="btn btn-sm mb-0"><i class="ti ti-upload me-1"></i>{{ $user->foto_url ? 'Ganti foto' : 'Unggah foto' }}</label>
            @if($user->foto_url)
              <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modal-hapus-foto"><i class="ti ti-trash me-1"></i>Hapus</button>
            @endif
          </div>
        </div>
      </div>

      <form method="POST" action="{{ route('profile.update') }}" novalidate class="d-flex flex-column flex-fill">
        @csrf @method('PATCH')
        <div class="card-body">
          <x-form-field name="name" label="Nama" :value="$user->name" required autocomplete="name" />
          <x-form-field name="email" label="Email" type="email" :value="$user->email" required autocomplete="email" />
          <div class="mb-0">
            <label class="form-label">Role</label>
            <div>
              @foreach($user->getRoleNames() as $r)
                <span class="badge bg-teal-lt">{{ ucfirst($r) }}</span>
              @endforeach
            </div>
          </div>
        </div>
        <div class="card-footer d-flex justify-content-end mt-auto">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  {{-- Ganti password --}}
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header"><h3 class="card-title">Ganti password</h3></div>
      <form method="POST" action="{{ route('profile.password') }}" novalidate class="d-flex flex-column flex-fill">
        @csrf @method('PUT')
        <div class="card-body">
          <x-form-field name="current_password" label="Password saat ini" type="password" required autocomplete="current-password" />
          <x-form-field name="password" label="Password baru" type="password" required help="Minimal 8 karakter." autocomplete="new-password" />
          <x-form-field name="password_confirmation" label="Ulangi password baru" type="password" required autocomplete="new-password" />
        </div>
        <div class="card-footer d-flex justify-content-end mt-auto">
          <button type="submit" class="btn btn-primary">Ganti Password</button>
        </div>
      </form>
    </div>
  </div>

  {{-- Data pasien (hanya role pasien) --}}
  @if($patient)
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data pasien</h3>
        @if($patient->exists)
          <div class="card-options"><span class="text-secondary">No. RM: <strong>{{ $patient->no_rm }}</strong></span></div>
        @endif
      </div>
      <form method="POST" action="{{ route('profile.patient') }}" novalidate>
        @csrf @method('PUT')
        <div class="card-body">
          @unless($patient->exists)
            <div class="alert alert-info">Lengkapi data berikut agar Anda bisa mendaftar kunjungan. No. RM dibuat otomatis setelah disimpan.</div>
          @endunless
          <div class="row">
            <div class="col-md-6">
              <x-form-field name="nama" label="Nama lengkap" :value="$patient->nama" required autocomplete="off" />
            </div>
            <div class="col-md-6">
              <x-form-field name="nik" label="NIK" :value="$patient->nik" inputmode="numeric" maxlength="16"
                            placeholder="16 digit angka" help="Boleh dikosongkan bila belum ada." autocomplete="off" />
            </div>
            <div class="col-md-6">
              <x-form-field name="tanggal_lahir" label="Tanggal lahir" type="date"
                            :value="$patient->tanggal_lahir?->format('Y-m-d')" :max="now()->toDateString()" required />
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label required">Jenis kelamin</label>
              <div class="pt-1">
                @foreach(['L' => 'Laki-laki', 'P' => 'Perempuan'] as $nilai => $teks)
                  <label class="form-check form-check-inline">
                    <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio"
                           name="jenis_kelamin" value="{{ $nilai }}"
                           @checked(old('jenis_kelamin', $patient->jenis_kelamin) === $nilai)>
                    <span class="form-check-label">{{ $teks }}</span>
                  </label>
                @endforeach
              </div>
              @error('jenis_kelamin')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <x-form-field name="no_hp" label="No. HP" type="tel" :value="$patient->no_hp" placeholder="08xxxxxxxxxx" autocomplete="off" />
            </div>
            <div class="col-12">
              <x-form-field name="alamat" label="Alamat">
                <textarea id="alamat" name="alamat" rows="3"
                          class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $patient->alamat) }}</textarea>
              </x-form-field>
            </div>
          </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
          <button type="submit" class="btn btn-primary">Simpan Data Pasien</button>
        </div>
      </form>
    </div>
  </div>
  @endif
</div>
@if($user->foto_url)
  <x-delete-modal id="modal-hapus-foto" :action="route('profile.foto.hapus')" title="Hapus foto profil?" name="Foto profil"
                  note="Foto akan dihapus dan avatar kembali memakai huruf awal nama." name-icon="photo" />
@endif
@endsection
