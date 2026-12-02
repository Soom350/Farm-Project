<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|View
    {
        $user = $request->user();
        if ($user?->hasVerifiedEmail()) {
            return redirect()->intended(route('account', absolute: false));
        }

        $email = $user?->email ?: $request->session()->get('pending_email');

        if ($user) {
            Auth::logout();
            $request->session()->regenerate();
        }

        if (is_string($email) && $email !== '') {
            $request->session()->put('pending_email', $email);
        }

        return view('auth.verify-email', [
            'email' => $request->session()->get('pending_email'),
            'pageSlug' => 'auth-verify-required',
        ]);
    }
}
