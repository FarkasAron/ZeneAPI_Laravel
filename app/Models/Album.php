<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = ['band_id', 'title', 'release_year', 'cover_url', 'total_streams'];

    public function band()
    {
        return $this->belongsTo(Band::class);
    }

    public function tracks()
    {
        return $this->hasMany(Track::class);
    }
}
