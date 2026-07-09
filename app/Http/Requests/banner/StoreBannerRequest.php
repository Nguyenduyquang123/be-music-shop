<?php
namespace App\Http\Requests\banner;

use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Hoặc Auth::check()
    }

    public function rules(): array{
      return [
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'button_link' => 'nullable|url',
            'button_text' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'required|integer',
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

