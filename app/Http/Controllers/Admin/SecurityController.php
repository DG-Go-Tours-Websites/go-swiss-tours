<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdminPasskey;
use App\Models\Setting;
use App\Services\Security\Passkeys;
use App\Services\Security\Totp;
use App\Support\PasswordRules;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/** Admin > My security: change password, two-factor authentication (authenticator app + recovery codes) and passkeys. */
class SecurityController extends Controller
{
    private function user(Request $request)
    {
        return $request->user('admin');
    }

    public function edit(Request $request)
    {
        $user = $this->user($request);
        $qr = null;
        $secret = null;
        if ($user->two_factor_secret && ! $user->hasTwoFactor()) { // set-up started, not confirmed yet
            $secret = $user->two_factor_secret;
            $uri = Totp::uri($secret, $user->email, (string) Setting::get('brand_name', config('app.name')));
            $qr = (new QRCode(new QROptions(['outputInterface' => QRMarkupSVG::class, 'outputBase64' => false, 'svgAddXmlHeader' => false, 'drawLightModules' => false, 'scale' => 6])))->render($uri);
        }

        return view('admin.security', [
            'user' => $user, 'qr' => $qr, 'secret' => $secret, 'otpUri' => $secret ? $uri : null,
            'recoveryCodes' => session('recovery_codes'),
            'passkeys' => $user->passkeys()->orderBy('created_at')->get(),
        ]);
    }

    public function password(Request $request)
    {
        $user = $this->user($request);
        $request->validate([
            'current_password' => ['required', 'current_password:admin'],
            'password' => ['required', 'confirmed', PasswordRules::rule(), PasswordRules::notPersonal($user->email), 'different:current_password'],
        ]);
        $user->update(['password' => $request->input('password')]);
        ActivityLog::record('password_changed', null, null, 'Changed own password');

        return back()->with('status', 'Password changed.');
    }

    public function twoFactorStart(Request $request)
    {
        $user = $this->user($request);
        if (! $user->hasTwoFactor()) {
            $user->forceFill(['two_factor_secret' => Totp::generateSecret(), 'two_factor_confirmed_at' => null])->save();
        }

        return redirect()->route('admin.account.security')->withFragment('two-factor');
    }

    public function twoFactorConfirm(Request $request)
    {
        $user = $this->user($request);
        $request->validate(['code' => ['required', 'string', 'max:12']]);
        if (! $user->two_factor_secret || $user->hasTwoFactor() || Totp::verify($user->two_factor_secret, $request->input('code')) === null) {
            return back()->withErrors(['code' => 'That code is not right. Check the app and try the current code.'])->withFragment('two-factor');
        }
        $user->forceFill(['two_factor_confirmed_at' => now()])->save();
        ActivityLog::record('two_factor_enabled', null, null, 'Turned on two-factor authentication');

        return redirect()->route('admin.account.security')->with('recovery_codes', $user->newRecoveryCodes())->with('status', 'Two-factor authentication is on.');
    }

    public function twoFactorRecovery(Request $request)
    {
        $user = $this->user($request);
        $request->validate(['current_password' => ['required', 'current_password:admin']]);
        abort_unless($user->hasTwoFactor(), 404);

        return redirect()->route('admin.account.security')->with('recovery_codes', $user->newRecoveryCodes())->with('status', 'New recovery codes created. The old ones no longer work.');
    }

    public function twoFactorDisable(Request $request)
    {
        $user = $this->user($request);
        $request->validate(['current_password' => ['required', 'current_password:admin']]);
        $user->forceFill(['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null])->save();
        ActivityLog::record('two_factor_disabled', null, null, 'Turned off two-factor authentication');

        return redirect()->route('admin.account.security')->with('status', 'Two-factor authentication is off.');
    }

    // ---- passkeys ----------------------------------------------------------------------------------------------------------------

    public function passkeyOptions(Request $request, Passkeys $passkeys)
    {
        $o = $passkeys->creationOptions($this->user($request), $request->getHost());
        $request->session()->put('passkey_creation_options', $o['json']);

        return response()->json($o['options']);
    }

    public function passkeyStore(Request $request, Passkeys $passkeys)
    {
        $user = $this->user($request);
        $name = trim((string) $request->query('name')) ?: 'Passkey '.($user->passkeys()->count() + 1);
        $options = $request->session()->pull('passkey_creation_options');
        try {
            abort_unless($options, 422);
            $passkeys->storeNew($user, mb_substr($name, 0, 100), $request->getContent(), $options, $request->getHost());
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['message' => 'That passkey could not be saved. Try again.'], 422);
        }
        ActivityLog::record('passkey_added', null, null, 'Added the passkey "'.$name.'"');

        return response()->json(['ok' => true]);
    }

    public function passkeyDestroy(Request $request, AdminPasskey $passkey)
    {
        abort_unless($passkey->admin_user_id === $this->user($request)->id, 404);
        ActivityLog::record('passkey_removed', null, null, 'Removed the passkey "'.$passkey->name.'"');
        $passkey->delete();

        return back()->with('status', 'Passkey removed.');
    }
}
