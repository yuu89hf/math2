<?php

namespace Tests\Unit;

use App\Models\MathSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_many_math_sessions(): void
    {
        $user = User::create([
            'username' => 'math_master',
            'email' => 'master@example.com',
            'password' => bcrypt('password'),
        ]);

        MathSession::create([
            'user_id' => $user->id,
            'session_id' => 'session_1',
            'dividend' => 30,
            'divisor' => 6,
            'quotient' => 5,
        ]);

        $this->assertCount(1, $user->mathSessions);
        $this->assertInstanceOf(MathSession::class, $user->mathSessions->first());
    }

    public function test_avatar_url_fallback_and_uploaded_avatar(): void
    {
        $user = User::create([
            'username' => 'avatar_user',
            'email' => 'avatar@example.com',
            'password' => bcrypt('password'),
        ]);

        // Default UI Avatars fallback
        $this->assertStringContainsString('ui-avatars.com', $user->avatar_url);

        // Upload fake avatar
        Storage::fake('public');
        $file = UploadedFile::fake()->image('avatar.jpg');
        $file->storeAs('avatars', 'avatar_123.jpg', 'public');

        $user->avatar = 'avatars/avatar_123.jpg';
        $user->save();

        $this->assertStringContainsString('storage/avatars/avatar_123.jpg', $user->avatar_url);
    }
}
