@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="hero-content">
        <h1 class="headline">Upgrade Your Mobile Experience</h1>
        <p class="subtext">Premium accessories for every phone. Shop the latest cases, chargers, headphones, and smartwatches.</p>
        <a href="{{ route('shop') }}" class="cta-btn">Shop Now</a>
    </div>
</section>
<section class="categories">
    <h2>Featured Categories</h2>
    <div class="category-grid">
        <article class="category-card">
            <img src="https://down-ph.img.susercontent.com/file/fb29a0e0b975cd4c54996ef8ddb23f33" alt="Cases">
            <h3>Cases</h3>
        </article>
        <article class="category-card">
            <img src="https://images-na.ssl-images-amazon.com/images/I/61DMGqWEK8L._AC_SL1500_.jpg" alt="Chargers">
            <h3>Chargers</h3>
        </article>
        <article class="category-card">
            <img src="https://th.bing.com/th/id/R.39cb49ab4ea2eb02314d7b06045231f4?rik=YQWBlkKvsgRASA&riu=http%3a%2f%2fwww.bhphotovideo.com%2fimages%2fimages2500x2500%2fbeats_by_dr_dre_900_00198_01_studio_wireless_headphones_matte_1016367.jpg&ehk=jy4Ciak0lwr2C%2b%2fPoOyghunDvLftN6AbzeYem2b4aIc%3d&risl=&pid=ImgRaw&r=0" alt="Headphones">
            <h3>Headphones</h3>
        </article>
        <article class="category-card">
            <img src="https://m.media-amazon.com/images/I/61Iw0g8zYYL._UF1000,1000_QL80_.jpg" alt="Smartwatches">
            <h3>Smartwatches</h3>
        </article>
        <article class="category-card">
            <img src="https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=400&q=80" alt="Speakers">
            <h3>Speakers</h3>
        </article>
        <article class="category-card">
            <img src="https://images-na.ssl-images-amazon.com/images/I/61mEjaQTPQL._AC_SL1500_.jpg" alt="Power Banks">
            <h3>Power Banks</h3>
        </article>
        <article class="category-card">
            <img src="https://m.media-amazon.com/images/I/61m3uBWV+eL._AC_SL1500_.jpg" alt="Car Accessories">
            <h3>Car Accessories</h3>
        </article>
        <article class="category-card">
            <img src="https://m.media-amazon.com/images/I/7116ylntT-L._SL1500_.jpg" alt="Cables">
            <h3>Cables</h3>
        </article>
    </div>
</section>
<section class="featured-products">
    <h2>Featured Products</h2>
    <div class="products-grid">
        <article class="product-card">
            <img src="https://m.media-amazon.com/images/I/61TgfQgeG4L._AC_SL1500_.jpg" alt="Wireless Earbuds">
            <h3>Wireless Earbuds</h3>
            <p class="price">₹1,499</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
        <article class="product-card">
            <img src="https://m.media-amazon.com/images/I/51-kjpF6RPL._AC_SX679_.jpg" alt="Fast Charger">
            <h3>Fast Charger</h3>
            <p class="price">₹799</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
        <article class="product-card">
            <img src="https://cdn.pixabay.com/photo/2016/12/09/11/33/smartphone-1894723_1280.jpg" alt="Protective Case">
            <h3>Protective Case</h3>
            <p class="price">₹499</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
        <article class="product-card">
            <img src="https://images-na.ssl-images-amazon.com/images/I/615XvGy0XZL._AC_SL1500_.jpg" alt="Smartwatch">
            <h3>Smartwatch</h3>
            <p class="price">₹2,999</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
        <article class="product-card">
            <img src="https://m.media-amazon.com/images/I/81dJA2VmHgL._AC_SL1500_.jpg" alt="Bluetooth Speaker">
            <h3>Bluetooth Speaker</h3>
            <p class="price">₹1,299</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
        <article class="product-card">
            <img src="https://m.media-amazon.com/images/I/51j2cysenoL._AC_SL1500_.jpg" alt="Power Bank">
            <h3>Power Bank</h3>
            <p class="price">₹1,099</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
        <article class="product-card">
            <img src="https://m.media-amazon.com/images/I/71J8c2lLv-L._AC_SL1500_.jpg" alt="Screen Protector">
            <h3>Screen Protector</h3>
            <p class="price">₹199</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
        <article class="product-card">
            <img src="https://m.media-amazon.com/images/I/71M9apv7YeL._AC_SL1500_.jpg" alt="Car Mount">
            <h3>Car Mount</h3>
            <p class="price">₹399</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
        <article class="product-card">
            <img src="https://images-na.ssl-images-amazon.com/images/I/61v8NwTPXPL._SL1200_.jpg" alt="USB Cable">
            <h3>USB Cable</h3>
            <p class="price">₹149</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
        <article class="product-card">
            <img src="https://images-na.ssl-images-amazon.com/images/I/61i4Tp-XIeL._AC_SL1500_.jpg" alt="Mobile Stand">
            <h3>Mobile Stand</h3>
            <p class="price">₹249</p>
            <a href="{{ route('shop') }}" class="shop-btn">Shop Now</a>
        </article>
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
