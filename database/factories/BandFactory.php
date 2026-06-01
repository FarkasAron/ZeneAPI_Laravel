<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BandFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'           => $this->faker->unique()->words(mt_rand(1, 3), true),
            'formed_year'    => $this->faker->numberBetween(1950, 2023),
            'origin_country' => $this->faker->country(),
            'genre_primary'  => $this->faker->randomElement([
                'Rock', 'Metal', 'Pop', 'Jazz', 'Electronic',
                'Hip-Hop', 'Classical', 'Blues', 'Punk', 'Folk',
            ]),
        ];
    }
}
