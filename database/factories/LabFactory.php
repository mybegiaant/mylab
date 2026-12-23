<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LabFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_lab' => 'Lab ' . fake()->unique()->numerify('##'),
        ];
    }
}
