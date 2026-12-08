<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /** Jalankan: php artisan db:seed --class=MedicineSeeder (aman diulang) */
    public function run(): void
    {
        $data = [
            ['OBT-001', 'Paracetamol 500 mg',   'Analgesik',        'tablet',  200, 1000],
            ['OBT-002', 'Amoxicillin 500 mg',   'Antibiotik',       'kapsul',  150, 2500],
            ['OBT-003', 'Ibuprofen 400 mg',     'Antiinflamasi',    'tablet',  120, 1500],
            ['OBT-004', 'Cetirizine 10 mg',     'Antihistamin',     'tablet',   80, 2000],
            ['OBT-005', 'Omeprazole 20 mg',     'Antasida',         'kapsul',   60, 3000],
            ['OBT-006', 'Antasida DOEN',        'Antasida',         'tablet',   90,  800],
            ['OBT-007', 'Vitamin C 500 mg',     'Vitamin',          'tablet',  300,  700],
            ['OBT-008', 'Sirup Paracetamol',    'Analgesik anak',   'botol',    25, 15000],
            ['OBT-009', 'Salep Hidrokortison',  'Obat kulit',       'tube',      8, 12000],
            ['OBT-010', 'ORS',                  'Rehidrasi',        'sachet',    6,  4000],
            ['OBT-011', 'Metformin 500 mg',     'Antidiabetes',     'tablet',   70, 1800],
            ['OBT-012', 'Amlodipine 5 mg',      'Antihipertensi',   'tablet',    5, 2200],
        ];

        foreach ($data as [$kode, $nama, $jenis, $satuan, $stok, $harga]) {
            Medicine::updateOrCreate(['kode' => $kode], compact('nama', 'jenis', 'satuan', 'stok', 'harga'));
        }
    }
}
