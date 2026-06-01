<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = ['full_name', 'birth_year', 'birth_country'];

    public function memberships()
    {
        return $this->hasMany(BandMembership::class);
    }

    public function instruments()
    {
        return $this->belongsToMany(Instrument::class, 'artist_instruments');
    }
}
