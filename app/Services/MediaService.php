<?php

namespace App\Services;

use App\Contracts\MediaRepositoryInterface;
use App\Contracts\MediaServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MediaService extends BaseService implements MediaServiceInterface
{
    protected MediaRepositoryInterface $mediaRepository;

    public function __construct(MediaRepositoryInterface $mediaRepository)
    {
        $this->mediaRepository = $mediaRepository;
    }

    public function uploadProfileImage(int $userId, UploadedFile $file): Model
    {
        $fileType = 'profile_image';

        // Check if there is already a profile image and delete it from storage
        $existingMedia = $this->mediaRepository->findByFileType($userId, $fileType);
        if ($existingMedia) {
            Storage::disk('public')->delete($existingMedia->file_path);
            $this->mediaRepository->delete($existingMedia->id);
        }

        // Store the new file
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('profile_images', $fileName, 'public');

        // Create media record
        return $this->mediaRepository->create([
            'user_id' => $userId,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_type' => $fileType,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);
    }
}
