<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArtistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name'     => ['sometimes', 'required', 'string', 'max:200'],
            'birth_year'    => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'birth_country' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Az előadó neve kötelező.',
            'full_name.max'      => 'Az előadó neve maximum 200 karakter lehet.',
            'birth_year.integer' => 'A születési év egész szám kell legyen.',
            'birth_year.min'     => 'A születési év nem lehet 1800 előtt.',
            'birth_year.max'     => 'A születési év nem lehet 2100 után.',
            'birth_country.max'  => 'A születési ország neve maximum 100 karakter lehet.',
        ];
    }
}
