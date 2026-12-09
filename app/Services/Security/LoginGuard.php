<?php

namespace App\Services\Security;

use App\Models\ActivityLog;
use App\Models\BlockedIp;
use App\Models\Setting;
use App\Support\MailSettings;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Brute-force protection for the admin login.
 *  - local: N failed attempts from one IP within 15 minutes lock that IP out (30 minutes, doubling at each repeat, max 24 h);
 *  - shared threat network (optional, Admin > Login security): AbuseIPDB. IPs with a high abuse score are refused before they can
 *    try a password, and an IP that gets locked out here is reported back. Only the IP address (and a generic comment) is sent.
 *  - every lock-out emails the IP address to the security alert address.
 */
class LoginGuard
{
    public const WINDOW = 900; // seconds a failure is remembered

    public function maxAttempts(): int
    {
        return max(2, (int) Setting::get('login_max_attempts', 5));
    }

    public function lockoutMinutes(): int
    {
        return max(1, (int) Setting::get('login_lockout_minutes', 30));
    }

    /** A reason string when this IP may not try to log in, else null. */
    public function blockedReason(string $ip): ?string
    {
        $row = BlockedIp::where('ip', $ip)->first();
        if ($row?->active()) {
            return 'Too many failed sign-in attempts. Try again after '.$row->blocked_until->diffForHumans(['parts' => 1, 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]).'.';
        }
        if ($this->threatScore($ip) >= $this->threatMinScore()) {
            return 'Sign-in from this address is blocked because it is reported as abusive on the shared threat network.';
        }

        return null;
    }

    public function failure(string $ip, string $detail = ''): void
    {
        $key = 'admin-fail:'.$ip;
        RateLimiter::hit($key, self::WINDOW);
        if (RateLimiter::attempts($key) >= $this->maxAttempts()) {
            $this->lock($ip, $detail);
            RateLimiter::clear($key);
        }
    }

    public function success(string $ip): void
    {
        RateLimiter::clear('admin-fail:'.$ip);
    }

    private function lock(string $ip, string $detail): void
    {
        $row = BlockedIp::firstOrNew(['ip' => $ip]);
        $row->hits = (int) $row->hits + 1;
        $minutes = min(1440, $this->lockoutMinutes() * (2 ** ($row->hits - 1)));
        $row->blocked_until = now()->addMinutes($minutes);
        $row->reason = 'Repeated failed sign-ins'.($detail !== '' ? ' ('.$detail.')' : '');
        $row->notified_at = now();
        $row->save();

        ActivityLog::record('ip_blocked', null, null, "IP {$ip} locked out for {$minutes} minutes after repeated failed sign-ins");
        $this->alert($ip, $minutes, $row->hits);
        $this->report($ip);
    }

    /** Email the locked-out IP address to the security alert address (never blocks the login page if mail fails). */
    /** The addresses that get lock-out alerts: the security alert email, else the enquiry notification emails. */
    public function recipients(): array
    {
        return collect(preg_split('/[,;\s]+/', (string) (Setting::get('security_alert_email') ?: Setting::get('notification_emails'))))
            ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))->values()->all();
    }

    /** Sends a sample alert now (Admin > Login security > Send a test alert). Returns [ok, message]. */
    public function sendTestAlert(): array
    {
        $to = $this->recipients();
        if (! $to) {
            return [false, 'No alert email address is set. Type one in "Send lock-out alerts to" and save first.'];
        }
        try {
            MailSettings::apply();
            if (! MailSettings::deliverable()) {
                return [false, 'Email is not set up yet: the server only writes messages to a log file. Open Email delivery and choose how to send.'];
            }
            $site = Setting::get('brand_name', config('app.name'));
            Mail::raw("This is a TEST of the lock-out alert for {$site} ({$this->host()}).\n\nA real alert looks the same and contains the IP address that was locked out.\nIP address: 203.0.113.7 (example)\nTime: ".now()->toDateTimeString()."\n", fn ($m) => $m->to($to)->subject("[{$site}] TEST: admin login alert"));
        } catch (\Throwable $e) {
            return [false, 'The email could not be sent: '.$e->getMessage()];
        }

        return [true, 'Test alert sent to '.implode(', ', $to).'. Check the inbox (and spam).'];
    }

    private function alert(string $ip, int $minutes, int $hits): void
    {
        $to = $this->recipients();
        if (! $to) {
            return;
        }
        $site = Setting::get('brand_name', config('app.name'));
        try {
            MailSettings::apply(); // SMTP login from Admin > Email delivery
            if (! MailSettings::deliverable()) {
                Log::warning("Security alert for {$ip} not emailed: the mail setting (".config('mail.default').') only writes to the log. Add an SMTP login in Admin > Email delivery.');
            }
            Mail::raw(
                "Repeated failed admin sign-ins on {$site} ({$this->host()}).\n\n"
                ."IP address: {$ip}\nAction: locked out for {$minutes} minutes (lock-out number {$hits} for this address)\nTime: ".now()->toDateTimeString()."\n\n"
                ."No action is needed. To unblock the address, open Admin > Login security.\n",
                fn ($m) => $m->to($to)->subject("[{$site}] Admin login attack blocked: {$ip}")
            );
        } catch (\Throwable $e) {
            Log::warning('Security alert email failed: '.$e->getMessage());
            ActivityLog::record('alert_email_failed', null, null, 'The lock-out alert email for '.$ip.' could not be sent: '.mb_substr($e->getMessage(), 0, 200));
        }
    }

    private function host(): string
    {
        return (string) parse_url((string) config('app.url'), PHP_URL_HOST);
    }

    // ---- shared threat network (AbuseIPDB) -------------------------------------------------------------------------------------

    public function threatEnabled(): bool
    {
        return Setting::get('threat_network_enabled') === '1' && filled($this->apiKey());
    }

    public function apiKey(): ?string
    {
        $enc = Setting::get('abuseipdb_key_enc');
        try {
            return filled($enc) ? Crypt::decryptString($enc) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public function threatMinScore(): int
    {
        return min(100, max(1, (int) Setting::get('threat_min_score', 50)));
    }

    private function publicIp(string $ip): bool
    {
        return (bool) filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }

    /** AbuseIPDB confidence score 0-100 (cached 6 h). Fails open: any error counts as 0 so the local protection still applies. */
    public function threatScore(string $ip): int
    {
        if (! $this->threatEnabled() || ! $this->publicIp($ip)) {
            return 0;
        }

        return (int) Cache::remember('abuseipdb:'.$ip, 21600, function () use ($ip) {
            try {
                $r = Http::timeout(3)->withHeaders(['Key' => $this->apiKey(), 'Accept' => 'application/json'])
                    ->get('https://api.abuseipdb.com/api/v2/check', ['ipAddress' => $ip, 'maxAgeInDays' => 90]);

                return $r->ok() ? (int) $r->json('data.abuseConfidenceScore', 0) : 0;
            } catch (\Throwable) {
                return 0;
            }
        });
    }

    /** Tell the network about an IP we just locked out (category 18 = brute force). No site or user details are sent. */
    private function report(string $ip): void
    {
        if (! $this->threatEnabled() || Setting::get('threat_report') === '0' || ! $this->publicIp($ip)) {
            return;
        }
        try {
            Http::timeout(3)->asForm()->withHeaders(['Key' => $this->apiKey(), 'Accept' => 'application/json'])
                ->post('https://api.abuseipdb.com/api/v2/report', ['ip' => $ip, 'categories' => '18', 'comment' => 'Repeated failed logins on a website admin panel (automatic report).']);
        } catch (\Throwable $e) {
            Log::info('Threat network report failed: '.$e->getMessage());
        }
    }

    /** "Test the key": asks the network about a harmless documentation address. */
    public function testKey(): array
    {
        if (! filled($this->apiKey())) {
            return ['ok' => false, 'message' => 'No API key saved yet.'];
        }
        try {
            $r = Http::timeout(5)->withHeaders(['Key' => $this->apiKey(), 'Accept' => 'application/json'])
                ->get('https://api.abuseipdb.com/api/v2/check', ['ipAddress' => '8.8.8.8']);
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Could not reach AbuseIPDB: '.$e->getMessage()];
        }

        return $r->ok() ? ['ok' => true, 'message' => 'The key works.'] : ['ok' => false, 'message' => 'AbuseIPDB refused the key (HTTP '.$r->status().').'];
    }
}
