<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Model;

interface MediaRepositoryInterface extends BaseRepositoryInterface
{
    public function findByFileType(int $userId, string $fileType): ?Model;
}
