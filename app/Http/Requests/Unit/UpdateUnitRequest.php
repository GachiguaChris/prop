<?php

namespace App\Http\Requests\Unit;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'unit_number' => ['sometimes', 'string', 'max:50'],
            'floor'       => ['nullable', 'integer'],
            'bedrooms'    => ['sometimes', 'integer', 'min:0'],
            'bathrooms'   => ['sometimes', 'integer', 'min:0'],
            'rent_cents'  => ['sometimes', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ];
    }
}
