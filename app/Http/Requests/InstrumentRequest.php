<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InstrumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:100', Rule::unique('instruments')->ignore($this->route('instrument'))],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'A hangszer neve kötelező.',
            'name.max'      => 'A hangszer neve maximum 100 karakter lehet.',
            'name.unique'   => 'Ez a hangszer név már foglalt.',
        ];
    }
}
