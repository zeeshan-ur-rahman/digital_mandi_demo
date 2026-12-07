<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    public function test_a_farmer_can_register_with_a_profile(): void
    {
        $response = $this->post(route('register.store'), [
            'full_name' => 'Ali Khan',
            'email' => 'ali@example.test',
            'mobile' => '03001234567',
            'password' => 'SecurePass1',
            'password_confirmation' => 'SecurePass1',
            'address' => 'Village 10, Main Road',
            'city' => 'Multan',
            'province' => 'Punjab',
            'role' => 'farmer',
            'farm_name' => 'Ali Fresh Farms',
            'farm_location' => 'Multan, Punjab',
            'crop_type' => 'Mangoes',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'ali@example.test',
            'role' => 'farmer',
            'account_status' => 'active',
        ]);
        $this->assertDatabaseHas('farmer_profiles', [
            'farm_name' => 'Ali Fresh Farms',
            'crop_type' => 'Mangoes',
        ]);

        $user = User::where('email', 'ali@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('SecurePass1', $user->password_hash));
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_user_can_update_profile_details_without_changing_email(): void
    {
        $user = User::factory()->create([
            'role' => 'farmer',
            'email' => 'farmer@example.test',
        ]);
        $user->farmerProfile()->create([
            'farm_name' => 'Old Farm',
            'farm_location' => 'Old Location',
            'crop_type' => 'Wheat',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'full_name' => 'Updated Farmer',
            'mobile' => '03007654321',
            'address' => 'New Address',
            'city' => 'Faisalabad',
            'province' => 'Punjab',
            'farm_name' => 'New Farm',
            'farm_location' => 'New Location',
            'crop_type' => 'Rice',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'user_id' => $user->user_id,
            'email' => 'farmer@example.test',
            'full_name' => 'Updated Farmer',
            'city' => 'Faisalabad',
        ]);
        $this->assertDatabaseHas('farmer_profiles', [
            'user_id' => $user->user_id,
            'farm_name' => 'New Farm',
            'crop_type' => 'Rice',
        ]);
    }
}
