@extends('layouts.app')
@section('content')
    <section class="container section">
        <div class="section-heading">
            <div><span class="eyebrow">Buyer dashboard</span>
                <h1>Welcome, {{ auth()->user()->full_name }}</h1></div>
            <a class="button" href="{{ route('home') }}">Shop fresh produce</a></div>
        <div class="stat-grid">
            <div class="stat-card">
                <span>Total orders</span><b>{{ $ordersCount }}</b><a href="{{ route('orders.index') }}">View history</a>
            </div>
            <div class="stat-card">
                <span>Delivered orders</span><b>{{ $deliveredCount }}</b><a href="{{ route('orders.index') }}">Track orders</a>
            </div>
            <div class="stat-card">
                <span>Cart items</span><b>{{ $cartCount }}</b><a href="{{ route('cart.index') }}">Open cart</a></div>
            <div class="stat-card">
                <span>Reviews given</span><b>{{ $reviewCount }}</b><a href="{{ route('orders.index') }}">Leave feedback</a>
            </div>
        </div>
        <div class="two-column">
            <section class="panel">
                <div class="panel-heading"><h2>Recent orders</h2><a href="{{ route('orders.index') }}">View all</a>
                </div>@forelse($recentOrders as $order)
                    <div class="list-row">
                        <div><b>Order #{{ $order->order_id }}</b>
                            <p>{{ $order->items->count() }} product(s) · {{ $order->order_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <span class="status {{ $order->status }}">{{ ucfirst($order->status) }}</span><b>Rs. {{ number_format($order->total_price, 0) }}</b>
                        </div>
                    </div>
                @empty
                    <div class="empty-state compact"><p>Your orders will appear here after checkout.</p></div>
                @endforelse</section>
            <aside class="panel light-panel"><h2>Buy local, confidently</h2>
                <p>Use city and freshness filters to find nearby produce. Before checkout, confirm quantity and delivery address.</p>
                <p><a class="button button-small" href="{{ route('products.nearby') }}">Find products near me</a></p>
                <a href="{{ route('messages.index') }}">Ask a farmer a question →</a></aside>
        </div>
    </section>
@endsection
