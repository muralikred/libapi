<?php

namespace App\Contracts;

use App\Models\BorrowRecord;
use Illuminate\Database\Eloquent\Collection;

interface BorrowRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveBorrowsByUser(int $userId): Collection;
    public function getActiveBorrowsByBook(int $bookId): Collection;
}
