{{-- Dipakai create & edit. Variabel: $user (User) --}}
@php
  $roleSekarang = old('role', $user->exists ? $user->roles->first()?->name : null);
  $baru = ! $user->exists;
@endphp
<div class="row">
  <div class="col-md-6">
    <x-form-field name="name" label="Nama" :value="$user->name" required autocomplete="off" />
  </div>
  <div class="col-md-6">
    <x-form-field name="email" label="Email" type="email" :value="$user->email" required autocomplete="off" />
  </div>
  <div class="col-md-6">
    <x-form-field name="password" label="Password" type="password" :required="$baru" autocomplete="new-password"
                  :help="$baru ? 'Minimal 8 karakter.' : 'Kosongkan bila tidak ingin mengganti password.'" />
  </div>
  <div class="col-md-6">
    <x-form-field name="password_confirmation" label="Konfirmasi password" type="password" :required="$baru" autocomplete="new-password" />
  </div>
  <div class="col-md-6">
    <x-form-field name="role" label="Role" required
                  help="Hubungkan akun dokter/pasien ke datanya lewat menu Dokter atau Pasien.">
      <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
        <option value="">Pilih role</option>
        @foreach(\App\Http\Requests\UserRequest::ROLES as $r)
          <option value="{{ $r }}" @selected($roleSekarang === $r)>{{ ucfirst($r) }}</option>
        @endforeach
      </select>
    </x-form-field>
  </div>
</div>
