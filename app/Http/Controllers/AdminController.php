<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Designer;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'orders' => Order::count(),
            'products' => Product::count(),
            'collections' => Collection::count(),
            'designers' => Designer::count(),
        ];

        $recentOrders = Order::with(['user', 'status'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $orderStatuses = OrderStatus::withCount('orders')->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'orderStatuses'));
    }
}
