<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @php($me = Auth::user())

            <!-- Analytics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-600">Total Items</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total'] ?? ($items->total() ?? 0) }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-600">With Files</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['with_files'] ?? 0 }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-600">Without Files</p>
                    <p class="text-3xl font-bold text-amber-600 mt-2">{{ $stats['without_files'] ?? 0 }}</p>
                </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-600">Last Added</p>
                    <p class="text-xl font-semibold text-gray-900 mt-2">{{ optional($stats['last_added_at'] ?? null)?->diffForHumans() ?? '—' }}</p>
                </div>
            </div>

            <!-- Items Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">My Items</h3>
                    <a href="{{ route('items.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add Item</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fields</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">File</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach(($items ?? $me->items()->latest()->paginate(10)) as $item)
                                <tr>
                                    <td class="px-6 py-3 text-sm text-gray-700">{{ $item->name }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">{{ $item->field_one }} {{ $item->field_two ? ' / '.$item->field_two : '' }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">
                                        @if($item->file_path)
                                            <a class="text-blue-600 hover:underline" href="{{ asset('storage/'.$item->file_path) }}" target="_blank">{{ $item->original_filename ?? 'View' }}</a>
                                        @else
                                            <span class="text-gray-400">None</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-sm text-gray-700 space-x-2">
                                        <a href="{{ route('items.edit', $item) }}" class="px-3 py-1 bg-gray-800 text-white rounded">Edit</a>
                                        <form action="{{ route('items.destroy', $item) }}" method="post" class="inline" onsubmit="return confirm('Delete this item?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ ($items ?? null)?->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
