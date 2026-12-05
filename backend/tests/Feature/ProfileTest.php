<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_restores_account_overview_and_keeps_profile_edit_separate(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'username' => 'profiluji',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Selamat Datang')
            ->assertSee('Pesanan Aktif')
            ->assertSee('Pesanan Terbaru')
            ->assertSee('Produk Terbaru')
            ->assertSee('Menu Cepat')
            ->assertSee($user->email)
            ->assertSee(route('user.profile.edit'), false)
            ->assertDontSee('name="avatar"', false);

        $this->get(route('user.profile.edit'))
            ->assertOk()
            ->assertSee('name="avatar"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('Simpan Perubahan');
    }

    public function test_avatar_upload_is_stored_and_saved_to_the_user_record(): void
    {
        Storage::fake('public');
        $user = User::factory()->create([
            'role' => 'user',
            'username' => 'avataruji',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('user.profile.avatar'), [
            'avatar' => UploadedFile::fake()->image('profile.png'),
        ]);

        $response->assertRedirect(route('user.profile.edit'))
            ->assertSessionHas('success', 'Foto profil diperbarui.');

        $user->refresh();
        $this->assertStringStartsWith('avatars/', $user->avatar);
        $this->assertDatabaseHas('pengguna', [
            'id' => $user->id,
            'avatar' => $user->avatar,
        ]);
        Storage::disk('public')->assertExists($user->avatar);
    }
}
