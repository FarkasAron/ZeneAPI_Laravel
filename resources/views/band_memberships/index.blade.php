@extends('layouts.app')

@section('title', 'Tagságok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Zenekar tagságok</h1>
    <a href="{{ route('band-memberships.create') }}" class="btn btn-primary">+ Új tagság</a>
</div>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Zenekar</th>
            <th>Előadó</th>
            <th>Szerep</th>
            <th>Aktív időszak</th>
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($memberships as $membership)
        <tr>
            <td><a href="{{ route('bands.show', $membership->band) }}">{{ $membership->band->name }}</a></td>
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
        <tr><td colspan="5" class="text-center text-muted">Nincsenek tagságok.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
