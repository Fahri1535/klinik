<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Tambah dan ubah data pasien hanya untuk admin.
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('patient')?->id;

        return [
            'nama'          => ['required', 'string', 'max:255'],
            'nik'           => ['nullable', 'digits:16', Rule::unique('patients', 'nik')->ignore($id)],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'alamat'        => ['nullable', 'string', 'max:500'],
            'no_hp'         => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'user_id'       => ['nullable', 'exists:users,id', Rule::unique('patients', 'user_id')->ignore($id)],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'                => 'Nama wajib diisi.',
            'nama.max'                     => 'Nama maksimal 255 karakter.',
            'nik.digits'                   => 'NIK harus 16 digit angka.',
            'nik.unique'                   => 'NIK sudah terdaftar pada pasien lain.',
            'tanggal_lahir.required'       => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date'           => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
            'jenis_kelamin.required'       => 'Pilih jenis kelamin.',
            'jenis_kelamin.in'             => 'Jenis kelamin tidak valid.',
            'alamat.max'                   => 'Alamat maksimal 500 karakter.',
            'no_hp.regex'                  => 'No. HP hanya boleh berisi angka, spasi, tanda + atau - (8-20 karakter).',
            'user_id.exists'               => 'Akun yang dipilih tidak ditemukan.',
            'user_id.unique'               => 'Akun tersebut sudah terhubung ke pasien lain.',
        ];
    }
}
