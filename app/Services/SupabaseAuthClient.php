<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class SupabaseAuthClient
{
    public function enabled(): bool
    {
        return filled(config('services.supabase.url'))
            && filled(config('services.supabase.anon_key'));
    }

    public function hasServiceRole(): bool
    {
        return $this->enabled() && filled(config('services.supabase.service_role_key'));
    }

    /** @param array<string, mixed> $metadata */
    public function signUp(string $email, string $password, array $metadata, string $redirectTo): void
    {
        $this->assertEnabled();
        $response = $this->send($this->anon()->withQueryParameters(['redirect_to' => $redirectTo]), 'POST', $this->url('/auth/v1/signup'), [
            'email' => $email,
            'password' => $password,
            'data' => $metadata,
        ]);

        if (! $response->successful()) {
            $this->throwAuthError($response);
        }
    }

    public function resendSignup(string $email, string $redirectTo): void
    {
        $this->assertEnabled();
        $response = $this->send($this->anon()->withQueryParameters(['redirect_to' => $redirectTo]), 'POST', $this->url('/auth/v1/resend'), [
            'type' => 'signup',
            'email' => $email,
        ]);
        if (! $response->successful()) {
            $this->throwAuthError($response);
        }
    }

    public function requestPasswordRecovery(string $email, string $redirectTo): void
    {
        $this->assertEnabled();
        $response = $this->send($this->anon()->withQueryParameters(['redirect_to' => $redirectTo]), 'POST', $this->url('/auth/v1/recover'), [
            'email' => $email,
        ]);
        if (! $response->successful()) {
            $this->throwAuthError($response);
        }
    }

    /**
     * @return array{ok: bool, id?: string, email?: string, email_confirmed_at?: string, email_not_confirmed?: bool, invalid?: bool}
     */
    public function signIn(string $email, string $password): array
    {
        $this->assertEnabled();
        $response = $this->send($this->anon(), 'POST', $this->url('/auth/v1/token?grant_type=password'), [
            'email' => $email,
            'password' => $password,
        ]);

        if ($response->successful()) {
            $user = $response->json('user') ?? [];
            $confirmedAt = $user['email_confirmed_at'] ?? $user['confirmed_at'] ?? null;
            if (! is_string($confirmedAt) || $confirmedAt === '') {
                return ['ok' => false, 'email_not_confirmed' => true];
            }

            return [
                'ok' => true,
                'id' => (string) ($user['id'] ?? ''),
                'email' => (string) ($user['email'] ?? $email),
                'email_confirmed_at' => $confirmedAt,
                'user_metadata' => (array) ($user['user_metadata'] ?? []),
                'app_metadata' => (array) ($user['app_metadata'] ?? []),
                'access_token' => (string) $response->json('access_token'),
            ];
        }

        $code = strtolower((string) ($response->json('error_code') ?: $response->json('error') ?: ''));
        $description = strtolower((string) ($response->json('msg') ?: $response->json('error_description') ?: ''));

        if ($code === 'email_not_confirmed' || str_contains($description, 'email not confirmed')) {
            return ['ok' => false, 'email_not_confirmed' => true];
        }

        return ['ok' => false, 'invalid' => true];
    }

    public function updatePassword(string $supabaseId, string $password): void
    {
        $this->admin('PUT', '/auth/v1/admin/users/'.$supabaseId, [
            'password' => $password,
        ]);
    }

    /**
     * Authorization must only read app_metadata (service_role), never user_metadata.
     *
     * @param  array<string, mixed>  $identity
     */
    public static function isAdminFromIdentity(array $identity): bool
    {
        $app = $identity['app_metadata'] ?? $identity['raw_app_meta_data'] ?? [];
        if (! is_array($app)) {
            return false;
        }

        $flag = $app['is_admin'] ?? false;
        if ($flag === true || $flag === 1 || $flag === '1') {
            return true;
        }

        return strtolower((string) ($app['role'] ?? '')) === 'admin';
    }

    /** @return array<string, mixed>|null */
    public function findAuthUserByEmail(string $email): ?array
    {
        $email = strtolower(trim($email));
        $payload = $this->admin('GET', '/auth/v1/admin/users?email='.rawurlencode($email));
        $users = $payload['users'] ?? [];
        if ($users === [] && isset($payload['id'], $payload['email'])) {
            $users = [$payload];
        }

        foreach ($users as $user) {
            if (! is_array($user)) {
                continue;
            }
            if (strtolower((string) ($user['email'] ?? '')) === $email) {
                return $user;
            }
        }

        return null;
    }

    public function setAdminRole(string $supabaseId, bool $admin): void
    {
        $this->admin('PUT', '/auth/v1/admin/users/'.$supabaseId, [
            'app_metadata' => [
                'role' => $admin ? 'admin' : 'user',
                'is_admin' => $admin,
            ],
        ]);
    }

    /** @return array<string, mixed>|null */
    public function userFromAccessToken(string $accessToken): ?array
    {
        $response = $this->send($this->anon()->withToken($accessToken), 'GET', $this->url('/auth/v1/user'));

        return $response->successful() ? $response->json() : null;
    }

    public function updatePasswordWithAccessToken(string $accessToken, string $password): bool
    {
        $response = $this->send($this->anon()->withToken($accessToken), 'PUT', $this->url('/auth/v1/user'), ['password' => $password]);

        return $response->successful();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function syncProfile(string $supabaseId, array $attributes): void
    {
        if (! $this->hasServiceRole() || $supabaseId === '') {
            return;
        }

        $now = now()->toIso8601String();
        $verifiedAt = $attributes['email_verified_at'] ?? null;
        if ($verifiedAt instanceof \DateTimeInterface) {
            $verifiedAt = $verifiedAt->format(DATE_ATOM);
        }

        $profile = [
            'id' => $supabaseId,
            'email' => $attributes['email'] ?? null,
            'full_name' => $attributes['full_name'] ?? null,
            'phone' => $attributes['phone'] ?? null,
            'company_name' => $attributes['company_name'] ?? null,
            'locale' => $attributes['locale'] ?? 'fr-FR',
            'default_shipping_line1' => $attributes['default_shipping_line1'] ?? null,
            'default_shipping_city' => $attributes['default_shipping_city'] ?? null,
            'default_shipping_region' => $attributes['default_shipping_region'] ?? null,
            'default_shipping_postal_code' => $attributes['default_shipping_postal_code'] ?? null,
            'default_shipping_country' => $attributes['default_shipping_country'] ?? null,
            'email_verified_at' => $verifiedAt,
            'updated_at' => $now,
        ];

        $this->upsert('profiles', $profile);

    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function upsert(string $table, array $row, ?string $onConflict = null): void
    {
        $path = '/rest/v1/'.$table;
        if ($onConflict) {
            $path .= '?on_conflict='.urlencode($onConflict);
        }

        $response = $this->send(
            $this->service()->withHeaders([
                'Prefer' => 'resolution=merge-duplicates,return=minimal',
            ]),
            'POST',
            $this->url($path),
            $row,
        );

        if ($response->successful() || in_array($response->status(), [201, 204], true)) {
            return;
        }

        Log::error('supabase.upsert_failed', [
            'table' => $table,
            'status' => $response->status(),
            'body' => $response->json() ?? $response->body(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    private function admin(string $method, string $path, array $body = []): array
    {
        $this->assertEnabled();

        $response = $this->send($this->service(), $method, $this->url($path), $body);

        if ($response->successful()) {
            return $response->json() ?? [];
        }

        $message = (string) ($response->json('msg') ?: $response->json('error_description') ?: $response->json('message') ?: '');
        $lower = strtolower($message);

        if (str_contains($lower, 'already been registered') || str_contains($lower, 'already registered')) {
            throw ValidationException::withMessages([
                'email' => __('site.auth.err.email_used'),
            ]);
        }

        Log::error('supabase.admin_failed', [
            'path' => $path,
            'status' => $response->status(),
            'body' => $response->json(),
        ]);

        throw ValidationException::withMessages([
            'email' => __('site.auth.err.supabase_unavailable'),
        ]);
    }

    private function throwAuthError(Response $response): never
    {
        $payload = $response->json();
        Log::warning('supabase.auth_failed', ['status' => $response->status(), 'body' => $payload]);

        $code = strtolower((string) ($payload['error_code'] ?? $payload['error'] ?? ''));
        $message = strtolower((string) ($payload['msg'] ?? $payload['error_description'] ?? $payload['message'] ?? ''));

        if (str_contains($message, 'already been registered') || str_contains($message, 'already registered') || $code === 'user_already_exists') {
            throw ValidationException::withMessages([
                'email' => __('site.auth.err.email_used'),
            ]);
        }

        if (str_contains($message, '72') || str_contains($message, 'password cannot be longer')) {
            throw ValidationException::withMessages([
                'password' => __('site.auth.err.password_max'),
            ]);
        }

        if ($code === 'over_email_send_rate_limit' || str_contains($message, 'rate limit') || $response->status() === 429) {
            throw ValidationException::withMessages([
                'email' => __('site.auth.err.too_many'),
            ]);
        }

        throw ValidationException::withMessages([
            'email' => __('site.auth.err.supabase_unavailable'),
        ]);
    }

    /**
     * @param  array<string, mixed>  $body
     */
    private function send(PendingRequest $request, string $method, string $url, array $body = []): Response
    {
        try {
            return match (strtoupper($method)) {
                'GET' => $request->get($url),
                'PUT' => $request->put($url, $body),
                default => $request->post($url, $body),
            };
        } catch (ConnectionException $e) {
            Log::error('supabase.connection_failed', [
                'url' => $url,
                'message' => $e->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'email' => __('site.auth.err.supabase_unavailable'),
            ]);
        }
    }

    private function assertEnabled(): void
    {
        if (! $this->enabled()) {
            throw ValidationException::withMessages([
                'email' => __('site.auth.err.supabase_unavailable'),
            ]);
        }
    }

    private function url(string $path): string
    {
        return rtrim((string) config('services.supabase.url'), '/').$path;
    }

    private function anon(): PendingRequest
    {
        return $this->http((string) config('services.supabase.anon_key'));
    }

    private function service(): PendingRequest
    {
        return $this->http((string) config('services.supabase.service_role_key'));
    }

    private function http(string $key): PendingRequest
    {
        return Http::timeout(10)
            ->withOptions(['verify' => $this->caBundle()])
            ->acceptJson()
            ->withHeaders([
                'apikey' => $key,
                'Authorization' => 'Bearer '.$key,
            ]);
    }

    private function caBundle(): string|bool
    {
        $configured = config('services.supabase.ca_bundle');
        if (is_string($configured) && $configured !== '' && is_file($configured)) {
            return $configured;
        }

        foreach (['curl.cainfo', 'openssl.cafile'] as $ini) {
            $path = (string) ini_get($ini);
            if ($path !== '' && is_file($path)) {
                return $path;
            }
        }

        return true;
    }
}
