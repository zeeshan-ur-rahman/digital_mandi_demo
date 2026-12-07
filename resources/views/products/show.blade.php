@extends('layouts.app')
@section('content')
    <section class="container section"><p class="breadcrumb">
            <a href="{{ route('home') }}">Marketplace</a> / {{ $product->category->category_name }} / {{ $product->product_name }}
        </p>
        <div class="product-detail">
            <div class="detail-image">@if($product->image_path)
                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->product_name }}">
                @else
                    <span>🥬</span>
                @endif</div>
            <div><span class="category-tag">{{ $product->category->category_name }}</span>
                <h1>{{ $product->product_name }}</h1>
                <p class="farm-name">By {{ $product->farmerProfile->farm_name }} · {{ $product->farmerProfile->user->full_name }}</p>
                <p class="rating">★ {{ $rating ?: 'New' }}
                    <small>({{ $product->reviews->count() }} review{{ $product->reviews->count() === 1 ? '' : 's' }})</small>
                </p>
                <p class="large-price">Rs. {{ number_format($product->price, 0) }} <small>/ {{ $product->unit }}</small>
                </p>
                <p><span class="status available">{{ $product->quantity }} {{ $product->unit }} available</span>
                    <span class="fresh">● {{ $product->freshness }}</span></p>
                <p>{{ $product->description ?: 'Fresh produce supplied directly by the farm.' }}</p>
                <div class="detail-meta"><span>📍 {{ $product->location }}</span><span>🌱 {{ $product->freshness }}</span><span>🚜 {{ $product->farmerProfile->farm_name }}</span>
                </div>
                @auth
                    @if(auth()->user()->role === 'buyer')
                        <form class="purchase-form" action="{{ route('cart.add', $product) }}" method="POST">@csrf
                            <label>Quantity ({{ $product->unit }})<input type="number" name="quantity" min="0.01" max="{{ $product->quantity }}" step="0.01" value="1" required></label>
                            <button class="button" type="submit">Add to cart</button>
                        </form>
                        <a class="button button-light" href="{{ route('messages.index', ['user' => $product->farmerProfile->user_id]) }}">Chat with farmer</a>
                    @endif
                @else
                    <a class="button" href="{{ route('login') }}">Log in to buy</a>
                @endauth
            </div>
        </div>
        <section class="reviews panel">
            <div class="panel-heading"><h2>Buyer reviews</h2>
                <span class="rating">★ {{ $rating ?: 'No ratings yet' }}</span>
            </div>@forelse($product->reviews as $review)
                <article class="review">
                    <b>{{ $review->buyer->full_name }}</b><span class="rating">{{ str_repeat('★', $review->product_rating) }}</span>
                    <p>{{ $review->comment ?: 'No written comment.' }}</p>
                    <small>{{ $review->created_at->format('d M Y') }}</small></article>
            @empty
                <p class="muted">No reviews yet. Completed buyers can rate this product and its farmer.</p>
            @endforelse</section>
    </section>
@endsection
