<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class AddProduct extends FormRequest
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
            'product_name' => 'required',
            // 'product_slug' => 'required',
            // 'product_SKU' => 'required',
            'product_description' => 'required',
            'product_price' => 'required',
            'product_stock_quantity' => 'required',
            'product_category' => $this->input('product_category') !== 'false' ? 'required' : 'nullable',
            'product_status' => 'required',
            'product_image' => 'required|image',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'error'=>$validator->errors(),
            'errorMessage' => false,
        ]));
    }
}
