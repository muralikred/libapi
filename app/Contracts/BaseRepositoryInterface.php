<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Model;
    public function create(array $data): Model;
    public function update(int $id, array $data): bool;
    public function paginate(int $perPage = 5): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    public function delete(int $id): bool;
}
