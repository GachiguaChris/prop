<?php

namespace App\Http\Requests\Property;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'address'     => ['required', 'string'],
            'city'        => ['required', 'string', 'max:100'],
            'country'     => ['required', 'string', 'max:100'],
            'type'        => ['required', 'string', \Illuminate\Validation\Rule::enum(\App\Enums\PropertyType::class)],
            'description' => ['nullable', 'string'],
        ];
    }
}
