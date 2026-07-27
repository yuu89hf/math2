<?php

namespace App\Services;

class MathScoreCalculator
{
    /**
     * Calculate score dynamically based on performance metrics if explicit score is not provided.
     */
    public function calculate(int $hintsUsed, int $totalSteps, int $durationSeconds, ?int $explicitScore = null): int
    {
        if ($explicitScore !== null) {
            return max(0, min(100, $explicitScore));
        }

        $score = 70;
        $hintBonus = max(0, 15 - ($hintsUsed * 3));
        $score += $hintBonus;

        $optimalSteps = 1;
        $targetTime = $optimalSteps * 15;

        if ($durationSeconds <= $targetTime) {
            $score += 15;
        } else {
            $extraTime = $durationSeconds - $targetTime;
            $timePenalty = min(10, (int) floor($extraTime / 5));
            $score += max(5, 15 - $timePenalty);
        }

        $extraSteps = max(0, $totalSteps - $optimalSteps);
        $stepPenalty = min(5, $extraSteps * 1);
        $score -= $stepPenalty;

        return max(0, min(100, (int) round($score)));
    }
}
