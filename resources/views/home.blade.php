@extends('layouts.app')

@section('content')

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-4">Welcome to Fashion Studio</h1>
                <p class="text-xl mb-8">Discover the latest collections from talented designers</p>
                <a href="{{ route('collections.index') }}" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
                    Browse Collections
                </a>
            </div>
        </div>
    </div>

    <!-- Featured Collections -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold text-center mb-12">Featured Collections</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($collections ?? [] as $collection)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    @if($collection->cover_image)
                        <img src="{{ $collection->cover_image }}" alt="{{ $collection->name }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-500">No Image</span>
                        </div>
                    @endif
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">{{ $collection->name }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($collection->description, 100) }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">By {{ $collection->designer ? $collection->designer->name : 'Unknown Designer' }}</span>
                            <a href="{{ route('collections.show', $collection) }}" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">
                                View Collection
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">No collections available at the moment.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Fashion Studio. All rights reserved.</p>
            </div>
        </div>
    </footer>
@endsection
