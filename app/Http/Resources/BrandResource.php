<?php 
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    public function toArray($request): array
{
    return [

        'id' => $this->id,

        'name' => $this->name,

        'slug' => $this->slug,

        'logo' => $this->logo
            ? asset('storage/'.$this->logo)
            : null,

        'description' => $this->description,

        'is_active' => $this->is_active,

        'created_at' => $this->created_at,
    ];
}
}