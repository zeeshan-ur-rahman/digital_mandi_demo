<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Vegetables', 'Fruits', 'Grains & Pulses', 'Dairy Products', 'Herbs & Spices', 'Organic Products'] as $name) {
            Category::firstOrCreate(['category_name' => $name]);
        }

        User::updateOrCreate(['email' => 'admin@digitalmandi.local'], [
            'full_name' => 'Digital Mandi Administrator',
            'password_hash' => Hash::make('Admin@123'),
            'mobile' => '03000000000',
            'address' => 'Digital Mandi Office',
            'city' => 'Lahore',
            'province' => 'Punjab',
            'role' => 'admin',
            'account_status' => 'active',
        ]);
    }
}
