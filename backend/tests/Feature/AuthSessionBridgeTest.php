<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthSessionBridgeTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_web_session_restores_a_native_token_when_browser_storage_is_empty(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'username' => 'sessionrestore',
            'is_active' => true,
        ]);
        $user->createToken('batik-binar-web');

        $firstResponse = $this->actingAs($user)->getJson('/api/session-token');
        $firstResponse->assertOk()
            ->assertJsonPath('user.id', $user->getKey())
            ->assertHeader('Cache-Control', 'no-store, private');

        $token = $firstResponse->json('token');
        $this->assertNotEmpty($token);

        $this->getJson('/api/session-token')
            ->assertOk()
            ->assertJsonPath('token', $token);

        $this->withToken($token)->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('id', $user->getKey());
    }

    public function test_api_login_can_establish_a_web_session_for_protected_pages(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'username' => 'sessionbridge',
            'is_active' => true,
        ]);
        $apiToken = $user->createToken('batik-binar')->plainTextToken;
        $apiTokenId = (int) explode('|', $apiToken, 2)[0];
        $csrfToken = $this->getJson('/api/session-token')->json('csrf_token');

        $response = $this->withToken($apiToken)
            ->withHeader('X-CSRF-TOKEN', $csrfToken)
            ->postJson('/api/session-login');
        $response->assertOk()
            ->assertJsonPath('user.id', $user->getKey())
            ->assertSessionHas('show_home_splash', true);

        $this->assertAuthenticatedAs($user, 'web');
        $this->getJson('/api/session-token')
            ->assertOk()
            ->assertJsonPath('token', $apiToken);
        $this->get('/user/profile.php')->assertOk();
        $this->post('/logout.php')->assertRedirect(route('login'));
        $this->assertGuest('web');
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $apiTokenId]);
    }
}
