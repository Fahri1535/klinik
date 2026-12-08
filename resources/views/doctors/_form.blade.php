{{-- Dipakai create & edit. Variabel: $doctor (Doctor), $users (akun dokter yang bisa dihubungkan) --}}
<div class="row">
  <div class="col-md-6">
    <x-form-field name="nama" label="Nama dokter" :value="$doctor->nama" required autocomplete="off" />
  </div>
  <div class="col-md-6">
    <x-form-field name="spesialisasi" label="Spesialisasi" :value="$doctor->spesialisasi" required
                  placeholder="mis. Dokter Umum, Spesialis Anak" autocomplete="off" />
  </div>
  <div class="col-md-6">
    <x-form-field name="no_str" label="No. STR" :value="$doctor->no_str" help="Harus unik. Boleh dikosongkan." autocomplete="off" />
  </div>
  <div class="col-md-6">
    <x-form-field name="no_hp" label="No. HP" type="tel" :value="$doctor->no_hp" placeholder="08xxxxxxxxxx" autocomplete="off" />
  </div>
  <div class="col-12">
    <x-form-field name="user_id" label="Akun dokter" help="Opsional. Hubungkan agar dokter bisa login dan melihat antriannya sendiri.">
      <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
        <option value="">Tidak dihubungkan</option>
        @foreach($users as $u)
          <option value="{{ $u->id }}" @selected((string) old('user_id', $doctor->user_id) === (string) $u->id)>
            {{ $u->name }} ({{ $u->email }})
          </option>
        @endforeach
      </select>
    </x-form-field>
  </div>
</div>
