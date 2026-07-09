<?php
namespace App\Http\Requests\blog;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBlogRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'blog_category_id' => 'sometimes|exists:blog_categories,id',
            'title'            => 'sometimes|string|max:255',
            'slug'             => 'sometimes|string|unique:blogs,slug,' . $this->blog, // Loại trừ id hiện tại khi update
            'excerpt'          => 'sometimes|string|max:500',
            'content'          => 'sometimes|string', // Chứa HTML từ trình soạn thảo
            'thumbnail'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // Tối đa 5MB
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string',
            'is_published'     => 'boolean',
            'published_at'     => 'nullable|date',
        ];
    }
}