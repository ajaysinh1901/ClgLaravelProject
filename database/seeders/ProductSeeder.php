<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Earbuds',
                'description' => 'Experience true wireless freedom with crystal clear sound and long battery life. Perfect for music, calls, and workouts.',
                'price' => 1499,
                'image_url' => 'https://pisces.bbystatic.com/image2/BestBuy_US/images/products/6532/6532920_sd.jpg',
            ],
            [
                'name' => 'Fast Charger',
                'description' => 'Type-C Fast Charging for all compatible devices.',
                'price' => 799,
                'image_url' => 'https://i5.walmartimages.com/seo/Type-C-Charger-Fast-Charging-2-Pack-USB-Android-Phone-Wall-Block-6ft-Charge-Cable-Cord-Samsung-Galaxy-S8-S9-S10-Plus-Active-S10e-S20-S21-Ultra-Plus-N_a153e14e-9bd2-45fc-af86-d132604d4d37.fba560929638596756d6135355e72e5f.jpeg',
            ],
            [
                'name' => 'Protective Case',
                'description' => 'Durable and stylish case for your smartphone.',
                'price' => 499,
                'image_url' => 'https://i5.walmartimages.com/asr/017e95e1-bf94-4b3c-a6d3-1ebc84353b88.1e4b8683b2f6404960a68f40a6fa318a.jpeg',
            ],
            [
                'name' => 'Smartwatch',
                'description' => 'Track your fitness and notifications with this smartwatch.',
                'price' => 2999,
                'image_url' => 'https://m.media-amazon.com/images/I/61ftG19NACL._AC_SL1500_.jpg',
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable waterproof Bluetooth speaker with extra bass.',
                'price' => 1299,
                'image_url' => 'https://i5.walmartimages.com/seo/Sony-Waterproof-Bluetooth-Speakers-Portable-Wireless-Speaker-with-Extra-Bass-Blue_f1303137-a109-437e-9e72-db3567cb9043.8a1780f484e84f6c2084d7b2bb934b8f.jpeg',
            ],
            [
                'name' => 'Power Bank',
                'description' => 'High-capacity portable power bank.',
                'price' => 1099,
                'image_url' => 'https://m.media-amazon.com/images/I/818DCgdibrL._AC_.jpg',
            ],
            [
                'name' => 'Screen Protector',
                'description' => 'Tempered glass screen protector for smartphones.',
                'price' => 199,
                'image_url' => 'https://m.media-amazon.com/images/I/71J8c2lLv-L._AC_SL1500_.jpg',
            ],
            [
                'name' => 'Car Mount',
                'description' => 'Universal car mount for mobile devices.',
                'price' => 399,
                'image_url' => 'https://www.mnc4wheels.com/images/stories/virtuemart/product/01_55029OR_web.jpg',
            ],
            [
                'name' => 'USB Cable',
                'description' => 'High-speed USB cable for charging and data transfer.',
                'price' => 149,
                'image_url' => 'https://images-na.ssl-images-amazon.com/images/I/61v8NwTPXPL._SL1200_.jpg',
            ],
            [
                'name' => 'Mobile Stand',
                'description' => 'Adjustable mobile stand for desk use.',
                'price' => 249,
                'image_url' => 'https://m.media-amazon.com/images/I/61RfxGiUc8L._SL1500_.jpg',
            ],
            [
                'name' => 'Selfie Stick',
                'description' => 'Extendable selfie stick for smartphones.',
                'price' => 299,
                'image_url' => 'https://m.media-amazon.com/images/I/51F1ngXzJwL._SL1000_.jpg',
            ],
            [
                'name' => 'OTG Adapter',
                'description' => 'OTG adapter for connecting USB devices to your phone.',
                'price' => 99,
                'image_url' => 'https://m.media-amazon.com/images/I/51aAEU-H7QL._SL1287_.jpg',
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
