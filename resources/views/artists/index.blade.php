@extends('layouts.app')

@section('title', 'Előadók')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Előadók</h1>
    <a href="{{ route('artists.create') }}" class="btn btn-primary">+ Új előadó</a>
</div>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Név</th>
            <th>Születési év</th>
            <th>Ország</th>
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($artists as $artist)
        <tr>
            <td><a href="{{ route('artists.show', $artist) }}">{{ $artist->full_name }}</a></td>
            <td>{{ $artist->birth_year ?? '–' }}</td>
            <td>{{ $artist->birth_country ?? '–' }}</td>
            <td>
                <a href="{{ route('artists.edit', $artist) }}" class="btn btn-sm btn-secondary">Szerkesztés</a>
                <form action="{{ route('artists.destroy', $artist) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Biztosan törlöd ezt az előadót?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Törlés</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center text-muted">Nincsenek előadók.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
