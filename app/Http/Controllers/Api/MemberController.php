<?php

namespace App\Http\Controllers\Api;

use App\Contracts\MemberServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;
use Exception;

class MemberController extends BaseController
{
    protected MemberServiceInterface $memberService;

    public function __construct(MemberServiceInterface $memberService)
    {
        $this->memberService = $memberService;
    }

    #[OA\Get(
        path: "/members",
        summary: "List all manageable members/users (Paginated)",
        description: "Librarians can see members and librarians. Sysadmins can see all.",
        tags: ["Members"],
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
            new OA\Response(response: 200, description: "List of users"),
            new OA\Response(response: 401, description: "Unauthenticated"),
            new OA\Response(response: 403, description: "Unauthorized")
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 5);
        $members = $this->memberService->getPaginatedMembers($perPage, auth()->user());
        return $this->sendPaginatedResponse($members, 'Members retrieved successfully');
    }

    #[OA\Post(
        path: "/members",
        summary: "Create a new user/member",
        tags: ["Members"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name", "email", "password"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "John Member"),
                    new OA\Property(property: "email", type: "string", format: "email", example: "john.member@example.com"),
                    new OA\Property(property: "password", type: "string", example: "password123"),
                    new OA\Property(property: "role", type: "string", example: "member", enum: ["sysadmin", "librarian", "member"])
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "User created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 403, description: "Unauthorized (e.g. Librarian trying to create Sysadmin)")
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'nullable|string|min:6',
            'role' => 'nullable|string|in:sysadmin,librarian,member',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $this->memberService->createMember($request->all(), auth()->user());
            return $this->sendResponse($user, 'User created successfully', 201);
        } catch (Exception $e) {
            return $this->sendError($e->getMessage(), [], 403);
        }
    }

    #[OA\Get(
        path: "/members/{id}",
        summary: "Get member details",
        tags: ["Members"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Member details"),
            new OA\Response(response: 404, description: "Member not found (or unauthorized for librarians)")
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $member = $this->memberService->getMemberById($id, auth()->user());
        if (!$member) {
            return $this->sendError('Member not found or you do not have permission to view this user.', [], 404);
        }
        return $this->sendResponse($member, 'Member retrieved successfully');
    }

    #[OA\Put(
        path: "/members/{id}",
        summary: "Update member details",
        tags: ["Members"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string", example: "John Doe Updated"),
                    new OA\Property(property: "email", type: "string", format: "email", example: "john.updated@example.com"),
                    new OA\Property(property: "role", type: "string", example: "librarian", enum: ["sysadmin", "librarian", "member"])
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Member updated successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 404, description: "Member not found"),
            new OA\Response(response: 403, description: "Unauthorized")
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'role' => 'sometimes|string|in:sysadmin,librarian,member',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors()->toArray(), 422);
        }

        try {
            $success = $this->memberService->updateMember($id, $request->all(), auth()->user());

            if (!$success) {
                return $this->sendError('Update failed or member not found', [], 404);
            }

            return $this->sendResponse(null, 'Member updated successfully');
        } catch (Exception $e) {
            return $this->sendError($e->getMessage(), [], 403);
        }
    }

    #[OA\Delete(
        path: "/members/{id}",
        summary: "Delete member",
        tags: ["Members"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Member deleted successfully"),
            new OA\Response(response: 404, description: "Member not found")
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $success = $this->memberService->deleteMember($id, auth()->user());

        if (!$success) {
            return $this->sendError('Delete failed or member not found', [], 404);
        }

        return $this->sendResponse(null, 'Member deleted successfully');
    }
}
