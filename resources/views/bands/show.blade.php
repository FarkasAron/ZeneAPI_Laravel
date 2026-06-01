@extends('layouts.app')

@section('title', $band->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $band->name }}</h1>
    <div>
        <a href="{{ route('bands.edit', $band) }}" class="btn btn-secondary">Szerkesztés</a>
        <form action="{{ route('bands.destroy', $band) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Biztosan törlöd ezt a zenekart?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Törlés</button>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Alapítás éve</dt>
            <dd class="col-sm-9">{{ $band->formed_year ?? '–' }}</dd>
            <dt class="col-sm-3">Ország</dt>
            <dd class="col-sm-9">{{ $band->origin_country ?? '–' }}</dd>
            <dt class="col-sm-3">Műfaj</dt>
            <dd class="col-sm-9">{{ $band->genre_primary ?? '–' }}</dd>
        </dl>
    </div>
</div>

{{-- Albumok --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <h2>Albumok</h2>
    <a href="{{ route('bands.albums.create', $band) }}" class="btn btn-sm btn-primary">+ Új album</a>
</div>
<table class="table table-sm table-bordered mb-4">
    <thead class="table-secondary">
        <tr><th>Cím</th><th>Megjelenés éve</th><th>Lejátszások</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($band->albums as $album)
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
        <tr><td colspan="4" class="text-muted text-center">Nincsenek albumok.</td></tr>
        @endforelse
    </tbody>
</table>

{{-- Tagok --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <h2>Tagok</h2>
    <a href="{{ route('band-memberships.create', ['band_id' => $band->id]) }}" class="btn btn-sm btn-primary">+ Új tagság</a>
</div>
<table class="table table-sm table-bordered">
    <thead class="table-secondary">
        <tr><th>Előadó</th><th>Szerep</th><th>Aktív időszak</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($band->memberships as $membership)
        <tr>
            <td><a href="{{ route('artists.show', $membership->artist) }}">{{ $membership->artist->full_name }}</a></td>
            <td>{{ $membership->role ?? '–' }}</td>
            <td>{{ $membership->active_period ?? '–' }}</td>
            <td>
                <a href="{{ route('band-memberships.edit', $membership) }}" class="btn btn-sm btn-secondary">Szerkesztés</a>
                <form action="{{ route('band-memberships.destroy', $membership) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Biztosan törlöd ezt a tagságot?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Törlés</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-muted text-center">Nincsenek tagok.</td></tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('bands.index') }}" class="btn btn-link mt-2">← Vissza a zenekarokhoz</a>
@endsection
