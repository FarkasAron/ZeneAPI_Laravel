<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'band_id'       => ['sometimes', 'required', 'integer', 'exists:bands,id'],
            'title'         => ['sometimes', 'required', 'string', 'max:200'],
            'release_year'  => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'cover_url'     => ['nullable', 'url', 'max:255'],
            'total_streams' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'band_id.required' => 'A zenekar azonosítója kötelező.',
            'band_id.integer'  => 'A zenekar azonosítójának egész számnak kell lennie.',
            'band_id.exists'   => 'A megadott zenekar nem létezik.',
            'title.required'   => 'Az album címe kötelező.',
            'title.max'        => 'Az album címe maximum 200 karakter lehet.',
            'release_year.integer' => 'A megjelenési év egész szám kell legyen.',
            'release_year.min'     => 'A megjelenési év nem lehet 1800 előtt.',
            'release_year.max'     => 'A megjelenési év nem lehet 2100 után.',
            'cover_url.url'        => 'A borítókép URL-jének érvényes URL-nek kell lennie.',
            'total_streams.integer' => 'A lejátszások száma egész szám kell legyen.',
            'total_streams.min'     => 'A lejátszások száma nem lehet negatív.',
        ];
    }
}
