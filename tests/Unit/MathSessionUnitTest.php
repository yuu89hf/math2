<?php

namespace Tests\Unit;

use App\Models\MathSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MathSessionUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_math_session_belongs_to_a_user(): void
    {
        $user = User::create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $session = MathSession::create([
            'user_id' => $user->id,
            'session_id' => 'session_123',
            'dividend' => 12,
            'divisor' => 3,
            'quotient' => 4,
            'mode' => 'interactive',
            'total_steps' => 2,
            'hints_used' => 0,
            'duration_seconds' => 10,
            'completed_at' => now(),
        ]);

        $this->assertInstanceOf(User::class, $session->user);
        $this->assertEquals($user->id, $session->user->id);
    }

    public function test_time_ago_and_formatted_date_accessors(): void
    {
        $session = MathSession::create([
            'session_id' => 'session_456',
            'dividend' => 20,
            'divisor' => 5,
            'quotient' => 4,
            'mode' => 'auto',
            'completed_at' => now()->subMinutes(10),
        ]);

        $this->assertNotEmpty($session->time_ago);
        $this->assertNotEquals('-', $session->time_ago);
        $this->assertNotEmpty($session->formatted_date);
        $this->assertNotEquals('-', $session->formatted_date);
    }

    public function test_prunable_query_identifies_expired_sessions(): void
    {
        // Session older than 7 days (guest)
        $oldGuest = new MathSession([
            'session_id' => 'old_guest',
            'dividend' => 10,
            'divisor' => 2,
            'quotient' => 5,
        ]);
        $oldGuest->timestamps = false;
        $oldGuest->created_at = now()->subDays(10);
        $oldGuest->save();

        // Recent guest session
        $recentGuest = MathSession::create([
            'session_id' => 'recent_guest',
            'dividend' => 10,
            'divisor' => 2,
            'quotient' => 5,
        ]);

        $this->assertTrue(MathSession::whereIn('id', [$oldGuest->id])->where(function ($q) {
            $q->where(function ($sub) {
                $sub->whereNull('user_id')->where('created_at', '<', now()->subDays(7));
            })->orWhere('created_at', '<', now()->subDays(30));
        })->exists());

        $this->assertFalse(MathSession::whereIn('id', [$recentGuest->id])->where(function ($q) {
            $q->where(function ($sub) {
                $sub->whereNull('user_id')->where('created_at', '<', now()->subDays(7));
            })->orWhere('created_at', '<', now()->subDays(30));
        })->exists());
    }
}
