<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\Penalty;
use App\Models\IdleSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function activityReport(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // Domain-relevant activities query
        $domainQuery = function ($q) {
            $q->where(function ($q2) {
                $q2->where('model_type', Item::class)
                   ->orWhereIn('action', ['upload', 'download', 'login', 'logout', 'approval']);
            });
        };

        $totalActivities = ActivityLog::whereBetween('created_at', [$startDate, $endDate])
            ->where($domainQuery)
            ->count();
        
        $activitiesByAction = ActivityLog::select('action', DB::raw('count(*) as count'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where($domainQuery)
            ->groupBy('action')
            ->orderByDesc('count')
            ->get();

        $limit = (int) $request->input('limit', 10);
        if (!in_array($limit, [10,25,50,100], true)) { $limit = 10; }

        $activitiesByUser = ActivityLog::select('user_id', DB::raw('count(*) as count'))
            ->with('user:id,name')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where($domainQuery)
            ->groupBy('user_id')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();

        $activitiesByDay = ActivityLog::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as count')
            )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where($domainQuery)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.activity', compact(
            'totalActivities', 'activitiesByAction', 'activitiesByUser', 'activitiesByDay', 
            'startDate', 'endDate', 'limit'
        ));
    }

    public function penaltyReport(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $totalPenalties = Penalty::whereBetween('penalty_date', [$startDate, $endDate])->count();
        
        $penaltiesByReason = Penalty::select('reason', DB::raw('count(*) as count'))
            ->whereBetween('penalty_date', [$startDate, $endDate])
            ->groupBy('reason')
            ->orderByDesc('count')
            ->get();

        $limit = (int) $request->input('limit', 10);
        if (!in_array($limit, [10,25,50,100], true)) { $limit = 10; }

        $penaltiesByUser = Penalty::select('user_id', DB::raw('count(*) as count'))
            ->with('user:id,name')
            ->whereBetween('penalty_date', [$startDate, $endDate])
            ->groupBy('user_id')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();

        return view('admin.reports.penalty', compact(
            'totalPenalties', 'penaltiesByReason', 'penaltiesByUser', 
            'startDate', 'endDate', 'limit'
        ));
    }

    public function idleSessionReport(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $totalSessions = IdleSession::whereBetween('idle_started_at', [$startDate, $endDate])->count();
        $activeSessions = IdleSession::where('is_active', true)->count();
        $loggedOutSessions = IdleSession::whereNotNull('logged_out_at')
            ->whereBetween('idle_started_at', [$startDate, $endDate])
            ->count();

        $limit = (int) $request->input('limit', 10);
        if (!in_array($limit, [10,25,50,100], true)) { $limit = 10; }

        $sessionsByUser = IdleSession::select('user_id', DB::raw('count(*) as count'))
            ->with('user:id,name')
            ->whereBetween('idle_started_at', [$startDate, $endDate])
            ->groupBy('user_id')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();

        $sessionsByWarningLevel = IdleSession::select('warning_level', DB::raw('count(*) as count'))
            ->whereBetween('idle_started_at', [$startDate, $endDate])
            ->groupBy('warning_level')
            ->orderBy('warning_level')
            ->get();

        return view('admin.reports.idle-session', compact(
            'totalSessions', 'activeSessions', 'loggedOutSessions', 'sessionsByUser', 
            'sessionsByWarningLevel', 'startDate', 'endDate', 'limit'
        ));
    }
}
