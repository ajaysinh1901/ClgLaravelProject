
<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Models\Product;
use App\Models\Cart;
use App\Http\Controllers\AuthController;

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

use App\Http\Controllers\AdminProductController;
Route::get('/admin/products', function() {
    if (!session('is_admin')) {
        return redirect()->route('admin.login.page')->with('admin_error', 'Please login as admin.');
    }
    return app(AdminProductController::class)->index();
})->name('admin.products');
Route::post('/admin/products', [AdminProductController::class, 'store'])->name('admin.products.store');
Route::post('/admin/products/{product}/update', [AdminProductController::class, 'update'])->name('admin.products.update');
Route::post('/admin/products/{product}/delete', [AdminProductController::class, 'destroy'])->name('admin.products.delete');


// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login.page');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::get('/admin/register', [AuthController::class, 'showRegister'])->name('admin.register.page');
Route::post('/admin/register', [AuthController::class, 'register'])->name('admin.register');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::get('/admin/orders', function() {
    if (!session('is_admin')) {
        return redirect()->route('admin.login.page')->with('admin_error', 'Please login as admin.');
    }
    return app(\App\Http\Controllers\AdminController::class)->orders();
})->name('admin.orders');


Route::get('/admin/contact-messages', function() {
    if (!session('is_admin')) {
        return redirect()->route('admin.login.page')->with('admin_error', 'Please login as admin.');
    }
    return app(\App\Http\Controllers\AdminController::class)->contactMessages();
})->name('admin.contactMessages');
Route::post('/cart/update/{cart}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{cart}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/', function () {
    return view('index');
})->name('home');



Route::get('/shop', function () {
    $products = Product::all();
    return view('shop', compact('products'));
})->name('shop');





Route::get('/cart', function () {
    $cartItems = Cart::with('product')->get();
    return view('cart', compact('cartItems'));
})->name('cart');

Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');

Route::get('/checkout', function () {
    $cartItems = \App\Models\Cart::with('product')->get();
    $subtotal = $cartItems->sum(function($item) {
        return $item->product->price * $item->quantity;
    });
    $total = $subtotal; // Add shipping/tax logic if needed
    return view('checkout', compact('cartItems', 'subtotal', 'total'));
})->name('checkout');

Route::post('/checkout', [OrderController::class, 'store'])->name('order.place');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/product/{product}', function (\App\Models\Product $product) {
    return view('product', compact('product'));
})->name('product');
