<?php

namespace App\Http\Controllers;

use App\Models\MenuProduct;
use Illuminate\Http\Request;

class MenuProductController extends Controller
{
    public function index()
    {
        return response()->json(MenuProduct::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id'    => 'required|exists:menus,id',
            'product_id' => 'required|exists:products,id',
        ]);

        $exists = MenuProduct::where('menu_id', $validated['menu_id'])
            ->where('product_id', $validated['product_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This product is already linked to the menu.',
            ], 409);
        }

        $link = MenuProduct::create($validated);

        return response()->json($link, 201);
    }

    public function show(MenuProduct $menuProduct)
    {
        return response()->json($menuProduct, 200);
    }

    public function update(Request $request, MenuProduct $menuProduct)
    {
        $validated = $request->validate([
            'menu_id'    => 'required|exists:menus,id',
            'product_id' => 'required|exists:products,id',
        ]);

        $exists = MenuProduct::where('menu_id', $validated['menu_id'])
            ->where('product_id', $validated['product_id'])
            ->where('id', '!=', $menuProduct->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This product is already linked to the menu.',
            ], 409);
        }

        $menuProduct->update($validated);

        return response()->json($menuProduct, 200);
    }

    public function destroy(MenuProduct $menuProduct)
    {
        $menuProduct->delete();
        return response()->json(null, 204);
    }
}