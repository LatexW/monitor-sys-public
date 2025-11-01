<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Loggable;

class Penalty extends Model
{
    use Loggable;
    protected $fillable = [
        'user_id',
        'reason',
        'penalty_count',
        'idle_session_id',
        'penalty_date',
        'description',
    ];

    protected $casts = [
        'penalty_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function idleSession(): BelongsTo
    {
        return $this->belongsTo(IdleSession::class);
    }

    // Scopes
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('penalty_date', [$startDate, $endDate]);
    }

    // Helper Methods
    public static function createForUser($userId, $reason, $idleSessionId = null): self
    {
        $count = self::where('user_id', $userId)->count() + 1;
        
        return self::create([
            'user_id' => $userId,
            'reason' => $reason,
            'penalty_count' => $count,
            'idle_session_id' => $idleSessionId,
            'penalty_date' => now()->toDateString(),
            'description' => "Penalty #{$count} for: {$reason}",
        ]);
    }
}
