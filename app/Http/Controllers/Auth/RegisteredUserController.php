<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(Request $request): View
    {
        if ($request->filled('next')) {
            $request->session()->put('url.intended', $this->safeNext($request->query('next')));
        }

        return view('auth.register', ['pageSlug' => 'auth-signup']);
    }

    public function store(Request $request, RegistrationService $registrations): RedirectResponse
    {
        $fullName = trim((string) $request->input('full_name'));
        if ($fullName === '') {
            $fullName = trim($request->input('firstName', '').' '.$request->input('lastName', ''));
        }

        $request->merge(['full_name' => $fullName]);

        $nameRules = $request->input('auth_form') === 'signup' ? [
            'firstName' => ['required', 'string', 'max:127'],
            'lastName' => ['required', 'string', 'max:127'],
        ] : [];
        $request->validate([
            ...$nameRules,
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'password_confirmation' => ['required', 'string', 'same:password'],
            'password' => ['required', 'string', 'max:72', Rules\Password::defaults()],
        ], [
            'password_confirmation.same' => __('validation.custom.password.confirmed'),
            'password.max' => __('site.auth.err.password_max'),
        ]);

        $registrations->register([
            'full_name' => $fullName,
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'company_name' => $request->input('company_name'),
            'password' => $request->input('password'),
            'locale' => app()->getLocale() === 'en' ? 'en-US' : 'fr-FR',
            'default_shipping_line1' => $request->input('address'),
            'default_shipping_city' => $request->input('city'),
            'default_shipping_region' => $request->input('state'),
            'default_shipping_postal_code' => $request->input('zip'),
            'default_shipping_country' => 'US',
        ]);

        $request->session()->put('pending_email', $request->input('email'));

        return redirect()->route('verification.notice')
            ->with('status', 'verification-link-sent');
    }

    private function safeNext(mixed $next): string
    {
        if (! is_string($next) || $next === '' || str_starts_with($next, '//') || str_contains($next, '://')) {
            return route('account');
        }

        return str_starts_with($next, '/') ? $next : '/'.$next;
    }
}
