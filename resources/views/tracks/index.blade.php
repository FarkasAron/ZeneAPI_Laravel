@extends('layouts.app')

@section('title', $album->title . ' – Dalok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $album->title }} – Dalok</h1>
    <a href="{{ route('albums.tracks.create', $album) }}" class="btn btn-primary">+ Új dal</a>
</div>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Cím</th>
            <th>Időtartam</th>
            <th>Lejátszások</th>
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($tracks as $track)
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
        <tr><td colspan="5" class="text-center text-muted">Nincsenek dalok.</td></tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('albums.show', $album) }}" class="btn btn-link">← Vissza az albumhoz</a>
@endsection
