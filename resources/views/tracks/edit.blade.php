@extends('layouts.app')

@section('title', 'Szerkesztés: ' . $track->title)

@section('content')
<h1>Szerkesztés: {{ $track->title }}</h1>

<form action="{{ route('tracks.update', $track) }}" method="POST" class="mt-3" style="max-width: 520px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="album_id" class="form-label">Album <span class="text-danger">*</span></label>
        <select name="album_id" id="album_id" class="form-select @error('album_id') is-invalid @enderror">
            @foreach ($albums as $album)
                <option value="{{ $album->id }}"
                    {{ old('album_id', $track->album_id) == $album->id ? 'selected' : '' }}>
                    {{ $album->band->name }} – {{ $album->title }}
                </option>
            @endforeach
        </select>
        @error('album_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="track_number" class="form-label">Sorszám <span class="text-danger">*</span></label>
        <input type="number" name="track_number" id="track_number"
               class="form-control @error('track_number') is-invalid @enderror"
               value="{{ old('track_number', $track->track_number) }}" min="1">
        @error('track_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="title" class="form-label">Cím <span class="text-danger">*</span></label>
        <input type="text" name="title" id="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $track->title) }}">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="duration_seconds" class="form-label">Időtartam (másodperc)</label>
        <input type="number" name="duration_seconds" id="duration_seconds"
               class="form-control @error('duration_seconds') is-invalid @enderror"
               value="{{ old('duration_seconds', $track->duration_seconds) }}" min="0">
        @error('duration_seconds')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="total_streams" class="form-label">Lejátszások</label>
        <input type="number" name="total_streams" id="total_streams"
               class="form-control @error('total_streams') is-invalid @enderror"
               value="{{ old('total_streams', $track->total_streams) }}" min="0">
        @error('total_streams')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Mentés</button>
    <a href="{{ route('tracks.show', $track) }}" class="btn btn-link">Mégse</a>
</form>
@endsection
