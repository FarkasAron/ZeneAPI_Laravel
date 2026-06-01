<?php

namespace App\Http\Controllers;

use App\Http\Requests\BandMembershipRequest;
use App\Models\Artist;
use App\Models\Band;
use App\Models\BandMembership;

class BandMembershipController extends Controller
{
    public function index()
    {
        if (request()->expectsJson()) {
            return BandMembership::with(['band', 'artist'])->get();
        }
        $memberships = BandMembership::with('band', 'artist')->get();
        return view('band_memberships.index', compact('memberships'));
    }

    public function create()
    {
        $bands = Band::all();
        $artists = Artist::all();
        return view('band_memberships.create', compact('bands', 'artists'));
    }

    public function store(BandMembershipRequest $request)
    {
        $membership = BandMembership::create($request->validated());
        return request()->expectsJson()
            ? response()->json($membership, 201)
            : redirect()->route('band-memberships.index');
    }

    public function show(BandMembership $bandMembership)
    {
        if (request()->expectsJson()) {
            return $bandMembership->load(['band', 'artist']);
        }
        return redirect()->route('band-memberships.index');
    }

    public function edit(BandMembership $bandMembership)
    {
        $bands = Band::all();
        $artists = Artist::all();
        return view('band_memberships.edit', compact('bandMembership', 'bands', 'artists'));
    }

    public function update(BandMembershipRequest $request, BandMembership $bandMembership)
    {
        $bandMembership->update($request->validated());
        if (request()->expectsJson()) {
            return $bandMembership->load(['band', 'artist']);
        }
        return redirect()->route('band-memberships.index');
    }

    public function destroy(BandMembership $bandMembership)
    {
        $bandMembership->delete();
        return request()->expectsJson()
            ? response()->noContent()
            : redirect()->route('band-memberships.index');
    }
}
