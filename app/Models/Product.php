<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'product_id';

    protected $fillable = [
        'farmer_profile_id', 'category_id', 'product_name', 'description', 'price',
        'quantity', 'unit', 'freshness', 'location', 'image_path', 'status',
    ];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'quantity' => 'decimal:2'];
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function farmerProfile()
    {
        return $this->belongsTo(FarmerProfile::class, 'farmer_profile_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'product_id');
    }
}
