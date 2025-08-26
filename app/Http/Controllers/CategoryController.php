<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
    public function all_categories(){
        return response([
            "categories"=> Category::all(),
        ]);
    }

    public function categories($shop_owner_username){
        return response([
            'categories' => Category::where('shop_owner_username', $shop_owner_username)->get(),
        ]);
    }

    public function add_category(CategoryRequest $request){
        $category = new Category();
        $category->shop_owner_username = $request->shop_owner_username;
        $category->category_name = $request->category_name;
        $category->category_slug = Str::slug($request->category_name);
        if($request->status){
            $category->status = $request->status;
        }else{
            $category->status = 'active';
        }

        $category->save();
        return response([
            'success' => 'Category has been added successfully',
        ]);
    }

    public function update_category(CategoryRequest $request, $slug){
        $category = Category::where('category_slug', $slug)->first();
        $category->category_name = $request->category_name;
        $category->category_slug = Str::slug($request->category_name);
        $category->status = $request->status;
        $category->save();
        return response([
            'success' => 'Category has been updated successfully',
        ]);
    }

    public function delete_category($slug){
        $category = Category::where('category_slug', $slug)->first()->delete();
        return response([
            'success' => 'Category has been deleted successfully',
        ]);
    }


}
