@extends('layouts.app')
@section('content')
    <section class="container section">
        <div class="section-heading">
            <div><span class="eyebrow">Farmer dashboard · {{ auth()->user()->farmerProfile->farm_name }}</span>
                <h1>Good day, {{ auth()->user()->full_name }}</h1></div>
            <a class="button" href="{{ route('farmer.products.create') }}">+ Add product</a></div>
        <div class="stat-grid">
            <div class="stat-card">
                <span>Active listings</span><b>{{ $productsCount }}</b><a href="{{ route('farmer.products.index') }}">Manage products</a>
            </div>
            <div class="stat-card">
                <span>Incoming orders</span><b>{{ $ordersCount }}</b><a href="{{ route('orders.index') }}">Manage orders</a>
            </div>
            <div class="stat-card">
                <span>Pending requests</span><b>{{ $pendingCount }}</b><a href="{{ route('orders.index') }}">Review now</a>
            </div>
            <div class="stat-card">
                <span>Delivered earnings</span><b>Rs. {{ number_format($earnings, 0) }}</b><a href="{{ route('transactions.index') }}">Transactions</a>
            </div>
        </div>
        <div class="two-column">
            <section class="panel">
                <div class="panel-heading"><h2>Recent orders</h2><a href="{{ route('orders.index') }}">View all</a>
                </div>@forelse($recentOrders as $order)
                    <div class="list-row">
                        <div><b>Order #{{ $order->order_id }}</b>
                            <p>{{ $order->buyer->full_name }} · {{ $order->items->count() }} item(s)</p></div>
                        <div>
                            <span class="status {{ $order->status }}">{{ ucfirst($order->status) }}</span><b>Rs. {{ number_format($order->total_price, 0) }}</b>
                        </div>
                    </div>
                @empty
                    <div class="empty-state compact"><p>New buyer orders will appear here.</p></div>
                @endforelse</section>
            <section class="panel">
                <div class="panel-heading"><h2>Top products</h2>
                    <a href="{{ route('farmer.products.index') }}">Manage</a></div>@forelse($topProducts as $product)
                    <div class="list-row">
                        <div><b>{{ $product->product_name }}</b>
                            <p>{{ $product->quantity }} {{ $product->unit }} available</p></div>
                        <b>{{ $product->order_items_count }} sold orders</b></div>
                @empty
                    <div class="empty-state compact"><p>Add your first product listing to start selling.</p></div>
                @endforelse</section>
        </div>
    </section>
@endsection
