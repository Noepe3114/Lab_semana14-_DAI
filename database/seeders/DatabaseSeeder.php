<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Registramos el ProductSeeder aquí para que se ejecute de forma ordenada
        $this->call(ProductSeeder::class);
    }
}