<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Band;
use App\Models\BandMembership;
use Illuminate\Database\Seeder;

class BandMembershipSeeder extends Seeder
{
    public function run(): void
    {
        $metallica = Band::where('name', 'Metallica')->first();
        $queen     = Band::where('name', 'Queen')->first();
        $daftPunk  = Band::where('name', 'Daft Punk')->first();

        $hetfield  = Artist::where('full_name', 'James Hetfield')->first();
        $ulrich    = Artist::where('full_name', 'Lars Ulrich')->first();
        $hammett   = Artist::where('full_name', 'Kirk Hammett')->first();
        $trujillo  = Artist::where('full_name', 'Robert Trujillo')->first();
        $mercury   = Artist::where('full_name', 'Freddie Mercury')->first();
        $may       = Artist::where('full_name', 'Brian May')->first();
        $taylor    = Artist::where('full_name', 'Roger Taylor')->first();
        $deacon    = Artist::where('full_name', 'John Deacon')->first();
        $bangalter = Artist::where('full_name', 'Thomas Bangalter')->first();
        $homem     = Artist::where('full_name', 'Guy-Manuel de Homem-Christo')->first();

        $memberships = [
            ['band_id' => $metallica->id, 'artist_id' => $hetfield->id,  'role' => 'Vocalist / Rhythm Guitarist', 'start_date' => '1981-10-01'],
            ['band_id' => $metallica->id, 'artist_id' => $ulrich->id,    'role' => 'Drummer',                     'start_date' => '1981-10-01'],
            ['band_id' => $metallica->id, 'artist_id' => $hammett->id,   'role' => 'Lead Guitarist',              'start_date' => '1983-04-01'],
            ['band_id' => $metallica->id, 'artist_id' => $trujillo->id,  'role' => 'Bassist',                     'start_date' => '2003-02-01'],

            ['band_id' => $queen->id, 'artist_id' => $mercury->id, 'role' => 'Vocalist / Pianist', 'start_date' => '1970-06-01', 'end_date' => '1991-11-24'],
            ['band_id' => $queen->id, 'artist_id' => $may->id,     'role' => 'Lead Guitarist',     'start_date' => '1970-06-01'],
            ['band_id' => $queen->id, 'artist_id' => $taylor->id,  'role' => 'Drummer',            'start_date' => '1970-06-01'],
            ['band_id' => $queen->id, 'artist_id' => $deacon->id,  'role' => 'Bassist',            'start_date' => '1971-02-01', 'end_date' => '1997-01-01'],

            ['band_id' => $daftPunk->id, 'artist_id' => $bangalter->id, 'role' => 'DJ / Producer', 'start_date' => '1993-01-01', 'end_date' => '2021-02-22'],
            ['band_id' => $daftPunk->id, 'artist_id' => $homem->id,     'role' => 'DJ / Producer', 'start_date' => '1993-01-01', 'end_date' => '2021-02-22'],
        ];

        foreach ($memberships as $membership) {
            BandMembership::create($membership);
        }
    }
}
