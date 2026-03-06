<?php

namespace App\Http\Controllers\Api;

use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class DashboardController extends BaseController
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    #[OA\Get(
        path: "/dashboard",
        summary: "Get library dashboard summary statistics",
        tags: ["Dashboard"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Dashboard statistics",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "total_books", type: "integer", example: 100),
                                new OA\Property(property: "total_members", type: "integer", example: 50),
                                new OA\Property(property: "books_borrowed", type: "integer", example: 20),
                                new OA\Property(property: "new_titles_this_month", type: "integer", example: 5),
                            ]
                        ),
                        new OA\Property(property: "message", type: "string", example: "Dashboard stats retrieved successfully"),
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function index(): JsonResponse
    {
        $stats = $this->dashboardService->getStats();
        return $this->sendResponse($stats, 'Dashboard stats retrieved successfully');
    }
}
