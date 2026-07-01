<?php
namespace App\Http\Requests\product;
use Illuminate\Foundation\Http\FormRequest;

class updateProductRequest extends FormRequest{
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


        'thumbnail' => 'nullable|image',

        'short_description' => 'nullable|string',

        'description' => 'nullable|string',

        'price' => 'required|numeric|min:0',

        'sale_price' => 'nullable|numeric|lte:price',

        'stock' => 'required|integer|min:0',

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
      

        'thumbnail.image' => 'Ảnh đại diện phải là file ảnh.',

        'price.required' => 'Vui lòng nhập giá.',
        'price.min' => 'Giá phải lớn hơn hoặc bằng 0.',

        'stock.required' => 'Vui lòng nhập số lượng tồn kho.',
        'stock.min' => 'Số lượng tồn kho phải lớn hơn hoặc bằng 0.',

        'sale_price.lte' => 'Giá bán phải nhỏ hơn hoặc bằng giá gốc.',
    ];
}

}
