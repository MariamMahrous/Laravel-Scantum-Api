<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            "name" =>"required",
            "slug" =>"required",
            "price" =>"required|numeric",
        ];
    }
     public function messages()
    {
        return [
            "name.required" =>"name is required",
            "slug.required" =>"slug is required",
            "price.required" =>"price is required",
        ];
    }
   
}
