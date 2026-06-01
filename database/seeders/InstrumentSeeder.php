<?php

namespace Database\Seeders;

use App\Models\Instrument;
use Illuminate\Database\Seeder;

class InstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $instruments = ['Guitar', 'Bass Guitar', 'Drums', 'Vocals', 'Piano', 'Synthesizer'];

        foreach ($instruments as $name) {
            Instrument::create(['name' => $name]);
        }
    }
}
