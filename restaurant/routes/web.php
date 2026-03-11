<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuProductController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);
Route::resource('menus', MenuController::class);

Route::post('menus/{menu}/products', [MenuController::class, 'attachProduct']);
Route::delete('menus/{menu}/products/{product}', [MenuController::class, 'detachProduct']);

Route::resource('menu-products', MenuProductController::class);