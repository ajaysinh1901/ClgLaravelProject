<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hanumant Accessories</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <input type="checkbox" id="menu-toggle" class="menu-toggle" />
            <label for="menu-toggle" class="menu-icon">
                <span></span>
                <span></span>
                <span></span>
            </label>
            <div class="site-title">Hanumant Accessories</div>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('shop') }}">Shop</a></li>
                <li><a href="{{ route('cart') }}">Cart</a></li>
                <li><a href="{{ route('checkout') }}">Checkout</a></li>
                <li><a href="{{ route('about') }}">About Us & Contact</a></li>
            </ul>
        </nav>
    </header>
    <main>
        @yield('content')
        <!-- Admin Login Link -->
        <a href="{{ route('admin.login.page') }}" style="position:fixed;bottom:40px;right:40px;z-index:9999;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);color:#fff;font-size:0.95rem;padding:0.9rem 1.8rem;border-radius:50px;border:none;box-shadow:0 4px 20px rgba(102, 126, 234, 0.4);cursor:pointer;text-decoration:none;font-weight:600;display:flex;align-items:center;gap:8px;transition:all 0.3s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            Admin
        </a>
    </main>
</body>
</html>
