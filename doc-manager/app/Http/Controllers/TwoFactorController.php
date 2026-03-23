<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use OTPHP\TOTP;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TwoFactorController extends Controller
{
    // Show 2FA setup page (QR code, recovery codes)
    public function show(Request $request)
    {
        $user = $request->user();
        $qr = null;
        $secret = $user->twofa_secret_key;
        $pendingSecret = session('twofa_pending_secret');
        $displaySecret = null;
        if (!$secret && $pendingSecret) {
            $displaySecret = $pendingSecret;
        } else {
            $displaySecret = $secret;
        }
        if ($displaySecret) {
            $otp = TOTP::create($displaySecret);
            $otp->setLabel($user->email);
            $otp->setIssuer(config('app.name'));
            $qr = (string) QrCode::size(150)->generate($otp->getProvisioningUri());
        }

        $recoveryCodes = $request->session()->get('recoveryCodes');
        if ($recoveryCodes) {
            session()->forget('recoveryCodes');
        } else if (is_array($user->twofa_recovery_codes)) {
            $recoveryCodes = array_fill(0, count($user->twofa_recovery_codes), '**********');
        } else {
            $recoveryCodes = [];
        }
        return Inertia::render('2fa/Setup', [
            'qr' => $qr,
            'recovery_codes' => $recoveryCodes,
            'twofa_enabled' => (bool) $secret,
            'twofa_secret_key' => $displaySecret,
        ]);
    }

    // Show 2FA challenge page after login
    public function twoFALogin(Request $request)
    {
        $user = $request->user();
        // Same control of AuthenticatedSessionController store() but not useless cause this one works if someone access directly to /2fa/login
        if (!$user || !$user->twofa_enabled) {
            return redirect()->route('dashboard');
        }

        return Inertia::render('2fa/Login');
    }

    // Verify 2FA code after login
    public function verifyTwoFALogin(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $userId = $request->session()->get('2fa_pending_user_id');
        $user = $userId ? User::find($userId) : null;
        if (!$user || !$user->twofa_enabled) {
            return redirect()->route('dashboard');
        }
        $code = $request->input('code');
        // Try TOTP first
        if (TOTP::create($user->twofa_secret_key)->verify($code)) {
            $request->session()->forget('2fa_pending_user_id');
            $request->session()->put('2fa_passed', true);
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
        // Try recovery codes
        $codes = $user->twofa_recovery_codes ?? [];
        foreach ($codes as $key => $hashed) {
            if (Hash::check($code, $hashed)) {
                unset($codes[$key]);
                $user->twofa_recovery_codes = array_values($codes);
                $user->save();
                $request->session()->forget('2fa_pending_user_id');
                $request->session()->put('2fa_passed', true);
                Auth::login($user);
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }
        }
        return back()->withErrors(['code' => 'Invalid code.']);
    }

        // Show disable 2FA page
    public function showDisable(Request $request)
    {
        $user = $request->user();
        if (!$user->twofa_secret_key) {
            return redirect()->route('dashboard');
        }
        return Inertia::render('2fa/Disable');
    }

    // Verify code and disable 2FA
    public function verifyDisable(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $user = $request->user();
        $code = $request->input('code');
        if ($user->twofa_secret_key && TOTP::create($user->twofa_secret_key)->verify($code)) {
            $user->twofa_secret_key = null;
            $user->twofa_recovery_codes = null;
            $user->save();
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['code' => 'Invalid code.']);
    }

    // Enable 2FA: generate secret and store in session, do not save yet
    public function enable(Request $request)
    {
        $user = $request->user();
        if ($user->twofa_secret_key) {
            return redirect()->route('dashboard');
        }
        $otp = TOTP::generate();
        $secret = $otp->getSecret();
        session(['twofa_pending_secret' => $secret]);
        return redirect()->route('2fa.show');
    }

    // Disable 2FA
    public function disable(Request $request)
    {
        $user = $request->user();
        $user->twofa_secret_key = null;
        $user->twofa_recovery_codes = null;
        $user->save();
        return redirect()->route('dashboard');
    }

    // Verify 2FA code (TOTP or recovery code)
    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $user = $request->user();
        $code = $request->input('code');
        // If user is enabling 2FA (pending secret in session)
        if (!$user->twofa_secret_key && session('twofa_pending_secret')) {
            $pendingSecret = session('twofa_pending_secret');
            if (TOTP::create($pendingSecret)->verify($code)) {
                // Save secret and generate recovery codes
                $recoveryCodes = collect(range(1, 8))->map(fn() => str()->random(10))->toArray();
                $user->twofa_secret_key = $pendingSecret;
                $user->twofa_recovery_codes = collect($recoveryCodes)->map(fn($c) => Hash::make($c))->toArray();
                $user->save();
                session()->forget('twofa_pending_secret');
                session(['2fa_passed' => true]);
                return redirect()->route('2fa.show')->with('recoveryCodes', $recoveryCodes);
            } else {
                return back()->withErrors(['code' => 'Invalid code.']);
            }
        }
        // Check TOTP for already enabled 2FA
        if ($user->twofa_secret_key && TOTP::create($user->twofa_secret_key)->verify($code)) {
            session(['2fa_passed' => true]);
            return redirect()->intended(route('dashboard'));
        }
        // Check recovery codes
        $codes = $user->twofa_recovery_codes ?? [];
        foreach ($codes as $key => $hashed) {
            if (Hash::check($code, $hashed)) {
                unset($codes[$key]);
                $user->twofa_recovery_codes = array_values($codes);
                $user->save();
                session(['2fa_passed' => true]);
                return redirect()->intended(route('dashboard'));
            }
        }
        return back()->withErrors(['code' => 'Invalid code.']);
    }

    // Regenerate recovery codes
    public function regenerateRecoveryCodes(Request $request)
    {
        $user = $request->user();
        $recoveryCodes = collect(range(1, 8))->map(fn() => str()->random(10))->toArray();
        $user->twofa_recovery_codes = collect($recoveryCodes)->map(fn($c) => Hash::make($c))->toArray();
        $user->save();
        return back()->with('recoveryCodes', $recoveryCodes);
    }
}
