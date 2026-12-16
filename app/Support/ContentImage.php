<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ContentImage
{
    /**
     * Resolve a content image path to a public URL.
     *
     * Seeded design assets live in public/images, while uploaded images are
     * stored on the configured filesystem disk (FILESYSTEM_DISK).
     */
    public static function url(?string $path, string $fallback = 'images/news-research.svg'): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return asset($fallback);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        try {
            return Storage::disk(config('filesystems.default'))->url($path);
        } catch (\Throwable) {
            return asset($path);
        }
    }
}
