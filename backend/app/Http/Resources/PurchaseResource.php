<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'purchase_number' => $this->purchase_number,
            'supplier_id' => $this->supplier_id,
            'supplier' => $this->whenLoaded('supplier', function () {
                return [
                    'id' => $this->supplier->id,
                    'name' => $this->supplier->name,
                ];
            }),
            'fuel_id' => $this->fuel_id,
            'fuel' => $this->whenLoaded('fuel', function () {
                return [
                    'id' => $this->fuel->id,
                    'name' => $this->fuel->name,
                    'code' => $this->fuel->code,
                ];
            }),
            'quantity_liters' => $this->quantity_liters,
            'price_per_liter' => $this->price_per_liter,
            'total_amount' => $this->total_amount,
            'invoice_number' => $this->invoice_number,
            'received_at' => $this->received_at,
            'notes' => $this->notes,
            'created_by' => $this->created_by,
            'created_by_user' => $this->whenLoaded('createdBy', function () {
                return [
                    'id' => $this->createdBy->id,
                    'name' => $this->createdBy->name,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

