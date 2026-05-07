<?php

namespace App\Repositories\Contracts;

interface LeaseRepositoryInterface
{
    public function findById(string $id);
    public function create(array $data);
    public function update(string $id, array $data);
    public function activeLeaseForUnit(string $unitId);
}
