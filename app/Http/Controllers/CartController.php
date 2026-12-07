<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        abort_unless($product->status === 'available' && $product->quantity > 0, 422, 'This product is not currently available.');
        $data = $request->validate(['quantity' => ['required', 'numeric', 'min:0.01']]);
        if ($data['quantity'] > $product->quantity) {
            return back()->withErrors(['quantity' => 'Only '.$product->quantity.' '.$product->unit.' is available.']);
        }

        $cart = session('cart', []);
        $existingIds = array_keys($cart);
        if ($existingIds) {
            $farmerIds = Product::whereIn('product_id', $existingIds)->pluck('farmer_profile_id')->unique();
            if ($farmerIds->isNotEmpty() && (int) $farmerIds->first() !== (int) $product->farmer_profile_id) {
                return back()->withErrors(['cart' => 'For simple farmer order handling, checkout one farmer’s products at a time. Please complete or clear your current cart first.']);
            }
        }

        $cart[$product->product_id] = min(($cart[$product->product_id] ?? 0) + $data['quantity'], $product->quantity);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Product added to your cart.');
    }

    public function index()
    {
        [$items, $total] = $this->items();
        return view('cart.index', compact('items', 'total'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'numeric', 'min:0.01']]);
        $cart = session('cart', []);
        abort_unless(array_key_exists($product->product_id, $cart), 404);

        $cart[$product->product_id] = min($data['quantity'], $product->quantity);
        session(['cart' => $cart]);
        return back()->with('success', 'Cart quantity updated.');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->product_id]);
        session(['cart' => $cart]);
        return back()->with('success', 'Product removed from your cart.');
    }

    public function checkout()
    {
        [$items, $total] = $this->items();
        if (!$items) {
            return redirect()->route('home')->withErrors(['cart' => 'Your cart is empty.']);
        }
        return view('cart.checkout', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $data = $request->validate([
            'delivery_address' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'in:cod,digital_payment'],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
        ]);
        $cart = session('cart', []);
        if (!$cart) {
            return redirect()->route('home')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $order = DB::transaction(function () use ($cart, $data, $request) {
            $products = Product::with('farmerProfile.user')->whereIn('product_id', array_keys($cart))->lockForUpdate()->get()->keyBy('product_id');
            if ($products->count() !== count($cart)) {
                abort(422, 'A product in your cart is no longer available.');
            }

            $farmerIds = $products->pluck('farmer_profile_id')->unique();
            if ($farmerIds->count() !== 1) {
                abort(422, 'Please check out one farmer’s products at a time.');
            }

            $total = 0;
            foreach ($cart as $productId => $quantity) {
                $product = $products[$productId];
                if ($product->status !== 'available' || $quantity > $product->quantity) {
                    abort(422, $product->product_name.' no longer has the requested quantity.');
                }
                $total += $quantity * $product->price;
            }

            $order = Order::create([
                'buyer_id' => $request->user()->user_id,
                'total_price' => $total,
                'delivery_address' => $data['delivery_address'],
                'order_date' => now(),
                'status' => 'pending',
            ]);

            foreach ($cart as $productId => $quantity) {
                $product = $products[$productId];
                $subtotal = $quantity * $product->price;
                OrderItem::create([
                    'order_id' => $order->order_id,
                    'product_id' => $product->product_id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
                $remaining = $product->quantity - $quantity;
                $product->update(['quantity' => $remaining, 'status' => $remaining > 0 ? 'available' : 'unavailable']);
            }

            Payment::create([
                'order_id' => $order->order_id,
                'method' => $data['payment_method'],
                'payment_status' => 'pending',
                'transaction_reference' => $data['transaction_reference'] ?? null,
            ]);

            $farmer = $products->first()->farmerProfile->user;
            Notification::create(['user_id' => $farmer->user_id, 'message' => 'New order #'.$order->order_id.' has been placed for your products.']);
            Notification::create(['user_id' => $request->user()->user_id, 'message' => 'Order #'.$order->order_id.' was placed. Awaiting farmer confirmation.']);

            return $order;
        });

        session()->forget('cart');
        return redirect()->route('orders.index')->with('success', 'Order #'.$order->order_id.' placed successfully.');
    }

    private function items(): array
    {
        $cart = session('cart', []);
        $products = Product::with(['category', 'farmerProfile.user'])->whereIn('product_id', array_keys($cart))->get()->keyBy('product_id');
        $items = [];
        $total = 0;
        foreach ($cart as $productId => $quantity) {
            if (!isset($products[$productId])) {
                continue;
            }
            $product = $products[$productId];
            $subtotal = $quantity * $product->price;
            $items[] = compact('product', 'quantity', 'subtotal');
            $total += $subtotal;
        }
        return [$items, $total];
    }
}
