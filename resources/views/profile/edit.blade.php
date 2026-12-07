@extends('layouts.app')
@section('content')
<section class="container section narrow"><div class="section-heading"><div><span class="eyebrow">Account management</span><h1>Edit profile</h1></div><span class="role-badge">{{ ucfirst($user->role) }}</span></div><div class="panel"><form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="form-grid">@csrf @method('PUT')
<label>Full name<input name="full_name" value="{{ old('full_name', $user->full_name) }}" required></label><label>Email address<input value="{{ $user->email }}" readonly><small>Email cannot be changed after registration.</small></label>
<label>Mobile number<input name="mobile" value="{{ old('mobile', $user->mobile) }}" required></label><label>Profile image<input type="file" accept=".jpg,.jpeg,.png,.webp" name="profile_image"></label>
<label class="span-2">Complete address<textarea name="address" required>{{ old('address', $user->address) }}</textarea></label><label>City<input name="city" value="{{ old('city', $user->city) }}" required></label><label>Province<input name="province" value="{{ old('province', $user->province) }}" required></label>
@if($user->role === 'farmer')<div class="span-2"><h2>Farm information</h2></div><label>Farm name<input name="farm_name" value="{{ old('farm_name', $user->farmerProfile?->farm_name) }}" required></label><label>Primary crop type<input name="crop_type" value="{{ old('crop_type', $user->farmerProfile?->crop_type) }}" required></label><label class="span-2">Farm location<input name="farm_location" value="{{ old('farm_location', $user->farmerProfile?->farm_location) }}" required></label>@endif
<div class="span-2"><button class="button" type="submit">Save profile changes</button></div></form></div></section>
@endsection
