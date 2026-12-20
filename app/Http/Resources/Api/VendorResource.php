<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class VendorResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'description'    => $this->description,
            'logo_url'       => $this->logo ? Storage::disk('public')->url($this->logo) : null,
            'cover_url'      => $this->cover ? Storage::disk('public')->url($this->cover) : null,
            'phone'          => $this->phone,
            'email'          => $this->email,
            'address'        => $this->address,
            'products_count' => $this->whenCounted('products'),
            'categories'     => $this->whenLoaded('categories', fn () =>
                StoreCategoryResource::collection($this->categories)
            ),
        ];
    }
}
