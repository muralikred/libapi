<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BookServiceInterface extends BaseServiceInterface
{
    public function createBook(array $data): Model;
    public function getAllBooks(): Collection;
    public function getPaginatedBooks(int $perPage = 5): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    public function findBook(int $id): ?Model;
    public function updateBook(int $id, array $data): bool;
    public function deleteBook(int $id): bool;
    public function searchBooks(string $query): Collection;
}
