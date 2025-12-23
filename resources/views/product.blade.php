@extends('layouts.app')

@section('content')
<section class="product-details">
    <div class="product-image">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
    </div>
    <div class="product-info">
        <h1>{{ $product->name }}</h1>
        <p class="desc">{{ $product->description }}</p>
        <p class="price">₹{{ $product->price }}</p>
        <form method="POST" action="{{ route('cart.add', $product->id) }}">
            @csrf
            <button type="submit" class="cart-btn">Add to Cart</button>
        </form>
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
