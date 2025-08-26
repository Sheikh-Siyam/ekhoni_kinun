<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function all_products(){
        return response([
            'all_products' => Product::all(),
        ]);
    }

    public function products($shop_owner_username){
        return response([
            'products' => Product::where('shop_owner_username', $shop_owner_username)->get(),
        ]);
    }

    public function add_product(AddProduct $request){
        $product = new Product();
        $product->shop_owner_username = $request->shop_owner_username;
        $product->product_name = $request->product_name;
        $slug = Product::createUniqueSlug('Great Product', Product::class, 'product_slug');
        $product->product_SKU = $request->product_SKU;
        $product->product_description = $request->product_description;
        $product->product_price = $request->product_price;
        $product->product_stock_quantity = $request->product_stock_quantity;
        if($request->product_category !='false'){
            $product->product_category = $request->product_category;
        }else{
            $product->product_category = null;
        }
        $product->product_status = $request->product_status;
        $product->product_image = $request->file('product_image')->store('product_images', 'uploads');
        $product->save();
        return response([
            'success' => 'Product has been added successfully',
        ]);

    }

    public function update_product(AddProduct $request, $slug){
        $product = Product::where('product_slug', $slug)->first();
        $product->product_name = $request->product_name;
        $product->product_slug = Str::slug($request->product_name);;
        $product->product_SKU = $request->product_SKU;
        $product->product_description = $request->product_description;
        $product->product_price = $request->product_price;
        $product->product_stock_quantity = $request->product_stock_quantity;
        $product->product_category = $request->product_category;
        $product->product_status = $request->product_status;
        if($request->file('product_image') != null){
            $product->product_image = $request->file('product_image')->store('product_images', 'uploads');
        }
        $product->save();
        return response([
            'success' => 'Product has been updated successfully',
        ]);
    }

    public function delete_product($slug){
        $product = Product::where('product_slug', $slug)->delete();
        return response([
            'success' => 'Product has been deleted successfully',
        ]);
    }
}
