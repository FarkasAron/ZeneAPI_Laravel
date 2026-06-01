<?php

namespace Database\Seeders;

use App\Models\Band;
use Illuminate\Database\Seeder;

class BandSeeder extends Seeder
{
    public function run(): void
    {
        $bands = [
            ['name' => 'Metallica',  'formed_year' => 1981, 'origin_country' => 'USA',            'genre_primary' => 'Heavy Metal'],
            ['name' => 'Queen',      'formed_year' => 1970, 'origin_country' => 'United Kingdom', 'genre_primary' => 'Rock'],
            ['name' => 'Daft Punk',  'formed_year' => 1993, 'origin_country' => 'France',         'genre_primary' => 'Electronic'],
        ];

        foreach ($bands as $band) {
            Band::create($band);
        }
    }
}
