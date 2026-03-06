<?php

namespace App\Repositories;

use App\Contracts\MediaRepositoryInterface;
use App\Models\Media;
use Illuminate\Database\Eloquent\Model;

class MediaRepository extends BaseRepository implements MediaRepositoryInterface
{
    public function __construct(Media $media)
    {
        parent::__construct($media);
    }

    public function findByFileType(int $userId, string $fileType): ?Model
    {
        return $this->model->where('user_id', $userId)
            ->where('file_type', $fileType)
            ->first();
    }
}
