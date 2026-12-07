@extends('layouts.app')
@section('content')
<section class="auth-wrap wide"><div class="auth-card"><span class="eyebrow">Start trading directly</span><h1>Create your account</h1><form method="POST" action="{{ route('register.store') }}" class="form-grid">@csrf
    <label>Full name<input name="full_name" value="{{ old('full_name') }}" required></label><label>Email address<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Mobile number<input name="mobile" value="{{ old('mobile') }}" required></label><label>User role<select name="role" data-role-toggle required><option value="buyer" @selected(old('role') === 'buyer')>Buyer</option><option value="farmer" @selected(old('role') === 'farmer')>Farmer</option></select></label>
    <label class="span-2">Complete address<textarea name="address" required>{{ old('address') }}</textarea></label><label>City<input name="city" value="{{ old('city') }}" required></label><label>Province<input name="province" value="{{ old('province') }}" required></label>
    <label>Password<input type="password" name="password" required><small>At least 8 characters, with upper-case, lower-case, and a number.</small></label><label>Confirm password<input type="password" name="password_confirmation" required></label>
    <div class="span-2 farmer-only {{ old('role') === 'farmer' ? '' : 'is-hidden' }}"><h3>Farm information</h3><div class="form-grid"><label>Farm name<input name="farm_name" value="{{ old('farm_name') }}"></label><label>Primary crop type<input name="crop_type" value="{{ old('crop_type') }}"></label><label class="span-2">Farm location<input name="farm_location" value="{{ old('farm_location') }}"></label></div></div>
    <div class="span-2"><button class="button" type="submit">Create my account</button><p class="muted">Already registered? <a href="{{ route('login') }}">Log in</a></p></div>
</form></div></section>
@endsection
