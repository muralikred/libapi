<?php

namespace App\Repositories;

use App\Contracts\BookRepositoryInterface;
use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;

class BookRepository extends BaseRepository implements BookRepositoryInterface
{
    public function __construct(Book $book)
    {
        parent::__construct($book);
    }

    public function search(string $query): Collection
    {
        return $this->model->where('title', 'LIKE', "%{$query}%")
            ->orWhere('author', 'LIKE', "%{$query}%")
            ->orWhere('isbn', 'LIKE', "%{$query}%")
            ->get();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $book = $this->find($id);
        if (!$book) {
            return false;
        }
        $book->status = $status;
        return $book->save();
    }
}
