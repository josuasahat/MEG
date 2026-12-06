<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * One place for uploaded images.
 *
 * Locally (and on ordinary PHP hosting) uploads live on the "public" disk
 * under storage/app/public. On Vercel the server disk does not persist,
 * so MEDIA_DISK=s3 sends them to an S3-compatible bucket (Cloudflare R2).
 */
class Media
{
    public static function diskName(): string
    {
        return config('filesystems.media', 'public');
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(static::diskName());
    }

    public static function isExternal(?string $path): bool
    {
        return $path !== null && preg_match('#^https?://#i', $path) === 1;
    }

    /** Store an upload in a folder and return its path on the media disk. */
    public static function store(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, static::diskName());
    }

    /** Delete a stored file; full URLs typed in by hand are left alone. */
    public static function delete(?string $path): void
    {
        if (!$path || static::isExternal($path)) {
            return;
        }

        try {
            static::disk()->delete($path);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Public URL for a stored path or a full URL. */
    public static function url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (static::isExternal($path)) {
            return $path;
        }

        if (config('filesystems.disks.' . static::diskName() . '.driver') === 'local') {
            return asset('storage/' . ltrim($path, '/'));
        }

        return static::disk()->url($path);
    }

    /**
     * The company logo. Put the file at public/images/logo.png (works everywhere,
     * including Vercel); storage/app/public/logo.png is still read for old setups.
     */
    public static function logo(): string
    {
        foreach (['images/logo.svg', 'images/logo.png', 'images/logo.webp'] as $file) {
            if (is_file(public_path($file))) {
                return asset($file);
            }
        }

        return asset('storage/logo.png');
    }
}
