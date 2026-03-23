<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = $request->user();
        if($user->twofa_enabled) {
            $request->user()->update([
            'password' => Hash::make($validated['password']),
            ]);
            $request->session()->put('2fa_pending_user_id', $user->id);
            return redirect()->route('2fa.login');
        }

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back();
    }
}
