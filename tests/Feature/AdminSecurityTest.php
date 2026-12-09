<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\BlockedIp;
use App\Models\Setting;
use App\Services\Security\Totp;
use App\Support\MailSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function user(array $extra = []): AdminUser
    {
        return AdminUser::create(array_merge(['name' => 'A', 'email' => 'a@example.com', 'password' => 'Correct-Horse-Battery-9!'], $extra));
    }

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Setting::flush();
    }

    public function test_totp_matches_the_rfc_6238_test_vector(): void
    {
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ'; // "12345678901234567890"
        $this->assertSame('287082', Totp::code($secret, 59));
        $this->assertNotNull(Totp::verify($secret, '287082', 59));
        $this->assertNull(Totp::verify($secret, '000000', 59));
    }

    public function test_repeated_failures_lock_the_ip_out_and_email_it(): void
    {
        Setting::put('security_alert_email', 'owner@example.com');
        $this->user();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'a@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        }
        $row = BlockedIp::first();
        $this->assertNotNull($row);
        $this->assertTrue($row->active());
        $this->assertSame(1, $row->hits);

        // even the right password is refused while locked out
        $this->post('/admin/login', ['email' => 'a@example.com', 'password' => 'Correct-Horse-Battery-9!'])->assertStatus(429);
        $this->assertGuest('admin');
        $this->get('/admin/login')->assertStatus(429);

        $sent = collect(app('mailer')->getSymfonyTransport()->messages() ?? [])->map(fn ($m) => $m->getOriginalMessage()->toString())->implode("\n");
        $this->assertStringContainsString($row->ip, $sent);
        $this->assertStringContainsString('owner@example.com', $sent);
    }

    public function test_two_factor_login_with_code_and_single_use_recovery_code(): void
    {
        $secret = Totp::generateSecret();
        $u = $this->user(['two_factor_secret' => $secret, 'two_factor_confirmed_at' => now()]);
        $codes = $u->newRecoveryCodes();

        $this->post('/admin/login', ['email' => 'a@example.com', 'password' => 'Correct-Horse-Battery-9!'])->assertRedirect('/admin/login/two-factor');
        $this->assertGuest('admin');
        $this->post('/admin/login/two-factor', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->assertGuest('admin');
        $this->post('/admin/login/two-factor', ['code' => Totp::code($secret)])->assertRedirect('/admin');
        $this->assertAuthenticated('admin');

        // recovery code works once
        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => 'a@example.com', 'password' => 'Correct-Horse-Battery-9!']);
        $this->post('/admin/login/two-factor', ['code' => $codes[0]])->assertRedirect('/admin');
        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => 'a@example.com', 'password' => 'Correct-Horse-Battery-9!']);
        $this->post('/admin/login/two-factor', ['code' => $codes[0]])->assertSessionHasErrors('code');
        $this->assertGuest('admin');
    }

    public function test_two_factor_can_be_set_up_and_removed_in_my_security(): void
    {
        $u = $this->user();
        $this->actingAs($u, 'admin')->post('/admin/account/two-factor/start')->assertRedirect();
        $u->refresh();
        $this->assertNotNull($u->two_factor_secret);
        $this->assertFalse($u->hasTwoFactor());
        $this->get('/admin/account/security')->assertOk()->assertSee('<svg', false);

        $this->post('/admin/account/two-factor/confirm', ['code' => '111111'])->assertSessionHasErrors('code');
        $this->post('/admin/account/two-factor/confirm', ['code' => Totp::code($u->two_factor_secret)])->assertSessionHas('recovery_codes');
        $this->assertTrue($u->fresh()->hasTwoFactor());

        $this->delete('/admin/account/two-factor', ['current_password' => 'nope'])->assertSessionHasErrors('current_password');
        $this->delete('/admin/account/two-factor', ['current_password' => 'Correct-Horse-Battery-9!'])->assertRedirect();
        $this->assertFalse($u->fresh()->hasTwoFactor());
    }

    public function test_custom_login_address_hides_the_default_one(): void
    {
        $this->user();
        Setting::put('admin_login_slug', 'staff-door-7');
        $this->get('/admin/login')->assertNotFound();
        $this->get('/admin')->assertNotFound();           // signed-out visitors are not pointed at the form
        $this->get('/admin/packages')->assertNotFound();
        $this->get('/admin/staff-door-7')->assertOk();
        $this->post('/admin/staff-door-7', ['email' => 'a@example.com', 'password' => 'Correct-Horse-Battery-9!'])->assertRedirect();
        $this->assertAuthenticated('admin');
    }

    public function test_login_security_settings_are_validated_and_saved(): void
    {
        $admin = $this->user();
        $this->actingAs($admin, 'admin');
        $base = ['login_max_attempts' => 4, 'login_lockout_minutes' => 20, 'security_alert_email' => 'x@example.com', 'threat_min_score' => 60];
        $this->get('/admin/login-security')->assertOk();
        $this->put('/admin/login-security', $base + ['admin_login_slug' => 'packages'])->assertSessionHasErrors('admin_login_slug');
        $this->put('/admin/login-security', $base + ['admin_login_slug' => 'A B'])->assertSessionHasErrors('admin_login_slug');
        $this->put('/admin/login-security', ['security_alert_email' => 'nope'] + $base + ['admin_login_slug' => 'login'])->assertSessionHasErrors('security_alert_email');
        $this->put('/admin/login-security', $base + ['admin_login_slug' => 'secret-door', 'abuseipdb_key' => str_repeat('a', 80), 'threat_network_enabled' => 1])->assertSessionHasNoErrors();
        $this->assertSame('secret-door', Setting::get('admin_login_slug'));
        $this->assertSame('4', Setting::get('login_max_attempts'));
        $this->assertNotSame(str_repeat('a', 80), Setting::get('abuseipdb_key_enc')); // stored encrypted
    }

    public function test_editors_cannot_open_login_security_but_can_open_my_security(): void
    {
        $editor = $this->user(['role' => 'editor']);
        $this->actingAs($editor, 'admin')->get('/admin/login-security')->assertForbidden();
        $this->get('/admin/account/security')->assertOk();
    }

    public function test_password_policy_is_enforced_on_change(): void
    {
        $u = $this->user(['email' => 'alice@example.com']);
        $this->actingAs($u, 'admin');
        foreach (['short1!A', 'alllowercase-password-1!', 'NoSymbolsOrDigitsHere', 'My-Alice-Pass-123!'] as $weak) {
            $this->post('/admin/account/password', ['current_password' => 'Correct-Horse-Battery-9!', 'password' => $weak, 'password_confirmation' => $weak])->assertSessionHasErrors('password');
        }
        $this->post('/admin/account/password', ['current_password' => 'Correct-Horse-Battery-9!', 'password' => 'Another-Strong-Pass-42!', 'password_confirmation' => 'Another-Strong-Pass-42!'])->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('Another-Strong-Pass-42!', $u->fresh()->password));
    }

    public function test_smtp_login_saved_in_admin_is_used_for_mail_and_stored_encrypted(): void
    {
        $this->actingAs($this->user(), 'admin');
        $this->get('/admin/email')->assertOk()->assertSee('Emails are NOT being sent'); // test env uses the array mailer
        $this->post('/admin/email/test', ['to' => 'me@example.com'])->assertSessionHas('mail_error');

        $this->put('/admin/email', ['mail_mode' => 'smtp', 'mail_host' => 'smtp.example.com', 'mail_port' => 465, 'mail_encryption' => 'ssl', 'mail_username' => 'u@example.com', 'mail_password' => 'secret-pw', 'mail_from_address' => 'noreply@example.com', 'mail_from_name' => 'Site'])->assertSessionHasNoErrors();
        $this->assertNotSame('secret-pw', Setting::get('mail_password_enc'));
        MailSettings::apply();
        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtp.example.com', config('mail.mailers.smtp.host'));
        $this->assertSame('smtps', config('mail.mailers.smtp.scheme'));
        $this->assertSame('secret-pw', config('mail.mailers.smtp.password'));
        $this->assertSame('noreply@example.com', config('mail.from.address'));
        $this->assertTrue(MailSettings::deliverable());
    }

    public function test_hosting_mail_mode_needs_no_login_and_alerts_can_be_tested(): void
    {
        $this->actingAs($this->user(), 'admin');
        Setting::put('security_alert_email', 'owner@example.com');
        $this->put('/admin/email', ['mail_mode' => 'server', 'mail_encryption' => 'ssl'])->assertSessionHasNoErrors();
        MailSettings::apply();
        $this->assertSame('sendmail', config('mail.default'));
        $this->assertTrue(MailSettings::deliverable());
        $this->put('/admin/email', ['mail_mode' => 'smtp', 'mail_encryption' => 'ssl'])->assertSessionHasErrors('mail_host'); // SMTP needs a server

        // test alert: refused (with a reason) while mail is not deliverable, sent through the mailer otherwise
        config(['mail.default' => 'array']);
        Setting::put('mail_mode', 'env');
        $this->post('/admin/login-security/test-alert')->assertSessionHas('security_error');
        Setting::put('mail_mode', null);
        config(['mail.default' => 'log']);
        $this->post('/admin/login-security/test-alert')->assertSessionHas('security_error');
    }

    public function test_editors_cannot_open_email_delivery(): void
    {
        $this->actingAs($this->user(['role' => 'editor']), 'admin')->get('/admin/email')->assertForbidden();
    }

    public function test_passkey_options_are_issued_on_the_login_page(): void
    {
        $this->post('/admin/login/passkey/options')->assertOk()->assertJsonStructure(['challenge', 'rpId', 'userVerification']);
        $this->postJson('/admin/login/passkey', ['id' => 'x'])->assertStatus(422); // garbage is refused
    }
}
