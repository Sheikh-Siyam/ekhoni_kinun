<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopOwnerDetailsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::controller(AuthenticationController::class)->group(function () {
    Route::post('signup', 'signup');
    Route::post('signin', 'signin');
});

Route::controller(ShopOwnerDetailsController::class)->group(function () {
    Route::get('shops', 'shops');
    Route::post('/shop-owner-registration', 'shop_owner_registration');
    Route::post('/shop-owner-login', 'shop_owner_login');
    Route::get('/shop-categories', 'shop_category');
    Route::post('/create-shop-category', 'create_shop_category');
    Route::put('/update-shop-owner-details/{username}', 'update_shop_owner_details');
    Route::delete('/delete-shop-category/{slug}', 'delete_shop_category');
    Route::get('/shop-owner-details/{username}', 'shop_owner_details');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthenticationController::class, 'logout']);
    Route::get('/user', [AuthenticationController::class, 'userInfo']);
});

Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories/{shop_owner_username}', 'categories');
    Route::get('/all-categories', 'all_categories');
    Route::post('/add-category', 'add_category');
    Route::put('/update-category/{slug}', 'update_category');
    Route::delete('/delete-category/{slug}', 'delete_category');
});

Route::controller(ProductController::class)->group(function () {
    Route::post('/add-product', 'add_product');
    Route::get('/all-products', 'all_products');
    Route::get('/products/{shop_owner_username}', 'products');
    Route::put('/update-product/{slug}', 'update_product');
    Route::delete('/delete-product/{slug}', 'delete_product');
});

Route::controller(CartController::class)->group(function () {
    Route::get('/cart-items', 'cartItems');
    Route::post('/add-to-cart', 'addToCart');
    Route::post('increase-quantity/{id}', 'increaseQuantity');
    Route::post('decrease-quantity/{id}', 'decreaQuantity');
    Route::delete('/remove-item/{id}', 'removeItem');
});

Route::get('/orders/{username}', [OrderController::class, 'orders']);
Route::post('/place-order', [OrderController::class, 'storeOrder']);
Route::put('/update-order-status/{id}', [OrderController::class, 'updateOrderStatus']);
