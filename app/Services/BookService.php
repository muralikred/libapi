<?php

namespace App\Services;

use App\Contracts\BookRepositoryInterface;
use App\Contracts\BookServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class BookService extends BaseService implements BookServiceInterface
{
    protected BookRepositoryInterface $bookRepository;

    public function __construct(BookRepositoryInterface $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    public function createBook(array $data): Model
    {
        return $this->bookRepository->create($data);
    }

    public function getAllBooks(): Collection
    {
        return $this->bookRepository->all();
    }

    public function getPaginatedBooks(int $perPage = 5): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->bookRepository->paginate($perPage);
    }

    public function findBook(int $id): ?Model
    {
        return $this->bookRepository->find($id);
    }

    public function updateBook(int $id, array $data): bool
    {
        return $this->bookRepository->update($id, $data);
    }

    public function deleteBook(int $id): bool
    {
        return $this->bookRepository->delete($id);
    }

    public function searchBooks(string $query): Collection
    {
        return $this->bookRepository->search($query);
    }
}
