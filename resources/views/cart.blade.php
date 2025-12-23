@extends('layouts.app')

@section('content')
<section class="cart-container">
    <div class="shop-header">
        <h1>Your Cart</h1>
    </div>
    <div class="cart-items">
        @forelse($cartItems as $item)
            <div class="cart-item">
                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">
                <div class="cart-item-info">
                    <h3>{{ $item->product->name }}</h3>
                    <p class="price">₹{{ $item->product->price }}</p>
                    <div class="quantity">
                        <form method="POST" action="{{ route('cart.update', $item->id) }}" style="display:inline-block;">
                            @csrf
                            <label>Qty:</label>
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="10">
                            <button type="submit" style="background:#007bff;color:#fff;border:none;padding:0.5rem 1.2rem;border-radius:12px;font-weight:bold;box-shadow:0 2px 8px rgba(0,0,0,0.08);cursor:pointer;transition:background 0.2s;">Update</button>
                        </form>
                        <form method="POST" action="{{ route('cart.remove', $item->id) }}" style="display:inline-block; margin-left:10px;">
                            @csrf
                            <button type="submit" style="background:#dc3545;color:#fff;border:none;padding:0.5rem 1rem;border-radius:12px;">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>Your cart is empty.</p>
        @endforelse
    </div>
    <div class="cart-total">
        <h2>Order Summary</h2>
        @php
            $subtotal = $cartItems->sum(function($item) {
                return $item->product->price * $item->quantity;
            });
        @endphp
        <p>Subtotal: ₹{{ $subtotal }}</p>
        <p>Total: ₹{{ $subtotal }}</p>
        <a href="{{ route('checkout') }}" class="checkout-btn">Proceed to Checkout</a>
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
