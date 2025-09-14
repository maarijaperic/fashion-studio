@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('collections.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        Collections
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $collection->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Collection Info -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                @if($collection->cover_image)
                    <img src="{{ $collection->cover_image }}" 
                         alt="{{ $collection->name }}" 
                         class="w-full h-64 object-cover rounded-lg mb-6">
                @endif
                
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $collection->name }}</h1>
                <p class="text-gray-600 mb-4">{{ $collection->description }}</p>
                
                <div class="space-y-2 mb-6">
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Designer:</span>
                        <span class="text-sm text-gray-900">{{ $collection->designer ? $collection->designer->name : 'Unknown Designer' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Season:</span>
                        <span class="text-sm text-gray-900">{{ $collection->season }} {{ $collection->year }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Products:</span>
                        <span class="text-sm text-gray-900">{{ $collection->products->count() }} items</span>
                    </div>
                </div>
                
                <a href="{{ route('collections.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition-colors duration-200">
                    ← Back to Collections
                </a>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="lg:col-span-2">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Products in this Collection</h2>
            
            @if($collection->products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($collection->products as $product)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                            @if($product->images)
                                @php
                                    $images = json_decode($product->images, true);
                                    $firstImage = $images[0] ?? null;
                                @endphp
                                @if($firstImage)
                                    <img src="{{ $firstImage }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                        <span class="text-gray-500">No Image</span>
                                    </div>
                                @endif
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500">No Image</span>
                                </div>
                            @endif
                            
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $product->name }}</h3>
                                <p class="text-gray-600 text-sm mb-3">{{ Str::limit($product->description, 80) }}</p>
                                
                                <div class="flex items-center justify-between">
                                    <div class="text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</div>
                                    
                                    @if($product->is_available && $product->stock_quantity > 0)
                                        <a href="{{ route('products.show', $product) }}" 
                                           class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition-colors duration-200">
                                            View Details
                                        </a>
                                    @else
                                        <span class="inline-flex items-center px-3 py-2 bg-gray-300 text-gray-500 text-sm font-medium rounded-md">
                                            Out of Stock
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-gray-400 mb-4">
                        <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Products Available</h3>
                    <p class="text-gray-500">This collection doesn't have any products yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
