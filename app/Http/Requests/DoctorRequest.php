<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('doctor')?->id;

        return [
            'nama'         => ['required', 'string', 'max:255'],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'no_str'       => ['nullable', 'string', 'max:30', Rule::unique('doctors', 'no_str')->ignore($id)],
            'no_hp'        => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'user_id'      => ['nullable', 'exists:users,id', Rule::unique('doctors', 'user_id')->ignore($id)],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'         => 'Nama dokter wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'no_str.unique'         => 'No. STR sudah terdaftar pada dokter lain.',
            'no_hp.regex'           => 'No. HP hanya boleh berisi angka, spasi, tanda + atau - (8-20 karakter).',
            'user_id.exists'        => 'Akun yang dipilih tidak ditemukan.',
            'user_id.unique'        => 'Akun tersebut sudah terhubung ke dokter lain.',
        ];
    }
}
