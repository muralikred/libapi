<?php

namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;

use App\Contracts\AuthServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseController
{
    protected AuthServiceInterface $authService;
    protected \App\Contracts\MediaServiceInterface $mediaService;

    public function __construct(
        AuthServiceInterface $authService,
        \App\Contracts\MediaServiceInterface $mediaService
    ) {
        $this->authService = $authService;
        $this->mediaService = $mediaService;
    }

    #[OA\Post(
        path: "/auth/register",
        summary: "Register a new user",
        tags: ["Authentication"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name", "email", "password", "password_confirmation"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "John Doe"),
                    new OA\Property(property: "email", type: "string", format: "email", example: "john@example.com"),
                    new OA\Property(property: "password", type: "string", format: "password", example: "secret123"),
                    new OA\Property(property: "password_confirmation", type: "string", format: "password", example: "secret123"),
                    new OA\Property(property: "role", type: "string", example: "member", description: "Roles: sysadmin, librarian, member")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Successful registration"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'nullable|string|in:sysadmin,librarian,member',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors()->toArray(), 422);
        }

        $result = $this->authService->register($request->all());

        return $this->sendResponse($result, 'User registered successfully');
    }

    #[OA\Post(
        path: "/auth/login",
        summary: "Login to get JWT token",
        tags: ["Authentication"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email", "password"],
                properties: [
                    new OA\Property(property: "email", type: "string", format: "email", example: "john@example.com"),
                    new OA\Property(property: "password", type: "string", format: "password", example: "secret123")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Successful login"),
            new OA\Response(response: 401, description: "Unauthorized")
        ]
    )]
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors()->toArray(), 422);
        }

        $result = $this->authService->login($request->only('email', 'password'));

        if (!$result) {
            return $this->sendError('Unauthorized', ['error' => 'Invalid credentials'], 401);
        }

        return $this->sendResponse($result, 'User logged in successfully');
    }

    #[OA\Get(
        path: "/auth/me",
        summary: "Get logged-in user details",
        tags: ["Authentication"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Successful profile retrieval"),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function me(): JsonResponse
    {
        return $this->sendResponse($this->authService->me(), 'User profile fetched successfully');
    }

    #[OA\Put(
        path: "/auth/me",
        summary: "Update logged-in user details",
        tags: ["Authentication"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string", example: "John Doe Updated"),
                    new OA\Property(property: "email", type: "string", format: "email", example: "john.updated@example.com")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Profile updated successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function updateProfile(Request $request): JsonResponse
    {
        $user = auth()->user();
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors()->toArray(), 422);
        }

        $result = $this->authService->updateProfile($request->only('name', 'email'));

        return $this->sendResponse($result, 'Profile updated successfully');
    }

    #[OA\Post(
        path: "/auth/profile-image",
        summary: "Update user profile image",
        tags: ["Authentication"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    properties: [
                        new OA\Property(property: "image", type: "string", format: "binary", description: "Profile image file")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Profile image updated successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function updateProfileImage(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors()->toArray(), 422);
        }

        $user = auth()->user();
        $this->mediaService->uploadProfileImage($user->id, $request->file('image'));

        $result = $this->authService->me();

        return $this->sendResponse($result, 'Profile image updated successfully');
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();
        return $this->sendResponse(null, 'Successfully logged out');
    }

    public function refresh(): JsonResponse
    {
        return $this->sendResponse($this->authService->refresh(), 'Token refreshed successfully');
    }
}
