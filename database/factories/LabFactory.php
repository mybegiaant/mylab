<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LabFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_lab' => 'Lab ' . fake()->unique()->numerify('##'),
            'lokasi' => 'Gedung ' . fake()->randomLetter() . ' Lt. ' . fake()->numberBetween(1, 3),
            'kapasitas' => fake()->numberBetween(20, 40),
            'status' => 'aktif',
        ];
    }

    public function tidakDapatDipinjam(): static
    {
        return $this->state(fn () => ['status' => 'tidak_dapat_dipinjam']);
    }
}
