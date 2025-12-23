<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image_url' => 'required|url',
        ]);
        Product::create($request->only(['name', 'price', 'image_url']));
        return redirect()->route('admin.products')->with('success', 'Product added!');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image_url' => 'required|url',
        ]);
        $product->update($request->only(['name', 'price', 'image_url']));
        return redirect()->route('admin.products')->with('success', 'Product updated!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Product deleted!');
    }
}
