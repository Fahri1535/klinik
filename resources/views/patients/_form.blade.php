{{-- Dipakai create & edit. Variabel: $patient (Patient), $users (akun pasien yang bisa dihubungkan) --}}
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
  <div class="col-md-6">
    <x-form-field name="user_id" label="Akun pasien" help="Opsional. Hubungkan agar pasien bisa melihat riwayatnya sendiri.">
      <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
        <option value="">Tidak dihubungkan</option>
        @foreach($users as $u)
          <option value="{{ $u->id }}" @selected((string) old('user_id', $patient->user_id) === (string) $u->id)>
            {{ $u->name }} ({{ $u->email }})
          </option>
        @endforeach
      </select>
    </x-form-field>
  </div>

  <div class="col-12">
    <x-form-field name="alamat" label="Alamat">
      <textarea id="alamat" name="alamat" rows="3"
                class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $patient->alamat) }}</textarea>
    </x-form-field>
  </div>
</div>
