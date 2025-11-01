<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $meta['label'] ?? str($setting->key)->headline() }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4 text-sm text-gray-600">
                    @if(($meta['help'] ?? null) || $setting->description)
                        <p>{{ $meta['help'] ?? $setting->description }}</p>
                    @endif
                    <p class="mt-1 text-xs text-gray-500">Key: <span class="font-mono">{{ $setting->key }}</span></p>
                </div>

                <form action="{{ route('admin.settings.update', $setting) }}" method="post" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Key</label>
                        <input type="text" value="{{ $setting->key }}" class="mt-1 block w-full border-gray-300 rounded bg-gray-100" disabled />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Value Type</label>
                            <select name="value_type" class="mt-1 block w-full border-gray-300 rounded">
                                @php($preferred = $meta['type'] ?? null)
                                @foreach(['string','integer','boolean','json'] as $t)
                                    <option value="{{ $t }}" {{ ($preferred ? $preferred === $t : $setting->value_type === $t) ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                                @endforeach
                            </select>
                            @error('value_type')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="flex items-end">
                            <label class="inline-flex items-center space-x-2">
                                <input type="checkbox" name="is_public" value="1" {{ $setting->is_public ? 'checked' : '' }} class="rounded" />
                                <span class="text-sm text-gray-700">Public</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Value</label>
                        <div x-data="{ type: '{{ $meta['type'] ?? $setting->value_type }}' }">
                            <template x-if="type === 'boolean'">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="value_boolean" class="sr-only peer" {{ $setting->value && filter_var($setting->value, FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:bg-indigo-600 transition"></div>
                                    <span class="ms-3 text-sm text-gray-700">Enabled</span>
                                </label>
                            </template>
                            <template x-if="type === 'string' || type === 'integer'">
                                <div class="flex items-center space-x-2">
                                    <input type="number" step="any" :inputmode="type === 'integer' ? 'numeric' : 'text'" name="value" value="{{ old('value', $setting->value) }}" class="mt-1 block w-full border-gray-300 rounded" />
                                    @if(($meta['unit'] ?? null))
                                        <span class="text-sm text-gray-500">{{ $meta['unit'] }}</span>
                                    @endif
                                </div>
                            </template>
                            <template x-if="type === 'json'">
                                <textarea name="value" rows="6" class="mt-1 block w-full border-gray-300 rounded font-mono">{{ old('value', $setting->value) }}</textarea>
                            </template>
                        </div>
                        @error('value')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded">{{ old('description', $setting->description) }}</textarea>
                        @error('description')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.settings.index') }}" class="text-gray-600 hover:underline">Back</a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


