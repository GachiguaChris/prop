<?php

namespace App\Http\Requests\Property;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => ['sometimes', 'string', 'max:255'],
            'address'     => ['sometimes', 'string'],
            'city'        => ['sometimes', 'string', 'max:100'],
            'country'     => ['sometimes', 'string', 'max:100'],
            'type'        => ['sometimes', 'string', \Illuminate\Validation\Rule::enum(\App\Enums\PropertyType::class)],
            'description' => ['nullable', 'string'],
        ];
    }
}
