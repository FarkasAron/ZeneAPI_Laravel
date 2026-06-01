@extends('layouts.app')

@section('title', 'Hangszerek')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Hangszerek</h1>
    <a href="{{ route('instruments.create') }}" class="btn btn-primary">+ Új hangszer</a>
</div>

<table class="table table-striped table-hover" style="max-width: 450px;">
    <thead class="table-dark">
        <tr>
            <th>Név</th>
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($instruments as $instrument)
        <tr>
            <td>{{ $instrument->name }}</td>
            <td>
                <a href="{{ route('instruments.edit', $instrument) }}" class="btn btn-sm btn-secondary">Szerkesztés</a>
                <form action="{{ route('instruments.destroy', $instrument) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Biztosan törlöd ezt a hangszert?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Törlés</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="2" class="text-center text-muted">Nincsenek hangszerek.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
