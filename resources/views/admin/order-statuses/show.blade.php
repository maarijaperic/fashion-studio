@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                            Admin
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route('admin.order-statuses.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Order Statuses</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $orderStatus->display_name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Status Info -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow-md rounded-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">{{ $orderStatus->display_name }}</h1>
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.order-statuses.edit', $orderStatus) }}" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors duration-200">
                                Edit Status
                            </a>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <!-- Basic Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Name</label>
                                    <p class="text-sm text-gray-900">{{ $orderStatus->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Display Name</label>
                                    <p class="text-sm text-gray-900">{{ $orderStatus->display_name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Color</label>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-4 h-4 rounded-full" style="background-color: {{ $orderStatus->color }};"></div>
                                        <span class="text-sm text-gray-900">{{ $orderStatus->color }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Status</label>
                                    @if($orderStatus->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Inactive
                                        </span>
                                    @endif
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium text-gray-500">Description</label>
                                    <p class="text-sm text-gray-900">{{ $orderStatus->description ?? 'No description provided' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Created</label>
                                    <p class="text-sm text-gray-900">{{ $orderStatus->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Last Updated</label>
                                    <p class="text-sm text-gray-900">{{ $orderStatus->updated_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Orders with this Status -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Orders with this Status</h3>
                            @if($orderStatus->orders->count() > 0)
                                <div class="space-y-3">
                                    @foreach($orderStatus->orders->take(10) as $order)
                                        <div class="border border-gray-200 rounded-lg p-4">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Order #{{ $order->order_number }}</p>
                                                    <p class="text-sm text-gray-500">{{ $order->user->name }} - {{ $order->created_at->format('M d, Y') }}</p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-sm font-medium text-gray-900">${{ number_format($order->total_amount, 2) }}</p>
                                                    <a href="{{ route('admin.orders.show', $order) }}" 
                                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                                        View Order
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if($orderStatus->orders->count() > 10)
                                        <p class="text-sm text-gray-500 text-center">... and {{ $orderStatus->orders->count() - 10 }} more orders</p>
                                    @endif
                                </div>
                            @else
                                <p class="text-gray-500">No orders have this status.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('admin.order-statuses.edit', $orderStatus) }}" 
                           class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors duration-200">
                            Edit Status
                        </a>
                        <a href="{{ route('admin.order-statuses.index') }}" 
                           class="block w-full text-center bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors duration-200">
                            Back to Statuses
                        </a>
                    </div>
                </div>

                <!-- Status Statistics -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Total Orders:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $orderStatus->orders->count() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Recent Orders (30 days):</span>
                            <span class="text-sm font-medium text-gray-900">{{ $orderStatus->orders->where('created_at', '>=', now()->subDays(30))->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
