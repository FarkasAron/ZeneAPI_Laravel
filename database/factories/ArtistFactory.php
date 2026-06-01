<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArtistFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name'     => $this->faker->name(),
            'birth_year'    => $this->faker->numberBetween(1940, 2000),
            'birth_country' => $this->faker->country(),
        ];
    }
}
