<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('farmer_profile_id', auth()->user()->farmerProfile->farmer_profile_id)
            ->latest('product_id')->paginate(12);

        return view('farmer.products.index', compact('products'));
    }

    public function create()
    {
        return view('farmer.products.form', ['product' => new Product(), 'categories' => Category::orderBy('category_name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['farmer_profile_id'] = $request->user()->farmerProfile->farmer_profile_id;
        $data['status'] = $data['quantity'] > 0 ? 'available' : 'unavailable';
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        unset($data['image']);

        Product::create($data);

        return redirect()->route('farmer.products.index')->with('success', 'Product listing created successfully.');
    }

    public function edit(Product $product)
    {
        $this->owns($product);

        return view('farmer.products.form', ['product' => $product, 'categories' => Category::orderBy('category_name')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $this->owns($product);
        $data = $this->validated($request);
        $data['status'] = $data['quantity'] > 0 ? ($product->status === 'blocked' ? 'blocked' : 'available') : 'unavailable';
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        unset($data['image']);
        $product->update($data);

        return redirect()->route('farmer.products.index')->with('success', 'Product listing updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->owns($product);
        if ($product->orderItems()->exists()) {
            $product->update(['status' => 'unavailable']);
            return back()->with('success', 'This product has order history, so it was safely hidden from buyers instead of deleted.');
        }

        $product->delete();
        return back()->with('success', 'Product listing deleted successfully.');
    }

    private function owns(Product $product): void
    {
        abort_unless($product->farmer_profile_id === auth()->user()->farmerProfile?->farmer_profile_id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'product_name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,category_id'],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'freshness' => ['required', 'in:Today Harvested,Fresh,1-2 Days,3+ Days'],
            'location' => ['required', 'string', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
