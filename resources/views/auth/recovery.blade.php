@extends('layouts.app')
@section('content')
<section class="auth-wrap"><div class="auth-card"><span class="eyebrow">Local account recovery</span><h1>Reset your password</h1><p class="muted">For this local project, confirm your registered email and mobile number to set a new password.</p><form method="POST" action="{{ route('password.recover.store') }}">@csrf<label>Email address<input type="email" name="email" required></label><label>Registered mobile number<input name="mobile" required></label><label>New password<input type="password" name="password" required></label><label>Confirm new password<input type="password" name="password_confirmation" required></label><button class="button full" type="submit">Update password</button></form></div></section>
@endsection
