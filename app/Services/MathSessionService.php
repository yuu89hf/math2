<?php

namespace App\Services;

use App\Models\MathSession;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class MathSessionService
{
    public function __construct(
        private readonly MathScoreCalculator $scoreCalculator
    ) {}

    /**
     * Store math session and perform auto-purging for guest sessions if necessary.
     */
    public function storeSession(array $data, string $sessionId, ?User $user = null): MathSession
    {
        $hintsUsed = max(0, (int) ($data['hints_used'] ?? 0));
        $totalSteps = max(1, (int) ($data['total_steps'] ?? 1));
        $durationSeconds = max(0, (int) ($data['duration_seconds'] ?? 0));

        $score = $this->scoreCalculator->calculate(
            $hintsUsed,
            $totalSteps,
            $durationSeconds,
            isset($data['score']) ? (int) $data['score'] : null
        );

        $session = MathSession::create([
            'user_id' => $user?->id ?? Auth::id(),
            'session_id' => $sessionId,
            'dividend' => (int) $data['dividend'],
            'divisor' => (int) $data['divisor'],
            'quotient' => (int) $data['quotient'],
            'mode' => 'interactive',
            'total_steps' => $totalSteps,
            'hints_used' => $hintsUsed,
            'duration_seconds' => $durationSeconds,
            'score' => $score,
            'completed_at' => now(),
        ]);

        // Auto-purge excess guest sessions beyond 3
        if (is_null($session->user_id) && ! Auth::check()) {
            $this->purgeExcessGuestSessions($sessionId);
        }

        return $session;
    }

    /**
     * Transfer previous guest math sessions to logged in user account.
     */
    public function transferGuestSessions(string $sessionId, int $userId): void
    {
        MathSession::whereNull('user_id')
            ->where('session_id', $sessionId)
            ->update(['user_id' => $userId]);
    }

    /**
     * Keep only the latest 3 guest sessions for a session ID.
     */
    public function purgeExcessGuestSessions(string $sessionId): void
    {
        $allGuestIds = MathSession::whereNull('user_id')
            ->where('session_id', $sessionId)
            ->orderBy('id', 'desc')
            ->pluck('id');

        if ($allGuestIds->count() > 3) {
            $excessIds = $allGuestIds->slice(3);
            MathSession::whereIn('id', $excessIds)->delete();
        }
    }
}
