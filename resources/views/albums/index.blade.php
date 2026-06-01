@extends('layouts.app')

@section('title', $band->name . ' – Albumok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $band->name }} – Albumok</h1>
    <a href="{{ route('bands.albums.create', $band) }}" class="btn btn-primary">+ Új album</a>
</div>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Cím</th>
            <th>Megjelenés éve</th>
            <th>Lejátszások</th>
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($albums as $album)
        <tr>
            <td><a href="{{ route('albums.show', $album) }}">{{ $album->title }}</a></td>
            <td>{{ $album->release_year ?? '–' }}</td>
            <td>{{ number_format($album->total_streams ?? 0) }}</td>
            <td>
                <a href="{{ route('albums.edit', $album) }}" class="btn btn-sm btn-secondary">Szerkesztés</a>
                <form action="{{ route('albums.destroy', $album) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Biztosan törlöd ezt az albumot?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Törlés</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center text-muted">Nincsenek albumok.</td></tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('bands.show', $band) }}" class="btn btn-link">← Vissza a zenekarhoz</a>
@endsection
