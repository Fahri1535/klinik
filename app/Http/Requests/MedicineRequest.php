<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MedicineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('medicine')?->id;

        return [
            'kode'   => ['required', 'string', 'max:30', Rule::unique('medicines', 'kode')->ignore($id)],
            'nama'   => ['required', 'string', 'max:255'],
            'jenis'  => ['nullable', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok'   => ['required', 'integer', 'min:0', 'max:1000000'],
            'harga'  => ['required', 'integer', 'min:0', 'max:100000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required'   => 'Kode obat wajib diisi.',
            'kode.unique'     => 'Kode obat sudah dipakai obat lain.',
            'nama.required'   => 'Nama obat wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
            'stok.required'   => 'Stok wajib diisi.',
            'stok.integer'    => 'Stok harus berupa angka bulat.',
            'stok.min'        => 'Stok tidak boleh negatif.',
            'harga.required'  => 'Harga wajib diisi.',
            'harga.integer'   => 'Harga harus berupa angka bulat (rupiah).',
            'harga.min'       => 'Harga tidak boleh negatif.',
        ];
    }
}
