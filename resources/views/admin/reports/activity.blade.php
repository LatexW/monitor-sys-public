<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Activity Report') }}
            </h2>
            <a href="{{ route('admin.reports.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm">
                ← Back to Reports
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Date Filter -->
            <div class="bg-white rounded-lg shadow p-6">
                <form method="GET" action="{{ route('admin.reports.activity') }}">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                            <input type="date" name="start_date" value="{{ $startDate }}" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                            <input type="date" name="end_date" value="{{ $endDate }}" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150">
                                Generate Report
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Summary Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Summary</h3>
                <div class="text-center">
                    <p class="text-4xl font-bold text-indigo-600">{{ number_format($totalActivities) }}</p>
                    <p class="text-gray-600 mt-2">Total Activities</p>
                    <p class="text-sm text-gray-500 mt-1">From {{ $startDate }} to {{ $endDate }}</p>
                </div>
            </div>

            <!-- Activities by Action -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Activities by Action</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Count</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Percentage</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($activitiesByAction as $activity)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ ucfirst($activity->action) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($activity->count) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $totalActivities > 0 ? number_format(($activity->count / $totalActivities) * 100, 2) : 0 }}%
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No activities found for the selected period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top 10 Most Active Users -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 10 Most Active Users</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activities</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($activitiesByUser as $userActivity)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ optional($userActivity->user)->name ?? 'System' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ number_format($userActivity->count) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No user activities found for the selected period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex items-center justify-end">
                    <form method="GET" class="flex items-center space-x-2">
                        @foreach(request()->except('limit') as $k=>$v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}" />
                        @endforeach
                        <label for="limit" class="text-sm text-gray-600">Entries</label>
                        <select id="limit" name="limit" class="border-gray-300 rounded-md text-sm" onchange="this.form.submit()">
                            @foreach([10,25,50,100] as $n)
                                <option value="{{ $n }}" {{ (int)request('limit', $limit ?? 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            <!-- Daily Activity Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Activity Timeline</h3>
                <div id="activity-chart" class="h-64"></div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const data = @json($activitiesByDay);
            const chartEl = document.getElementById('activity-chart');
            
            if (data.length === 0) {
                chartEl.innerHTML = '<div class="flex items-center justify-center h-full text-gray-500">No data available</div>';
                return;
            }

            const max = Math.max(...data.map(d => d.count), 1);
            const wrapper = document.createElement('div');
            wrapper.className = 'flex items-end justify-around h-full px-4 gap-2';

            data.forEach(item => {
                const col = document.createElement('div');
                col.className = 'flex flex-col items-center flex-1';
                
                const bar = document.createElement('div');
                const height = Math.round((item.count / max) * 100);
                bar.className = 'bg-indigo-500 w-full rounded-t hover:bg-indigo-600 transition';
                bar.style.height = height + '%';
                bar.title = `${item.date}: ${item.count} activities`;
                
                const label = document.createElement('span');
                label.className = 'text-xs text-gray-600 mt-2';
                label.textContent = new Date(item.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                
                col.appendChild(bar);
                col.appendChild(label);
                wrapper.appendChild(col);
            });

            chartEl.appendChild(wrapper);
        });
    </script>
</x-app-layout>

