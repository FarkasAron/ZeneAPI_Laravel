@extends('layouts.app')

@section('title', 'Zenekarok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Zenekarok</h1>
    <a href="{{ route('bands.create') }}" class="btn btn-primary">+ Új zenekar</a>
</div>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Név</th>
            <th>Alapítás éve</th>
            <th>Ország</th>
            <th>Műfaj</th>
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($bands as $band)
        <tr>
            <td><a href="{{ route('bands.show', $band) }}">{{ $band->name }}</a></td>
            <td>{{ $band->formed_year ?? '–' }}</td>
            <td>{{ $band->origin_country ?? '–' }}</td>
            <td>{{ $band->genre_primary ?? '–' }}</td>
            <td>
                <a href="{{ route('bands.edit', $band) }}" class="btn btn-sm btn-secondary">Szerkesztés</a>
                <form action="{{ route('bands.destroy', $band) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Biztosan törlöd a(z) {{ addslashes($band->name) }} zenekart?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Törlés</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">Nincsenek zenekarok.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
