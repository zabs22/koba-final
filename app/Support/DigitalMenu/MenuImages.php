<?php

namespace App\Support\DigitalMenu;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Uploaded photographs for the QR digital menu, kept on the "public" disk
 * (storage/app/public, served through the public/storage link).
 */
final class MenuImages
{
    public const DISK = 'public';

    /** Validation rules shared by every upload field. SVG is not accepted (it can carry script). */
    public const RULES = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];

    public static function store(UploadedFile $file, string $folder): string
    {
        return $file->store('digital-menu/'.$folder, self::DISK);
    }

    /** The new path when a file was uploaded, null when removal was asked for, otherwise the current path. */
    public static function replace(?UploadedFile $file, ?string $current, string $folder, bool $remove = false): ?string
    {
        if ($file) {
            $path = self::store($file, $folder);
            self::delete($current);

            return $path;
        }

        if ($remove) {
            self::delete($current);

            return null;
        }

        return $current;
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /** Relative to this site's root (works in a subfolder too, unlike the disk's APP_URL-based url()). */
    public static function url(?string $path): ?string
    {
        return $path ? asset('storage/'.$path) : null;
    }
}
