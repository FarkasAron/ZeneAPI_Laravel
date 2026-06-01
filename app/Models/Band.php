<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Band extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'formed_year', 'origin_country', 'genre_primary'];

    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    public function memberships()
    {
        return $this->hasMany(BandMembership::class);
    }
}
