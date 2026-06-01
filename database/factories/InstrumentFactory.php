<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InstrumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement([
                'Guitar', 'Bass Guitar', 'Drums', 'Vocals', 'Piano',
                'Synthesizer', 'Violin', 'Trumpet', 'Saxophone', 'Flute',
                'Harmonica', 'Cello', 'Banjo', 'Mandolin', 'Ukulele',
            ]),
        ];
    }
}
