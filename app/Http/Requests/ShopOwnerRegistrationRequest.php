<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ShopOwnerRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'username' => ['required','unique:users','string','min:3','max:20','unique:users','regex:/^[a-zA-Z0-9_]+$/','not_in:admin,administrator,root,user,me','not_regex:/\s/'],
            'email' => 'required',
            'password' => 'required|confirmed',
            'password_confirmation' => 'required',
            'shop_name' => 'required',
            'shop_address' => 'required',
            'shop_phone' => 'required',
            'shop_type' => 'required',
            'shop_owner_image' => 'required',
            'shop_image' => 'required',
            'shop_video' => 'required',
        ];
    }

    public function failedvalidation(Validator $validator){
        throw new HttpResponseException(response()->json([
            $validator->errors(),
            'errorMessage' => false
        ]));
    }
}
