<?php

namespace App\Http\Requests\Auth;

use App\Services\RegistrationService;
use App\Services\SupabaseAuthClient;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $email = (string) $this->string('email');
        $password = (string) $this->input('password');
        $supabase = app(SupabaseAuthClient::class);

        $this->authenticateWithSupabase($supabase, $email, $password);
    }

    private function authenticateWithSupabase(SupabaseAuthClient $supabase, string $email, string $password): void
    {
        $result = $supabase->signIn($email, $password);

        if (! $this->routeIs('admin.login.store') && ! empty($result['email_not_confirmed'])) {
            RateLimiter::clear($this->throttleKey());
            $this->session()->put('pending_email', $email);

            throw ValidationException::withMessages([
                'email' => __('site.auth.err.verify_before_login'),
            ])->redirectTo(route('verification.notice'));
        }

        if (! empty($result['ok']) && ! empty($result['id'])) {
            $adminLogin = $this->routeIs('admin.login.store');
            if ($adminLogin && (! SupabaseAuthClient::isAdminFromIdentity($result) || empty($result['access_token']))) {
                RateLimiter::hit($this->throttleKey());
                throw ValidationException::withMessages(['email' => __('admin.access_denied')]);
            }

            $user = app(RegistrationService::class)->loginFromSupabase([
                'id' => $result['id'],
                'email' => $result['email'] ?? $email,
                'email_confirmed_at' => $result['email_confirmed_at'] ?? null,
                'user_metadata' => $result['user_metadata'] ?? [],
                'app_metadata' => $result['app_metadata'] ?? [],
            ]);

            Auth::guard($adminLogin ? 'admin' : 'web')->login($user, ! $adminLogin && $this->boolean('remember'));
            $this->session()->put($adminLogin ? 'admin_supabase_access_token' : 'supabase_access_token', $result['access_token'] ?? '');
            RateLimiter::clear($this->throttleKey());

            return;
        }

        RateLimiter::hit($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('site.auth.err.bad_credentials'),
        ]);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
