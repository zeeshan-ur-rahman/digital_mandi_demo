<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class PageSmokeTest extends TestCase
{
    public function test_public_farmer_buyer_and_admin_pages_render(): void
    {
        $farmer = User::factory()->create(['role' => 'farmer']);
        $farmerProfile = $farmer->farmerProfile()->create([
            'farm_name' => 'Green Fields Farm',
            'farm_location' => 'Lahore',
            'crop_type' => 'Vegetables',
        ]);
        $buyer = User::factory()->create(['role' => 'buyer', 'city' => 'Lahore']);
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['category_name' => 'Vegetables']);
        $product = Product::create([
            'farmer_profile_id' => $farmerProfile->farmer_profile_id,
            'category_id' => $category->category_id,
            'product_name' => 'Fresh Tomatoes',
            'price' => 150,
            'quantity' => 20,
            'unit' => 'kg',
            'freshness' => 'Fresh',
            'location' => 'Lahore',
            'status' => 'available',
        ]);

        $this->get('/')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/recover-password')->assertOk();
        $this->get(route('products.show', $product))->assertOk();

        $this->actingAs($farmer);
        foreach (['/dashboard', '/profile', '/farmer/products', '/farmer/products/create', '/orders', '/transactions', '/messages', '/notifications', '/complaints'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->actingAs($buyer);
        foreach (['/dashboard', '/profile', '/nearby-products', '/cart', '/orders', '/transactions', '/messages', '/notifications', '/complaints'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->actingAs($admin);
        $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        foreach (['/admin', '/profile', '/orders', '/transactions', '/notifications'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
