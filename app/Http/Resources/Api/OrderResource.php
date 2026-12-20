<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'status'         => $this->status,
            'payment_status' => $this->payment_status,
            'patient_code'   => $this->patient_code,
            'subtotal'       => (float) $this->subtotal,
            'delivery_fee'   => (float) $this->delivery_fee,
            'total'          => (float) $this->total,
            'notes'          => $this->notes,
            'vendor_id'      => $this->vendor_id ? (int) $this->vendor_id : null,
            'vendor'         => $this->whenLoaded('vendor', fn () =>
                $this->vendor ? new VendorResource($this->vendor) : null
            ),
            'room_id'        => $this->room_id ?? null,
            'visit_form_id'  => $this->visit_form_id ?? null,
            'items'          => OrderItemResource::collection($this->whenLoaded('items')),
            'address'        => $this->whenLoaded('address', fn () =>
                new AddressResource($this->address)
            ),
            'user'           => $this->whenLoaded('user', fn () =>
                new UserResource($this->user)
            ),
            'created_at'     => $this->created_at,
        ];
    }
}
