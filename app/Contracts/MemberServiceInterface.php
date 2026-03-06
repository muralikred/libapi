<?php

namespace App\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

interface MemberServiceInterface extends BaseServiceInterface
{
    public function getPaginatedMembers(int $perPage = 5, ?Model $actor = null): LengthAwarePaginator;
    public function getMemberById(int $id, ?Model $actor = null): ?Model;
    public function createMember(array $data, ?Model $actor = null): Model;
    public function updateMember(int $id, array $data, ?Model $actor = null): bool;
    public function deleteMember(int $id, ?Model $actor = null): bool;
}
