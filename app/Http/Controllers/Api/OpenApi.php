<?php

namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Library Management System API",
    version: "1.0.0",
    description: "API documentation for the Library Management System POC",
    contact: new OA\Contact(email: "murali.p@example.com")
)]
#[OA\Server(
    url: "http://127.0.0.1:8000/api",
    description: "Local API Server"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
interface OpenApi
{
}
