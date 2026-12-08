<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Permission: <modul>.<aksi>
        $modul = ['user', 'pasien', 'dokter', 'jadwal', 'kunjungan', 'rekam-medis', 'obat'];
        $aksi  = ['lihat', 'tambah', 'ubah', 'hapus'];

        $semua = [];
        foreach ($modul as $m) {
            foreach ($aksi as $a) {
                $semua[] = "$m.$a";
                Permission::findOrCreate("$m.$a", 'web');
            }
        }

        $admin  = Role::findOrCreate('admin', 'web');
        $dokter = Role::findOrCreate('dokter', 'web');
        $pasien = Role::findOrCreate('pasien', 'web');

        // Admin: semua, kecuali rekam medis (hanya lihat)
        $admin->syncPermissions(array_values(array_filter(
            $semua,
            fn ($p) => ! str_starts_with($p, 'rekam-medis.') || $p === 'rekam-medis.lihat'
        )));

        // Dokter: lihat pasien/dokter/jadwal/obat, ubah status kunjungan, CRUD rekam medis
        $dokter->syncPermissions([
            'pasien.lihat', 'dokter.lihat', 'jadwal.lihat', 'obat.lihat',
            'kunjungan.lihat', 'kunjungan.ubah',
            'rekam-medis.lihat', 'rekam-medis.tambah', 'rekam-medis.ubah', 'rekam-medis.hapus',
        ]);

        // Pasien: data sendiri (dibatasi lagi lewat Policy/filter di Fase 6)
        $pasien->syncPermissions([
            'pasien.lihat', 'pasien.ubah',
            'dokter.lihat', 'jadwal.lihat',
            'kunjungan.lihat', 'kunjungan.tambah',
            'rekam-medis.lihat',
        ]);
    }
}
