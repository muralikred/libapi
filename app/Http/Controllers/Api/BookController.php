<?php

namespace App\Http\Controllers\Api;

use App\Contracts\BookServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class BookController extends BaseController
{
    protected BookServiceInterface $bookService;

    public function __construct(BookServiceInterface $bookService)
    {
        $this->bookService = $bookService;
    }

    #[OA\Get(
        path: "/books",
        summary: "List all books (Paginated)",
        tags: ["Books"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "per_page",
                in: "query",
                description: "Records per page (default: 5)",
                required: false,
                schema: new OA\Schema(type: "integer", default: 5)
            ),
            new OA\Parameter(
                name: "page",
                in: "query",
                description: "Page number",
                required: false,
                schema: new OA\Schema(type: "integer", default: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "List of books with pagination metadata"),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 5);
        return $this->sendPaginatedResponse($this->bookService->getPaginatedBooks($perPage), 'Books retrieved successfully');
    }

    #[OA\Post(
        path: "/books",
        summary: "Create a new book",
        tags: ["Books"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["title", "author", "isbn"],
                properties: [
                    new OA\Property(property: "title", type: "string", example: "The Great Gatsby"),
                    new OA\Property(property: "author", type: "string", example: "F. Scott Fitzgerald"),
                    new OA\Property(property: "isbn", type: "string", example: "978-3-16-148410-0"),
                    new OA\Property(property: "status", type: "string", example: "available"),
                    new OA\Property(property: "description", type: "string", example: "A classic novel"),
                    new OA\Property(property: "published_year", type: "integer", example: 1925)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Book created successfully"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books',
            'status' => 'nullable|string',
            'description' => 'nullable|string',
            'published_year' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors()->toArray(), 422);
        }

        $book = $this->bookService->createBook($request->all());

        return $this->sendResponse($book, 'Book created successfully');
    }

    public function show($id): JsonResponse
    {
        $book = $this->bookService->findBook($id);

        if (is_null($book)) {
            return $this->sendError('Book not found');
        }

        return $this->sendResponse($book, 'Book retrieved successfully');
    }

    #[OA\Put(
        path: "/books/{id}",
        summary: "Update a book",
        tags: ["Books"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "title", type: "string", example: "The Great Gatsby"),
                    new OA\Property(property: "author", type: "string", example: "F. Scott Fitzgerald"),
                    new OA\Property(property: "isbn", type: "string", example: "978-3-16-148410-0"),
                    new OA\Property(property: "status", type: "string", enum: ["available", "borrowed", "lost", "damaged"], example: "available"),
                    new OA\Property(property: "genre", type: "string", example: "Classic Literature"),
                    new OA\Property(property: "description", type: "string", example: "A classic novel"),
                    new OA\Property(property: "published_year", type: "integer", example: 1925)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Book updated successfully"),
            new OA\Response(response: 404, description: "Book not found"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $book = $this->bookService->findBook($id);
        if (!$book) {
            return $this->sendError('Book not found', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'isbn' => 'sometimes|string|unique:books,isbn,' . $id,
            'status' => 'sometimes|string|in:available,borrowed,lost,damaged',
            'genre' => 'sometimes|string|max:100',
            'description' => 'sometimes|nullable|string',
            'published_year' => 'sometimes|nullable|integer|min:1000|max:' . date('Y'),
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors()->toArray(), 422);
        }

        $this->bookService->updateBook($id, $request->all());
        $updated = $this->bookService->findBook($id);

        return $this->sendResponse($updated, 'Book updated successfully');
    }

    #[OA\Delete(
        path: "/books/{id}",
        summary: "Delete a book",
        tags: ["Books"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Book deleted successfully"),
            new OA\Response(response: 404, description: "Book not found"),
            new OA\Response(response: 409, description: "Cannot delete - book is currently borrowed")
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $book = $this->bookService->findBook($id);
        if (!$book) {
            return $this->sendError('Book not found', [], 404);
        }

        if ($book->status === 'borrowed') {
            return $this->sendError('Cannot delete a book that is currently borrowed. Please return the book first.', [], 409);
        }

        $this->bookService->deleteBook($id);

        return $this->sendResponse(null, 'Book deleted successfully');
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        if (!$query) {
            return $this->sendError('Search query is required');
        }

        $books = $this->bookService->searchBooks($query);

        return $this->sendResponse($books, 'Books searched successfully');
    }
}
