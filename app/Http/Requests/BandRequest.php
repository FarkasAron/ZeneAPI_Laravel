<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'           => ['sometimes', 'required', 'string', 'max:200', Rule::unique('bands')->ignore($this->route('band'))],
            'formed_year'    => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'origin_country' => ['nullable', 'string', 'max:100'],
            'genre_primary'  => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'A zenekar neve kötelező.',
            'name.max'      => 'A zenekar neve maximum 200 karakter lehet.',
            'name.unique'   => 'Ez a zenekar név már foglalt.',
            'formed_year.integer' => 'Az alapítás éve egész szám kell legyen.',
            'formed_year.min'     => 'Az alapítás éve nem lehet 1800 előtt.',
            'formed_year.max'     => 'Az alapítás éve nem lehet 2100 után.',
            'origin_country.max'  => 'Az ország neve maximum 100 karakter lehet.',
            'genre_primary.max'   => 'A műfaj neve maximum 100 karakter lehet.',
        ];
    }
}
