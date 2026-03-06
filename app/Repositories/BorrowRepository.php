<?php

namespace App\Repositories;

use App\Contracts\BorrowRepositoryInterface;
use App\Models\BorrowRecord;
use Illuminate\Database\Eloquent\Collection;

class BorrowRepository extends BaseRepository implements BorrowRepositoryInterface
{
    public function __construct(BorrowRecord $borrowRecord)
    {
        parent::__construct($borrowRecord);
    }

    public function getActiveBorrowsByUser(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)
            ->whereNull('returned_at')
            ->get();
    }

    public function getActiveBorrowsByBook(int $bookId): Collection
    {
        return $this->model->where('book_id', $bookId)
            ->whereNull('returned_at')
            ->get();
    }
}
