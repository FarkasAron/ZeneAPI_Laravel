@extends('layouts.app')

@section('title', 'Új hangszer')

@section('content')
<h1>Új hangszer</h1>

<form action="{{ route('instruments.store') }}" method="POST" class="mt-3" style="max-width: 400px;">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Név <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Mentés</button>
    <a href="{{ route('instruments.index') }}" class="btn btn-link">Mégse</a>
</form>
@endsection
