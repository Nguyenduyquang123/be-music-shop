<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SiteTextResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'    => $this->id,
            'key'   => $this->key,
            'label' => $this->label,
            'value' => $this->value,
            'group' => $this->group,
        ];
    }
}