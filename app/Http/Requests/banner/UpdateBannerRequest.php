<?php
namespace App\Http\Requests\banner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|url',
            'button_text' => 'nullable|string|max:100',
            'position' => 'required|integer',
            'is_active' => 'nullable|boolean',
            
            // Optional file update
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề không được để trống.',
            'image.image' => 'File phải là ảnh.',
            'image.max' => 'Ảnh không được vượt quá 2MB.',
        ];
    }
}