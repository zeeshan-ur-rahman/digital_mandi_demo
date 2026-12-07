<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmerProfile extends Model
{
    protected $primaryKey = 'farmer_profile_id';

    protected $fillable = ['user_id', 'farm_name', 'farm_location', 'crop_type'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'farmer_profile_id');
    }
}
