<?php

namespace Tests\Feature\Auth;

use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DemoLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_demo_credentials_when_demo_user_exists(): void
    {
        $this->seed(DemoSeeder::class);

        $this->get(route('login'))->assertInertia(fn (Assert $page) => $page
            ->component('auth/login')
            ->where('demoLogin.email', DemoSeeder::EMAIL)
            ->where('demoLogin.password', DemoSeeder::PASSWORD));
    }

    public function test_login_page_hides_demo_credentials_without_demo_user(): void
    {
        $this->get(route('login'))->assertInertia(fn (Assert $page) => $page
            ->component('auth/login')
            ->where('demoLogin', null));
    }
}
