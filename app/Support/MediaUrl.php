<?php

namespace App\Support;

/**
 * Resolve CMS / media paths that may be bare filenames or public-relative paths.
 */
class MediaUrl
{
    public static function url(?string $path, string $fallback = 'images/graphics/about-operations.png'): string
    {
        if (! is_string($path) || trim($path) === '') {
            return asset($fallback);
        }

        $path = str_replace('\\', '/', trim($path));

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return $path;
        }

        if (str_starts_with($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('images/graphics/'.$path);
    }

    /**
     * Normalize a stored value for previews / hidden inputs.
     */
    public static function normalize(?string $path): string
    {
        if (! is_string($path) || trim($path) === '') {
            return '';
        }

        $path = str_replace('\\', '/', trim($path));

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'images/')) {
            return $path;
        }

        return 'images/graphics/'.$path;
    }
}
