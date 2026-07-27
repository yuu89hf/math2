<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MathSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'session_id' => $this->session_id,
            'dividend' => $this->dividend,
            'divisor' => $this->divisor,
            'quotient' => $this->quotient,
            'mode' => $this->mode,
            'total_steps' => $this->total_steps,
            'hints_used' => $this->hints_used,
            'duration_seconds' => $this->duration_seconds,
            'score' => $this->score,
            'completed_at' => $this->completed_at?->toIso8601String(),
            'time_ago' => $this->time_ago,
            'formatted_date' => $this->formatted_date,
        ];
    }
}
