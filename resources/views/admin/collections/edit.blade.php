@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Edit Collection</h1>
            <p class="text-gray-600 mt-2">Update collection information.</p>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <form method="POST" action="{{ route('admin.collections.update', $collection) }}">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Collection Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Collection Name *
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $collection->name) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                               required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description *
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                                  required>{{ old('description', $collection->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Designer -->
                    <div>
                        <label for="designer_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Designer *
                        </label>
                        <select id="designer_id" 
                                name="designer_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('designer_id') border-red-500 @enderror"
                                required>
                            <option value="">Select a designer</option>
                            @foreach($designers as $designer)
                                <option value="{{ $designer->id }}" {{ old('designer_id', $collection->designer_id) == $designer->id ? 'selected' : '' }}>
                                    {{ $designer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('designer_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Season and Year -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="season" class="block text-sm font-medium text-gray-700 mb-2">
                                Season *
                            </label>
                            <select id="season" 
                                    name="season"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('season') border-red-500 @enderror"
                                    required>
                                <option value="">Select season</option>
                                <option value="Jesen" {{ old('season', $collection->season) == 'Jesen' ? 'selected' : '' }}>Jesen</option>
                                <option value="Zima" {{ old('season', $collection->season) == 'Zima' ? 'selected' : '' }}>Zima</option>
                                <option value="Proleće" {{ old('season', $collection->season) == 'Proleće' ? 'selected' : '' }}>Proleće</option>
                                <option value="Leto" {{ old('season', $collection->season) == 'Leto' ? 'selected' : '' }}>Leto</option>
                            </select>
                            @error('season')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="year" class="block text-sm font-medium text-gray-700 mb-2">
                                Year *
                            </label>
                            <input type="number" 
                                   id="year" 
                                   name="year" 
                                   value="{{ old('year', $collection->year) }}"
                                   min="2020"
                                   max="2030"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('year') border-red-500 @enderror"
                                   required>
                            @error('year')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Theme -->
                    <div>
                        <label for="theme" class="block text-sm font-medium text-gray-700 mb-2">
                            Theme
                        </label>
                        <input type="text" 
                               id="theme" 
                               name="theme" 
                               value="{{ old('theme', $collection->theme) }}"
                               placeholder="e.g., Topli tonovi i udobnost"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('theme') border-red-500 @enderror">
                        @error('theme')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cover Image URL -->
                    <div>
                        <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-2">
                            Cover Image URL
                        </label>
                        <input type="url" 
                               id="cover_image" 
                               name="cover_image" 
                               value="{{ old('cover_image', $collection->cover_image) }}"
                               placeholder="https://example.com/image.jpg"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('cover_image') border-red-500 @enderror">
                        @error('cover_image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Launch Date -->
                    <div>
                        <label for="launch_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Launch Date
                        </label>
                        <input type="date" 
                               id="launch_date" 
                               name="launch_date" 
                               value="{{ old('launch_date', $collection->launch_date ? $collection->launch_date->format('Y-m-d') : '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('launch_date') border-red-500 @enderror">
                        @error('launch_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Published Status -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" 
                                   name="is_published" 
                                   value="1"
                                   {{ old('is_published', $collection->is_published) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Publish this collection</span>
                        </label>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 mt-8">
                    <a href="{{ route('admin.collections.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-200">
                        Update Collection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
