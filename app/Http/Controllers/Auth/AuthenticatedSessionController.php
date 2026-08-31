<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(Request $request): View
    {
        if ($request->filled('next')) {
            $next = (string) $request->query('next');
            if (str_starts_with($next, '/') && ! str_starts_with($next, '//')) {
                $request->session()->put('url.intended', $next);
            }
        }

        return view('auth.login', [
            'pageSlug' => 'auth-login',
            'email' => old('email', ''),
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();
        $intended = $request->session()->get('url.intended', route('account'));
        if (is_string($intended) && str_contains($intended, 'checkout') && $user && ! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return redirect()->intended(route('account'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
