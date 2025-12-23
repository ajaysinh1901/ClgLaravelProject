@extends('layouts.app')

@section('content')
@if(session('success'))
    <script>
        window.onload = function() {
            alert("{{ session('success') }}");
        }
    </script>
@endif
<section class="about-contact-container">
    <div class="about-info">
        <h1>About Us</h1>
        <p>Best Mobile Accessories at Affordable Prices. We offer a wide range of quality products to enhance your mobile experience. Customer satisfaction is our top priority!</p>
        <h2>Store Details</h2>
        <p><strong>Address:</strong> TNTC Tower Nikol</p>
        <p><strong>Phone:</strong> 8200920999</p>
        <p><strong>Email:</strong> ajaysinh@gmail.com</p>
    </div>
    <div class="contact-section">
        <h2>Contact Us</h2>
        <form class="contact-form" method="POST" action="{{ route('contact.send') }}">
            @csrf
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4" required></textarea>
            <button type="submit">Send Message</button>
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
