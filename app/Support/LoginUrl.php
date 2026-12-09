<?php

namespace App\Support;

use App\Models\Setting;

/** The admin sign-in address: /admin/login by default, or /admin/<custom slug> (Admin > Login security). */
class LoginUrl
{
    public const DEFAULT = 'login';

    public static function slug(): string
    {
        $slug = (string) Setting::get('admin_login_slug', self::DEFAULT);

        return preg_match('/^[a-z0-9][a-z0-9-]{2,39}$/', $slug) ? $slug : self::DEFAULT;
    }

    public static function isCustom(): bool
    {
        return self::slug() !== self::DEFAULT;
    }

    /** First path segments already used by admin screens (a custom login address may not reuse them). */
    public static function reserved(): array
    {
        $names = collect(app('router')->getRoutes()->getRoutes())
            ->map(fn ($r) => $r->uri())
            ->filter(fn ($u) => str_starts_with($u, 'admin/') && ! str_contains(explode('/', $u)[1], '{'))
            ->map(fn ($u) => explode('/', $u)[1]);

        return $names->push('login', 'logout')->unique()->values()->all();
    }
}
