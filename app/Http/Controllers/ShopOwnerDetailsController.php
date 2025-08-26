<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Requests\ShopOwnerLoginRequest;
use App\Http\Requests\ShopOwnerRegistrationRequest;
use App\Models\ShopOwnerDetails;
use App\Models\User;
use App\Models\Shop_Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;

class ShopOwnerDetailsController extends Controller
{
    public function shop_category()
    {
        return response([
            'shop_categories' => Shop_Category::all()
        ]);
    }

    public function shop_owner_details($username)
    {
        $details = ShopOwnerDetails::where('owner_username', $username)->first();
        $category_name = Shop_Category::where('id', $details->Shop_type)->first();
        return response([
            'shop_owner_details' => $details,
            'category_name' => $category_name,
        ]);
    }

    public function create_shop_category(CategoryRequest $request)
    {
        $shop_category = new Shop_Category();
        $shop_category->Shop_category = $request->Shop_category;
        $shop_category->slug = Str::slug($request->Shop_category);
        $shop_category->save();
        return response([
            'success' => 'category has created successfully',
        ]);
    }

    public function delete_shop_category($slug)
    {
        $shop_category = Shop_Category::where('slug', $slug)->first()->delete();
        return response([
            'success' => 'category has been deleted successfully',
        ]);
    }

    public function shops()
    {
        return response([
            'shops' => ShopOwnerDetails::all()
        ]);
    }

    public function shop_owner_registration(ShopOwnerRegistrationRequest $request)
    {
        $user = new User();
        $user->name = $request->name;
        $user->username = $request->username;
        $user->role = 'shop_owner';
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();


        $shop_owner = new ShopOwnerDetails();
        $shop_owner->owner_username = $user->username;
        $shop_owner->shop_name = $request->shop_name;
        $shop_owner->slug = Str::slug($request->shop_name);
        $shop_owner->shop_address = $request->shop_address;
        $shop_owner->shop_phone = $request->shop_phone;
        $shop_owner->shop_type = $request->shop_type;
        $shop_owner->shop_owner_image = $request->file('shop_owner_image')->store('shop_owner_images', 'uploads');
        $shop_owner->shop_image = $request->file('shop_image')->store('shop_profile', 'uploads');
        $shop_owner->shop_video = $request->file('shop_video')->store('shop_videos', 'uploads');

        $shop_owner->save();
        return response([
            'success' => 'user has created successfully',
        ]);
    }

    public function shop_owner_login(ShopOwnerLoginRequest $request)
    {
        $get_user = User::where('email', $request->email)->firstOrFail();
        if ($get_user->role != 'shop_owner') {
            return response([
                'unauthorized' => 'You are not a shop owner'
            ]);
        } else {
            if (!Auth::attempt($request->only('email', 'password'))) {
                return response([
                    'error' => 'Invalid Credentials'
                ], Response::HTTP_UNAUTHORIZED);
            }

            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            return response([
                'token' => $token,
                'token_type' => 'Bearer',
                'success' => 'successfully logged in'
            ]);
        }
    }

    public function user()
    {
        return Auth::user();
    }

    public function update_shop_owner_details(Request $request, $username)
    {
        $shop_owner = ShopOwnerDetails::where('owner_username', $username)->firstOrFail();
        $shop_owner->shop_name = $request->shop_name;
        $shop_owner->slug = Str::slug($request->shop_name);
        $shop_owner->shop_address = $request->shop_address;
        $shop_owner->shop_phone = $request->shop_phone;
        if ($request->file('shop_image') != null) {
            $shop_owner->shop_image = $request->file('shop_image')->store('shop_profile', 'uploads');
        }
        $shop_owner->save();

        return response([
            'success' => 'Shop details updated successfully',
        ]);
    }
}
