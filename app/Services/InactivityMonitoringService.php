<?php

namespace App\Services;

use App\Models\IdleSession;
use App\Models\Penalty;
use App\Models\Setting;
use App\Models\User;

class InactivityMonitoringService
{
    public function checkInactivity(User $user, string $sessionId): ?array
    {
        // Skip inactivity monitoring for admin users
        if ($user->isAdmin()) {
            return null;
        }

        if (!Setting::get('enable_inactivity_monitoring', true)) {
            return null;
        }

        $timeout = (int) Setting::get('idle_timeout_seconds', 5);
        $lastActivity = $user->last_activity_at;

        if (!$lastActivity) {
            $user->updateLastActivity();
            return null;
        }

        // Compute elapsed seconds since last activity (always positive)
        $idleSeconds = $lastActivity->diffInSeconds(now());
        \Log::debug('[Inactivity] check', [
            'user_id' => $user->id,
            'last_activity_at' => $lastActivity?->toDateTimeString(),
            'idle_seconds' => $idleSeconds,
            'timeout' => $timeout,
        ]);
        if ($idleSeconds < $timeout) {
            return null;
        }

        $idleSession = IdleSession::where('user_id', $user->id)
            ->where('session_id', $sessionId)
            ->where('is_active', true)
            ->first();

        if (!$idleSession) {
            $idleSession = IdleSession::create([
                'user_id' => $user->id,
                'session_id' => $sessionId,
                'warning_level' => IdleSession::WARNING_ALERT,
                'idle_started_at' => now(),
                'warning_sent_at' => now(),
            ]);

            return [
                'level' => IdleSession::WARNING_ALERT,
                'message' => 'You have been idle for a while.',
                'idle_session_id' => $idleSession->id,
            ];
        }

        $nextLevel = $idleSession->warning_level + 1;

        if ($nextLevel >= IdleSession::WARNING_LOGOUT) {
            return $this->handleLogout($user, $idleSession);
        }

        $idleSession->update([
            'warning_level' => $nextLevel,
            'warning_sent_at' => now(),
        ]);

        return [
            'level' => $nextLevel,
            'message' => $nextLevel === IdleSession::WARNING_WARNING
                ? 'Warning: You are still idle. You will be logged out on the next warning.'
                : 'Alert: You have been idle.',
            'idle_session_id' => $idleSession->id,
        ];
    }

    protected function handleLogout(User $user, IdleSession $idleSession): array
    {
        if (Setting::get('enable_penalty_system', true)) {
            Penalty::createForUser($user->id, 'third_idle_timeout', $idleSession->id);
        }

        $idleSession->markAsLoggedOut();

        return [
            'level' => IdleSession::WARNING_LOGOUT,
            'message' => 'You have been logged out due to inactivity.',
            'logout' => true,
            'idle_session_id' => $idleSession->id,
        ];
    }

    public function resumeActivity(User $user, string $sessionId): void
    {
        $idleSession = IdleSession::where('user_id', $user->id)
            ->where('session_id', $sessionId)
            ->where('is_active', true)
            ->first();

        if ($idleSession) {
            $idleSession->markAsResumed();
        }

        $user->updateLastActivity();
    }
}
