<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SupabaseAuthClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request, SupabaseAuthClient $supabase): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'string'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $result = $supabase->signIn((string) $request->user()->email, (string) $validated['current_password']);
        if (empty($result['ok']) || empty($result['access_token']) || ! $supabase->updatePasswordWithAccessToken($result['access_token'], $validated['password'])) {
            return back()->withErrors(['current_password' => trans('auth.password')]);
        }
        $request->session()->put('supabase_access_token', $result['access_token']);

        return back()->with('status', 'password-updated');
    }
}
