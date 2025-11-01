<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition-shadow">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Total Users</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUsers }}</p>
                            </div>
                            <div class="bg-indigo-100 rounded-full p-3">
                                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition-shadow">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Active Users (5m)</p>
                                <p class="text-3xl font-bold text-green-600 mt-2">{{ $activeUsers }}</p>
                            </div>
                            <div class="bg-green-100 rounded-full p-3">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition-shadow">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Total Activities</p>
                                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalActivities }}</p>
                            </div>
                            <div class="bg-blue-100 rounded-full p-3">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition-shadow">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Penalties</p>
                                <p class="text-3xl font-bold text-red-600 mt-2">{{ $totalPenalties }}</p>
                            </div>
                            <div class="bg-red-100 rounded-full p-3">
                                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart and Sessions -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
					<div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
						<h3 class="text-lg font-semibold text-gray-800 mb-4">Activity (last 7 days)</h3>
						<div id="chart" class="w-full h-72 relative select-none"></div>
					</div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Idle Sessions</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                <span class="text-sm font-medium text-gray-700">Active</span>
                                <span class="text-xl font-bold text-yellow-600">{{ $activeIdleSessions }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                <span class="text-sm font-medium text-gray-700">Logged Out</span>
                                <span class="text-xl font-bold text-red-600">{{ $logoutSessions }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                <span class="text-sm font-medium text-gray-700">Today Activities</span>
                                <span class="text-xl font-bold text-blue-600">{{ $todayActivities }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities and Penalties -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Recent Activities</h3>
                            <a href="{{ route('admin.activity-logs.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium">View all →</a>
                        </div>
                        <div class="divide-y divide-gray-200">
                            @forelse($recentActivities as $a)
                                <div class="py-3 flex items-start justify-between hover:bg-gray-50 px-2 rounded">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ ucfirst($a->action) }}
                                            </span>
                                            <span class="ml-2">{{ $a->description ?? '' }}</span>
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">{{ optional($a->user)->name ?? 'System' }}</p>
                                    </div>
                                    <span class="text-xs text-gray-500 ml-2 flex-shrink-0">{{ optional($a->created_at)->diffForHumans() }}</span>
                                </div>
                            @empty
                                <div class="py-8 text-center text-sm text-gray-500">No recent activity.</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Recent Penalties</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            @forelse($recentPenalties as $p)
                                <div class="py-3 flex items-start justify-between hover:bg-gray-50 px-2 rounded">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900">{{ $p->reason }}</p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ optional($p->user)->name ?? 'Unknown' }} • Penalty #{{ $p->penalty_count }}
                                        </p>
                                    </div>
                                    <span class="text-xs text-gray-500 ml-2 flex-shrink-0">{{ optional($p->penalty_date)->format('M d') }}</span>
                                </div>
                            @empty
                                <div class="py-8 text-center text-sm text-gray-500">No recent penalties.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            
            </div>
        </div>
    </div>

<script>
	document.addEventListener('DOMContentLoaded', function () {
		const labels = @json($chartLabels);
		const counts = @json($chartCounts);
		const chart = document.getElementById('chart');
		chart.innerHTML = '';

		const allZero = counts.every(function (c) { return c === 0; });
		if (allZero) {
			const empty = document.createElement('div');
			empty.className = 'w-full h-full flex items-center justify-center text-sm text-gray-500 bg-gray-50 rounded';
			empty.textContent = 'No activity in the last 7 days';
			chart.appendChild(empty);
			return;
		}

		// Dimensions
		const width = chart.clientWidth;
		const height = chart.clientHeight;
		const margin = { top: 10, right: 16, bottom: 40, left: 40 };
		const innerW = Math.max(100, width - margin.left - margin.right);
		const innerH = Math.max(100, height - margin.top - margin.bottom);

		// SVG Root
		const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
		svg.setAttribute('width', String(width));
		svg.setAttribute('height', String(height));
		svg.classList.add('w-full', 'h-full');

		// Gradients
		const defs = document.createElementNS('http://www.w3.org/2000/svg', 'defs');
		const grad = document.createElementNS('http://www.w3.org/2000/svg', 'linearGradient');
		grad.setAttribute('id', 'barGradient');
		grad.setAttribute('x1', '0'); grad.setAttribute('y1', '0');
		grad.setAttribute('x2', '0'); grad.setAttribute('y2', '1');
		const stop1 = document.createElementNS('http://www.w3.org/2000/svg', 'stop');
		stop1.setAttribute('offset', '0%'); stop1.setAttribute('stop-color', '#6366F1'); stop1.setAttribute('stop-opacity', '0.95');
		const stop2 = document.createElementNS('http://www.w3.org/2000/svg', 'stop');
		stop2.setAttribute('offset', '100%'); stop2.setAttribute('stop-color', '#818CF8'); stop2.setAttribute('stop-opacity', '0.75');
		grad.appendChild(stop1); grad.appendChild(stop2); defs.appendChild(grad); svg.appendChild(defs);

		// Group container
		const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
		g.setAttribute('transform', `translate(${margin.left},${margin.top})`);
		svg.appendChild(g);

		// Scales
		const maxVal = Math.max.apply(null, counts);
		const yScale = function (v) { return innerH - (v / maxVal) * innerH; };
		const xBand = function (i) { return i * (innerW / counts.length); };
		const bandWidth = (innerW / counts.length) * 0.6; // 60% width bars

		// Gridlines and axes
		const yTicks = 4;
		for (let t = 0; t <= yTicks; t++) {
			const val = Math.round((maxVal / yTicks) * t);
			const y = yScale(val);
			const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
			line.setAttribute('x1', '0'); line.setAttribute('x2', String(innerW));
			line.setAttribute('y1', String(y)); line.setAttribute('y2', String(y));
			line.setAttribute('stroke', '#E5E7EB'); line.setAttribute('stroke-width', '1');
			g.appendChild(line);
			const lab = document.createElementNS('http://www.w3.org/2000/svg', 'text');
			lab.setAttribute('x', '-8'); lab.setAttribute('y', String(y + 4));
			lab.setAttribute('text-anchor', 'end'); lab.setAttribute('class', 'fill-gray-500');
			lab.setAttribute('font-size', '10'); lab.textContent = String(val);
			g.appendChild(lab);
		}

		// Tooltip
		const tip = document.createElement('div');
		tip.className = 'absolute z-10 px-2 py-1 text-xs rounded bg-gray-900 text-white pointer-events-none opacity-0 transition-opacity duration-150';
		chart.appendChild(tip);

		// Bars
		counts.forEach(function (c, i) {
			const h = innerH - yScale(c);
			const x = Math.round(xBand(i) + (innerW / counts.length - bandWidth) / 2);
			const y = Math.round(yScale(c));

			const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
			rect.setAttribute('x', String(x));
			rect.setAttribute('y', String(y));
			rect.setAttribute('width', String(Math.max(2, bandWidth)));
			rect.setAttribute('height', String(Math.max(2, h)));
			rect.setAttribute('rx', '4');
			rect.setAttribute('fill', 'url(#barGradient)');
			rect.addEventListener('mousemove', function (ev) {
				tip.textContent = (new Date(labels[i])).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) + ' • ' + c + ' activities';
				tip.style.left = (ev.offsetX + 10) + 'px';
				tip.style.top = (ev.offsetY - 10) + 'px';
				tip.style.opacity = '1';
			});
			rect.addEventListener('mouseleave', function () { tip.style.opacity = '0'; });
			g.appendChild(rect);

			// X labels (rotated for readability)
			const txt = document.createElementNS('http://www.w3.org/2000/svg', 'text');
			txt.setAttribute('x', String(x + bandWidth / 2));
			txt.setAttribute('y', String(innerH + 28));
			txt.setAttribute('text-anchor', 'end');
			txt.setAttribute('class', 'fill-gray-600');
			txt.setAttribute('font-size', '10');
			txt.setAttribute('transform', `rotate(-35 ${x + bandWidth / 2} ${innerH + 28})`);
			const d = new Date(labels[i]);
			txt.textContent = isNaN(d.getTime()) ? labels[i] : d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
			g.appendChild(txt);
		});

		chart.appendChild(svg);
	});
</script>
</x-app-layout>
