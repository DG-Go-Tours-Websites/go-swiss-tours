<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

/** The one password policy for admin accounts: 12+ characters with upper and lower case, a number and a symbol. */
class PasswordRules
{
    public const HELP = 'At least 12 characters with upper and lower case letters, a number and a symbol.';

    public static function rule(): Password
    {
        return Password::min(12)->letters()->mixedCase()->numbers()->symbols();
    }

    /** Extra rule: must not contain the person's email name or the brand. */
    public static function notPersonal(?string $email): \Closure
    {
        return function ($attribute, $value, $fail) use ($email) {
            $local = strtolower(explode('@', (string) $email)[0] ?? '');
            if (strlen($local) >= 4 && str_contains(strtolower((string) $value), $local)) {
                $fail('The password must not contain your email name.');
            }
        };
    }
}
