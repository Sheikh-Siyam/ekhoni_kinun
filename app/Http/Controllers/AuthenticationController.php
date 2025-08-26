<?php

namespace App\Http\Controllers;

use App\Http\Requests\SigninRequest;
use App\Http\Requests\SignupRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthenticationController extends Controller
{
    public function signup(SignupRequest $request){
        $user = new User();
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();
        return response([
            'success' => 'user has created successfully',
        ]);
    }

    public function signin(SigninRequest $request){
        $get_user = User::where('email', $request->email)->firstOrFail();
        if ($get_user->role != 'user') {
            return response([
                'unauthorized' => 'You are an unauthorized user'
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
                'success' => 'Logged in successfully'
            ]);
        }
    }

    public function logout(){
        Auth::logout();
        return response([
            'success' => 'successfully logged out'
        ]);
    }

    public function userInfo(){
        return  Auth::user();
    }
}
