<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function orders($username){
        return response([
            'orders' => Order::where('shop_owner_username', $username)->get(),
            'users' => User::all(),
        ]);
    }

    public function storeOrder(OrderRequest $request){
        $order = new Order();
        $order->customer_username = $request->username;
        $order->shop_owner_username = $request->shop_owner_username;
        $order->product_slug = $request->product_slug;
        $order->product_id = $request->product_id;
        $order->quantity = $request->quantity;
        $order->total_price = $request->total_price;
        $order->phone_number = $request->phone_number;
        $order->city = $request->city;
        $order->upazila = $request->upazila;
        $order->address_to_deliver = $request->address_to_deliver;
        $order->zip_code = $request->zip_code;
        $order->order_status = 'pending';
        $order->save();
        return response([
            'success' => 'order has been created successfully',
        ]);
    }

    public function updateOrderStatus(Request $request, $id){
        $order = Order::find($id);
        $order->order_status = $request->status;
        $order->save();
        return response([
            'success' => 'order has been updated successfully',
            'order' => $order->order_status
        ]);
    }
}
