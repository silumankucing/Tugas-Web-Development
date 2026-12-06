<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploader
{
    public function __construct(private readonly string $directory) {}

    public function store(UploadedFile $file): string
    {
        return $file->store($this->directory, 'public');
    }

    public function replace(?string $oldPath, UploadedFile $file): string
    {
        $newPath = $this->store($file);

        $this->delete($oldPath);

        return $newPath;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
