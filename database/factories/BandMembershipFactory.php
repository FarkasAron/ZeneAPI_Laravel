<?php

namespace Database\Factories;

use App\Models\Artist;
use App\Models\Band;
use Illuminate\Database\Eloquent\Factories\Factory;

class BandMembershipFactory extends Factory
{
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-40 years', '-5 years');

        return [
            'band_id'       => Band::factory(),
            'artist_id'     => Artist::factory(),
            'role'          => $this->faker->randomElement([
                'Vocalist', 'Lead Guitarist', 'Rhythm Guitarist',
                'Bassist', 'Drummer', 'Keyboardist', 'DJ / Producer',
            ]),
            'active_period' => null,
            'start_date'    => $start->format('Y-m-d'),
            'end_date'      => null,
        ];
    }
}
