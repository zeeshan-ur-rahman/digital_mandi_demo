@extends('layouts.app')
@section('content')
    <section class="container section">
        <div class="section-heading">
            <div><span class="eyebrow">{{ ucfirst($role) }} order management</span>
                <h1>{{ $role === 'farmer' ? 'Incoming orders' : ($role === 'buyer' ? 'My orders' : 'All platform orders') }}</h1>
            </div>
            <a href="{{ route('transactions.index') }}">Transaction history →</a></div>
        <div class="order-stack">@forelse($orders as $order)
                <article class="order-card">
                    <div class="order-header">
                        <div><h2>Order #{{ $order->order_id }}</h2>
                            <p>{{ $order->order_date->format('d M Y, h:i A') }} · @if($role === 'farmer')
                                    Buyer: {{ $order->buyer->full_name }}
                                @elseif($role === 'buyer')
                                    Farmer: {{ $order->items->first()->product->farmerProfile->farm_name }}
                                @endif</p></div>
                        <div>
                            <span class="status {{ $order->status }}">{{ ucfirst($order->status) }}</span><b>Rs. {{ number_format($order->total_price, 0) }}</b>
                        </div>
                    </div>
                    <div class="order-items">@foreach($order->items as $item)
                            <div>
                                <span>{{ $item->product->product_name }}</span><span>{{ $item->quantity }} {{ $item->product->unit }} × Rs. {{ number_format($item->unit_price, 0) }}</span><b>Rs. {{ number_format($item->subtotal, 0) }}</b>
                            </div>
                        @endforeach</div>
                    <div class="order-footer">
                        <span>Payment: {{ strtoupper(str_replace('_', ' ', $order->payment?->method ?? '')) }} · {{ ucfirst($order->payment?->payment_status ?? 'pending') }}</span><span>Deliver to: {{ $order->delivery_address }}</span>
                    </div>
                    <div class="order-actions">@if($role === 'farmer' && in_array($order->status, ['pending','confirmed','shipped']))
                            <form action="{{ route('orders.status', $order) }}" method="POST">@csrf @method('PATCH')
                                <select name="status">@if($order->status === 'pending')
                                        <option value="confirmed">Accept / Confirm</option>
                                        <option value="rejected">Reject order</option>
                                    @elseif($order->status === 'confirmed')
                                        <option value="shipped">Mark as shipped</option>
                                    @else
                                        <option value="delivered">Mark as delivered</option>
                                    @endif</select>
                                <button class="button button-small">Update order</button>
                            </form>
                        @endif
                        @if($role === 'buyer' && $order->status === 'pending')
                            <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Cancel this pending order?')">@csrf @method('PATCH')
                                <button class="button button-light button-small">Cancel order</button>
                            </form>
                        @endif
                        @if($role === 'buyer' && $order->status === 'delivered')
                            @foreach($order->items as $item)
                                <a class="button button-light button-small" href="{{ route('reviews.create', ['order_id' => $order->order_id, 'product_id' => $item->product_id]) }}">Rate {{ $item->product->product_name }}</a>
                            @endforeach
                        @endif</div>
                </article>
            @empty
                <div class="empty-state"><h2>No orders yet.</h2>
                    <p>{{ $role === 'farmer' ? 'New buyer requests will appear here.' : 'Orders placed through the marketplace will appear here.' }}</p>
                </div>
            @endforelse</div>
        <div class="pagination">{{ $orders->links() }}</div>
    </section>
@endsection
