<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'farmer') {
            $profileId = $user->farmerProfile?->farmer_profile_id;
            $orders = Order::with(['buyer', 'items.product'])
                ->whereHas('items.product', fn ($query) => $query->where('farmer_profile_id', $profileId))
                ->latest('order_date')->take(5)->get();

            return view('dashboard.farmer', [
                'productsCount' => Product::where('farmer_profile_id', $profileId)->count(),
                'ordersCount' => Order::whereHas('items.product', fn ($query) => $query->where('farmer_profile_id', $profileId))->count(),
                'pendingCount' => Order::where('status', 'pending')->whereHas('items.product', fn ($query) => $query->where('farmer_profile_id', $profileId))->count(),
                'earnings' => OrderItem::whereHas('product', fn ($query) => $query->where('farmer_profile_id', $profileId))
                    ->whereHas('order', fn ($query) => $query->where('status', 'delivered'))->sum('subtotal'),
                'recentOrders' => $orders,
                'topProducts' => Product::where('farmer_profile_id', $profileId)->withCount('orderItems')->orderByDesc('order_items_count')->take(5)->get(),
            ]);
        }

        return view('dashboard.buyer', [
            'ordersCount' => Order::where('buyer_id', $user->user_id)->count(),
            'deliveredCount' => Order::where('buyer_id', $user->user_id)->where('status', 'delivered')->count(),
            'cartCount' => array_sum(session('cart', [])),
            'recentOrders' => Order::where('buyer_id', $user->user_id)->with('items.product')->latest('order_date')->take(5)->get(),
            'reviewCount' => Review::where('buyer_id', $user->user_id)->count(),
        ]);
    }
}
