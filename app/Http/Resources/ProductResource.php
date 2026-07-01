<?php 
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class ProductResource extends JsonResource{

public function toArray($request): array
{
    return [
    'id' => $this->id,
    'category' => new CategoryResource($this->whenLoaded('category')),
    'brand' => new BrandResource($this->whenLoaded('brand')),

    'name' => $this->name,
    'slug' => $this->slug,
    'sku' => $this->sku,

    'thumbnail' => $this->thumbnail,

    'short_description' => $this->short_description,
    'description' => $this->description,

    'price' => $this->price,
    'sale_price' => $this->sale_price,

    'stock' => $this->stock,

    'is_featured' => $this->is_featured,
    'is_active' => $this->is_active,

    'view_count' => $this->view_count,

    'meta_title' => $this->meta_title,
    'meta_description' => $this->meta_description,
    'meta_keywords' => $this->meta_keywords,

    'images' => ProductImageResource::collection(
                $this->whenLoaded('images')
            ),

    'specifications' => ProductSpecificationResource::collection(
                $this->whenLoaded('specifications')
            ),

    'created_at' => $this->created_at,
];
}
}