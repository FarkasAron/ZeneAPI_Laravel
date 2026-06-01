<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Instrument;
use Illuminate\Database\Seeder;

class ArtistInstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $guitar     = Instrument::where('name', 'Guitar')->first();
        $bass       = Instrument::where('name', 'Bass Guitar')->first();
        $drums      = Instrument::where('name', 'Drums')->first();
        $vocals     = Instrument::where('name', 'Vocals')->first();
        $piano      = Instrument::where('name', 'Piano')->first();
        $synth      = Instrument::where('name', 'Synthesizer')->first();

        $map = [
            'James Hetfield'              => [$guitar, $vocals],
            'Lars Ulrich'                 => [$drums],
            'Kirk Hammett'                => [$guitar],
            'Robert Trujillo'             => [$bass],
            'Freddie Mercury'             => [$vocals, $piano],
            'Brian May'                   => [$guitar],
            'Roger Taylor'                => [$drums],
            'John Deacon'                 => [$bass],
            'Thomas Bangalter'            => [$synth],
            'Guy-Manuel de Homem-Christo' => [$synth],
        ];

        foreach ($map as $fullName => $instruments) {
            $artist = Artist::where('full_name', $fullName)->first();
            $artist->instruments()->attach(
                collect($instruments)->pluck('id')->toArray()
            );
        }
    }
}
