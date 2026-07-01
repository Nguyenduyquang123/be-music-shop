<?php
namespace App\Http\Requests\product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
{
    return [
        'category_id' => 'required|exists:categories,id',
        'brand_id' => 'required|exists:brands,id',

        'name' => 'required|string|max:255',

        'sku' => 'required|string|max:100|unique:products,sku',

        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp',

        
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp',

        'short_description' => 'nullable|string',
        'description' => 'nullable|string',

        'price' => 'required|numeric|min:0',
        'sale_price' => 'nullable|numeric|lte:price',

        
        'stock' => 'required|integer|min:0',

       
        'specifications' => 'nullable|array',
        'specifications.*.name' => 'required|string|max:255',
        'specifications.*.value' => 'required|string|max:1000',

        'is_featured' => 'boolean',
        'is_active' => 'boolean',

        'meta_title' => 'nullable|string|max:255',
        'meta_description' => 'nullable|string',
        'meta_keywords' => 'nullable|string',
    ];
}
}

