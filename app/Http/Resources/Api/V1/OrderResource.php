<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'external_reference' => $this->external_reference,
            'customer_email'     => $this->customer_email,
            'currency'           => $this->currency,
            'total_cents'        => $this->total_cents,
            'status'             => $this->status,
            'items'              => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'sku'        => $item->sku,
                'quantity'   => $item->quantity,
                'unit_price' => $item->unit_price,
            ])),
            'created_at'         => $this->created_at?->toIso8601String(),
        ];
    }
}