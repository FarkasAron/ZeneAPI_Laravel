<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'album_id'         => ['sometimes', 'required', 'integer', 'exists:albums,id'],
            'track_number'     => ['sometimes', 'required', 'integer', 'min:1'],
            'title'            => ['sometimes', 'required', 'string', 'max:200'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
            'total_streams'    => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'album_id.required'     => 'Az album azonosítója kötelező.',
            'album_id.integer'      => 'Az album azonosítójának egész számnak kell lennie.',
            'album_id.exists'       => 'A megadott album nem létezik.',
            'track_number.required' => 'A sorszám kötelező.',
            'track_number.integer'  => 'A sorszámnak egész számnak kell lennie.',
            'track_number.min'      => 'A sorszám minimum 1 lehet.',
            'title.required'        => 'A dal címe kötelező.',
            'title.max'             => 'A dal címe maximum 200 karakter lehet.',
            'duration_seconds.integer' => 'Az időtartamnak egész számnak kell lennie.',
            'duration_seconds.min'     => 'Az időtartam nem lehet negatív.',
            'total_streams.integer'    => 'A lejátszások száma egész szám kell legyen.',
            'total_streams.min'        => 'A lejátszások száma nem lehet negatív.',
        ];
    }
}
