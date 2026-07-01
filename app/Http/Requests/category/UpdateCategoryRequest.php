<?php
namespace App\Http\Requests\category;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

  public function rules()
  {
      return [

          'name'=>'required|max:150',

          'description'=>'nullable',

          'image'=>'nullable|image',

          'is_active'=>'boolean',

          'sort_order'=>'integer'

      ];
  }
    public function messages(): array
  {
    return [

            'name.required'=>'Vui lòng nhập tên danh mục',

            'name.max'=>'Tên danh mục không được vượt quá 150 ký tự',

            'description.string'=>'Mô tả phải là chuỗi',

            'image.image'=>'Ảnh không đúng định dạng',

            'image.max'=>'Ảnh không vượt quá 2MB',

            'is_active.boolean'=>'Trạng thái phải là true/false',

            'sort_order.integer'=>'Thứ tự phải là số nguyên',

        ];
  }
}