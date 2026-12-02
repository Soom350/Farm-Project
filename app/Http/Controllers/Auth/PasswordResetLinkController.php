<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SupabaseAuthClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password', ['pageSlug' => 'auth-forgot-password']);
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request, SupabaseAuthClient $supabase): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $supabase->requestPasswordRecovery((string) $request->input('email'), supabase_callback_url());

        return back()->with('status', __('passwords.sent'));
    }
}
