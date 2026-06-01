<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrackRequest;
use App\Models\Album;
use App\Models\Track;

class TrackController extends Controller
{
    // Web: GET /albums/{album}/tracks — API: GET /api/tracks (no $album)
    public function index(?Album $album = null)
    {
        if (request()->expectsJson()) {
            return Track::all();
        }
        $tracks = $album->tracks()->orderBy('track_number')->get();
        return view('tracks.index', compact('album', 'tracks'));
    }

    // Web only: GET /albums/{album}/tracks/create
    public function create(Album $album)
    {
        return view('tracks.create', compact('album'));
    }

    // Web: POST /albums/{album}/tracks — API: POST /api/tracks
    public function store(TrackRequest $request, ?Album $album = null)
    {
        $data = $request->validated();
        if ($album) {
            $data['album_id'] = $album->id;
        }
        $track = Track::create($data);
        return request()->expectsJson()
            ? response()->json($track, 201)
            : redirect()->route('albums.tracks.index', $album);
    }

    public function show(Track $track)
    {
        if (request()->expectsJson()) {
            return $track;
        }
        $track->load('album.band');
        return view('tracks.show', compact('track'));
    }

    // Web only: GET /tracks/{track}/edit
    public function edit(Track $track)
    {
        $albums = Album::with('band')->get();
        return view('tracks.edit', compact('track', 'albums'));
    }

    public function update(TrackRequest $request, Track $track)
    {
        $track->update($request->validated());
        return request()->expectsJson()
            ? $track
            : redirect()->route('tracks.show', $track);
    }

    public function destroy(Track $track)
    {
        $album = $track->album;
        $track->delete();
        return request()->expectsJson()
            ? response()->noContent()
            : redirect()->route('albums.show', $album);
    }
}
