<?php

namespace App\Http\Requests;

use App\Models\Schedule;
use App\Models\Visit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Buat: admin dan pasien. Ubah: admin (diatur di route).
        return $this->user()?->hasAnyRole(['admin', 'pasien']) ?? false;
    }

    protected function prepareForValidation(): void
    {
        // Pasien selalu mendaftar atas nama dirinya sendiri.
        if ($this->user()->hasRole('pasien') && ! $this->user()->hasRole('admin')) {
            $this->merge(['patient_id' => $this->user()->patient?->id]);
        }
    }

    public function rules(): array
    {
        $baru = $this->isMethod('post');

        return [
            'patient_id'  => ['required', 'exists:patients,id'],
            'doctor_id'   => ['required', 'exists:doctors,id'],
            'schedule_id' => ['required', 'exists:schedules,id'],
            'tanggal'     => array_filter(['required', 'date', $baru ? 'after_or_equal:today' : null]),
            'keluhan'     => ['nullable', 'string', 'max:1000'],
            'status'      => $baru ? ['prohibited'] : ['sometimes', Rule::in(Visit::STATUS)],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $jadwal = Schedule::find($this->input('schedule_id'));

            if ($jadwal->doctor_id != $this->input('doctor_id')) {
                $v->errors()->add('schedule_id', 'Jadwal tidak sesuai dengan dokter yang dipilih.');
                return;
            }

            $hari = Schedule::hariDari($this->input('tanggal'));
            if ($hari !== $jadwal->hari) {
                $v->errors()->add('tanggal', "Jadwal ini hanya untuk hari {$jadwal->hari}, sedangkan tanggal yang dipilih jatuh pada hari {$hari}.");
                return;
            }

            $abaikan = $this->route('visit')?->id;
            $terpakai = Visit::where('schedule_id', $jadwal->id)
                ->whereDate('tanggal', $this->input('tanggal'))
                ->where('status', '!=', 'batal')
                ->when($abaikan, fn ($q) => $q->where('id', '!=', $abaikan))
                ->count();

            if ($terpakai >= $jadwal->kuota) {
                $v->errors()->add('schedule_id', 'Kuota jadwal pada tanggal tersebut sudah penuh. Pilih tanggal atau jadwal lain.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'patient_id.required'      => 'Data pasien belum tersedia. Bila Anda pasien, minta admin menghubungkan akun Anda ke data pasien.',
            'patient_id.exists'        => 'Pasien yang dipilih tidak ditemukan.',
            'doctor_id.required'       => 'Pilih dokter.',
            'doctor_id.exists'         => 'Dokter yang dipilih tidak ditemukan.',
            'schedule_id.required'     => 'Pilih jadwal praktik.',
            'schedule_id.exists'       => 'Jadwal yang dipilih tidak ditemukan.',
            'tanggal.required'         => 'Tanggal kunjungan wajib diisi.',
            'tanggal.date'             => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal'   => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'keluhan.max'              => 'Keluhan maksimal 1000 karakter.',
            'status.in'                => 'Status tidak valid.',
        ];
    }
}
