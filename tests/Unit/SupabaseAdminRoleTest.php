<?php

namespace Tests\Unit;

use App\Services\SupabaseAuthClient;
use PHPUnit\Framework\TestCase;

class SupabaseAdminRoleTest extends TestCase
{
    public function test_only_app_metadata_grants_admin(): void
    {
        $this->assertTrue(SupabaseAuthClient::isAdminFromIdentity([
            'app_metadata' => ['role' => 'admin'],
            'user_metadata' => [],
        ]));
        $this->assertTrue(SupabaseAuthClient::isAdminFromIdentity([
            'app_metadata' => ['is_admin' => true],
        ]));
        $this->assertFalse(SupabaseAuthClient::isAdminFromIdentity([
            'user_metadata' => ['role' => 'admin', 'is_admin' => true],
            'app_metadata' => ['role' => 'authenticated'],
        ]));
        $this->assertFalse(SupabaseAuthClient::isAdminFromIdentity([]));
    }
}
