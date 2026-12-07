<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $primaryKey = 'review_id';

    public $timestamps = false;

    const CREATED_AT = 'created_at';

    protected $fillable = ['buyer_id', 'seller_id', 'product_id', 'order_id', 'product_rating', 'seller_rating', 'comment'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
