@extends('layouts.app')

@section('title', $artist->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $artist->full_name }}</h1>
    <div>
        <a href="{{ route('artists.edit', $artist) }}" class="btn btn-secondary">Szerkesztés</a>
        <form action="{{ route('artists.destroy', $artist) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Biztosan törlöd ezt az előadót?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Törlés</button>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Születési év</dt>
            <dd class="col-sm-9">{{ $artist->birth_year ?? '–' }}</dd>
            <dt class="col-sm-3">Születési ország</dt>
            <dd class="col-sm-9">{{ $artist->birth_country ?? '–' }}</dd>
        </dl>
    </div>
</div>

<h2>Zenekar tagságok</h2>
<table class="table table-sm table-bordered mb-4">
    <thead class="table-secondary">
        <tr><th>Zenekar</th><th>Szerep</th><th>Aktív időszak</th></tr>
    </thead>
    <tbody>
        @forelse ($artist->memberships as $membership)
        <tr>
            <td><a href="{{ route('bands.show', $membership->band) }}">{{ $membership->band->name }}</a></td>
            <td>{{ $membership->role ?? '–' }}</td>
            <td>{{ $membership->active_period ?? '–' }}</td>
        </tr>
        @empty
        <tr><td colspan="3" class="text-muted text-center">Nincs tagság.</td></tr>
        @endforelse
    </tbody>
</table>

<h2>Hangszerek</h2>
@if ($artist->instruments->isEmpty())
    <p class="text-muted">Nincs hangszer hozzárendelve.</p>
@else
    <ul class="list-group mb-4" style="max-width: 300px;">
        @foreach ($artist->instruments as $instrument)
            <li class="list-group-item">{{ $instrument->name }}</li>
        @endforeach
    </ul>
@endif

<a href="{{ route('artists.index') }}" class="btn btn-link mt-2">← Vissza az előadókhoz</a>
@endsection
