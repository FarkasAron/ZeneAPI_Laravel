@extends('layouts.app')

@section('title', 'Szerkesztés: ' . $artist->full_name)

@section('content')
<h1>Szerkesztés: {{ $artist->full_name }}</h1>

<form action="{{ route('artists.update', $artist) }}" method="POST" class="mt-3" style="max-width: 520px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="full_name" class="form-label">Teljes név <span class="text-danger">*</span></label>
        <input type="text" name="full_name" id="full_name"
               class="form-control @error('full_name') is-invalid @enderror"
               value="{{ old('full_name', $artist->full_name) }}">
        @error('full_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="birth_year" class="form-label">Születési év</label>
        <input type="number" name="birth_year" id="birth_year"
               class="form-control @error('birth_year') is-invalid @enderror"
               value="{{ old('birth_year', $artist->birth_year) }}" min="1800" max="2100">
        @error('birth_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="birth_country" class="form-label">Születési ország</label>
        <input type="text" name="birth_country" id="birth_country"
               class="form-control @error('birth_country') is-invalid @enderror"
               value="{{ old('birth_country', $artist->birth_country) }}">
        @error('birth_country')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Mentés</button>
    <a href="{{ route('artists.show', $artist) }}" class="btn btn-link">Mégse</a>
</form>
@endsection
