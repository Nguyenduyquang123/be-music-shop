<?php
namespace App\Http\Requests\blogCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'=>['required','string','max:255'],
            'description'=>['nullable','string'],
            'image'=>['nullable','image','max:2048'],
            'is_active'=>['boolean'],
            'meta_title'=>['nullable','string'],
            'meta_description'=>['nullable','string'],
            'meta_keywords'=>['nullable','string'],
        ];
    }
}