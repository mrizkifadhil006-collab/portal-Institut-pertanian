<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ContentUpload
{
    public static function store(?UploadedFile $file, string $directory): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store($directory, [
            'disk' => config('filesystems.default'),
            'visibility' => 'public',
        ]);
    }

    public static function delete(?string $path): void
    {
        $path = trim((string) $path);

        if ($path === '' || str_starts_with($path, 'images/') || preg_match('#^https?://#', $path)) {
            return;
        }

        $disk = Storage::disk(config('filesystems.default'));

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
