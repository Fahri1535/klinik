<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class Fase5Seeder extends Seeder
{
    /** Diarahkan ke seeder tunggal agar data demo tidak dobel. */
    public function run(): void
    {
        $this->call(DemoDataSeeder::class);
    }
}
