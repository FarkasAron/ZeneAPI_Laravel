<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Track;
use Illuminate\Database\Seeder;

class TrackSeeder extends Seeder
{
    public function run(): void
    {
        $masterOfPuppets     = Album::where('title', 'Master of Puppets')->first();
        $blackAlbum          = Album::where('title', 'Metallica (Black Album)')->first();
        $nightAtTheOpera     = Album::where('title', 'A Night at the Opera')->first();
        $randomAccessMemories = Album::where('title', 'Random Access Memories')->first();

        $tracks = [
            // Master of Puppets
            ['album_id' => $masterOfPuppets->id, 'track_number' => 1, 'title' => 'Battery',                    'duration_seconds' => 313],
            ['album_id' => $masterOfPuppets->id, 'track_number' => 2, 'title' => 'Master of Puppets',          'duration_seconds' => 515],
            ['album_id' => $masterOfPuppets->id, 'track_number' => 3, 'title' => 'The Thing That Should Not Be','duration_seconds' => 396],
            ['album_id' => $masterOfPuppets->id, 'track_number' => 4, 'title' => 'Welcome Home (Sanitarium)',   'duration_seconds' => 388],
            ['album_id' => $masterOfPuppets->id, 'track_number' => 5, 'title' => 'Disposable Heroes',           'duration_seconds' => 496],
            ['album_id' => $masterOfPuppets->id, 'track_number' => 6, 'title' => 'Leper Messiah',               'duration_seconds' => 338],
            ['album_id' => $masterOfPuppets->id, 'track_number' => 7, 'title' => 'Orion',                       'duration_seconds' => 508],
            ['album_id' => $masterOfPuppets->id, 'track_number' => 8, 'title' => 'Damage, Inc.',                'duration_seconds' => 330],

            // Metallica (Black Album)
            ['album_id' => $blackAlbum->id, 'track_number' =>  1, 'title' => 'Enter Sandman',       'duration_seconds' => 331],
            ['album_id' => $blackAlbum->id, 'track_number' =>  2, 'title' => 'Sad But True',         'duration_seconds' => 325],
            ['album_id' => $blackAlbum->id, 'track_number' =>  3, 'title' => 'Holier Than Thou',     'duration_seconds' => 228],
            ['album_id' => $blackAlbum->id, 'track_number' =>  4, 'title' => 'The Unforgiven',       'duration_seconds' => 382],
            ['album_id' => $blackAlbum->id, 'track_number' =>  5, 'title' => 'Wherever I May Roam', 'duration_seconds' => 398],
            ['album_id' => $blackAlbum->id, 'track_number' =>  8, 'title' => 'Nothing Else Matters', 'duration_seconds' => 388],
            ['album_id' => $blackAlbum->id, 'track_number' => 12, 'title' => 'The Struggle Within',  'duration_seconds' => 231],

            // A Night at the Opera
            ['album_id' => $nightAtTheOpera->id, 'track_number' =>  4, 'title' => "You're My Best Friend", 'duration_seconds' => 170],
            ['album_id' => $nightAtTheOpera->id, 'track_number' =>  9, 'title' => 'Love of My Life',       'duration_seconds' => 219],
            ['album_id' => $nightAtTheOpera->id, 'track_number' => 11, 'title' => 'Bohemian Rhapsody',      'duration_seconds' => 354],
            ['album_id' => $nightAtTheOpera->id, 'track_number' => 12, 'title' => 'God Save the Queen',     'duration_seconds' =>  72],

            // Random Access Memories
            ['album_id' => $randomAccessMemories->id, 'track_number' =>  5, 'title' => 'Instant Crush',           'duration_seconds' => 337],
            ['album_id' => $randomAccessMemories->id, 'track_number' =>  6, 'title' => 'Lose Yourself to Dance',   'duration_seconds' => 353],
            ['album_id' => $randomAccessMemories->id, 'track_number' =>  8, 'title' => 'Get Lucky',                'duration_seconds' => 369],
            ['album_id' => $randomAccessMemories->id, 'track_number' => 12, 'title' => 'Doin\' It Right',          'duration_seconds' => 238],
            ['album_id' => $randomAccessMemories->id, 'track_number' => 13, 'title' => 'Contact',                  'duration_seconds' => 416],
        ];

        foreach ($tracks as $track) {
            Track::create($track);
        }
    }
}
