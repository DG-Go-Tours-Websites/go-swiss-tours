<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\BlockedIp;
use App\Models\Setting;
use App\Services\Security\LoginGuard;
use App\Support\LoginUrl;
use App\Support\MailSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;

/** Admin > Login security (administrators only): lock-out rules, alert email, custom login address, shared threat network, blocked IPs. */
class LoginSecurityController extends AdminController
{
    public function edit(LoginGuard $guard)
    {
        return view('admin.login-security', [
            'mailOk' => MailSettings::configured() || MailSettings::deliverable(),
            'slug' => LoginUrl::slug(),
            'loginUrl' => url('admin/'.LoginUrl::slug()),
            'maxAttempts' => $guard->maxAttempts(),
            'minutes' => $guard->lockoutMinutes(),
            'alertEmail' => Setting::get('security_alert_email', ''),
            'fallbackEmail' => Setting::get('notification_emails', ''),
            'threatOn' => Setting::get('threat_network_enabled') === '1',
            'threatScore' => $guard->threatMinScore(),
            'threatReport' => Setting::get('threat_report') !== '0',
            'keyHint' => filled($guard->apiKey()) ? '••••••••'.substr($guard->apiKey(), -4) : null,
            'blocked' => BlockedIp::where('blocked_until', '>', now())->orderByDesc('blocked_until')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $d = $request->validate([
            'admin_login_slug' => ['required', 'regex:/^[a-z0-9][a-z0-9-]{2,39}$/', function ($a, $v, $fail) {
                if ($v !== LoginUrl::DEFAULT && in_array($v, array_merge(LoginUrl::reserved(), ['admin', 'api', 'two-factor', 'passkey']), true)) {
                    $fail('That address is already used. Pick another.');
                }
            }],
            'login_max_attempts' => ['required', 'integer', 'min:2', 'max:20'],
            'login_lockout_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'security_alert_email' => ['nullable', 'string', 'max:300', function ($a, $v, $fail) {
                foreach (preg_split('/[,;\s]+/', (string) $v, -1, PREG_SPLIT_NO_EMPTY) as $e) {
                    if (! filter_var($e, FILTER_VALIDATE_EMAIL)) {
                        $fail("\"{$e}\" is not a valid email address.");
                    }
                }
            }],
            'threat_min_score' => ['nullable', 'integer', 'min:1', 'max:100'],
            'abuseipdb_key' => ['nullable', 'string', 'regex:/^[A-Za-z0-9]{40,100}$/'],
        ], [
            'admin_login_slug.regex' => 'Use 3-40 lower-case letters, numbers and dashes.',
            'abuseipdb_key.regex' => 'The API key is letters and numbers only (80 characters), with no spaces.',
        ]);

        $old = LoginUrl::slug();
        Setting::put('admin_login_slug', $d['admin_login_slug'] === LoginUrl::DEFAULT ? null : $d['admin_login_slug']);
        Setting::put('login_max_attempts', (string) $d['login_max_attempts']);
        Setting::put('login_lockout_minutes', (string) $d['login_lockout_minutes']);
        Setting::put('security_alert_email', $d['security_alert_email'] ?? null);
        Setting::put('threat_network_enabled', $request->boolean('threat_network_enabled') ? '1' : '0');
        Setting::put('threat_report', $request->boolean('threat_report') ? '1' : '0');
        Setting::put('threat_min_score', (string) ($d['threat_min_score'] ?? 50));
        if (filled($d['abuseipdb_key'] ?? null)) {
            Setting::put('abuseipdb_key_enc', Crypt::encryptString(trim($d['abuseipdb_key'])));
        }
        if ($request->boolean('remove_key')) {
            Setting::put('abuseipdb_key_enc', null);
        }
        if ($old !== $d['admin_login_slug']) {
            ActivityLog::record('login_url_changed', null, null, 'Changed the admin login address to /admin/'.$d['admin_login_slug']);
        }

        return redirect()->route('admin.login-security.edit')->with('status', 'Login security saved.'.($old !== $d['admin_login_slug'] ? ' Your new sign-in address is '.url('admin/'.$d['admin_login_slug']).': bookmark it.' : ''));
    }

    public function testAlert(LoginGuard $guard)
    {
        [$ok, $message] = $guard->sendTestAlert();

        return back()->with($ok ? 'status' : 'security_error', $message);
    }

    public function testKey(LoginGuard $guard)
    {
        $r = $guard->testKey();

        return back()->with($r['ok'] ? 'status' : 'security_error', $r['message']);
    }

    public function unblock(BlockedIp $blockedIp)
    {
        ActivityLog::record('ip_unblocked', null, null, 'Unblocked IP '.$blockedIp->ip);
        $blockedIp->update(['blocked_until' => null]);

        return back()->with('status', $blockedIp->ip.' can sign in again.');
    }
}
