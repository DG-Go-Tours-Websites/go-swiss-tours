<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdminUser;
use App\Services\Security\LoginGuard;
use App\Services\Security\Passkeys;
use App\Services\Security\Totp;
use App\Support\LoginUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

/**
 * Admin sign-in: password (+ authenticator code or recovery code when 2FA is on) or a passkey. Failed attempts count towards the
 * per-IP lock-out in LoginGuard. The address is /admin/{slug} (Admin > Login security); any other slug is a plain 404.
 */
class AuthController extends Controller
{
    public function __construct(private LoginGuard $guard) {}

    private function slugOr404(string $slug): void
    {
        abort_unless($slug === LoginUrl::slug(), 404);
    }

    private function blocked(Request $request)
    {
        $why = $this->guard->blockedReason($request->ip());

        return $why ? response()->view('admin.login', ['blocked' => $why], 429) : null;
    }

    public function showLogin(Request $request, string $loginSlug)
    {
        $this->slugOr404($loginSlug);

        return $this->blocked($request) ?? view('admin.login', ['blocked' => null]);
    }

    public function login(Request $request, string $loginSlug)
    {
        $this->slugOr404($loginSlug);
        if ($r = $this->blocked($request)) {
            return $r;
        }
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        $user = AdminUser::where('email', $credentials['email'])->first();
        // always run a hash check so a wrong email takes as long as a wrong password
        $ok = Hash::check($credentials['password'], $user?->password ?? '$2y$12$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMa');
        if ($user && $ok) {
            if ($user->hasTwoFactor()) {
                $request->session()->put('admin_2fa', ['id' => $user->id, 'remember' => $request->boolean('remember'), 'tries' => 0, 'expires' => now()->addMinutes(10)->timestamp]);

                return redirect()->route('admin.2fa');
            }

            return $this->signIn($request, $user, $request->boolean('remember'));
        }

        $this->guard->failure($request->ip(), $credentials['email']);
        ActivityLog::record('login_failed', null, null, 'Failed login attempt for '.$credentials['email']);

        // Same message whether the email or the password is wrong.
        return back()->withInput($request->only('email'))->withErrors(['email' => 'These details do not match our records.']);
    }

    // ---- second step: authenticator code or recovery code ----------------------------------------------------------------------

    private function pending(Request $request): ?AdminUser
    {
        $p = $request->session()->get('admin_2fa');
        if (! $p || $p['expires'] < time()) {
            $request->session()->forget('admin_2fa');

            return null;
        }

        return AdminUser::find($p['id']);
    }

    public function showChallenge(Request $request)
    {
        if (! $this->pending($request)) {
            return redirect()->route('admin.login');
        }

        return $this->blocked($request) ?? view('admin.two-factor');
    }

    public function challenge(Request $request)
    {
        $user = $this->pending($request);
        if (! $user) {
            return redirect()->route('admin.login')->withErrors(['email' => 'Your sign-in timed out. Please start again.']);
        }
        if ($r = $this->blocked($request)) {
            return $r;
        }
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);
        $code = trim($data['code']);

        $step = Totp::verify($user->two_factor_secret, $code);
        $used = $step !== null && Cache::add('2fa-used:'.$user->id.':'.$step, 1, 120); // a code works once
        if ($used || (! preg_match('/^\d[\d\s]*$/', $code) && $user->useRecoveryCode($code))) {
            $remember = (bool) $request->session()->pull('admin_2fa')['remember'];

            return $this->signIn($request, $user, $remember, true);
        }

        $this->guard->failure($request->ip(), $user->email.' 2FA');
        ActivityLog::record('login_failed', null, null, 'Wrong two-factor code for '.$user->email);
        $p = $request->session()->get('admin_2fa');
        $p['tries']++;
        if ($p['tries'] >= 5) {
            $request->session()->forget('admin_2fa');

            return redirect()->route('admin.login')->withErrors(['email' => 'Too many wrong codes. Please sign in again.']);
        }
        $request->session()->put('admin_2fa', $p);

        return back()->withErrors(['code' => 'That code is not right. Try the current code from your app, or a recovery code.']);
    }

    // ---- passkeys ----------------------------------------------------------------------------------------------------------------

    public function passkeyOptions(Request $request, Passkeys $passkeys, string $loginSlug)
    {
        $this->slugOr404($loginSlug);
        $o = $passkeys->requestOptions($request->getHost());
        $request->session()->put('admin_passkey_options', $o['json']);

        return response()->json($o['options']);
    }

    public function passkeyVerify(Request $request, Passkeys $passkeys, string $loginSlug)
    {
        $this->slugOr404($loginSlug);
        if ($this->guard->blockedReason($request->ip())) {
            return response()->json(['message' => 'Too many failed attempts. Try again later.'], 429);
        }
        $options = $request->session()->pull('admin_passkey_options');
        $user = $options ? $passkeys->verifyLogin($request->getContent(), $options, $request->getHost()) : null;
        if (! $user) {
            $this->guard->failure($request->ip(), 'passkey');
            ActivityLog::record('login_failed', null, null, 'Failed passkey sign-in');

            return response()->json(['message' => 'That passkey was not accepted.'], 422);
        }
        $to = $request->session()->get('url.intended', route('admin.dashboard'));
        $this->signIn($request, $user, false, true, 'passkey');

        return response()->json(['redirect' => $to]);
    }

    // ---- shared ------------------------------------------------------------------------------------------------------------------

    private function signIn(Request $request, AdminUser $user, bool $remember, bool $second = false, string $how = 'password')
    {
        Auth::guard('admin')->login($user, $remember);
        $request->session()->forget('admin_2fa');
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();
        $this->guard->success($request->ip());
        ActivityLog::record('login', null, null, 'Logged in'.($how === 'passkey' ? ' with a passkey' : ($second ? ' with two-factor' : '')));

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        ActivityLog::record('logout', null, null, 'Logged out');
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
