<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected function actingAsSupabaseAdmin(?User $user = null): User
    {
        config([
            'services.supabase.url' => 'https://example.supabase.co',
            'services.supabase.anon_key' => 'anon-test-key',
            'services.supabase.service_role_key' => 'service-test-key',
        ]);

        $user ??= User::factory()->admin()->create();
        if (! $user->supabase_id) {
            $user->forceFill(['supabase_id' => 'admin-'.$user->id])->save();
        }

        Http::fake([
            'https://example.supabase.co/auth/v1/user' => Http::response([
                'id' => $user->supabase_id,
                'email' => $user->email,
                'app_metadata' => ['role' => 'admin', 'is_admin' => true],
            ], 200),
        ]);

        $this->actingAs($user, 'admin');
        $this->withSession(['admin_supabase_access_token' => 'admin-access-token']);

        return $user;
    }
}
