<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class HealthCheckController extends BaseController
{
    #[OA\Get(
        path: "/health-check",
        summary: "Check if the API is up and running",
        tags: ["System"],
        responses: [
            new OA\Response(response: 200, description: "API is up and running")
        ]
    )]
    public function index(): JsonResponse
    {
        return $this->sendResponse(null, 'API is up and running');
    }
}
