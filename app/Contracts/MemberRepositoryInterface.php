<?php

namespace App\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

interface MemberRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateMembers(int $perPage = 5): LengthAwarePaginator;
    public function getPaginatedUsersByRoles(array $roleNames, int $perPage = 5): LengthAwarePaginator;
}
