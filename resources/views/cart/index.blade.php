<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cart - {{ config('app.name', 'Fashion Studio') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-gray-900">
                        Fashion Studio
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('collections.index') }}" class="text-gray-700 hover:text-gray-900">Collections</a>
                    <a href="{{ route('cart.index') }}" class="text-blue-600 font-semibold">Cart</a>
                    @auth
                        <span class="text-gray-700">Welcome, {{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-gray-900">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(empty($cartItems))
            <div class="text-center py-12">
                <div class="text-gray-500 text-lg mb-4">Your cart is empty</div>
                <a href="{{ route('collections.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    Continue Shopping
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="p-6">
                            <h2 class="text-xl font-semibold mb-4">Cart Items</h2>
                            @foreach($cartItems as $item)
                                <div class="flex items-center space-x-4 py-4 border-b border-gray-200 last:border-b-0">
                                    <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                        @if($item['product']->images && count($item['product']->images) > 0)
                                            <img src="{{ $item['product']->images[0] }}" alt="{{ $item['product']->name }}" class="w-full h-full object-cover rounded-lg">
                                        @else
                                            <span class="text-gray-500 text-sm">No Image</span>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-semibold">{{ $item['product']->name }}</h3>
                                        <p class="text-gray-600 text-sm">{{ $item['product']->collection->name }}</p>
                                        <p class="text-gray-600 text-sm">By {{ $item['product']->collection->designer->name }}</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="flex items-center space-x-2">
                                                @csrf
                                                @method('PUT')
                                                <label for="quantity-{{ $item['product']->id }}" class="text-sm">Qty:</label>
                                                <input type="number" 
                                                       id="quantity-{{ $item['product']->id }}" 
                                                       name="quantity" 
                                                       value="{{ $item['quantity'] }}" 
                                                       min="1" 
                                                       max="{{ $item['product']->stock_quantity }}"
                                                       class="w-16 px-2 py-1 border border-gray-300 rounded text-sm">
                                                <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">Update</button>
                                            </form>
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            ${{ number_format($item['unit_price'], 2) }} each
                                        </div>
                                        <div class="font-semibold">
                                            ${{ number_format($item['total_price'], 2) }}
                                        </div>
                                    </div>
                                    <div>
                                        <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold mb-4">Order Summary</h2>
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between">
                                <span>Subtotal:</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Shipping:</span>
                                <span>$0.00</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Tax:</span>
                                <span>$0.00</span>
                            </div>
                            <hr class="my-2">
                            <div class="flex justify-between font-semibold text-lg">
                                <span>Total:</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                        
                        @auth
                            <a href="{{ route('orders.create') }}" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 text-center block mb-4">
                                Proceed to Checkout
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 text-center block mb-4">
                                Login to Checkout
                            </a>
                        @endauth
                        
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-gray-600 text-white py-2 rounded-lg hover:bg-gray-700">
                                Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</body>
</html>

