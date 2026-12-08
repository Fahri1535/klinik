{{-- Dialog konfirmasi batalkan kunjungan. Variabel: $visit. Letakkan di luar tabel (akhir halaman). --}}
@if(in_array('batal', $visit->statusTujuan(auth()->user())))
  <x-delete-modal :id="'batal-'.$visit->id" :action="route('visits.status', $visit)" method="PATCH" :fields="['status' => 'batal']"
                  title="Batalkan kunjungan?" :name="'Antrian #'.$visit->no_antrian.' · '.$visit->patient->nama"
                  note="Status kunjungan akan diubah menjadi batal." confirm="Ya, batalkan" cancel="Kembali"
                  icon="calendar-x" name-icon="calendar-event" />
@endif
