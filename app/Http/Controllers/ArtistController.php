<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArtistRequest;
use App\Models\Artist;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::all();
        return request()->expectsJson()
            ? $artists
            : view('artists.index', compact('artists'));
    }

    public function create()
    {
        return view('artists.create');
    }

    public function store(ArtistRequest $request)
    {
        $artist = Artist::create($request->validated());
        return request()->expectsJson()
            ? response()->json($artist, 201)
            : redirect()->route('artists.show', $artist);
    }

    public function show(Artist $artist)
    {
        if (request()->expectsJson()) {
            return $artist;
        }
        $artist->load('memberships.band', 'instruments');
        return view('artists.show', compact('artist'));
    }

    public function edit(Artist $artist)
    {
        return view('artists.edit', compact('artist'));
    }

    public function update(ArtistRequest $request, Artist $artist)
    {
        $artist->update($request->validated());
        return request()->expectsJson()
            ? $artist
            : redirect()->route('artists.show', $artist);
    }

    public function destroy(Artist $artist)
    {
        $artist->delete();
        return request()->expectsJson()
            ? response()->noContent()
            : redirect()->route('artists.index');
    }

    public function instruments(Artist $artist)
    {
        return $artist->instruments;
    }
}
