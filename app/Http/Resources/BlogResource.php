<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'slug'             => $this->slug,
            'excerpt'          => $this->excerpt,
            'content'          => $this->content,
            'thumbnail'        => $this->thumbnail
                ? asset('storage/' . $this->thumbnail)
                : null,
            'is_published'     => $this->is_published,
            'published_at'     => $this->published_at?->toISOString(),
            'view_count'       => $this->view_count,
            'meta_title'       => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords'    => $this->meta_keywords,
            'blog_category_id' => $this->blog_category_id,
            'blog_category'    => $this->whenLoaded('blogCategory', fn() => [
                'id'   => $this->blogCategory->id,
                'name' => $this->blogCategory->name,
                'slug' => $this->blogCategory->slug,
            ]),
            'user' => $this->whenLoaded('user', fn() => [
                'id'   => $this->user->id,
                'full_name' => $this->user->full_name,
            ]),
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}