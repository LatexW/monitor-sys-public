<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-2 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">All Settings</h3>
                        <p class="text-sm text-gray-500">Manage application behavior and visibility.</p>
                    </div>
                    <form method="get" class="flex items-center space-x-2">
                        <label class="text-sm text-gray-600">Group</label>
                        <select name="group" class="border-gray-300 rounded">
                            <option value="">All</option>
                            @foreach($groups as $g)
                                <option value="{{ $g }}" {{ ($group === $g) ? 'selected' : '' }}>{{ $g }}</option>
                            @endforeach
                        </select>
                        <button class="px-3 py-2 bg-gray-800 text-white rounded">Filter</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Setting</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Value</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Group</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Public</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($settings as $s)
                                <tr>
                                    <td class="px-6 py-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $meta[$s->key]['label'] ?? str($s->key)->headline() }}</div>
                                        <div class="text-xs text-gray-500">Key: <span class="font-mono">{{ $s->key }}</span></div>
                                        @if(($meta[$s->key]['help'] ?? null) || $s->description)
                                            <div class="text-xs text-gray-500 mt-1">{{ $meta[$s->key]['help'] ?? $s->description }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-sm text-gray-700 truncate max-w-xs" title="{{ $s->value }}">{{ \Illuminate\Support\Str::limit($s->value, 50) }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">{{ $s->value_type }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">{{ $meta[$s->key]['group'] ?? ($s->group ?? '—') }}</td>
                                    <td class="px-6 py-3 text-sm">{!! $s->is_public ? '<span class="px-2 py-0.5 text-xs rounded bg-green-100 text-green-700">Yes</span>' : '<span class="px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-600">No</span>' !!}</td>
                                    <td class="px-6 py-3 text-right">
                                        <a href="{{ route('admin.settings.edit', $s) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $settings->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


