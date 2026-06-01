<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlbumRequest;
use App\Models\Album;
use App\Models\Band;

class AlbumController extends Controller
{
    // Web: GET /bands/{band}/albums — API: GET /api/albums (no $band)
    public function index(?Band $band = null)
    {
        if (request()->expectsJson()) {
            return Album::all();
        }
        $albums = $band->albums;
        return view('albums.index', compact('band', 'albums'));
    }

    // Web only: GET /bands/{band}/albums/create
    public function create(Band $band)
    {
        return view('albums.create', compact('band'));
    }

    // Web: POST /bands/{band}/albums — API: POST /api/albums
    public function store(AlbumRequest $request, ?Band $band = null)
    {
        $data = $request->validated();
        if ($band) {
            $data['band_id'] = $band->id;
        }
        $album = Album::create($data);
        return request()->expectsJson()
            ? response()->json($album, 201)
            : redirect()->route('bands.albums.index', $band);
    }

    public function show(Album $album)
    {
        if (request()->expectsJson()) {
            return $album;
        }
        $album->load('band', 'tracks');
        return view('albums.show', compact('album'));
    }

    // Web only: GET /albums/{album}/edit
    public function edit(Album $album)
    {
        $bands = Band::all();
        return view('albums.edit', compact('album', 'bands'));
    }

    public function update(AlbumRequest $request, Album $album)
    {
        $album->update($request->validated());
        return request()->expectsJson()
            ? $album
            : redirect()->route('albums.show', $album);
    }

    public function destroy(Album $album)
    {
        $band = $album->band;
        $album->delete();
        return request()->expectsJson()
            ? response()->noContent()
            : redirect()->route('bands.show', $band);
    }

    public function tracks(Album $album)
    {
        return $album->tracks()->orderBy('track_number')->get();
    }
}
