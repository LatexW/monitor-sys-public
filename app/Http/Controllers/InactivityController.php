<?php

namespace App\Http\Controllers;

use App\Services\InactivityMonitoringService;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InactivityController extends Controller
{
    public function __construct(private InactivityMonitoringService $service)
    {
     
    }

    public function heartbeat(Request $request)
    {
        $user = Auth::user();
        $sessionId = $request->input('session_id') ?? $request->session()->getId();

        if ($request->boolean('is_idle')) {
            // Do not update last_activity while idle; this would reset the timer
        } else {
            $this->service->resumeActivity($user, $sessionId);
        }

        return response()->json(['status' => 'ok']);
    }

    public function check(Request $request)
    {
        $user = Auth::user();
        $sessionId = $request->input('session_id') ?? $request->session()->getId();

        if (!Setting::get('enable_inactivity_monitoring', true)) {
            return response()->json(['status' => 'monitoring_disabled']);
        }

        $result = $this->service->checkInactivity($user, $sessionId);

        if ($result && ($result['logout'] ?? false)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json($result ?? ['status' => 'active']);
    }

    public function settings()
    {
        return response()->json([
            'timeout' => (int) Setting::get('idle_timeout_seconds', 5) * 1000,
            'monitoring_enabled' => (bool) Setting::get('enable_inactivity_monitoring', true),
        ]);
    }
}
