<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [

            'id'=>$this->id,

            'name'=>$this->name,

            'slug'=>$this->slug,

            'description'=>$this->description,

            'image'=>$this->image,

            'is_active'=>$this->is_active,

            'meta_title'=>$this->meta_title,

            'meta_description'=>$this->meta_description,

            'meta_keywords'=>$this->meta_keywords,

            'created_at'=>$this->created_at

        ];
    }
}