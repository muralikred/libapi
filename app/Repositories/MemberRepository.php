<?php

namespace App\Repositories;

use App\Contracts\MemberRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MemberRepository extends BaseRepository implements MemberRepositoryInterface
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function paginateMembers(int $perPage = 5): LengthAwarePaginator
    {
        return $this->getPaginatedUsersByRoles(['member'], $perPage);
    }

    public function getPaginatedUsersByRoles(array $roleNames, int $perPage = 5): LengthAwarePaginator
    {
        return $this->model->with('role')->whereHas('role', function ($query) use ($roleNames) {
            $query->whereIn('name', $roleNames);
        })->paginate($perPage);
    }
}
