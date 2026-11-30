<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileFlowSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_update_password_photo_and_logout_flow(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Risfiatul Adawiyah',
            'email' => 'old@example.com',
            'no_hp' => '081234567890',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;
        $this->withToken($token);

        $this->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.email', 'old@example.com');

        $this->putJson('/api/profile', [
            'name' => 'Risfiatul Adawiyah Baru',
            'email' => 'new@example.com',
            'no_hp' => '081298765432',
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.name', 'Risfiatul Adawiyah Baru')
            ->assertJsonPath('user.email', 'new@example.com');

        $this->putJson('/api/profile/password', [
            'current_password' => 'password123',
            'password' => 'password456',
            'password_confirmation' => 'password456',
        ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $first = $this->postJson('/api/profile/photo', [
            'foto' => UploadedFile::fake()->image('avatar.jpg', 900, 600),
        ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $firstPath = $first->json('user.foto');
        $this->assertIsString($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        $second = $this->postJson('/api/profile/photo', [
            'foto' => UploadedFile::fake()->image('avatar-2.png', 640, 640),
        ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $secondPath = $second->json('user.foto');
        $this->assertIsString($secondPath);
        Storage::disk('public')->assertExists($secondPath);
        Storage::disk('public')->assertMissing($firstPath);

        $this->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->postJson('/api/login', [
            'email' => 'new@example.com',
            'password' => 'password456',
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_invalid_token_is_rejected(): void
    {
        $this->withToken('invalid-token')
            ->getJson('/api/profile')
            ->assertUnauthorized();
    }
}
