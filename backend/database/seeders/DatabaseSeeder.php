<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ReferenceSeeder::class,
            ComptesDemoSeeder::class,
            DonneesAcademiquesSeeder::class,
            DeliberationSeeder::class,
        ]);
    }
}
