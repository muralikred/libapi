<?php

namespace App\Services;

use App\Contracts\BorrowRepositoryInterface;
use App\Contracts\BorrowServiceInterface;
use App\Contracts\BookRepositoryInterface;
use App\Models\BorrowRecord;
use App\Enums\BookStatus;
use App\Enums\BorrowStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class BorrowService extends BaseService implements BorrowServiceInterface
{
    protected BorrowRepositoryInterface $borrowRepository;
    protected BookRepositoryInterface $bookRepository;

    public function __construct(
        BorrowRepositoryInterface $borrowRepository,
        BookRepositoryInterface $bookRepository
    ) {
        $this->borrowRepository = $borrowRepository;
        $this->bookRepository = $bookRepository;
    }

    public function borrowBook(int $userId, int $bookId): BorrowRecord
    {
        $book = $this->bookRepository->find($bookId);
        if (!$book || $book->status !== BookStatus::AVAILABLE->value) {
            throw new Exception('Book is not available for borrowing');
        }

        // Create borrow record
        $borrowRecord = $this->borrowRepository->create([
            'user_id' => $userId,
            'book_id' => $bookId,
            'borrowed_at' => Carbon::now(),
            'due_at' => Carbon::now()->addDays(14),
            'status' => BorrowStatus::ISSUED->value
        ]);

        // Update book status
        $this->bookRepository->updateStatus($bookId, BookStatus::BORROWED->value);

        return $borrowRecord;
    }

    public function returnBook(int $userId, int $bookId): ?BorrowRecord
    {
        $borrowRecord = $this->borrowRepository->getActiveBorrowsByBook($bookId)
            ->where('user_id', $userId)
            ->first();

        if (!$borrowRecord) {
            throw new Exception('Active borrow record not found for this user and book');
        }

        $borrowRecord->returned_at = Carbon::now();
        $borrowRecord->status = BorrowStatus::RETURNED->value;
        $borrowRecord->save();

        // Update book status
        $this->bookRepository->updateStatus($bookId, BookStatus::AVAILABLE->value);

        return $borrowRecord;
    }

    public function getUserBorrowHistory(int $userId): Collection
    {
        return BorrowRecord::with(['book'])
            ->where('user_id', $userId)
            ->latest('borrowed_at')
            ->get();
    }

    public function getAllBorrowHistory(int $perPage = 5): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return BorrowRecord::with(['book', 'user'])
            ->latest('borrowed_at')
            ->paginate($perPage);
    }
}
