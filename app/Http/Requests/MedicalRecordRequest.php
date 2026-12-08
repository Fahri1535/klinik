<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('dokter') ?? false;
    }

    protected function prepareForValidation(): void
    {
        // Buang baris resep yang benar-benar kosong.
        $items = collect($this->input('items', []))
            ->filter(fn ($r) => filled($r['medicine_id'] ?? null) || filled($r['jumlah'] ?? null) || filled($r['aturan_pakai'] ?? null))
            ->values()
            ->all();

        $this->merge(['items' => $items]);
    }

    public function rules(): array
    {
        return [
            'visit_id'                => $this->isMethod('post') ? ['required', 'exists:visits,id', 'unique:medical_records,visit_id'] : ['prohibited'],
            'diagnosa'                => ['required', 'string', 'max:2000'],
            'tindakan'                => ['nullable', 'string', 'max:2000'],
            'catatan'                 => ['nullable', 'string', 'max:2000'],
            'items'                   => ['nullable', 'array', 'max:30'],
            'items.*.medicine_id'     => ['required', 'exists:medicines,id', 'distinct'],
            'items.*.jumlah'          => ['required', 'integer', 'min:1', 'max:1000'],
            'items.*.aturan_pakai'    => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'visit_id.required'            => 'Kunjungan tidak ditemukan.',
            'visit_id.exists'              => 'Kunjungan tidak ditemukan.',
            'visit_id.unique'              => 'Kunjungan ini sudah memiliki rekam medis.',
            'diagnosa.required'            => 'Diagnosa wajib diisi.',
            'diagnosa.max'                 => 'Diagnosa maksimal 2000 karakter.',
            'items.*.medicine_id.required' => 'Pilih obat pada setiap baris resep.',
            'items.*.medicine_id.exists'   => 'Obat yang dipilih tidak ditemukan.',
            'items.*.medicine_id.distinct' => 'Obat yang sama tidak boleh dipilih dua kali.',
            'items.*.jumlah.required'      => 'Jumlah obat wajib diisi.',
            'items.*.jumlah.integer'       => 'Jumlah obat harus berupa angka bulat.',
            'items.*.jumlah.min'           => 'Jumlah obat minimal 1.',
            'items.*.jumlah.max'           => 'Jumlah obat maksimal 1000.',
        ];
    }
}
