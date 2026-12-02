<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SupabaseAuthFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.supabase.url' => 'https://example.supabase.co',
            'services.supabase.anon_key' => 'anon-test-key',
            'services.supabase.service_role_key' => '',
        ]);
    }

    public function test_password_longer_than_72_characters_is_rejected_before_supabase(): void
    {
        Http::fake();

        $tooLong = 'Aa1!'.str_repeat('x', 69);

        $this->from('/register')->post('/register', [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '555-0100',
            'password' => $tooLong,
            'password_confirmation' => $tooLong,
        ])->assertRedirect('/register')->assertSessionHasErrors('password');

        Http::assertNothingSent();
    }

    public function test_supabase_password_limit_is_mapped_to_a_clear_error(): void
    {
        Http::fake([
            'https://example.supabase.co/auth/v1/signup?*' => Http::response([
                'code' => 400,
                'error_code' => 'validation_failed',
                'msg' => 'Password cannot be longer than 72 characters',
            ], 400),
        ]);

        $this->from('/register')->post('/register', [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '555-0100',
            'password' => 'Password!234',
            'password_confirmation' => 'Password!234',
        ])->assertRedirect('/register')->assertSessionHasErrors(['password']);
    }

    public function test_already_registered_email_is_mapped_to_a_clear_error(): void
    {
        Http::fake([
            'https://example.supabase.co/auth/v1/signup?*' => Http::response([
                'code' => 400,
                'error_code' => 'user_already_exists',
                'msg' => 'User already registered',
            ], 400),
        ]);

        $this->from('/register')->post('/register', [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '555-0100',
            'password' => 'Password!234',
            'password_confirmation' => 'Password!234',
        ])->assertRedirect('/register')->assertSessionHasErrors(['email']);
    }

    public function test_registration_is_delegated_to_supabase_without_creating_a_local_user(): void
    {
        Http::fake([
            'https://example.supabase.co/auth/v1/signup?*' => Http::response(['user' => ['id' => 'auth-user']], 200),
        ]);

        $this->post('/register', [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '555-0100',
            'password' => 'Password!234',
            'password_confirmation' => 'Password!234',
        ])->assertRedirect(route('verification.notice', absolute: false));

        $this->assertDatabaseCount('users', 0);
        Http::assertSent(function ($request) {
            return $request->url() === 'https://example.supabase.co/auth/v1/signup?'.http_build_query(['redirect_to' => config('services.supabase.redirect_url') ?: route('supabase.callback')]);
        });
        Http::assertNotSent(fn ($request) => str_contains($request->url(), '/auth/v1/verify')
            || str_contains($request->url(), '/auth/v1/admin/generate_link'));
    }

    public function test_resend_verification_is_delegated_to_supabase(): void
    {
        Http::fake([
            'https://example.supabase.co/auth/v1/resend?*' => Http::response([], 200),
        ]);

        $this->from('/verify-email')
            ->post('/email/verification-notification', ['email' => 'test@example.com'])
            ->assertRedirect('/verify-email');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://example.supabase.co/auth/v1/resend?'.http_build_query(['redirect_to' => config('services.supabase.redirect_url') ?: route('supabase.callback')])
                && $request['type'] === 'signup';
        });
        Http::assertNotSent(fn ($request) => str_contains($request->url(), '/auth/v1/verify'));
    }

    public function test_unconfirmed_supabase_login_does_not_create_a_local_user(): void
    {
        Http::fake([
            'https://example.supabase.co/auth/v1/token*' => Http::response([
                'error_code' => 'email_not_confirmed',
                'msg' => 'Email not confirmed',
            ], 400),
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'test@example.com',
            'password' => 'Password!234',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_login_without_supabase_email_confirmation_is_rejected(): void
    {
        Http::fake([
            'https://example.supabase.co/auth/v1/token*' => Http::response([
                'access_token' => 'tok',
                'user' => [
                    'id' => 'auth-user',
                    'email' => 'test@example.com',
                    'user_metadata' => ['full_name' => 'Test User'],
                ],
            ], 200),
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'test@example.com',
            'password' => 'Password!234',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_confirmed_supabase_login_creates_a_local_user(): void
    {
        Http::fake([
            'https://example.supabase.co/auth/v1/token*' => Http::response([
                'access_token' => 'tok',
                'user' => [
                    'id' => 'auth-user',
                    'email' => 'test@example.com',
                    'email_confirmed_at' => '2026-01-01T00:00:00Z',
                    'user_metadata' => ['full_name' => 'Test User'],
                ],
            ], 200),
        ]);

        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'Password!234',
        ])->assertRedirect();

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'supabase_id' => 'auth-user',
            'is_admin' => 0,
        ]);
    }

    public function test_user_metadata_cannot_grant_admin(): void
    {
        Http::fake([
            'https://example.supabase.co/auth/v1/token*' => Http::response([
                'access_token' => 'tok',
                'user' => [
                    'id' => 'auth-user',
                    'email' => 'test@example.com',
                    'email_confirmed_at' => '2026-01-01T00:00:00Z',
                    'user_metadata' => ['is_admin' => true, 'role' => 'admin'],
                    'app_metadata' => ['role' => 'authenticated'],
                ],
            ], 200),
        ]);

        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'Password!234',
        ])->assertRedirect();

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'is_admin' => 0,
        ]);
    }

    public function test_app_metadata_admin_is_copied_locally_on_login(): void
    {
        Http::fake([
            'https://example.supabase.co/auth/v1/token*' => Http::response([
                'access_token' => 'tok',
                'user' => [
                    'id' => 'auth-admin',
                    'email' => 'admin@example.com',
                    'email_confirmed_at' => '2026-01-01T00:00:00Z',
                    'user_metadata' => [],
                    'app_metadata' => ['role' => 'admin'],
                ],
            ], 200),
        ]);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'Password!234',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@example.com',
            'is_admin' => 1,
        ]);
    }

    public function test_laravel_signed_verification_route_does_not_exist(): void
    {
        $this->get('/verify-email/1/not-a-laravel-hash')->assertNotFound();
    }

    public function test_supabase_callback_verifies_in_the_browser_not_laravel(): void
    {
        $html = $this->get(route('supabase.callback'))
            ->assertOk()
            ->assertSee('supabase-callback-status', false)
            ->assertSee('auth/v1/verify', false)
            ->assertSee('auth/v1/user', false)
            ->assertSee('>'.e(__('site.auth.verify.checking')).'<', false)
            ->getContent();

        $this->assertStringNotContainsString('/auth/v1/admin/generate_link', $html);
        $this->assertDatabaseCount('users', 0);
        $this->assertFalse(Schema::hasColumn('users', 'password'));
    }
}
