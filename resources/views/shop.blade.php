@extends('layouts.app')

@section('content')
<section class="shop">
    <h1>Shop Mobile Accessories</h1>
    <div class="products-grid">
        @foreach($products as $product)
            <div class="product-card">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                <h3>{{ $product->name }}</h3>
                <p class="price">₹{{ $product->price }}</p>
                <form method="POST" action="{{ route('cart.add', $product->id) }}">
                    @csrf
                    <button type="submit" class="cart-btn attractive-btn">🛒 Add to Cart</button>
                </form>
            </div>
        @endforeach
    </div>
</section>
<footer>
    <div class="footer-links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('shop') }}">Shop</a>
        <a href="{{ route('cart') }}">Cart</a>
        <a href="{{ route('checkout') }}">Checkout</a>
        <a href="{{ route('about') }}">About Us & Contact</a>
    </div>
    <div class="footer-credit">
        Developed by Ajaysinh Parmar
    </div>
</footer>
@endsection
