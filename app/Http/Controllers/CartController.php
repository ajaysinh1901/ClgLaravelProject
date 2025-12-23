<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        $cartItem = Cart::create([
            'user_id' => null, // For now, guest cart
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
        return redirect()->route('cart')->with('success', 'Product added to cart!');
    }
    public function update(Request $request, Cart $cart)
    {
        $cart->update([
            'quantity' => $request->input('quantity', 1)
        ]);
        return redirect()->route('cart')->with('success', 'Cart updated!');
    }

    public function remove(Request $request, Cart $cart)
    {
        $cart->delete();
        return redirect()->route('cart')->with('success', 'Item removed from cart!');
    }
}
