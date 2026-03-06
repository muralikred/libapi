<?php

namespace App\Contracts;

use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Model;

interface MediaServiceInterface extends BaseServiceInterface
{
    public function uploadProfileImage(int $userId, UploadedFile $file): Model;
}
