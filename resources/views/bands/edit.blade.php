@extends('layouts.app')

@section('title', 'Szerkesztés: ' . $band->name)

@section('content')
<h1>Szerkesztés: {{ $band->name }}</h1>

<form action="{{ route('bands.update', $band) }}" method="POST" class="mt-3" style="max-width: 520px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Név <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $band->name) }}">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="formed_year" class="form-label">Alapítás éve</label>
        <input type="number" name="formed_year" id="formed_year"
               class="form-control @error('formed_year') is-invalid @enderror"
               value="{{ old('formed_year', $band->formed_year) }}" min="1800" max="2100">
        @error('formed_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="origin_country" class="form-label">Ország</label>
        <input type="text" name="origin_country" id="origin_country"
               class="form-control @error('origin_country') is-invalid @enderror"
               value="{{ old('origin_country', $band->origin_country) }}">
        @error('origin_country')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="genre_primary" class="form-label">Műfaj</label>
        <input type="text" name="genre_primary" id="genre_primary"
               class="form-control @error('genre_primary') is-invalid @enderror"
               value="{{ old('genre_primary', $band->genre_primary) }}">
        @error('genre_primary')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Mentés</button>
    <a href="{{ route('bands.show', $band) }}" class="btn btn-link">Mégse</a>
</form>
@endsection
