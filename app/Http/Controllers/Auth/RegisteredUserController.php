<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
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

    public function store(Request $request): RedirectResponse
    {
        $fullName = trim((string) $request->input('full_name'));
        if ($fullName === '') {
            $fullName = trim($request->input('firstName', '').' '.$request->input('lastName', ''));
        }

        $request->merge(['full_name' => $fullName]);

        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:50'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::query()->create([
            'full_name' => $fullName,
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'company_name' => $request->input('company_name'),
            'password' => $request->input('password'),
            'locale' => app()->getLocale() === 'fr' ? 'fr-FR' : 'en-US',
            'default_shipping_line1' => $request->input('address'),
            'default_shipping_city' => $request->input('city'),
            'default_shipping_region' => $request->input('state'),
            'default_shipping_postal_code' => $request->input('zip'),
            'default_shipping_country' => 'US',
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('verification.notice');
    }

    private function safeNext(mixed $next): string
    {
        if (! is_string($next) || $next === '' || str_starts_with($next, '//') || str_contains($next, '://')) {
            return route('account');
        }

        return str_starts_with($next, '/') ? $next : '/'.$next;
    }
}
