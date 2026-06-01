@extends('layouts.app')

@section('title', 'Tagság szerkesztése')

@section('content')
<h1>Tagság szerkesztése</h1>

<form action="{{ route('band-memberships.update', $bandMembership) }}" method="POST" class="mt-3" style="max-width: 520px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="band_id" class="form-label">Zenekar <span class="text-danger">*</span></label>
        <select name="band_id" id="band_id" class="form-select @error('band_id') is-invalid @enderror">
            @foreach ($bands as $band)
                <option value="{{ $band->id }}"
                    {{ old('band_id', $bandMembership->band_id) == $band->id ? 'selected' : '' }}>
                    {{ $band->name }}
                </option>
            @endforeach
        </select>
        @error('band_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="artist_id" class="form-label">Előadó <span class="text-danger">*</span></label>
        <select name="artist_id" id="artist_id" class="form-select @error('artist_id') is-invalid @enderror">
            @foreach ($artists as $artist)
                <option value="{{ $artist->id }}"
                    {{ old('artist_id', $bandMembership->artist_id) == $artist->id ? 'selected' : '' }}>
                    {{ $artist->full_name }}
                </option>
            @endforeach
        </select>
        @error('artist_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="role" class="form-label">Szerep</label>
        <input type="text" name="role" id="role"
               class="form-control @error('role') is-invalid @enderror"
               value="{{ old('role', $bandMembership->role) }}" placeholder="pl. gitáros, énekes">
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="active_period" class="form-label">Aktív időszak</label>
        <input type="text" name="active_period" id="active_period"
               class="form-control @error('active_period') is-invalid @enderror"
               value="{{ old('active_period', $bandMembership->active_period) }}" placeholder="pl. 1981–2000">
        @error('active_period')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="start_date" class="form-label">Kezdő dátum</label>
        <input type="date" name="start_date" id="start_date"
               class="form-control @error('start_date') is-invalid @enderror"
               value="{{ old('start_date', $bandMembership->start_date) }}">
        @error('start_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="end_date" class="form-label">Befejező dátum</label>
        <input type="date" name="end_date" id="end_date"
               class="form-control @error('end_date') is-invalid @enderror"
               value="{{ old('end_date', $bandMembership->end_date) }}">
        @error('end_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Mentés</button>
    <a href="{{ route('band-memberships.index') }}" class="btn btn-link">Mégse</a>
</form>
@endsection
