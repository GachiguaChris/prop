<?php

namespace App\Http\Requests\Unit;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'unit_number' => ['required', 'string', 'max:50'],
            'floor'       => ['nullable', 'integer'],
            'bedrooms'    => ['required', 'integer', 'min:0'],
            'bathrooms'   => ['required', 'integer', 'min:0'],
            'rent_cents'  => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ];
    }
}
