<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Role + akun demo + data contoh ringkas (semuanya aman dijalankan berulang).
        $this->call(DemoDataSeeder::class);
    }
}
