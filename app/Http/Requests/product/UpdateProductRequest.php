<?php

namespace App\Http\Requests\product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class updateProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        // Lấy ID sản phẩm hiện tại từ route để loại trừ khi check unique SKU
        $productId = $this->route('product'); 

        return [
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
            
            // Bổ sung SKU: Loại trừ ID hiện tại khỏi quy tắc unique
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            
            // Bổ sung Gallery images
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp',

            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|lte:price',
            'stock' => 'required|integer|min:0',

            // Bổ sung Specifications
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

    public function messages()
    {
        return [
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'sku.required' => 'Vui lòng nhập SKU.',
            'sku.unique' => 'SKU này đã tồn tại, vui lòng chọn SKU khác.',
            'thumbnail.image' => 'Ảnh đại diện phải là file ảnh (jpg, jpeg, png, webp).',
            'images.*.image' => 'Các ảnh trong bộ sưu tập phải là file ảnh hợp lệ.',
            'price.required' => 'Vui lòng nhập giá.',
            'price.min' => 'Giá phải lớn hơn hoặc bằng 0.',
            'stock.required' => 'Vui lòng nhập số lượng tồn kho.',
            'stock.min' => 'Số lượng tồn kho phải lớn hơn hoặc bằng 0.',
            'sale_price.lte' => 'Giá khuyến mãi phải nhỏ hơn hoặc bằng giá gốc.',
            'specifications.*.name.required' => 'Tên thông số không được để trống.',
            'specifications.*.value.required' => 'Giá trị thông số không được để trống.',
        ];
    }
}