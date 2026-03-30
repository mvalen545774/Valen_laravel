<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // DISPLAY ALL PRODUCTS
    public function index()
    {
        $products = Product::with('category')->get();
        
        return view('products.index', ["items" => $products
        ]); //items reference products and hold the data
    }

    // SHOW CREATE FORM
    public function create()
    {
        $categories = Category::all();
        return view('products.create', ['categories' => $categories]);
    }

    public function store(Request $request) 
    {
        $validated = $request->validate([
            'name123' => 'required|string|max:255',
            'price123' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create([
            'name' => $validated['name123'],
            'price' => $validated['price123'],
            'category_id' => $validated['category_id']
        ]);
        return redirect('/products');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', ['product' => $product, 'categories' => $categories]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name123' => 'required|string|max:255',
            'price123' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update([
            'name' => $validated['name123'],
            'price' => $validated['price123'],
            'category_id' => $validated['category_id']
        ]);

        return redirect('/products');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/products');
    }
}