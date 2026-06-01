<?php

namespace App\Http\Controllers;

use App\Http\Requests\BandRequest;
use App\Models\Band;

class BandController extends Controller
{
    public function index()
    {
        $bands = Band::all();
        return request()->expectsJson()
            ? $bands
            : view('bands.index', compact('bands'));
    }

    public function create()
    {
        return view('bands.create');
    }

    public function store(BandRequest $request)
    {
        $band = Band::create($request->validated());
        return request()->expectsJson()
            ? response()->json($band, 201)
            : redirect()->route('bands.show', $band);
    }

    public function show(Band $band)
    {
        if (request()->expectsJson()) {
            return $band;
        }
        $band->load('albums', 'memberships.artist');
        return view('bands.show', compact('band'));
    }

    public function edit(Band $band)
    {
        return view('bands.edit', compact('band'));
    }

    public function update(BandRequest $request, Band $band)
    {
        $band->update($request->validated());
        return request()->expectsJson()
            ? $band
            : redirect()->route('bands.show', $band);
    }

    public function destroy(Band $band)
    {
        $band->delete();
        return request()->expectsJson()
            ? response()->noContent()
            : redirect()->route('bands.index');
    }

    public function albums(Band $band)
    {
        return $band->albums;
    }

    public function memberships(Band $band)
    {
        return $band->memberships()->with('artist')->get();
    }
}
