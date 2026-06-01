@extends('layouts.app')

@section('title', $album->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $album->title }}</h1>
    <div>
        <a href="{{ route('albums.edit', $album) }}" class="btn btn-secondary">Szerkesztés</a>
        <form action="{{ route('albums.destroy', $album) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Biztosan törlöd ezt az albumot?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Törlés</button>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Zenekar</dt>
            <dd class="col-sm-9"><a href="{{ route('bands.show', $album->band) }}">{{ $album->band->name }}</a></dd>
            <dt class="col-sm-3">Megjelenés éve</dt>
            <dd class="col-sm-9">{{ $album->release_year ?? '–' }}</dd>
            <dt class="col-sm-3">Borítókép URL</dt>
            <dd class="col-sm-9">
                @if ($album->cover_url)
                    <a href="{{ $album->cover_url }}" target="_blank">{{ $album->cover_url }}</a>
                @else
                    –
                @endif
            </dd>
            <dt class="col-sm-3">Lejátszások</dt>
            <dd class="col-sm-9">{{ number_format($album->total_streams ?? 0) }}</dd>
        </dl>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h2>Dalok</h2>
    <a href="{{ route('albums.tracks.create', $album) }}" class="btn btn-sm btn-primary">+ Új dal</a>
</div>

<table class="table table-sm table-bordered">
    <thead class="table-secondary">
        <tr><th>#</th><th>Cím</th><th>Időtartam</th><th>Lejátszások</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($album->tracks->sortBy('track_number') as $track)
        <tr>
            <td>{{ $track->track_number }}</td>
            <td><a href="{{ route('tracks.show', $track) }}">{{ $track->title }}</a></td>
            <td>{{ $track->duration_seconds ? gmdate('i:s', $track->duration_seconds) : '–' }}</td>
            <td>{{ number_format($track->total_streams ?? 0) }}</td>
            <td>
                <a href="{{ route('tracks.edit', $track) }}" class="btn btn-sm btn-secondary">Szerkesztés</a>
                <form action="{{ route('tracks.destroy', $track) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Biztosan törlöd ezt a dalt?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Törlés</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-muted text-center">Nincsenek dalok.</td></tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('bands.show', $album->band) }}" class="btn btn-link mt-2">← Vissza a zenekarhoz</a>
@endsection
