<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Loggable;

class IdleSession extends Model
{
    use Loggable;
    protected $fillable = [
        'user_id',
        'session_id',
        'warning_level',
        'idle_started_at',
        'warning_sent_at',
        'logged_out_at',
        'duration_seconds',
        'is_active',
        'resumed_at',
    ];

    protected $casts = [
        'idle_started_at' => 'datetime',
        'warning_sent_at' => 'datetime',
        'logged_out_at' => 'datetime',
        'resumed_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Constants
    const WARNING_ALERT = 1;
    const WARNING_WARNING = 2;
    const WARNING_LOGOUT = 3;

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penalty()
    {
        return $this->hasOne(Penalty::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeWarningLevel($query, $level)
    {
        return $query->where('warning_level', $level);
    }

    // Helper Methods
    public function markAsResumed(): void
    {
        $duration = (int) floor($this->idle_started_at->diffInSeconds(now()));
        $this->update([
            'is_active' => false,
            'resumed_at' => now(),
            'duration_seconds' => $duration,
        ]);
    }

    public function markAsLoggedOut(): void
    {
        $duration = (int) floor($this->idle_started_at->diffInSeconds(now()));
        $this->update([
            'is_active' => false,
            'logged_out_at' => now(),
            'duration_seconds' => $duration,
        ]);
    }

    public function getWarningLabel(): string
    {
        return match($this->warning_level) {
            self::WARNING_ALERT => 'Alert',
            self::WARNING_WARNING => 'Warning',
            self::WARNING_LOGOUT => 'Logged Out',
            default => 'Unknown',
        };
    }
}
