<?php

namespace Tests\Feature;

use App\Models\MathSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MathAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_main_spa_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Math2');
    }

    public function test_guest_can_register_with_unique_username(): void
    {
        $response = $this->postJson('/auth/register', [
            'username' => 'yuki_ikasari',
            'email' => 'yuki@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('users', [
            'username' => 'yuki_ikasari',
            'email' => 'yuki@example.com',
        ]);
    }

    public function test_user_can_login_using_username_or_email(): void
    {
        $user = User::create([
            'username' => 'member123',
            'email' => 'member@example.com',
            'password' => bcrypt('secret123'),
        ]);

        // Login with Username
        $resUsername = $this->postJson('/auth/login', [
            'login' => 'member123',
            'password' => 'secret123',
        ]);
        $resUsername->assertStatus(200)->assertJson(['success' => true]);

        // Logout
        $this->postJson('/auth/logout');

        // Login with Email
        $resEmail = $this->postJson('/auth/login', [
            'login' => 'member@example.com',
            'password' => 'secret123',
        ]);
        $resEmail->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_login_gives_explicit_error_for_nonexistent_user_and_wrong_password(): void
    {
        // Nonexistent user
        $res1 = $this->postJson('/auth/login', [
            'login' => 'user_tidak_ada',
            'password' => 'any_password',
        ]);
        $res1->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => "Akun dengan Username 'user_tidak_ada' tidak ditemukan.",
            ]);

        // Create user
        User::create([
            'username' => 'existed_user',
            'email' => 'exist@example.com',
            'password' => bcrypt('correct_password'),
        ]);

        // Wrong password
        $res2 = $this->postJson('/auth/login', [
            'login' => 'existed_user',
            'password' => 'wrong_password',
        ]);
        $res2->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Kata sandi yang Anda masukkan salah. Silakan periksa kembali.',
            ]);
    }

    public function test_guest_sessions_are_auto_purged_beyond_3_items(): void
    {
        $headers = ['X-Session-ID' => 'test_guest_session_123'];

        // Create 5 guest sessions within the same session ID
        for ($i = 1; $i <= 5; $i++) {
            $this->postJson('/api/sessions/save', [
                'dividend' => 10 * $i,
                'divisor' => 2,
                'quotient' => 5 * $i,
                'mode' => 'interactive',
                'total_steps' => 2,
                'hints_used' => 0,
                'duration_seconds' => 10,
            ], $headers);
        }

        // Check stats: guest should only have 3 sessions
        $res = $this->getJson('/api/statistics', $headers);

        $res->assertStatus(200);
        $data = $res->json('data');

        $this->assertTrue($data['isGuest']);
        $this->assertEquals(3, count($data['recentSessions']));
    }

    public function test_member_sessions_are_not_purged_and_keep_more_than_3_items(): void
    {
        $user = User::create([
            'username' => 'math_pro',
            'email' => 'pro@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($user);

        // Create 5 member sessions
        for ($i = 1; $i <= 5; $i++) {
            $this->postJson('/api/sessions/save', [
                'dividend' => 12 * $i,
                'divisor' => 3,
                'quotient' => 4 * $i,
                'mode' => 'interactive',
                'total_steps' => 2,
                'hints_used' => 0,
                'duration_seconds' => 15,
            ]);
        }

        $res = $this->getJson('/api/statistics');
        $res->assertStatus(200);
        $data = $res->json('data');

        $this->assertFalse($data['isGuest']);
        $this->assertEquals(5, count($data['recentSessions']));
    }

    public function test_clear_history_endpoint_returns_403_forbidden(): void
    {
        $res = $this->deleteJson('/api/sessions/clear');
        $res->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Penghapusan riwayat tidak diperbolehkan.',
            ]);
    }

    public function test_guest_sessions_are_automatically_claimed_upon_user_login(): void
    {
        $headers = ['X-Session-ID' => 'claim_guest_session_999'];

        // Save a session as guest
        $this->postJson('/api/sessions/save', [
            'dividend' => 20,
            'divisor' => 4,
            'quotient' => 5,
            'mode' => 'interactive',
            'total_steps' => 1,
            'hints_used' => 0,
            'duration_seconds' => 5,
        ], $headers);

        $user = User::create([
            'username' => 'claimer',
            'email' => 'claimer@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Login with same session header
        $loginRes = $this->postJson('/auth/login', [
            'login' => 'claimer',
            'password' => 'password123',
        ], $headers);

        $loginRes->assertStatus(200);

        // Verify session now belongs to the user
        $session = MathSession::where('dividend', 20)->first();
        $this->assertNotNull($session);
        $this->assertEquals($user->id, $session->user_id);
    }

    public function test_authenticated_user_can_update_profile_information(): void
    {
        $user = User::create([
            'username' => 'oldname',
            'email' => 'old@example.com',
            'password' => bcrypt('password123'),
        ]);

        $this->actingAs($user);

        $res = $this->postJson('/auth/profile/update', [
            'username' => 'newname',
            'email' => 'new@example.com',
        ]);

        $res->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'username' => 'newname',
            'email' => 'new@example.com',
        ]);
    }

    public function test_saving_invalid_math_session_returns_422_validation_error(): void
    {
        $res = $this->postJson('/api/sessions/save', [
            'dividend' => -5, // Invalid negative dividend
            'divisor' => 0,  // Invalid 0 divisor
            'quotient' => 0,
        ]);

        $res->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    public function test_math_session_stores_and_calculates_score_per_problem(): void
    {
        $res = $this->postJson('/api/sessions/save', [
            'dividend' => 24,
            'divisor' => 2,
            'quotient' => 12,
            'mode' => 'interactive',
            'total_steps' => 2,
            'hints_used' => 1,
            'duration_seconds' => 12,
            'score' => 85,
        ]);

        $res->assertStatus(201)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('math_sessions', [
            'dividend' => 24,
            'divisor' => 2,
            'score' => 85,
        ]);
    }

    public function test_auto_mode_sessions_are_rejected_from_being_saved_to_database(): void
    {
        $res = $this->postJson('/api/sessions/save', [
            'dividend' => 24,
            'divisor' => 2,
            'quotient' => 12,
            'mode' => 'auto',
            'total_steps' => 2,
            'hints_used' => 0,
            'duration_seconds' => 5,
        ]);

        $res->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Sesi mode otomatis tidak disimpan ke database.',
            ]);
    }

    public function test_statistics_endpoint_returns_avg_score_and_total_score(): void
    {
        $headers = ['X-Session-ID' => 'stats_test_session_777'];

        $this->postJson('/api/sessions/save', [
            'dividend' => 10,
            'divisor' => 2,
            'quotient' => 5,
            'mode' => 'interactive',
            'total_steps' => 1,
            'hints_used' => 0,
            'duration_seconds' => 5,
            'score' => 100,
        ], $headers);

        $this->postJson('/api/sessions/save', [
            'dividend' => 20,
            'divisor' => 4,
            'quotient' => 5,
            'mode' => 'interactive',
            'total_steps' => 1,
            'hints_used' => 0,
            'duration_seconds' => 5,
            'score' => 80,
        ], $headers);

        $res = $this->getJson('/api/statistics', $headers);
        $res->assertStatus(200);

        $data = $res->json('data');
        $this->assertEquals(90, $data['avgScore']);
        $this->assertEquals(180, $data['totalScore']);
    }
}
