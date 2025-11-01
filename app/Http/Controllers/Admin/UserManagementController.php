<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->select('users.*')
            ->addSelect([
                'last_login_at' => \App\Models\ActivityLog::select('created_at')
                    ->whereColumn('user_id', 'users.id')
                    ->where('action', 'login')
                    ->latest()
                    ->limit(1),
                'last_logout_at' => \App\Models\ActivityLog::select('created_at')
                    ->whereColumn('user_id', 'users.id')
                    ->where('action', 'logout')
                    ->latest()
                    ->limit(1),
            ])
            ->withCount([
                'activityLogs as domain_activity_logs_count' => function ($q) {
                    $q->where(function ($q2) {
                        $q2->where('model_type', Item::class)
                           ->orWhereIn('action', ['upload', 'download', 'approval']);
                    });
                },
                'penalties'
            ]);

        // Sorting
        $sortable = ['name', 'email', 'role', 'is_active', 'last_activity_at', 'created_at', 'domain_activity_logs_count', 'penalties_count'];
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        if (!in_array($sort, $sortable, true)) { $sort = 'created_at'; }
        if (!in_array(strtolower($direction), ['asc','desc'], true)) { $direction = 'desc'; }
        $query->orderBy($sort, $direction);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10,25,50,100], true)) { $perPage = 10; }
        $users = $query->paginate($perPage)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'filters' => [
                'search' => $request->input('search', ''),
                'role' => $request->input('role', ''),
                'status' => $request->input('status', ''),
            ],
            'sort' => $sort,
            'direction' => $direction,
            'perPage' => $perPage,
        ]);
    }

    public function show(User $user, Request $request)
    {
        $perPageActivities = (int) $request->input('per_page_activities', 10);
        if (!in_array($perPageActivities, [10,25,50,100], true)) { $perPageActivities = 10; }
        $perPageItems = (int) $request->input('per_page_items', 10);
        if (!in_array($perPageItems, [10,25,50,100], true)) { $perPageItems = 10; }

        $activitySort = $request->input('activity_sort', 'created_at');
        $activityDir = $request->input('activity_direction', 'desc');
        if (!in_array($activitySort, ['action','created_at'], true)) { $activitySort = 'created_at'; }
        if (!in_array(strtolower($activityDir), ['asc','desc'], true)) { $activityDir = 'desc'; }

        $itemSort = $request->input('item_sort', 'created_at');
        $itemDir = $request->input('item_direction', 'desc');
        if (!in_array($itemSort, ['name','created_at'], true)) { $itemSort = 'created_at'; }
        if (!in_array(strtolower($itemDir), ['asc','desc'], true)) { $itemDir = 'desc'; }

        $activityLogs = $user->activityLogs()
            ->where(function ($q2) {
                $q2->where('model_type', Item::class)
                   ->orWhereIn('action', ['upload', 'download', 'approval']);
            })
            ->orderBy($activitySort, $activityDir)
            ->paginate($perPageActivities, ['*'], 'activities_page')
            ->withQueryString();

        $items = $user->items()
            ->orderBy($itemSort, $itemDir)
            ->paginate($perPageItems, ['*'], 'items_page')
            ->withQueryString();

        $penaltiesPer = (int) $request->input('per_page_penalties', 10);
        if (!in_array($penaltiesPer, [10,25,50,100], true)) { $penaltiesPer = 10; }
        $sessionsPer = (int) $request->input('per_page_sessions', 10);
        if (!in_array($sessionsPer, [10,25,50,100], true)) { $sessionsPer = 10; }

        $penalties = $user->penalties()
            ->orderByDesc('penalty_date')
            ->paginate($penaltiesPer, ['*'], 'penalties_page')
            ->withQueryString();

        $idleSessions = $user->idleSessions()
            ->orderByDesc('idle_started_at')
            ->paginate($sessionsPer, ['*'], 'sessions_page')
            ->withQueryString();

        $user->load(['files' => fn($q) => $q->latest()]);

        $authPerPage = (int) $request->input('per_page_auth', 10);
        if (!in_array($authPerPage, [10,25,50,100], true)) { $authPerPage = 10; }
        $authSort = $request->input('auth_sort', 'created_at');
        $authDir = $request->input('auth_direction', 'desc');
        if (!in_array($authSort, ['action','created_at'], true)) { $authSort = 'created_at'; }
        if (!in_array(strtolower($authDir), ['asc','desc'], true)) { $authDir = 'desc'; }

        $authLogs = $user->activityLogs()
            ->whereIn('action', ['login','logout'])
            ->orderBy($authSort, $authDir)
            ->paginate($authPerPage, ['*'], 'auth_page')
            ->withQueryString();

        $lastLoginAt = $user->activityLogs()->where('action','login')->latest()->value('created_at');
        $lastLogoutAt = $user->activityLogs()->where('action','logout')->latest()->value('created_at');

        $domainActivityCount = $user->activityLogs()
            ->where(function ($q2) {
                $q2->where('model_type', Item::class)
                   ->orWhereIn('action', ['upload', 'download', 'approval']);
            })
            ->count();

        return view('admin.users.show', compact(
            'user',
            'activityLogs','items',
            'perPageActivities','perPageItems',
            'activitySort','activityDir','itemSort','itemDir',
            'penalties','idleSessions','penaltiesPer','sessionsPer',
            'domainActivityCount',
            'lastLoginAt','lastLogoutAt',
            'authLogs','authPerPage','authSort','authDir'
        ));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('profile_image')) {
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete yourself.');
        }

        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
