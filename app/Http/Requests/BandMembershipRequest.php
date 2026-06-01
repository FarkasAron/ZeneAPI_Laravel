<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BandMembershipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'band_id'       => ['sometimes', 'required', 'integer', 'exists:bands,id'],
            'artist_id'     => ['sometimes', 'required', 'integer', 'exists:artists,id'],
            'role'          => ['nullable', 'string', 'max:100'],
            'active_period' => ['nullable', 'string', 'max:50'],
            'start_date'    => ['nullable', 'date'],
            'end_date'      => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'band_id.required'   => 'A zenekar azonosítója kötelező.',
            'band_id.integer'    => 'A zenekar azonosítójának egész számnak kell lennie.',
            'band_id.exists'     => 'A megadott zenekar nem létezik.',
            'artist_id.required' => 'Az előadó azonosítója kötelező.',
            'artist_id.integer'  => 'Az előadó azonosítójának egész számnak kell lennie.',
            'artist_id.exists'   => 'A megadott előadó nem létezik.',
            'role.max'           => 'A szerep neve maximum 100 karakter lehet.',
            'active_period.max'  => 'Az aktív időszak maximum 50 karakter lehet.',
            'start_date.date'    => 'A kezdő dátumnak érvényes dátumnak kell lennie.',
            'end_date.date'      => 'A befejező dátumnak érvényes dátumnak kell lennie.',
            'end_date.after_or_equal' => 'A befejező dátum nem lehet korábbi a kezdő dátumnál.',
        ];
    }
}
