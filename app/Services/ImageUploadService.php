<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageUploadService
{
    /**
     * Smart upload (auto-detect image)
     */
    public function upload($file, $folder = 'uploads')
    {
        if (str_starts_with($file->getMimeType(), 'image/')) {
            return $this->storeAsWebp($file, $folder);
        }

        return $this->store($file, $folder);
    }

    /**
     * Normal file upload
     */
    private function store($file, $folder)
    {
        return $file->store($folder, 'public');
    }

    /**
     * Convert image to WebP and store directly
     */
    private function storeAsWebp($file, $folder)
    {
        $fileName = Str::uuid() . '.webp';
        $path = $folder . '/' . $fileName;

        $image = Image::read($file)
            ->scale(width: 1200)
            ->toWebp(85);

        Storage::disk('public')->put($path, (string) $image);

        return $path;
    }

    /**
     * Delete file
     */
    public function delete($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
