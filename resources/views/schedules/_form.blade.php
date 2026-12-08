{{-- Dipakai create & edit. Variabel: $schedule (Schedule), $doctors --}}
<div class="row">
  <div class="col-md-6">
    <x-form-field name="doctor_id" label="Dokter" required>
      <select id="doctor_id" name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror">
        <option value="">Pilih dokter</option>
        @foreach($doctors as $d)
          <option value="{{ $d->id }}" @selected((string) old('doctor_id', $schedule->doctor_id) === (string) $d->id)>
            {{ $d->nama }} ({{ $d->spesialisasi }})
          </option>
        @endforeach
      </select>
    </x-form-field>
  </div>
  <div class="col-md-6">
    <x-form-field name="hari" label="Hari praktik" required>
      <select id="hari" name="hari" class="form-select @error('hari') is-invalid @enderror">
        <option value="">Pilih hari</option>
        @foreach(\App\Models\Schedule::HARI as $h)
          <option value="{{ $h }}" @selected(old('hari', $schedule->hari) === $h)>{{ $h }}</option>
        @endforeach
      </select>
    </x-form-field>
  </div>
  <div class="col-md-4">
    <x-form-field name="jam_mulai" label="Jam mulai" type="time" :value="$schedule->jam_mulai_hm ?? null" required />
  </div>
  <div class="col-md-4">
    <x-form-field name="jam_selesai" label="Jam selesai" type="time" :value="$schedule->jam_selesai_hm ?? null" required
                  help="Harus setelah jam mulai." />
  </div>
  <div class="col-md-4">
    <x-form-field name="kuota" label="Kuota pasien per hari" type="number" min="1" max="200" :value="$schedule->kuota" required />
  </div>
</div>
