<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request, RegistrationService $registrations): RedirectResponse
    {
        $email = strtolower(trim((string) ($request->input('email') ?: $request->session()->get('pending_email', ''))));

        $request->merge(['email' => $email]);
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $request->session()->put('pending_email', $email);
        $registrations->resend($email);

        return back()->with('status', 'verification-link-sent');
    }
}
