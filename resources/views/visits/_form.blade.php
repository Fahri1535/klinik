{{-- Dipakai create & edit. Variabel: $visit, $doctors (dengan schedules), $patients (admin), $pasienSaya (pasien) --}}
@php $edit = $visit->exists; @endphp
<div class="row">
  <div class="col-md-6">
    @if($pasienSaya)
      <div class="mb-3">
        <label class="form-label">Pasien</label>
        <input type="text" class="form-control" value="{{ $pasienSaya->nama }} ({{ $pasienSaya->no_rm }})" disabled>
      </div>
    @else
      <x-form-field name="patient_id" label="Pasien" required>
        <select id="patient_id" name="patient_id" class="form-select @error('patient_id') is-invalid @enderror">
          <option value="">Pilih pasien</option>
          @foreach($patients as $p)
            <option value="{{ $p->id }}" @selected((string) old('patient_id', $visit->patient_id) === (string) $p->id)>
              {{ $p->nama }} ({{ $p->no_rm }})
            </option>
          @endforeach
        </select>
      </x-form-field>
    @endif
  </div>

  <div class="col-md-6">
    <x-form-field name="doctor_id" label="Dokter" required>
      <select id="doctor_id" name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror">
        <option value="">Pilih dokter</option>
        @foreach($doctors as $d)
          <option value="{{ $d->id }}" @selected((string) old('doctor_id', $visit->doctor_id) === (string) $d->id)>
            {{ $d->nama }} ({{ $d->spesialisasi }})
          </option>
        @endforeach
      </select>
    </x-form-field>
  </div>

  <div class="col-md-6">
    <x-form-field name="tanggal" label="Tanggal kunjungan" type="date"
                  :value="old('tanggal', $visit->tanggal?->format('Y-m-d'))"
                  :min="$edit ? null : now()->toDateString()" required />
    <div id="info-hari" class="form-hint mt-n2 mb-3"></div>
  </div>

  <div class="col-md-6">
    <x-form-field name="schedule_id" label="Jadwal praktik" required help="Pilih dokter dan tanggal dulu, jadwal yang sesuai akan terpilih otomatis.">
      <select id="schedule_id" name="schedule_id" class="form-select @error('schedule_id') is-invalid @enderror">
        <option value="">Pilih jadwal</option>
        @foreach($doctors as $d)
          @foreach($d->schedules as $s)
            <option value="{{ $s->id }}" data-doctor="{{ $d->id }}" data-hari="{{ $s->hari }}"
                    @selected((string) old('schedule_id', $visit->schedule_id) === (string) $s->id)>
              {{ $s->hari }} · {{ $s->jam_label }} (kuota {{ $s->kuota }})
            </option>
          @endforeach
        @endforeach
      </select>
    </x-form-field>
  </div>

  @if($edit)
    <div class="col-md-6">
      <x-form-field name="status" label="Status">
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
          @foreach(\App\Models\Visit::STATUS as $st)
            <option value="{{ $st }}" @selected(old('status', $visit->status) === $st)>{{ ucfirst($st) }}</option>
          @endforeach
        </select>
      </x-form-field>
    </div>
  @endif

  <div class="col-12">
    <x-form-field name="keluhan" label="Keluhan">
      <textarea id="keluhan" name="keluhan" rows="3" placeholder="Ceritakan keluhan Anda"
                class="form-control @error('keluhan') is-invalid @enderror">{{ old('keluhan', $visit->keluhan) }}</textarea>
    </x-form-field>
  </div>
</div>

<script>
(function () {
  const dok = document.getElementById('doctor_id');
  const jad = document.getElementById('schedule_id');
  const tgl = document.getElementById('tanggal');
  const info = document.getElementById('info-hari');
  const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

  function hariTerpilih() {
    return tgl.value ? HARI[new Date(tgl.value + 'T00:00:00').getDay()] : null;
  }

  function sinkron(ubahPilihan) {
    const h = hariTerpilih();
    [...jad.options].forEach(o => {
      if (!o.value) return;
      const cocok = o.dataset.doctor === dok.value;
      o.hidden = !cocok;
      o.disabled = !cocok;
    });
    const dipilih = jad.options[jad.selectedIndex];
    const tidakValid = !dipilih || !dipilih.value || dipilih.disabled || (h && dipilih.dataset.hari !== h);
    if (ubahPilihan && tidakValid) {
      const cocok = [...jad.options].find(o => o.value && !o.disabled && (!h || o.dataset.hari === h));
      jad.value = cocok ? cocok.value : '';
    }
    info.textContent = h ? 'Tanggal yang dipilih jatuh pada hari ' + h + '.' : '';
  }

  dok.addEventListener('change', () => sinkron(true));
  tgl.addEventListener('change', () => sinkron(true));
  sinkron(false);
})();
</script>
