<?php

namespace App\Http\Controllers\Api;

use App\Contracts\BorrowServiceInterface;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

class BorrowController extends BaseController
{
    protected BorrowServiceInterface $borrowService;

    public function __construct(BorrowServiceInterface $borrowService)
    {
        $this->borrowService = $borrowService;
    }

    #[OA\Post(
        path: "/borrow",
        summary: "Borrow a book",
        tags: ["Borrowing"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["book_id"],
                properties: [
                    new OA\Property(property: "book_id", type: "integer", example: 1)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Book borrowed successfully"),
            new OA\Response(response: 400, description: "Bad request/Book not available")
        ]
    )]
    public function borrow(Request $request): JsonResponse
    {
        try {
            $bookId = $request->get('book_id');
            if (!$bookId) {
                return $this->sendError('Book ID is required');
            }

            $userId = Auth::id();
            $record = $this->borrowService->borrowBook($userId, $bookId);

            return $this->sendResponse($record, 'Book borrowed successfully');
        } catch (Exception $e) {
            return $this->sendError($e->getMessage(), [], 400);
        }
    }

    #[OA\Post(
        path: "/return",
        summary: "Return a book",
        tags: ["Borrowing"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["book_id"],
                properties: [
                    new OA\Property(property: "book_id", type: "integer", example: 1)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Book returned successfully"),
            new OA\Response(response: 400, description: "Bad request")
        ]
    )]
    public function return(Request $request): JsonResponse
    {
        try {
            $bookId = $request->get('book_id');
            if (!$bookId) {
                return $this->sendError('Book ID is required');
            }

            $userId = Auth::id();
            $record = $this->borrowService->returnBook($userId, $bookId);

            return $this->sendResponse($record, 'Book returned successfully');
        } catch (Exception $e) {
            return $this->sendError($e->getMessage(), [], 400);
        }
    }

    #[OA\Get(
        path: "/borrow-history",
        summary: "Get borrow history (own for members, all for admins/librarians)",
        tags: ["Borrowing"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "per_page",
                in: "query",
                description: "Records per page for admin/librarian view (default: 5)",
                required: false,
                schema: new OA\Schema(type: "integer", default: 5)
            ),
            new OA\Parameter(
                name: "page",
                in: "query",
                description: "Page number for admin/librarian view",
                required: false,
                schema: new OA\Schema(type: "integer", default: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Borrow history retrieved"),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function history(Request $request): JsonResponse
    {
        $user = Auth::user();
        $roleName = $user->role?->name;

        // Sysadmin and Librarian see ALL borrow records (paginated)
        if (in_array($roleName, ['sysadmin', 'librarian'])) {
            $perPage = $request->get('per_page', 5);
            $history = $this->borrowService->getAllBorrowHistory($perPage);
            return $this->sendPaginatedResponse($history, 'All borrow history retrieved successfully');
        }

        // Member sees only their own history
        $history = $this->borrowService->getUserBorrowHistory($user->id);
        return $this->sendResponse($history, 'Your borrow history retrieved successfully');
    }
}
