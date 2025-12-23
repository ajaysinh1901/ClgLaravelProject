<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderItem;
class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'payment' => 'required',
        ]);
        // Get cart items
        $cartItems = Cart::with('product')->get();
        $subtotal = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        $total = $subtotal; // Add shipping/tax logic if needed
        // Create order
        $order = Order::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'payment_method' => $request->payment,
            'subtotal' => $subtotal,
            'total' => $total,
        ]);

        // Save each cart item as an order item
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        // Optionally clear cart
        Cart::truncate();
        return redirect()->route('checkout')->with('success', 'Order placed successfully!');
    }
}
