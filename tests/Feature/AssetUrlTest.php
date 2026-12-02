<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_stylesheets_use_same_origin_paths_behind_https_proxy(): void
    {
        $html = $this->call('GET', '/', [], [], [], [
            'HTTP_HOST' => 'example.ngrok-free.dev',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'example.ngrok-free.dev',
        ])->assertOk()->getContent();

        $this->assertStringContainsString('href="/styles/globals.css"', $html);
        $this->assertStringContainsString('href="/styles/polish.css?v=11"', $html);
        $this->assertStringNotContainsString('href="http://', $html);
        $this->assertStringNotContainsString('src="http://', $html);
    }
}
