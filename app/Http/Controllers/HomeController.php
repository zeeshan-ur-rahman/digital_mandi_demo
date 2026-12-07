<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        return $this->listing($request);
    }

    public function nearby(Request $request)
    {
        return $this->listing($request, $request->user()->city);
    }

    private function listing(Request $request, ?string $nearbyCity = null)
    {
        $city = $nearbyCity ?? $request->input('city');
        $products = Product::query()
            ->with(['category', 'farmerProfile.user'])
            ->where('status', 'available')
            ->when($request->filled('q'), fn ($query) => $query->where('product_name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($city, fn ($query) => $query->where('location', 'like', '%'.$city.'%'))
            ->when($request->filled('min_price'), fn ($query) => $query->where('price', '>=', $request->input('min_price')))
            ->when($request->filled('max_price'), fn ($query) => $query->where('price', '<=', $request->input('max_price')))
            ->when($request->filled('freshness'), fn ($query) => $query->where('freshness', $request->input('freshness')))
            ->latest('product_id')
            ->paginate(12)
            ->withQueryString();

        return view('home', [
            'products' => $products,
            'categories' => Category::orderBy('category_name')->get(),
            'nearbyCity' => $nearbyCity,
        ]);
    }

    public function show(Product $product)
    {
        $user = auth()->user();
        $ownsProduct = $user && $user->role === 'farmer' && $product->farmerProfile?->user_id === $user->user_id;

        abort_unless($product->status === 'available' || $ownsProduct || $user?->role === 'admin', 404);

        $product->load(['category', 'farmerProfile.user', 'reviews.buyer']);
        $rating = round((float) $product->reviews->avg('product_rating'), 1);

        return view('products.show', compact('product', 'rating'));
    }
}
