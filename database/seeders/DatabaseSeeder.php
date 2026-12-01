<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil PSBSeeder di sini
        $this->call([
            PSBSeeder::class,
        ]);
    }
}