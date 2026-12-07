<?php

namespace App\Http\Controllers;

use App\Models\FarmerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()->load('farmerProfile')]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'mobile' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'farm_name' => [$user->role === 'farmer' ? 'required' : 'nullable', 'nullable', 'string', 'max:150'],
            'farm_location' => [$user->role === 'farmer' ? 'required' : 'nullable', 'nullable', 'string', 'max:255'],
            'crop_type' => [$user->role === 'farmer' ? 'required' : 'nullable', 'nullable', 'string', 'max:100'],
        ]);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $user->update(collect($data)->only(['full_name', 'mobile', 'address', 'city', 'province', 'profile_image'])->filter(fn ($value, $key) => $key !== 'profile_image' || $value)->all());

        if ($user->role === 'farmer') {
            FarmerProfile::updateOrCreate(['user_id' => $user->user_id], collect($data)->only(['farm_name', 'farm_location', 'crop_type'])->all());
        }

        return back()->with('success', 'Your profile has been updated successfully.');
    }
}
