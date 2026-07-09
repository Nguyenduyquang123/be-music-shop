<?php

namespace App\Http\Requests\blog;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlogRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'blog_category_id' => 'required|exists:blog_categories,id',
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|unique:blogs,slug,' . $this->blog, // Loại trừ id hiện tại khi update
            'excerpt'          => 'nullable|string|max:500',
            'content'          => 'required|string', // Chứa HTML từ trình soạn thảo
            'thumbnail'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // Tối đa 5MB
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string',
            'is_published'     => 'boolean',
            'published_at'     => 'nullable|date',
        ];
    }
}