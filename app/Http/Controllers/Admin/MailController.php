<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use App\Support\MailSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

/** Admin > Email delivery (administrators only): SMTP login used for every email the site sends. */
class MailController extends AdminController
{
    public function edit()
    {
        $pw = MailSettings::password();

        return view('admin.mail', [
            'mode' => Setting::get('mail_mode', MailSettings::configured() ? 'smtp' : 'env'),
            'host' => Setting::get('mail_host', ''), 'port' => Setting::get('mail_port', '465'), 'enc' => Setting::get('mail_encryption', 'ssl'),
            'username' => Setting::get('mail_username', ''), 'passwordHint' => filled($pw) ? '••••••••' : null,
            'fromAddress' => Setting::get('mail_from_address', ''), 'fromName' => Setting::get('mail_from_name', ''),
            'deliverable' => MailSettings::deliverable(), 'mailer' => config('mail.default'), 'saved' => MailSettings::configured(),
        ]);
    }

    public function update(Request $request)
    {
        $d = $request->validate([
            'mail_mode' => ['required', 'in:server,smtp,env'],
            'mail_host' => ['required_if:mail_mode,smtp', 'nullable', 'string', 'max:150', 'regex:/^[A-Za-z0-9.\-]+$/'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_encryption' => ['required', 'in:ssl,tls,none'],
            'mail_username' => ['nullable', 'string', 'max:190'],
            'mail_password' => ['nullable', 'string', 'max:190'],
            'mail_from_address' => ['nullable', 'email', 'max:190'],
            'mail_from_name' => ['nullable', 'string', 'max:100'],
        ], ['mail_host.regex' => 'The server name has letters, numbers, dots and dashes only, e.g. smtp.hostinger.com.']);

        Setting::put('mail_mode', $d['mail_mode']); // 'env' is kept so an old SMTP login does not switch itself back on
        foreach (['mail_host', 'mail_port', 'mail_encryption', 'mail_username', 'mail_from_address', 'mail_from_name'] as $k) {
            Setting::put($k, filled($d[$k] ?? null) ? trim((string) $d[$k]) : null);
        }
        if (filled($d['mail_password'] ?? null)) {
            Setting::put('mail_password_enc', Crypt::encryptString($d['mail_password']));
        }
        if ($request->boolean('remove_password')) {
            Setting::put('mail_password_enc', null);
        }

        return redirect()->route('admin.mail.edit')->with('status', 'Saved. Send a test email to check it arrives.');
    }

    public function test(Request $request)
    {
        $to = $request->validate(['to' => ['required', 'email']])['to'];
        MailSettings::apply();
        if (! MailSettings::deliverable()) {
            return back()->withInput()->with('mail_error', 'Email is not set up: the server\'s own mail setting ("'.config('mail.default').'") only writes messages to a log file. Choose "Hosting mail" or an SMTP login above and save first.');
        }
        try {
            Mail::raw('This is a test email from '.Setting::get('brand_name', config('app.name')).'. If you can read it, email delivery works: enquiry notifications and login lock-out alerts will arrive.', fn ($m) => $m->to($to)->subject('Test email from '.Setting::get('brand_name', config('app.name'))));
        } catch (\Throwable $e) {
            return back()->withInput()->with('mail_error', 'The email could not be sent: '.$e->getMessage());
        }

        return back()->with('status', "Test email sent to {$to}. Check the inbox (and spam).");
    }
}
