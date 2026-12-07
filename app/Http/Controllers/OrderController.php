<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Order::with(['buyer', 'items.product.farmerProfile.user', 'payment'])->latest('order_date');

        if ($user->role === 'buyer') {
            $query->where('buyer_id', $user->user_id);
        } elseif ($user->role === 'farmer') {
            $query->whereHas('items.product', fn ($product) => $product->where('farmer_profile_id', $user->farmerProfile->farmer_profile_id));
        }

        return view('orders.index', ['orders' => $query->paginate(12), 'role' => $user->role]);
    }

    public function transactions(Request $request)
    {
        $user = $request->user();
        $query = Payment::with(['order.buyer', 'order.items.product.farmerProfile.user'])->latest('payment_id');

        if ($user->role === 'buyer') {
            $query->whereHas('order', fn ($order) => $order->where('buyer_id', $user->user_id));
        } elseif ($user->role === 'farmer') {
            $query->whereHas('order.items.product', fn ($product) => $product->where('farmer_profile_id', $user->farmerProfile->farmer_profile_id));
        }

        return view('orders.transactions', ['payments' => $query->paginate(12)]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($request->user()->role === 'farmer', 403);
        $order->load('items.product.farmerProfile.user', 'buyer', 'payment');
        abort_unless($order->items->every(fn ($item) => $item->product->farmer_profile_id === $request->user()->farmerProfile->farmer_profile_id), 403);

        $data = $request->validate(['status' => ['required', 'in:confirmed,rejected,shipped,delivered']]);
        $allowed = match ($order->status) {
            'pending' => ['confirmed', 'rejected'],
            'confirmed' => ['shipped'],
            'shipped' => ['delivered'],
            default => [],
        };
        if (!in_array($data['status'], $allowed, true)) {
            return back()->withErrors(['status' => 'This order cannot move from '.ucfirst($order->status).' to '.ucfirst($data['status']).'.']);
        }

        DB::transaction(function () use ($order, $data): void {
            $order->update(['status' => $data['status']]);
            if ($data['status'] === 'delivered' && $order->payment) {
                $order->payment->update(['payment_status' => 'paid']);
            }
            Notification::create([
                'user_id' => $order->buyer_id,
                'message' => 'Order #'.$order->order_id.' is now '.ucfirst($data['status']).'.',
            ]);
        });

        return back()->with('success', 'Order status updated to '.ucfirst($data['status']).'.');
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($request->user()->role === 'buyer' && $order->buyer_id === $request->user()->user_id, 403);
        if ($order->status !== 'pending') {
            return back()->withErrors(['order' => 'Only pending orders can be cancelled.']);
        }

        DB::transaction(function () use ($order, $request): void {
            $order->load('items.product.farmerProfile.user', 'payment');
            foreach ($order->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                $product->update(['quantity' => $product->quantity + $item->quantity, 'status' => 'available']);
            }
            $order->update(['status' => 'cancelled']);
            $order->payment?->update(['payment_status' => 'failed']);
            Notification::create(['user_id' => $order->items->first()->product->farmerProfile->user_id, 'message' => 'Buyer cancelled order #'.$order->order_id.'.']);
            Notification::create(['user_id' => $request->user()->user_id, 'message' => 'Order #'.$order->order_id.' has been cancelled.']);
        });

        return back()->with('success', 'Order cancelled and stock returned to the farmer.');
    }
}
