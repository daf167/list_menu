<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

if (! function_exists('rupiah')) {
    function rupiah(?int $nominal): string
    {
        return 'Rp ' . number_format((int) $nominal, 0, ',', '.');
    }
}

if (! function_exists('kategori_badge_class')) {
    function kategori_badge_class(?string $kategori): string
    {
        return match ($kategori) {
            'Makanan' => 'text-bg-success',
            'Minuman' => 'text-bg-primary',
            'Camilan' => 'text-bg-warning',
            default => 'text-bg-secondary',
        };
    }
}

if (! function_exists('is_admin_logged_in')) {
    function is_admin_logged_in(): bool
    {
        return (bool) session('isAdminLoggedIn');
    }
}

if (! function_exists('admin_username')) {
    function admin_username(): string
    {
        return (string) (session('adminUsername') ?? 'Admin');
    }
}
