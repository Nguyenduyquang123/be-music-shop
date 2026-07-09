<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductInquiryResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'full_name' => $this->full_name,

            'phone' => $this->phone,

            'note' => $this->note,

            'status' => $this->status,

            'contacted_at' => $this->contacted_at,

            'created_at' => $this->created_at,

            'product' => new ProductResource($this->whenLoaded('product')),
        ];
    }
}