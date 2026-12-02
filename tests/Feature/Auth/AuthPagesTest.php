<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_login_and_register_pages(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee(route('register', absolute: false), false);

        $this->get('/register')
            ->assertOk()
            ->assertSee('name="full_name"', false)
            ->assertSee(route('login', absolute: false), false);
    }

    public function test_nav_login_and_register_links_stay_on_the_current_origin(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/href="\/login(?:\?[^"]*)?"/', $html);
        $this->assertMatchesRegularExpression('/href="\/register(?:\?[^"]*)?"/', $html);
        $this->assertStringNotContainsString('/Farm-Project/login', $html);
        $this->assertStringNotContainsString('/Farm-Project/register', $html);
        $this->assertStringNotContainsString('http://localhost/Farm-Project', $html);
    }
}
