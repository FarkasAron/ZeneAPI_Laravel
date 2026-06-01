@extends('layouts.app')

@section('title', 'Új album')

@section('content')
<h1>Új album – {{ $band->name }}</h1>

<form action="{{ route('bands.albums.store', $band) }}" method="POST" class="mt-3" style="max-width: 520px;">
    @csrf

    <div class="mb-3">
        <label for="title" class="form-label">Cím <span class="text-danger">*</span></label>
        <input type="text" name="title" id="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title') }}">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="release_year" class="form-label">Megjelenés éve</label>
        <input type="number" name="release_year" id="release_year"
               class="form-control @error('release_year') is-invalid @enderror"
               value="{{ old('release_year') }}" min="1800" max="2100">
        @error('release_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="cover_url" class="form-label">Borítókép URL</label>
        <input type="url" name="cover_url" id="cover_url"
               class="form-control @error('cover_url') is-invalid @enderror"
               value="{{ old('cover_url') }}" placeholder="https://...">
        @error('cover_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="total_streams" class="form-label">Lejátszások</label>
        <input type="number" name="total_streams" id="total_streams"
               class="form-control @error('total_streams') is-invalid @enderror"
               value="{{ old('total_streams') }}" min="0">
        @error('total_streams')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Mentés</button>
    <a href="{{ route('bands.show', $band) }}" class="btn btn-link">Mégse</a>
</form>
@endsection
