<?php

namespace App\Http\Requests;

use App\Models\Schedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'doctor_id'   => ['required', 'exists:doctors,id'],
            'hari'        => ['required', Rule::in(Schedule::HARI)],
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota'       => ['required', 'integer', 'min:1', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'doctor_id.required'    => 'Pilih dokter.',
            'doctor_id.exists'      => 'Dokter yang dipilih tidak ditemukan.',
            'hari.required'         => 'Pilih hari praktik.',
            'hari.in'               => 'Hari tidak valid.',
            'jam_mulai.required'    => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
            'jam_selesai.required'  => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
            'jam_selesai.after'     => 'Jam selesai harus setelah jam mulai.',
            'kuota.required'        => 'Kuota wajib diisi.',
            'kuota.integer'         => 'Kuota harus berupa angka.',
            'kuota.min'             => 'Kuota minimal 1.',
            'kuota.max'             => 'Kuota maksimal 200.',
        ];
    }
}
