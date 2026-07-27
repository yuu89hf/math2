<?php

namespace App\Models;

use App\Enums\MathSessionMode;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MathSession extends Model
{
    use HasFactory, Prunable;

    /**
     * Get the prunable model query (Automatically cleans guest sessions older than 7 days, and all sessions older than 30 days).
     */
    public function prunable()
    {
        return static::where(function ($q) {
            $q->whereNull('user_id')->where('created_at', '<', now()->subDays(7));
        })->orWhere('created_at', '<', now()->subDays(30));
    }

    protected $fillable = [
        'user_id',
        'session_id',
        'dividend',
        'divisor',
        'quotient',
        'mode',
        'total_steps',
        'hints_used',
        'duration_seconds',
        'score',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'dividend' => 'integer',
            'divisor' => 'integer',
            'quotient' => 'integer',
            'total_steps' => 'integer',
            'hints_used' => 'integer',
            'duration_seconds' => 'integer',
            'score' => 'integer',
            'mode' => MathSessionMode::class,
        ];
    }

    protected $appends = [
        'time_ago',
        'formatted_date',
    ];

    protected function timeAgo(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->completed_at ? $this->completed_at->diffForHumans() : '-'
        );
    }

    protected function formattedDate(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $date = $this->completed_at ?? $this->created_at;

                return $date ? $date->setTimezone('Asia/Makassar')->translatedFormat('d/m/Y H:i') : '-';
            }
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
