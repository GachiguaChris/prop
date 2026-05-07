<?php

namespace App\Repositories;

use App\Models\RenterProfile;
use Illuminate\Pagination\LengthAwarePaginator;

class RenterProfileRepository
{
    public function all(array $filters = []): LengthAwarePaginator
    {
        return RenterProfile::query()
            ->when($filters['search'] ?? null, fn($q, $s) => $q->where('email', 'like', "%{$s}%")
                ->orWhere('first_name', 'like', "%{$s}%"))
            ->paginate(15);
    }

    public function findById(string $id): RenterProfile
    {
        return RenterProfile::findOrFail($id);
    }

    public function create(array $data): RenterProfile
    {
        return RenterProfile::create($data);
    }

    public function update(string $id, array $data): RenterProfile
    {
        $profile = $this->findById($id);
        $profile->update($data);
        return $profile->fresh();
    }
}
