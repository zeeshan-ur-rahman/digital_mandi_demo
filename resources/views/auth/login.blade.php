@extends('layouts.app')
@section('content')
    <section class="auth-wrap">
        <div class="auth-card"><span class="eyebrow">Welcome back</span>
            <h1>Log in to Digital Mandi</h1>
            <p class="muted">Access your farmer, buyer, or administrator dashboard.</p>
            <form method="POST" action="{{ route('login.store') }}">@csrf
                <label>Email address<input type="email" name="email" value="{{ old('email') }}" required autofocus></label><label>Password<input type="password" name="password" required></label><label class="check"><input type="checkbox" name="remember" value="1"> Keep me logged in</label>
                <button class="button full" type="submit">Log in</button>
            </form>
            <p><a href="{{ route('password.recover') }}">Forgot password?</a></p>
            <p class="muted">New here? <a href="{{ route('register') }}">Create an account</a></p></div>
    </section>
@endsection
