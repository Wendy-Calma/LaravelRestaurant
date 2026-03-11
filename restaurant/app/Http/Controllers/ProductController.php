<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(Product::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|unique:products,name|max:128',
            'price'      => 'required|numeric|min:0',
            'image_path' => 'nullable|string|max:255',
        ]);

        $product = Product::create($validated);

        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return response()->json($product, 200);
    }
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:128|unique:products,name,' . $product->id,
            'price'      => 'required|numeric|min:0',
            'image_path' => 'nullable|string|max:255',
        ]);

        $product->update($validated);

        return response()->json($product, 200);
    }
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(null, 204);
    }
}