<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User Details') }}: {{ $user->name }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 focus:bg-yellow-700 transition ease-in-out duration-150">
                    Edit User
                </a>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition ease-in-out duration-150">
                    Back to Users
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- User Info Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">User Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-center space-x-4">
                        @if($user->profile_image)
                            <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile" class="h-20 w-20 rounded-full object-cover">
                        @else
                            <div class="h-20 w-20 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-2xl font-bold">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <p class="text-xl font-bold text-gray-900">{{ $user->name }}</p>
                            <p class="text-gray-600">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Role:</span>
                            <span class="font-semibold px-2 py-1 rounded text-xs {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="font-semibold {{ $user->is_active ? 'text-green-600' : 'text-red-600' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Joined:</span>
                            <span class="font-semibold">{{ $user->created_at->format('Y-m-d H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Last Activity:</span>
                            <span class="font-semibold">{{ optional($user->last_activity_at)->diffForHumans() ?? 'Never' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Last Login:</span>
                            <span class="font-semibold">{{ optional($lastLoginAt)->format('Y-m-d H:i') ?? 'Never' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Last Logout:</span>
                            <span class="font-semibold">{{ optional($lastLogoutAt)->format('Y-m-d H:i') ?? 'Never' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-sm text-gray-600">Domain Activities</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $domainActivityCount ?? 0 }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-sm text-gray-600">Items Created</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $user->items->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-sm text-gray-600">Penalties</p>
                    <p class="text-3xl font-bold text-red-600 mt-2">{{ $user->penalties->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-sm text-gray-600">Idle Sessions</p>
                    <p class="text-3xl font-bold text-amber-600 mt-2">{{ $user->idleSessions->count() }}</p>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
                    @php($adir = request('activity_direction','desc')==='asc'?'desc':'asc')
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @php($acurrent = request('activity_sort','created_at'))
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['activity_sort'=>'action','activity_direction'=>$adir]) }}">Action
                                        <span class="ml-1">{!! $acurrent==='action' ? (request('activity_direction','desc')==='asc'?'&#9650;':'&#9660;') : '' !!}</span>
                                    </a>
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['activity_sort'=>'created_at','activity_direction'=>$adir]) }}">Date
                                        <span class="ml-1">{!! $acurrent==='created_at' ? (request('activity_direction','desc')==='asc'?'&#9650;':'&#9660;') : '' !!}</span>
                                    </a>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse(($activityLogs ?? collect()) as $log)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ ucfirst($log->action) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $log->description }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->ip_address }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ optional($log->created_at)->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No activity logs found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex items-center justify-between">
                    <form method="GET" class="flex items-center space-x-2">
                        @foreach(request()->except('per_page_activities') as $k=>$v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}" />
                        @endforeach
                        <label for="per_page_activities" class="text-sm text-gray-600">Entries</label>
                        <select id="per_page_activities" name="per_page_activities" class="border-gray-300 rounded-md text-sm" onchange="this.form.submit()">
                            @foreach([10,25,50,100] as $n)
                                <option value="{{ $n }}" {{ (int)request('per_page_activities', $perPageActivities ?? 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </form>
                    <div>
                        {{ ($activityLogs ?? null)?->links() }}
                    </div>
                </div>
            </div>

            <!-- Penalties -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Penalties</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Count</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Idle Session</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @php($row=($penalties?->firstItem() ?? 1))
                            @forelse(($penalties ?? collect()) as $penalty)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $row++ }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#{{ $penalty->penalty_count }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $penalty->description }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ optional($penalty->penalty_date)->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ optional($penalty->created_at)->format('H:i:s') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $penalty->idle_session_id ? ('#'.$penalty->idle_session_id) : '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No penalties found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex items-center justify-between">
                    <form method="GET" class="flex items-center space-x-2">
                        @foreach(request()->except('per_page_penalties') as $k=>$v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}" />
                        @endforeach
                        <label for="per_page_penalties" class="text-sm text-gray-600">Entries</label>
                        <select id="per_page_penalties" name="per_page_penalties" class="border-gray-300 rounded-md text-sm" onchange="this.form.submit()">
                            @foreach([10,25,50,100] as $n)
                                <option value="{{ $n }}" {{ (int)request('per_page_penalties', $penaltiesPer ?? 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </form>
                    <div>
                        {{ ($penalties ?? null)?->links() }}
                    </div>
                </div>
            </div>

            <!-- Idle Sessions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Idle Sessions</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Warning Level</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Started At</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @php($srow=($idleSessions?->firstItem() ?? 1))
                            @forelse(($idleSessions ?? collect()) as $session)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $srow++ }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $session->getWarningLabel() }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        @php($secs = (int)($session->duration_seconds ?? 0))
                                        {{ $secs >= 60 ? number_format($secs / 60, 1) . ' min' : $secs . ' s' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ optional($session->idle_started_at)->format('Y-m-d H:i:s') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $session->is_active ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $session->is_active ? 'Active' : 'Closed' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No idle sessions found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex items-center justify-between">
                    <form method="GET" class="flex items-center space-x-2">
                        @foreach(request()->except('per_page_sessions') as $k=>$v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}" />
                        @endforeach
                        <label for="per_page_sessions" class="text-sm text-gray-600">Entries</label>
                        <select id="per_page_sessions" name="per_page_sessions" class="border-gray-300 rounded-md text-sm" onchange="this.form.submit()">
                            @foreach([10,25,50,100] as $n)
                                <option value="{{ $n }}" {{ (int)request('per_page_sessions', $sessionsPer ?? 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </form>
                    <div>
                        {{ ($idleSessions ?? null)?->links() }}
                    </div>
                </div>
            </div>

            <!-- Auth Sessions (Login/Logout) -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Auth Sessions</h3>
                    @php($adir2 = request('auth_direction','desc')==='asc'?'desc':'asc')
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @php($acur2 = request('auth_sort','created_at'))
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['auth_sort'=>'action','auth_direction'=>$adir2]) }}">Action
                                        <span class="ml-1">{!! $acur2==='action' ? (request('auth_direction','desc')==='asc'?'&#9650;':'&#9660;') : '' !!}</span>
                                    </a>
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Device</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['auth_sort'=>'created_at','auth_direction'=>$adir2]) }}">Date
                                        <span class="ml-1">{!! $acur2==='created_at' ? (request('auth_direction','desc')==='asc'?'&#9650;':'&#9660;') : '' !!}</span>
                                    </a>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse(($authLogs ?? collect()) as $log)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $log->action==='login' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($log->action) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->ip_address }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->getDeviceInfo() }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ optional($log->created_at)->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">No auth sessions found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex items-center justify-between">
                    <form method="GET" class="flex items-center space-x-2">
                        @foreach(request()->except('per_page_auth') as $k=>$v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}" />
                        @endforeach
                        <label for="per_page_auth" class="text-sm text-gray-600">Entries</label>
                        <select id="per_page_auth" name="per_page_auth" class="border-gray-300 rounded-md text-sm" onchange="this.form.submit()">
                            @foreach([10,25,50,100] as $n)
                                <option value="{{ $n }}" {{ (int)request('per_page_auth', $authPerPage ?? 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </form>
                    <div>
                        {{ ($authLogs ?? null)?->links() }}
                    </div>
                </div>
            </div>

            <!-- User Items -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">User Items</h3>
                    @php($idir = request('item_direction','desc')==='asc'?'desc':'asc')
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @php($icurrent = request('item_sort','created_at'))
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['item_sort'=>'name','item_direction'=>$idir]) }}">Name
                                        <span class="ml-1">{!! $icurrent==='name' ? (request('item_direction','desc')==='asc'?'&#9650;':'&#9660;') : '' !!}</span>
                                    </a>
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fields</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">File</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['item_sort'=>'created_at','item_direction'=>$idir]) }}">Created
                                        <span class="ml-1">{!! $icurrent==='created_at' ? (request('item_direction','desc')==='asc'?'&#9650;':'&#9660;') : '' !!}</span>
                                    </a>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse(($items ?? collect()) as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $item->field_one }} {{ $item->field_two ? ' / ' . $item->field_two : '' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        @if($item->file_path)
                                            <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="text-indigo-600 hover:underline">{{ $item->original_filename ?? 'View' }}</a>
                                        @else
                                            <span class="text-gray-400">None</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ optional($item->created_at)->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No items found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex items-center justify-between">
                    <form method="GET" class="flex items-center space-x-2">
                        @foreach(request()->except('per_page_items') as $k=>$v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}" />
                        @endforeach
                        <label for="per_page_items" class="text-sm text-gray-600">Entries</label>
                        <select id="per_page_items" name="per_page_items" class="border-gray-300 rounded-md text-sm" onchange="this.form.submit()">
                            @foreach([10,25,50,100] as $n)
                                <option value="{{ $n }}" {{ (int)request('per_page_items', $perPageItems ?? 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </form>
                    <div>
                        {{ ($items ?? null)?->links() }}
                    </div>
                </div>
            </div>

            <!-- Files section removed per requirements -->

        </div>
    </div>
</x-app-layout>

