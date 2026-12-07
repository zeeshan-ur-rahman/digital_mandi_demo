@extends('layouts.app')
@section('content')
    <section class="hero container">
        <div class="hero-copy"><span class="eyebrow">Pakistan’s smart agricultural marketplace</span>
            <h1>Fresh produce, directly from local farmers.</h1>
            <p>Compare prices, find nearby farms, and buy with transparency—without middlemen.</p>
            <a class="button" href="#products">Explore fresh products</a></div>
        <div class="hero-art"><span>🥬</span><span>🍅</span><span>🥔</span><b>Farm fresh<br>every day</b></div>
    </section>
    <section class="container section" id="products">
        <div class="section-heading">
            <div><span class="eyebrow">{{ $nearbyCity ? 'Location-based discovery' : 'Marketplace' }}</span>
                <h2>{{ $nearbyCity ? 'Nearby products in '.$nearbyCity : 'Available products' }}</h2></div>
            <p>{{ $products->total() }} local listings</p></div>
        <form class="filter-panel" method="GET" action="{{ route('home') }}">
            <input name="q" value="{{ request('q') }}" placeholder="Search tomatoes, rice, spinach…">
            <select name="category">
                <option value="">All categories</option>@foreach($categories as $category)
                    <option value="{{ $category->category_id }}" @selected((string)request('category') === (string)$category->category_id)>{{ $category->category_name }}</option>
                @endforeach</select>
            <input name="city" value="{{ $nearbyCity ?? request('city', auth()->user()?->city) }}" placeholder="City or location">
            <input name="min_price" value="{{ request('min_price') }}" type="number" min="0" step="0.01" placeholder="Min Rs.">
            <input name="max_price" value="{{ request('max_price') }}" type="number" min="0" step="0.01" placeholder="Max Rs.">
            <select name="freshness">
                <option value="">Any freshness</option>@foreach(['Today Harvested','Fresh','1-2 Days','3+ Days'] as $freshness)
                    <option @selected(request('freshness') === $freshness)>{{ $freshness }}</option>
                @endforeach</select>
            <button class="button" type="submit">Search</button>
            <a class="button button-light" href="{{ route('home') }}">Reset</a>
        </form>
        <div class="product-grid">
            @forelse($products as $product)
                <article class="product-card">
                    <a class="product-image" href="{{ route('products.show', $product) }}">@if($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->product_name }}">
                        @else
                            <span>{{ str_contains(strtolower($product->category->category_name), 'fruit') ? '🍎' : (str_contains(strtolower($product->category->category_name), 'grain') ? '🌾' : '🥬') }}</span>
                        @endif</a>
                    <div class="product-content">
                        <span class="category-tag">{{ $product->category->category_name }}</span>
                        <h3><a href="{{ route('products.show', $product) }}">{{ $product->product_name }}</a></h3>
                        <p class="price">Rs. {{ number_format($product->price, 0) }}
                            <small>/ {{ $product->unit }}</small></p>
                        <p class="muted">{{ $product->farmerProfile->farm_name }} · {{ $product->location }}</p>
                        <div class="product-card-footer">
                            <span class="fresh">● {{ $product->freshness }}</span><a href="{{ route('products.show', $product) }}">View →</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state"><h3>No matching products found.</h3>
                    <p>Try removing a filter or check back after farmers add new listings.</p></div>
            @endforelse
        </div>
        <div class="pagination">{{ $products->links() }}</div>
    </section>
@endsection
