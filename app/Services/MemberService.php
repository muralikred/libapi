<?php

namespace App\Services;

use App\Contracts\MemberRepositoryInterface;
use App\Contracts\MemberServiceInterface;
use App\Models\Role;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Exception;

class MemberService extends BaseService implements MemberServiceInterface
{
    protected MemberRepositoryInterface $memberRepository;

    public function __construct(MemberRepositoryInterface $memberRepository)
    {
        $this->memberRepository = $memberRepository;
    }

    public function getPaginatedMembers(int $perPage = 5, ?Model $actor = null): LengthAwarePaginator
    {
        $roles = ['member'];

        if ($actor && $actor->role) {
            $actorRole = $actor->role->name;
            if ($actorRole === 'sysadmin') {
                $roles = ['sysadmin', 'librarian', 'member'];
            } elseif ($actorRole === 'librarian') {
                $roles = ['librarian', 'member'];
            }
        }

        return $this->memberRepository->getPaginatedUsersByRoles($roles, $perPage);
    }

    public function getMemberById(int $id, ?Model $actor = null): ?Model
    {
        $user = $this->memberRepository->find($id);

        if (!$user || !$user->role) {
            return null;
        }

        if ($actor && $actor->role) {
            $actorRole = $actor->role->name;
            $targetRole = $user->role->name;

            // Librarian cannot manage Sysadmin
            if ($actorRole === 'librarian' && $targetRole === 'sysadmin') {
                return null;
            }
        }

        return $user;
    }

    public function createMember(array $data, ?Model $actor = null): Model
    {
        $roleName = $data['role'] ?? 'member';

        if ($actor && $actor->role) {
            $actorRole = $actor->role->name;

            // Librarian cannot create Sysadmin
            if ($actorRole === 'librarian' && $roleName === 'sysadmin') {
                throw new Exception('Librarians are not authorized to create sysadmin users.');
            }
        }

        $role = Role::where('name', $roleName)->first();

        $data['role_id'] = $role?->id;
        $data['password'] = Hash::make($data['password'] ?? 'password123'); // Default password if not provided

        return $this->memberRepository->create($data);
    }

    public function updateMember(int $id, array $data, ?Model $actor = null): bool
    {
        $user = $this->getMemberById($id, $actor);
        if (!$user) {
            return false;
        }

        // If trying to update role, check permissions
        if (isset($data['role']) && $actor && $actor->role) {
            $actorRole = $actor->role->name;
            if ($actorRole === 'librarian' && $data['role'] === 'sysadmin') {
                throw new Exception('Librarians are not authorized to promote users to sysadmin.');
            }

            $role = Role::where('name', $data['role'])->first();
            $data['role_id'] = $role?->id;
        }

        return $this->memberRepository->update($id, $data);
    }

    public function deleteMember(int $id, ?Model $actor = null): bool
    {
        $user = $this->getMemberById($id, $actor);
        if (!$user) {
            return false;
        }

        return $this->memberRepository->delete($id);
    }
}
