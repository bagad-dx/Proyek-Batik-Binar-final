<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageUrlTest extends TestCase
{
    public function test_clean_and_html_page_urls_redirect_to_php_routes(): void
    {
        $this->get('/')->assertRedirect('/index.php');
        $this->get('/index.php')->assertOk();
        $this->get('/index.html')->assertRedirect('/index.php');
        $this->get('/galeri.html')->assertRedirect('/galeri.php');
        $this->get('/login')->assertRedirect('/login.php');
        $this->get('/login.html')->assertRedirect('/login.php');
        $this->get('/register')->assertRedirect('/register.php');
        $this->get('/register.html')->assertRedirect('/register.php');
    }

    public function test_php_auth_pages_keep_the_laravel_views_and_middleware(): void
    {
        $this->get('/login.php')
            ->assertOk()
            ->assertSee('action="' . route('login') . '"', false);

        $this->get('/panel/admin/dashboard.php')
            ->assertRedirect(route('login'));
    }

    public function test_register_page_has_only_one_login_link(): void
    {
        $response = $this->get('/register.php')->assertOk();

        $response->assertSee('Masuk di sini');
        $this->assertSame(1, substr_count($response->getContent(), 'href="' . route('login') . '"'));
    }

    public function test_static_pages_are_reached_through_php_routes(): void
    {
        $this->get('/galeri.php')->assertOk();
    }
}
