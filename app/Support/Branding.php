<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

/**
 * Penyimpanan logo brand berbasis file.
 *
 * Logo disimpan di public/assets/img/branding agar langsung dapat diakses
 * tanpa perlu menjalankan storage:link. Tidak ada tabel database baru.
 */
class Branding
{
    public const DIRECTORY = 'assets/img/branding';

    public const EXTENSIONS = ['png', 'jpg', 'jpeg', 'webp'];

    /** Path absolut logo yang sedang aktif, atau null jika belum ada. */
    public static function logoPath(): ?string
    {
        foreach (self::EXTENSIONS as $extension) {
            $relative = self::DIRECTORY . '/logo.' . $extension;
            if (File::exists(public_path($relative))) {
                return public_path($relative);
            }
        }

        return null;
    }

    /** URL logo dengan cache-busting sederhana, atau null jika belum ada. */
    public static function logoUrl(): ?string
    {
        $path = self::logoPath();

        if (!$path) {
            return null;
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return asset(self::DIRECTORY . '/logo.' . $extension) . '?v=' . filemtime($path);
    }

    /** Simpan logo baru dan hapus logo lama. */
    public static function storeLogo(UploadedFile $file): string
    {
        $directory = public_path(self::DIRECTORY);
        File::ensureDirectoryExists($directory);

        self::deleteLogo();

        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = 'logo.' . $extension;

        $file->move($directory, $filename);

        return $filename;
    }

    /** Hapus semua variasi logo. */
    public static function deleteLogo(): void
    {
        foreach (self::EXTENSIONS as $extension) {
            $path = public_path(self::DIRECTORY . '/logo.' . $extension);
            if (File::exists($path)) {
                File::delete($path);
            }
        }
    }
}
