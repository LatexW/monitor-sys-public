<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\IdleSession;
use App\Models\Penalty;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('last_activity_at', '>=', now()->subMinutes(5))->count();
        $inactiveUsers = $totalUsers - $activeUsers;

        $domainActivities = ActivityLog::query()
            ->where(function ($q) {
                $q->where('model_type', Item::class)
                  ->orWhereIn('action', ['upload', 'download', 'approval']);
            });

        $totalActivities = (clone $domainActivities)->count();
        $todayActivities = (clone $domainActivities)->whereDate('created_at', today())->count();

        $totalPenalties = Penalty::count();
        $activeIdleSessions = IdleSession::where('is_active', true)->count();
        $logoutSessions = IdleSession::whereNotNull('logged_out_at')->count();

        // Activity by last 7 days
        $startDate = now()->subDays(6)->startOfDay();
        $activityByDay = (clone $domainActivities)
            ->select(DB::raw('DATE(created_at) as d'), DB::raw('COUNT(*) as c'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('d')
            ->orderBy('d')
            ->get()
            ->mapWithKeys(function ($row) { return [$row->d => (int) $row->c]; });

        $labels = [];
        $counts = [];
        for ($i = 0; $i < 7; $i++) {
            $d = Carbon::today()->subDays(6 - $i)->toDateString();
            $labels[] = $d;
            $counts[] = $activityByDay[$d] ?? 0;
        }

        $recentActivities = (clone $domainActivities)
            ->with('user')
            ->latest()
            ->limit(8)
            ->get();
        $recentPenalties = Penalty::with('user')->latest()->limit(8)->get();

        return view('admin.dashboard.index', [
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'inactiveUsers' => $inactiveUsers,
            'totalActivities' => $totalActivities,
            'todayActivities' => $todayActivities,
            'totalPenalties' => $totalPenalties,
            'activeIdleSessions' => $activeIdleSessions,
            'logoutSessions' => $logoutSessions,
            'chartLabels' => $labels,
            'chartCounts' => $counts,
            'recentActivities' => $recentActivities,
            'recentPenalties' => $recentPenalties,
        ]);
    }
}
