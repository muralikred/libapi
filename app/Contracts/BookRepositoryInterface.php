<?php

namespace App\Contracts;

use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;

interface BookRepositoryInterface extends BaseRepositoryInterface
{
    public function search(string $query): Collection;
    public function updateStatus(int $id, string $status): bool;
}
