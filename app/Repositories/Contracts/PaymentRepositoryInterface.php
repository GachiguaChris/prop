<?php

namespace App\Repositories\Contracts;

interface PaymentRepositoryInterface
{
    public function findById(string $id);
    public function findByIdempotencyKey(string $key): ?object;
    public function create(array $data);
    public function update(string $id, array $data);
}
