<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'subtitle'    => $this->subtitle,
            'image'       => $this->image ? asset('storage/' . $this->image) : null,
            'button_text' => $this->button_text,
            'button_link' => $this->button_link,
            'is_active'   => $this->is_active,
            'sort_order'  => $this->sort_order,
            'created_at'  => $this->created_at->toISOString(),
        ];
    }
}