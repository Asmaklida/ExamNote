<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Etudiant> */
class EtudiantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'matricule' => 'ENF-2026-'.str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'date_naissance' => fake()->dateTimeBetween('2003-01-01', '2008-12-31')->format('Y-m-d'),
            'telephone' => '0'.fake()->numberBetween(600000000, 699999999),
        ];
    }
}
