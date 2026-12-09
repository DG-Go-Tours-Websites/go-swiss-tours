<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

/**
 * Outgoing email (enquiry notifications, login lock-out alerts). SMTP details saved in Admin > Email delivery override the
 * server's .env mail settings, so a site whose .env still has MAIL_MAILER=log can start sending without touching the server.
 */
class MailSettings
{
    /** 'server' = the hosting's built-in mail (no login), 'smtp' = a mailbox login, null = whatever the server's .env says. */
    public static function mode(): ?string
    {
        $m = Setting::get('mail_mode');
        if ($m === 'server' || $m === 'smtp') {
            return $m === 'smtp' && blank(Setting::get('mail_host')) ? null : $m;
        }

        return $m === 'env' || blank(Setting::get('mail_host')) ? null : 'smtp';
    }

    public static function configured(): bool
    {
        return self::mode() !== null;
    }

    public static function password(): ?string
    {
        $enc = Setting::get('mail_password_enc');
        try {
            return filled($enc) ? Crypt::decryptString($enc) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /** Copy the saved SMTP details into the mail config (no-op when none are saved). */
    public static function apply(): void
    {
        $mode = self::mode();
        if ($mode === null) {
            return;
        }
        config([
            'mail.from.address' => Setting::get('mail_from_address') ?: config('mail.from.address'),
            'mail.from.name' => Setting::get('mail_from_name') ?: (Setting::get('brand_name') ?: config('mail.from.name')),
        ]);
        if ($mode === 'server') {
            config(['mail.default' => 'sendmail', 'mail.mailers.sendmail' => ['transport' => 'sendmail', 'path' => config('mail.mailers.sendmail.path', '/usr/sbin/sendmail -bs -i')]]);
            Mail::purge('sendmail');

            return;
        }
        $enc = Setting::get('mail_encryption', 'ssl');
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp' => [
                'transport' => 'smtp',
                'host' => Setting::get('mail_host'),
                'port' => (int) Setting::get('mail_port', 465),
                'scheme' => $enc === 'ssl' ? 'smtps' : 'smtp',
                'username' => Setting::get('mail_username'),
                'password' => self::password(),
                'timeout' => 15,
                'auto_tls' => $enc !== 'none',
            ],
            'mail.from.address' => Setting::get('mail_from_address') ?: config('mail.from.address'),
            'mail.from.name' => Setting::get('mail_from_name') ?: (Setting::get('brand_name') ?: config('mail.from.name')),
        ]);
        Mail::purge('smtp');
    }

    /** Will a message actually leave the server? False for the log and array mailers (messages only go to the log file). */
    public static function deliverable(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array'], true);
    }
}
