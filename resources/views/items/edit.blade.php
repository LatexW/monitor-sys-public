<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Item') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('items.update', $item) }}" method="post" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" value="{{ old('name', $item->name) }}" class="mt-1 block w-full border-gray-300 rounded" required />
                        @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Field One</label>
                            <input type="text" name="field_one" value="{{ old('field_one', $item->field_one) }}" class="mt-1 block w-full border-gray-300 rounded" />
                            @error('field_one')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Field Two</label>
                            <input type="text" name="field_two" value="{{ old('field_two', $item->field_two) }}" class="mt-1 block w-full border-gray-300 rounded" />
                            @error('field_two')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">File</label>
                        @if($item->file_path)
                            <p class="text-sm mb-2">Current: <a class="text-blue-600 hover:underline" href="{{ asset('storage/'.$item->file_path) }}" target="_blank">{{ $item->original_filename ?? 'View' }}</a></p>
                        @endif
                        <input type="file" name="file" class="mt-1 block w-full" />
                        @error('file')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="4" class="mt-1 block w-full border-gray-300 rounded">{{ old('description', $item->description) }}</textarea>
                        @error('description')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:underline">Back to Dashboard</a>
                        <div class="space-x-2">
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 border rounded text-gray-700">Cancel</a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


