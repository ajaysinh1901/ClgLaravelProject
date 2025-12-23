@extends('layouts.app')

@section('content')
@if(session('success'))
    <script>
        window.onload = function() {
            alert("{{ session('success') }}");
        }
    </script>
@endif
<section class="checkout-container">
    <form class="checkout-form" method="POST" action="{{ route('order.place') }}">
        @csrf
        <h2>Billing & Shipping</h2>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" required value="{{ old('name') }}">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" required value="{{ old('address') }}">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="{{ old('email') }}">
        <div class="payment-summary-column">
            <div class="payment-method-box" style="margin-top:2.5rem;">
                <h2>Payment Method</h2>
                <select id="payment" name="payment" required>
                    <option value="">Select Payment Method</option>
                    <option value="cod">Cash on Delivery</option>
                    <option value="card">Credit/Debit Card</option>
                    <option value="upi">UPI</option>
                </select>
            </div>
            <div class="order-summary" style="margin-top:2rem;">
                <h2>Order Summary</h2>
                <p>Subtotal: ₹{{ number_format($subtotal, 2) }}</p>
                <p>Total: ₹{{ number_format($total, 2) }}</p>
                <button type="submit" class="checkout-btn">Place Order</button>
            </div>
        </div>
    </form>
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
