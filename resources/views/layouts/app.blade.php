<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Digital Mandi' }}</title>
    <link rel="stylesheet" href="{{ asset('css/digital-mandi.css') }}">
</head>

<body>
    @php($currentUser = auth()->user())
    <header class="site-header">
        <div class="container header-content">
            <a class="brand" href="{{ route('home') }}"><img class="brand-mark" src="{{ asset('logo.jpg') }}" alt=""><span>Digital Mandi<small>Fresh
                        farm to market</small></span></a>
            <button class="menu-toggle" type="button" onclick="document.body.classList.toggle('nav-open')">☰</button>
            <nav class="main-nav">
                <a href="{{ route('home') }}">Marketplace</a>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    @if ($currentUser->role === 'farmer')
                        <a href="{{ route('farmer.products.index') }}">My Products</a>
                        <a href="{{ route('farmer.products.create') }}">Add Product</a>
                    @elseif($currentUser->role === 'buyer')
                        <a href="{{ route('cart.index') }}">Cart <span
                                class="count">{{ array_sum(session('cart', [])) }}</span></a>
                        <a href="{{ route('products.nearby') }}">Nearby products</a>
                    @endif
                    @if ($currentUser->role !== 'admin')
                        <a href="{{ route('messages.index') }}">Messages</a>
                    @endif
                    <a href="{{ route('notifications.index') }}" title="Notifications">Alerts <span
                            class="count">{{ $notificationCount }}</span></a>
                    <details class="account-menu">
                        <summary>{{ $currentUser->full_name }}</summary>
                        <div>
                            <a href="{{ route('profile.edit') }}">My Profile</a>
                            <a href="{{ route('orders.index') }}">Orders</a>
                            <a href="{{ route('transactions.index') }}">Transactions</a>
                            @if ($currentUser->role !== 'admin')
                                <a href="{{ route('complaints.index') }}">Support & Complaints</a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Log
                                    out</button></form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    <a class="button button-small" href="{{ route('register') }}">Join Digital Mandi</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page-shell">
        <div class="container">
            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert error"><strong>Please correct the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">Digital Mandi · A local Laravel and MySQL agricultural marketplace prototype.</div>
    </footer>
    <script>
        document.querySelectorAll('[data-role-toggle]').forEach(function(field) {
            field.addEventListener('change', function() {
                document.querySelectorAll('.farmer-only').forEach(function(node) {
                    node.classList.toggle('is-hidden', field.value !== 'farmer');
                });
            });
        });
    </script>
</body>

</html>
