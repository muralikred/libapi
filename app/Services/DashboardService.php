<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BorrowRecord;
use App\Models\Role;
use App\Models\User;

class DashboardService
{
    public function getStats(): array
    {
        $memberRole = Role::where('name', 'member')->first();

        $totalBooks = Book::count();

        $totalMembers = $memberRole
            ? User::where('role_id', $memberRole->id)->count()
            : 0;

        $booksBorrowed = BorrowRecord::whereNull('returned_at')->count();

        $newTitlesThisMonth = Book::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        return [
            'total_books' => $totalBooks,
            'total_members' => $totalMembers,
            'books_borrowed' => $booksBorrowed,
            'new_titles_this_month' => $newTitlesThisMonth,
        ];
    }
}
