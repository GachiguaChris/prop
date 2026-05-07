<?php

namespace App\Http\Requests\Maintenance;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaintenanceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'unit_id'           => ['required', 'uuid', 'exists:units,id'],
            'renter_profile_id' => ['nullable', 'uuid', 'exists:renter_profiles,id'],
            'title'             => ['required', 'string', 'max:255'],
            'description'       => ['required', 'string'],
            'priority'          => ['required', 'string', 'in:low,medium,high,urgent'],
            'photos'            => ['nullable', 'array', 'max:5'],
            'photos.*'          => ['file', 'mimes:jpg,jpeg,png,mp4', 'max:20480'],
        ];
    }
}
