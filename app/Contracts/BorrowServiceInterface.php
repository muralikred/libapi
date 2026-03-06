<?php

namespace App\Contracts;

use App\Models\BorrowRecord;
use Illuminate\Database\Eloquent\Collection;

interface BorrowServiceInterface extends BaseServiceInterface
{
    public function borrowBook(int $userId, int $bookId): BorrowRecord;
    public function returnBook(int $userId, int $bookId): ?BorrowRecord;
    public function getUserBorrowHistory(int $userId): Collection;
    public function getAllBorrowHistory(int $perPage = 5): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
}
