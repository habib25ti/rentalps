<?php

namespace App\Support;

/**
 * Logo brand bersama untuk landing page dan dashboard.
 * Satu aset SVG publik, tanpa upload atau tabel database tambahan.
 */
class Branding
{
    public const SHARED_LOGO = 'assets/img/branding/logo.svg';

    public static function logoUrl(): string
    {
        $path = public_path(self::SHARED_LOGO);
        $version = is_file($path) ? filemtime($path) : null;

        return asset(self::SHARED_LOGO) . ($version ? '?v=' . $version : '');
    }
}
