<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class AdminUser extends Authenticatable
{
    use \App\Concerns\LogsActivity;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_EDITOR = 'editor';

    public const ROLES = [self::ROLE_ADMIN => 'Administrator', self::ROLE_EDITOR => 'Editor'];

    /**
     * Admin areas an Editor may use (route name segment after "admin."):
     * Packages, Pages and Posts (travel guides), Media, and the Categories and Tags
     * (tour types and destinations). Everything else is administrators only.
     */
    public const EDITOR_AREAS = ['account', 'packages', 'posts', 'pages', 'media', 'tour-types', 'destinations', 'travel-styles', 'history'];

    protected $guarded = [];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'];

    protected array $activityIgnore = ['two_factor_secret', 'two_factor_recovery_codes', 'last_login_at', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', 'last_login_at' => 'datetime', 'two_factor_confirmed_at' => 'datetime',
            'two_factor_secret' => 'encrypted', 'two_factor_recovery_codes' => 'encrypted:array',
        ];
    }

    public function passkeys()
    {
        return $this->hasMany(AdminPasskey::class);
    }

    public function hasTwoFactor(): bool
    {
        return $this->two_factor_secret !== null && $this->two_factor_confirmed_at !== null;
    }

    /** 8 one-time recovery codes (stored encrypted; shown once). Returns the plain codes. */
    public function newRecoveryCodes(): array
    {
        $codes = collect(range(1, 8))->map(fn () => strtolower(Str::random(5).'-'.Str::random(5)))->all();
        $this->forceFill(['two_factor_recovery_codes' => $codes])->save();

        return $codes;
    }

    /** Uses up a recovery code if it matches. */
    public function useRecoveryCode(string $input): bool
    {
        $input = strtolower(trim($input));
        $codes = $this->two_factor_recovery_codes ?? [];
        foreach ($codes as $i => $c) {
            if (hash_equals($c, $input)) {
                unset($codes[$i]);
                $this->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();

                return true;
            }
        }

        return false;
    }

    public function isEditor(): bool
    {
        return $this->role === self::ROLE_EDITOR;
    }

    public function isAdministrator(): bool
    {
        return ! $this->isEditor();
    }

    /** Can this user open the given admin route (by route name)? */
    public function canAccessRoute(?string $routeName): bool
    {
        if ($this->isAdministrator()) {
            return true;
        }
        if (in_array($routeName, ['admin.dashboard', 'admin.logout'], true)) {
            return true;
        }
        $parts = explode('.', (string) $routeName);

        return ($parts[0] ?? '') === 'admin' && in_array($parts[1] ?? '', self::EDITOR_AREAS, true);
    }
}
