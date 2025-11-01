<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Activity Logs') }}
            </h2>
            <a href="{{ route('admin.reports.activity') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                View Report →
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">
                
                <!-- Filters -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form method="GET" action="{{ route('admin.activity-logs.index') }}">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 mb-4">
                            <div>
                                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">User</label>
                                <select name="user_id" id="user_id" 
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">All Users</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="action" class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                                <select name="action" id="action" 
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">All Actions</option>
                                    <option value="login" {{ request('action') == 'login' ? 'selected' : '' }}>Login</option>
                                    <option value="logout" {{ request('action') == 'logout' ? 'selected' : '' }}>Logout</option>
                                    <option value="create" {{ request('action') == 'create' ? 'selected' : '' }}>Create</option>
                                    <option value="update" {{ request('action') == 'update' ? 'selected' : '' }}>Update</option>
                                    <option value="delete" {{ request('action') == 'delete' ? 'selected' : '' }}>Delete</option>
                                    <option value="upload" {{ request('action') == 'upload' ? 'selected' : '' }}>Upload</option>
                                    <option value="download" {{ request('action') == 'download' ? 'selected' : '' }}>Download</option>
                                </select>
                            </div>
                            <div>
                                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                                <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" 
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                                <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" 
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="per_page" class="block text-sm font-medium text-gray-700 mb-2">Entries</label>
                                <select id="per_page" name="per_page" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach([10,25,50,100] as $n)
                                        <option value="{{ $n }}" {{ (int)request('per_page', 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-end space-x-2">
                                <button type="submit" 
                                        class="flex-1 inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                    </svg>
                                    Filter
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.activity-logs.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Reset Filters
                            </a>
                            <a href="{{ route('admin.activity-logs.export', request()->query()) }}" 
                               class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Export CSV
                            </a>
                        </div>
                    </form>
                </div>

                <div x-data="{ tab: 'domain' }" class="space-y-4">
                    <!-- Tabs -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-4 border-b border-gray-200">
                            <div class="flex space-x-2">
                                <button type="button" @click="tab='domain'"
                                        :class="tab==='domain' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'"
                                        class="px-4 py-2 rounded border border-gray-300 text-sm font-medium">
                                    Item Activities
                                </button>
                                <button type="button" @click="tab='system'"
                                        :class="tab==='system' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'"
                                        class="px-4 py-2 rounded border border-gray-300 text-sm font-medium">
                                    Other/System Activities
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Item Activities (Domain) -->
                    <div x-show="tab==='domain'" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    @php($dir = request('direction','desc') === 'asc' ? 'desc' : 'asc')
                                    @php($currentSort = request('sort','created_at'))
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'action', 'direction' => $dir]) }}">Action
                                            <span class="ml-1">{!! $currentSort==='action' ? (request('direction','desc')==='asc' ? '&#9650;' : '&#9660;') : '' !!}</span>
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Device</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => $dir]) }}">Date
                                            <span class="ml-1">{!! $currentSort==='created_at' ? (request('direction','desc')==='asc' ? '&#9650;' : '&#9660;') : '' !!}</span>
                                        </a>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($logs as $log)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ optional($log->user)->name ?? 'System' }}
                                            </div>
                                            @if($log->user)
                                                <div class="text-xs text-gray-500">{{ $log->user->email }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $log->action === 'login' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $log->action === 'logout' ? 'bg-gray-100 text-gray-800' : '' }}
                                                {{ $log->action === 'create' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $log->action === 'update' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $log->action === 'delete' ? 'bg-red-100 text-red-800' : '' }}
                                                {{ !in_array($log->action, ['login', 'logout', 'create', 'update', 'delete']) ? 'bg-purple-100 text-purple-800' : '' }}">
                                                {{ ucfirst($log->action) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $log->description }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $log->ip_address }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $log->getDeviceInfo() }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div>{{ optional($log->created_at)->format('Y-m-d') }}</div>
                                            <div class="text-xs text-gray-400">{{ optional($log->created_at)->format('H:i:s') }}</div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-gray-900">No activity logs found</h3>
                                            <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter criteria.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer controls -->
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6 flex items-center justify-between">
                        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="flex items-center space-x-2">
                            @foreach(request()->except('per_page') as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}" />
                            @endforeach
                            <label for="per_page_bottom" class="text-sm text-gray-600">Entries</label>
                            <select id="per_page_bottom" name="per_page" class="border-gray-300 rounded-md text-sm" onchange="this.form.submit()">
                                @foreach([10,25,50,100] as $n)
                                    <option value="{{ $n }}" {{ (int)request('per_page', 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                                @endforeach
                            </select>
                        </form>
                        <div>
                            {{ $logs->links() }}
                        </div>
                    </div>
                    </div>

                    <!-- System / Other Activities -->
                    <div x-show="tab==='system'" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Other/System Activities</h3>
                        <p class="text-sm text-gray-500">Includes login/logout, file events, idle sessions, and non-item actions.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    @php($dir2 = request('direction','desc') === 'asc' ? 'desc' : 'asc')
                                    @php($currentSort2 = request('sort','created_at'))
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'action', 'direction' => $dir2]) }}">Action
                                            <span class="ml-1">{!! $currentSort2==='action' ? (request('direction','desc')==='asc' ? '&#9650;' : '&#9660;') : '' !!}</span>
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Device</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => $dir2]) }}">Date
                                            <span class="ml-1">{!! $currentSort2==='created_at' ? (request('direction','desc')==='asc' ? '&#9650;' : '&#9660;') : '' !!}</span>
                                        </a>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse(($systemLogs ?? collect()) as $log)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ optional($log->user)->name ?? 'System' }}
                                            </div>
                                            @if($log->user)
                                                <div class="text-xs text-gray-500">{{ $log->user->email }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $log->action === 'login' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $log->action === 'logout' ? 'bg-gray-100 text-gray-800' : '' }}
                                                {{ $log->action === 'create' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $log->action === 'update' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $log->action === 'delete' ? 'bg-red-100 text-red-800' : '' }}
                                                {{ !in_array($log->action, ['login','logout','create','update','delete']) ? 'bg-purple-100 text-purple-800' : '' }}">
                                                {{ ucfirst($log->action) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $log->description }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->ip_address }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->getDeviceInfo() }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div>{{ optional($log->created_at)->format('Y-m-d') }}</div>
                                            <div class="text-xs text-gray-400">{{ optional($log->created_at)->format('H:i:s') }}</div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">No system activities found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6 flex items-center justify-between">
                        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="flex items-center space-x-2">
                            @foreach(request()->except('per_page_system') as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}" />
                            @endforeach
                            <label for="per_page_system" class="text-sm text-gray-600">Entries</label>
                            <select id="per_page_system" name="per_page_system" class="border-gray-300 rounded-md text-sm" onchange="this.form.submit()">
                                @foreach([10,25,50,100] as $n)
                                    <option value="{{ $n }}" {{ (int)request('per_page_system', 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                                @endforeach
                            </select>
                        </form>
                        <div>
                            {{ ($systemLogs ?? null)?->links() }}
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
