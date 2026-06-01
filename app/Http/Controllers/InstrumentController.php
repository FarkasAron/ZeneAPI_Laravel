<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstrumentRequest;
use App\Models\Instrument;

class InstrumentController extends Controller
{
    public function index()
    {
        $instruments = Instrument::all();
        return request()->expectsJson()
            ? $instruments
            : view('instruments.index', compact('instruments'));
    }

    public function create()
    {
        return view('instruments.create');
    }

    public function store(InstrumentRequest $request)
    {
        $instrument = Instrument::create($request->validated());
        return request()->expectsJson()
            ? response()->json($instrument, 201)
            : redirect()->route('instruments.index');
    }

    public function show(Instrument $instrument)
    {
        return request()->expectsJson()
            ? $instrument
            : redirect()->route('instruments.index');
    }

    public function edit(Instrument $instrument)
    {
        return view('instruments.edit', compact('instrument'));
    }

    public function update(InstrumentRequest $request, Instrument $instrument)
    {
        $instrument->update($request->validated());
        return request()->expectsJson()
            ? $instrument
            : redirect()->route('instruments.index');
    }

    public function destroy(Instrument $instrument)
    {
        $instrument->delete();
        return request()->expectsJson()
            ? response()->noContent()
            : redirect()->route('instruments.index');
    }
}
