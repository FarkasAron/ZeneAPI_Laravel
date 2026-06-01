<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Band;
use Illuminate\Database\Seeder;

class AlbumSeeder extends Seeder
{
    public function run(): void
    {
        $metallica = Band::where('name', 'Metallica')->first();
        $queen     = Band::where('name', 'Queen')->first();
        $daftPunk  = Band::where('name', 'Daft Punk')->first();

        $albums = [
            ['band_id' => $metallica->id, 'title' => 'Master of Puppets',       'release_year' => 1986, 'total_streams' => 0],
            ['band_id' => $metallica->id, 'title' => 'Metallica (Black Album)',  'release_year' => 1991, 'total_streams' => 0],
            ['band_id' => $queen->id,     'title' => 'A Night at the Opera',     'release_year' => 1975, 'total_streams' => 0],
            ['band_id' => $daftPunk->id,  'title' => 'Random Access Memories',   'release_year' => 2013, 'total_streams' => 0],
        ];

        foreach ($albums as $album) {
            Album::create($album);
        }
    }
}
