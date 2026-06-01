<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BandSeeder::class,
            ArtistSeeder::class,
            InstrumentSeeder::class,
            AlbumSeeder::class,
            TrackSeeder::class,
            BandMembershipSeeder::class,
            ArtistInstrumentSeeder::class,
        ]);
    }
}
