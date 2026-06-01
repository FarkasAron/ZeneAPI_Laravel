<?php

namespace Database\Seeders;

use App\Models\Artist;
use Illuminate\Database\Seeder;

class ArtistSeeder extends Seeder
{
    public function run(): void
    {
        $artists = [
            ['full_name' => 'James Hetfield',              'birth_year' => 1963, 'birth_country' => 'USA'],
            ['full_name' => 'Lars Ulrich',                 'birth_year' => 1973, 'birth_country' => 'Denmark'],
            ['full_name' => 'Kirk Hammett',                'birth_year' => 1962, 'birth_country' => 'USA'],
            ['full_name' => 'Robert Trujillo',             'birth_year' => 1964, 'birth_country' => 'USA'],
            ['full_name' => 'Freddie Mercury',             'birth_year' => 1946, 'birth_country' => 'Tanzania'],
            ['full_name' => 'Brian May',                   'birth_year' => 1947, 'birth_country' => 'United Kingdom'],
            ['full_name' => 'Roger Taylor',                'birth_year' => 1949, 'birth_country' => 'United Kingdom'],
            ['full_name' => 'John Deacon',                 'birth_year' => 1951, 'birth_country' => 'United Kingdom'],
            ['full_name' => 'Thomas Bangalter',            'birth_year' => 1975, 'birth_country' => 'France'],
            ['full_name' => 'Guy-Manuel de Homem-Christo', 'birth_year' => 1974, 'birth_country' => 'France'],
        ];

        foreach ($artists as $artist) {
            Artist::create($artist);
        }
    }
}
