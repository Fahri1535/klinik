<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Semua role: ubah akun & password. Role pasien: juga data pasien milik sendiri.

    public function edit(Request $request)
    {
        $user = $request->user();
        $patient = $user->hasRole('pasien')
            ? ($user->patient ?? new Patient(['nama' => $user->name]))
            : null;

        return view('profile.edit', compact('user', 'patient'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah dipakai akun lain.',
        ]);

        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Data akun berhasil diperbarui.');
    }

    public function foto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'Pilih file foto terlebih dahulu.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Ukuran maksimal 2 MB.',
        ]);

        $user = $request->user();
        $file = $request->file('foto');
        $nama = Str::uuid().'.'.$file->extension();
        $file->move(public_path('uploads/foto'), $nama);

        $this->hapusBerkasFoto($user->foto);
        $user->update(['foto' => 'uploads/foto/'.$nama]);

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function hapusFoto(Request $request)
    {
        $user = $request->user();
        $this->hapusBerkasFoto($user->foto);
        $user->update(['foto' => null]);

        return redirect()->route('profile.edit')->with('success', 'Foto profil dihapus.');
    }

    private function hapusBerkasFoto(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/foto/')) {
            File::delete(public_path($path));
        }
    }

    public function patient(Request $request)
    {
        $user = $request->user();
        $patient = $user->patient;

        $data = $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'nik'           => ['nullable', 'digits:16', Rule::unique('patients', 'nik')->ignore($patient?->id)],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'alamat'        => ['nullable', 'string', 'max:500'],
            'no_hp'         => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], [
            'nama.required'                 => 'Nama wajib diisi.',
            'nik.digits'                    => 'NIK harus 16 digit angka.',
            'nik.unique'                    => 'NIK sudah terdaftar pada pasien lain.',
            'tanggal_lahir.required'        => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date'            => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
            'jenis_kelamin.required'        => 'Pilih jenis kelamin.',
            'jenis_kelamin.in'              => 'Jenis kelamin tidak valid.',
            'alamat.max'                    => 'Alamat maksimal 500 karakter.',
            'no_hp.regex'                   => 'No. HP hanya boleh berisi angka, spasi, tanda + atau - (8-20 karakter).',
        ]);

        if ($patient) {
            $patient->update($data);
        } else {
            Patient::create($data + ['user_id' => $user->id]);
        }

        return redirect()->route('profile.edit')->with('success', 'Data pasien berhasil disimpan.');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required'         => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required'                 => 'Password baru wajib diisi.',
            'password.min'                      => 'Password baru minimal 8 karakter.',
            'password.confirmed'                => 'Konfirmasi password tidak sama.',
            'password.different'                => 'Password baru harus berbeda dari password saat ini.',
        ]);

        $request->user()->update(['password' => $request->password]);

        return redirect()->route('profile.edit')->with('success', 'Password berhasil diganti.');
    }
}
