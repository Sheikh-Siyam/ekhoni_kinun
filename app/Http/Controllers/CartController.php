<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
        public function cartItems(){
        return response([
            'carts' => Cart::all()
        ]);
    }

    public function addToCart(Request $request){
        $cart = new Cart();
        $cart->customer_username = $request->customer_username;
        $cart->product_slug = $request->product_slug;
        $cart->product_id = $request->product_id;
        $cart->quantity = $request->quantity;
        $cart->total_price = $request->total_price;
        $cart->save();
        return response([
            'success' => 'product has been added to cart successfully',
        ]);
    }

    public function increaseQuantity($id){
        $cart = Cart::find($id);
        $cart->quantity = $cart->quantity + 1;
        $cart->total_price = $cart->total_price + $cart->product_price;
        $cart->save();
        return response([
            'success' => 'Quantity has increased successfully',
            'cartItems' => Cart::all(),
        ]);
    }

    public function decreaQuantity($id){
        $cart = Cart::find($id);
        $cart->quantity = $cart->quantity - 1;
        $cart->total_price = $cart->total_price - $cart->product_price;
        $cart->save();
        return response([
            'success' => 'Quantity has decreased successfully',
            'cartItems' => Cart::all(),
        ]);
    }

    public function removeItem($id){
        $cart = Cart::find($id)->delete();
        return response([
            'success' => 'Item has been removed successfully',
            'cartItems' => Cart::all(),
        ]);
    }
}
