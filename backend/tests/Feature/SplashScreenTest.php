<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SplashScreenTest extends TestCase
{
    use RefreshDatabase;

    public function test_splash_only_appears_once_after_a_new_login(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="splashScreen" hidden', false);

        $user = User::factory()->create([
            'role' => 'user',
            'username' => 'splashuser',
            'is_active' => true,
        ]);

        $this->post('/login.php', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('user.dashboard'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="splashScreen">', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="splashScreen" hidden', false);
    }
}
