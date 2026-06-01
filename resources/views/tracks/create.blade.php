@extends('layouts.app')

@section('title', 'Új dal')

@section('content')
<h1>Új dal – {{ $album->title }}</h1>

<form action="{{ route('albums.tracks.store', $album) }}" method="POST" class="mt-3" style="max-width: 520px;">
    @csrf

    <div class="mb-3">
        <label for="track_number" class="form-label">Sorszám <span class="text-danger">*</span></label>
        <input type="number" name="track_number" id="track_number"
               class="form-control @error('track_number') is-invalid @enderror"
               value="{{ old('track_number') }}" min="1">
        @error('track_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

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
        <label for="duration_seconds" class="form-label">Időtartam (másodperc)</label>
        <input type="number" name="duration_seconds" id="duration_seconds"
               class="form-control @error('duration_seconds') is-invalid @enderror"
               value="{{ old('duration_seconds') }}" min="0">
        @error('duration_seconds')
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
    <a href="{{ route('albums.show', $album) }}" class="btn btn-link">Mégse</a>
</form>
@endsection
