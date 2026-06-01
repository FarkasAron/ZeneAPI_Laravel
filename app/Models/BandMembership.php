<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BandMembership extends Model
{
    use HasFactory;

    protected $fillable = ['band_id', 'artist_id', 'role', 'active_period', 'start_date', 'end_date'];

    public function band()
    {
        return $this->belongsTo(Band::class);
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}
