<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_validation_rules(): void
    {
        // Invalid username characters
        $res = $this->postJson('/auth/register', [
            'username' => 'invalid username!',
            'email' => 'valid@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $res->assertStatus(422);

        // Password confirmation mismatch
        $res2 = $this->postJson('/auth/register', [
            'username' => 'validname',
            'email' => 'valid@example.com',
            'password' => 'password123',
            'password_confirmation' => 'mismatch123',
        ]);
        $res2->assertStatus(422);
    }

    public function test_user_can_logout_successfully(): void
    {
        $user = User::create([
            'username' => 'logout_user',
            'email' => 'logout@example.com',
            'password' => bcrypt('password123'),
        ]);

        $this->actingAs($user);

        $res = $this->postJson('/auth/logout');
        $res->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertGuest();
    }

    public function test_profile_update_with_avatar_upload(): void
    {
        Storage::fake('public');

        $user = User::create([
            'username' => 'profile_user',
            'email' => 'profile@example.com',
            'password' => bcrypt('password123'),
        ]);

        $this->actingAs($user);

        $avatar = UploadedFile::fake()->image('my_avatar.png');

        $res = $this->postJson('/auth/profile/update', [
            'username' => 'updated_profile',
            'email' => 'updated@example.com',
            'avatar' => $avatar,
        ]);

        $res->assertStatus(200)
            ->assertJson(['success' => true]);

        $user->refresh();
        $this->assertEquals('updated_profile', $user->username);
        $this->assertNotNull($user->avatar);
    }
}
