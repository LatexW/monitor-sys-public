<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        // Unified filters
        $actionFilter = $request->filled('action') ? (string) $request->string('action') : null;
        $userId = $request->filled('user_id') ? $request->integer('user_id') : null;
        $dateRange = $request->filled('start_date') && $request->filled('end_date')
            ? [
                $request->date('start_date')->startOfDay(),
                $request->date('end_date')->endOfDay(),
            ] : null;
        $searchText = $request->filled('search') ? ('%'.$request->string('search').'%') : null;

        // Sorting (shared)
        $sortable = ['action', 'created_at'];
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        if (!in_array($sort, $sortable, true)) { $sort = 'created_at'; }
        if (!in_array(strtolower($direction), ['asc','desc'], true)) { $direction = 'desc'; }

        // Domain (Item CRUD only)
        $domain = ActivityLog::with('user')->where('model_type', Item::class);
        if ($userId) { $domain->where('user_id', $userId); }
        if ($actionFilter) { $domain->where('action', $actionFilter); }
        if ($dateRange) { $domain->whereBetween('created_at', $dateRange); }
        if ($searchText) { $domain->where('description', 'like', $searchText); }
        $domain->orderBy($sort, $direction);
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10,25,50,100], true)) { $perPage = 10; }
        $logs = $domain->paginate($perPage, ['*'], 'domain_page')->appends($request->query());

        // System/Other (non-Item or auth events)
        $system = ActivityLog::with('user')->where(function ($q) {
            $q->whereNull('model_type')
              ->orWhere('model_type', '!=', Item::class)
              ->orWhereIn('action', ['login', 'logout']);
        });
        if ($userId) { $system->where('user_id', $userId); }
        if ($actionFilter) { $system->where('action', $actionFilter); }
        if ($dateRange) { $system->whereBetween('created_at', $dateRange); }
        if ($searchText) { $system->where('description', 'like', $searchText); }
        $system->orderBy($sort, $direction);
        $perPageSystem = (int) $request->input('per_page_system', 10);
        if (!in_array($perPageSystem, [10,25,50,100], true)) { $perPageSystem = 10; }
        $systemLogs = $system->paginate($perPageSystem, ['*'], 'system_page')->appends($request->query());

        $users = \App\Models\User::orderBy('name')->get();

        return view('admin.activity-logs.index', [
            'logs' => $logs,
            'systemLogs' => $systemLogs,
            'users' => $users,
        ]);
    }

    public function export(Request $request)
    {
        $query = ActivityLog::with('user');

        $actionFilter = $request->filled('action') ? (string) $request->string('action') : null;

        if (!$request->boolean('all') && !$actionFilter) {
            $query->where(function ($q) {
                $q->where('model_type', Item::class)
                  ->orWhereIn('action', ['upload', 'download', 'approval', 'create', 'update', 'delete']);
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($actionFilter) {
            $query->where('action', $actionFilter);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->date('start_date')->startOfDay(),
                $request->date('end_date')->endOfDay(),
            ]);
        }

        $filename = 'activity_logs_' . now()->format('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'User', 'Action', 'Description', 'Date', 'IP', 'Device']);
            $query->chunkById(500, function ($rows) use ($out) {
                foreach ($rows as $log) {
                    fputcsv($out, [
                        $log->id,
                        optional($log->user)->name ?? 'System',
                        $log->action,
                        $log->description,
                        optional($log->created_at)->format('Y-m-d H:i:s'),
                        $log->ip_address,
                        $log->getDeviceInfo(),
                    ]);
                }
            });
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
