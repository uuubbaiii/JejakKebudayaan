<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Menjalankan seeder yang mengisi konten awal situs. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CultureSeeder::class);
    }
}
