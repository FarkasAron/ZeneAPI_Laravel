<?php

namespace Database\Factories;

use App\Models\Band;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlbumFactory extends Factory
{
    public function definition(): array
    {
        return [
            'band_id'       => Band::factory(),
            'title'         => ucfirst($this->faker->words(mt_rand(1, 4), true)),
            'release_year'  => $this->faker->numberBetween(1960, 2024),
            'cover_url'     => null,
            'total_streams' => $this->faker->numberBetween(0, 10_000_000),
        ];
    }
}
