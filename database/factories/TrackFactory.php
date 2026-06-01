<?php

namespace Database\Factories;

use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrackFactory extends Factory
{
    public function definition(): array
    {
        return [
            'album_id'         => Album::factory(),
            'track_number'     => $this->faker->numberBetween(1, 15),
            'title'            => ucfirst($this->faker->words(mt_rand(1, 5), true)),
            'duration_seconds' => $this->faker->numberBetween(90, 600),
            'total_streams'    => $this->faker->numberBetween(0, 5_000_000),
        ];
    }
}
