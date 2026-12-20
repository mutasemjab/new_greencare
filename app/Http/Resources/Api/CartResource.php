<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'vendor_id'   => $this->relationLoaded('items') ? $this->items->first()?->product?->vendor_id : null,
            'vendor'      => $this->relationLoaded('items') && ($v = $this->items->first()?->product?->vendor)
                ? new VendorResource($v) : null,
            'items'       => CartItemResource::collection($this->whenLoaded('items')),
            'total'       => (float) $this->total,
            'items_count' => (int) $this->items_count,
        ];
    }
}
