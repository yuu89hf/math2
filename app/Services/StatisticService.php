<?php

namespace App\Services;

use App\Models\MathSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatisticService
{
    public function __construct(
        private readonly MathSessionService $mathSessionService
    ) {}

    /**
     * Compute statistics for guest or authenticated member.
     */
    public function getStats(Request $request): array
    {
        $user = Auth::user();
        $isGuest = ! $user;

        if ($isGuest) {
            $sessionId = $request->header('X-Session-ID') ?: $request->session()->getId();

            // Enforce max 3 guest sessions
            $this->mathSessionService->purgeExcessGuestSessions($sessionId);

            $recentSessions = MathSession::whereNull('user_id')
                ->where('session_id', $sessionId)
                ->where('mode', 'interactive')
                ->orderBy('id', 'desc')
                ->take(3)
                ->get();

            $limit = 3;
            $totalSessions = $recentSessions->count();
            $totalSteps = $recentSessions->sum('total_steps');
            $totalHints = $recentSessions->sum('hints_used');
            $accuracy = ($totalSteps + $totalHints) > 0
                ? round(($totalSteps / ($totalSteps + $totalHints)) * 100, 1)
                : 100.0;
            $avgDurationSeconds = round($recentSessions->avg('duration_seconds') ?? 0);
            $avgScore = round($recentSessions->avg('score') ?? 100);
            $totalScore = $recentSessions->sum('score');
        } else {
            $query = MathSession::where('user_id', $user->id)->where('mode', 'interactive');
            $limit = 50;

            $totalSessions = (clone $query)->count();
            $totalSteps = (clone $query)->sum('total_steps');
            $totalHints = (clone $query)->sum('hints_used');
            $accuracy = ($totalSteps + $totalHints) > 0
                ? round(($totalSteps / ($totalSteps + $totalHints)) * 100, 1)
                : 100.0;
            $avgDurationSeconds = round((clone $query)->avg('duration_seconds') ?? 0);
            $avgScore = round((clone $query)->avg('score') ?? 100);
            $totalScore = (clone $query)->sum('score');

            $recentSessions = (clone $query)
                ->orderBy('id', 'desc')
                ->take($limit)
                ->get();
        }

        return [
            'isGuest' => $isGuest,
            'limit' => $limit,
            'user' => $user,
            'userName' => $user?->username ?? 'Siswa',
            'totalSessions' => $totalSessions,
            'totalSteps' => $totalSteps,
            'totalHints' => $totalHints,
            'accuracy' => $accuracy,
            'avgDurationSeconds' => $avgDurationSeconds,
            'avgScore' => $avgScore,
            'totalScore' => $totalScore,
            'recentSessions' => $recentSessions,
        ];
    }
}
