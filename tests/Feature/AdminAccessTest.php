<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_login_even_with_admin_role_requires_separate_admin_login(): void
    {
        $this->actingAs(User::factory()->admin()->create(), 'web')
            ->withSession(['supabase_access_token' => 'customer-session'])
            ->get(route('admin.products'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.login'))->assertOk()->assertDontSee(route('register'));
    }

    public function test_admin_password_login_requires_remote_role_and_only_opens_admin_session(): void
    {
        config(['services.supabase.url' => 'https://example.supabase.co', 'services.supabase.anon_key' => 'test']);
        $identity = ['id' => 'staff', 'email' => 'staff@example.com', 'email_confirmed_at' => now()->toISOString()];
        Http::fake(['https://example.supabase.co/auth/v1/token*' => Http::sequence()
            ->push(['access_token' => 'token', 'user' => $identity])
            ->push(['access_token' => 'token', 'user' => $identity + ['app_metadata' => ['role' => 'admin']]])]);
        $credentials = ['email' => $identity['email'], 'password' => 'test-password'];

        $this->post(route('admin.login.store'), $credentials)->assertSessionHasErrors('email');
        $this->assertGuest('admin');
        $this->post(route('admin.login.store'), $credentials)->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated('admin');
        $this->assertGuest('web');
    }

    public function test_local_admin_flag_without_supabase_token_is_denied(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->get('/Dashboard_d_administrateur')
            ->assertForbidden();

        $this->assertFalse($admin->fresh()->is_admin);
    }

    public function test_user_metadata_admin_claim_is_ignored_on_admin_routes(): void
    {
        config([
            'services.supabase.url' => 'https://example.supabase.co',
            'services.supabase.anon_key' => 'anon-test-key',
        ]);

        $user = User::factory()->admin()->create();
        Http::fake([
            'https://example.supabase.co/auth/v1/user' => Http::response([
                'id' => $user->supabase_id,
                'email' => $user->email,
                'user_metadata' => ['role' => 'admin', 'is_admin' => true],
                'app_metadata' => ['role' => 'authenticated'],
            ], 200),
        ]);

        $this->actingAs($user, 'admin')
            ->withSession(['admin_supabase_access_token' => 'user-token'])
            ->get('/Dashboard_d_administrateur')
            ->assertForbidden();

        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_supabase_app_metadata_admin_can_open_dashboard(): void
    {
        $this->actingAsSupabaseAdmin();
        $this->get('/Dashboard_d_administrateur')->assertOk();
    }

    public function test_is_admin_cannot_be_mass_assigned(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $user->fill(['is_admin' => true, 'full_name' => 'Hacker']);
        $user->save();

        $this->assertFalse($user->fresh()->is_admin);
        $this->assertSame('Hacker', $user->fresh()->full_name);
    }

    public function test_promote_admin_command_writes_app_metadata_not_sqlite_only(): void
    {
        config([
            'services.supabase.url' => 'https://example.supabase.co',
            'services.supabase.anon_key' => 'anon-test-key',
            'services.supabase.service_role_key' => 'service-test-key',
        ]);

        $user = User::factory()->create([
            'email' => 'owner@example.com',
            'is_admin' => false,
        ]);
        $user->forceFill(['supabase_id' => 'auth-owner'])->save();

        Http::fake([
            'https://example.supabase.co/auth/v1/admin/users/*' => Http::response(['id' => 'auth-owner'], 200),
            'https://example.supabase.co/auth/v1/admin/users*' => Http::response([
                'users' => [['id' => 'auth-owner', 'email' => 'owner@example.com']],
            ], 200),
        ]);

        $this->artisan('user:promote-admin', ['email' => 'owner@example.com'])
            ->assertSuccessful();

        $this->assertTrue($user->fresh()->is_admin);
        Http::assertSent(function ($request) {
            return $request->method() === 'PUT'
                && str_contains($request->url(), '/auth/v1/admin/users/auth-owner')
                && ($request['app_metadata']['role'] ?? null) === 'admin';
        });
    }
}
