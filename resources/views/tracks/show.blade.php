@extends('layouts.app')

@section('title', $track->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $track->title }}</h1>
    <div>
        <a href="{{ route('tracks.edit', $track) }}" class="btn btn-secondary">Szerkesztés</a>
        <form action="{{ route('tracks.destroy', $track) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Biztosan törlöd ezt a dalt?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Törlés</button>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Album</dt>
            <dd class="col-sm-9"><a href="{{ route('albums.show', $track->album) }}">{{ $track->album->title }}</a></dd>
            <dt class="col-sm-3">Zenekar</dt>
            <dd class="col-sm-9"><a href="{{ route('bands.show', $track->album->band) }}">{{ $track->album->band->name }}</a></dd>
            <dt class="col-sm-3">Sorszám</dt>
            <dd class="col-sm-9">{{ $track->track_number }}</dd>
            <dt class="col-sm-3">Időtartam</dt>
            <dd class="col-sm-9">{{ $track->duration_seconds ? gmdate('i:s', $track->duration_seconds) : '–' }}</dd>
            <dt class="col-sm-3">Lejátszások</dt>
            <dd class="col-sm-9">{{ number_format($track->total_streams ?? 0) }}</dd>
        </dl>
    </div>
</div>

<a href="{{ route('albums.show', $track->album) }}" class="btn btn-link">← Vissza az albumhoz</a>
@endsection
