<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ImageService
{
    public function upload(UploadedFile $file, string $path = 'products'): string
    {
        return $file->store($path, 'public');
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function update(?string $oldPath, ?UploadedFile $newFile, string $path = 'products'): ?string
    {
        if (!$newFile) {
            return $oldPath;
        }

        $this->delete($oldPath);
        return $this->upload($newFile, $path);
    }
}
