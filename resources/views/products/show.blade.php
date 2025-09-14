@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('collections.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Collections</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('collections.show', $product->collection) }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">{{ $product->collection->name }}</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $product->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Product Images -->
        <div class="space-y-4">
            @if($product->images)
                @php
                    $images = json_decode($product->images, true);
                @endphp
                @if(count($images) > 0)
                    <!-- Main Image -->
                    <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden">
                        <img src="{{ $images[0] }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover"
                             id="mainImage">
                    </div>
                    
                    <!-- Thumbnail Images -->
                    @if(count($images) > 1)
                        <div class="grid grid-cols-4 gap-2">
                            @foreach($images as $index => $image)
                                <button onclick="changeMainImage('{{ $image }}')" 
                                        class="aspect-square bg-gray-100 rounded-lg overflow-hidden border-2 border-transparent hover:border-gray-300 transition-colors">
                                    <img src="{{ $image }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="aspect-square bg-gray-200 rounded-lg flex items-center justify-center">
                        <span class="text-gray-500 text-lg">No Image Available</span>
                    </div>
                @endif
            @else
                <div class="aspect-square bg-gray-200 rounded-lg flex items-center justify-center">
                    <span class="text-gray-500 text-lg">No Image Available</span>
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="space-y-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                <p class="text-2xl font-semibold text-gray-900 mb-4">${{ number_format($product->price, 2) }}</p>
                <p class="text-gray-600 text-lg leading-relaxed">{{ $product->description }}</p>
            </div>

            <!-- Product Information -->
            <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Details</h3>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500">SKU:</span>
                        <p class="text-sm text-gray-900">{{ $product->sku }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Category:</span>
                        <p class="text-sm text-gray-900">{{ $product->category }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Size:</span>
                        <p class="text-sm text-gray-900">{{ $product->size ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Color:</span>
                        <p class="text-sm text-gray-900">{{ $product->color ?? 'N/A' }}</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-sm font-medium text-gray-500">Material:</span>
                        <p class="text-sm text-gray-900">{{ $product->material ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- Collection Information -->
            <div class="bg-blue-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">From Collection</h3>
                <p class="text-blue-600 font-medium">{{ $product->collection->name }}</p>
                <p class="text-sm text-gray-600">By {{ $product->collection->designer ? $product->collection->designer->name : 'Unknown Designer' }}</p>
            </div>

            <!-- Stock Status -->
            <div class="space-y-4">
                @if($product->is_available && $product->stock_quantity > 0)
                    <div class="flex items-center space-x-2 text-green-600">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">In Stock ({{ $product->stock_quantity }} available)</span>
                    </div>
                    
                    <div class="flex space-x-4">
                        <button class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-200">
                            Add to Cart
                        </button>
                        <button class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors duration-200">
                            Add to Wishlist
                        </button>
                    </div>
                @else
                    <div class="flex items-center space-x-2 text-red-600">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">Out of Stock</span>
                    </div>
                    
                    <button class="w-full bg-gray-300 text-gray-500 px-6 py-3 rounded-lg font-semibold cursor-not-allowed">
                        Currently Unavailable
                    </button>
                @endif
            </div>

            <!-- Back to Collection -->
            <div class="pt-4 border-t border-gray-200">
                <a href="{{ route('collections.show', $product->collection) }}" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to {{ $product->collection->name }}
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function changeMainImage(imageSrc) {
    document.getElementById('mainImage').src = imageSrc;
}
</script>
@endsection
