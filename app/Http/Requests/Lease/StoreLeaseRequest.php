<?php

namespace App\Http\Requests\Lease;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'unit_id'            => ['required', 'uuid', 'exists:units,id'],
            'renter_profile_id'  => ['required', 'uuid', 'exists:renter_profiles,id'],
            'rent_cents'         => ['required', 'integer', 'min:1'],
            'deposit_cents'      => ['required', 'integer', 'min:0'],
            'starts_at'          => ['required', 'date'],
            'ends_at'            => ['required', 'date', 'after:starts_at'],
        ];
    }
}
