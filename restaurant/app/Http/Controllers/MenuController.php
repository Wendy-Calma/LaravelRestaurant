<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return response()->json(Menu::with('products')->get(), 200);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:menus,name|max:128',
        ]);

        $menu = Menu::create($validated);

        return response()->json($menu, 201);
    }

    public function show(Menu $menu)
    {
        return response()->json($menu->load('products'), 200);
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:128|unique:menus,name,' . $menu->id,
        ]);

        $menu->update($validated);

        return response()->json($menu, 200);
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return response()->json(null, 204);
    }

    public function attachProduct(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $menu->products()->syncWithoutDetaching([$validated['product_id']]);

        return response()->json($menu->load('products'), 200);
    }

    public function detachProduct(Menu $menu, $productId)
    {
        $menu->products()->detach($productId);
        return response()->json($menu->load('products'), 200);
    }
}