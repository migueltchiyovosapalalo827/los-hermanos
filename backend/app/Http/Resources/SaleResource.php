<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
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
            'sale_number' => $this->sale_number,
            'fuel_id' => $this->fuel_id,
            'fuel' => $this->whenLoaded('fuel', function () {
                return [
                    'id' => $this->fuel->id,
                    'name' => $this->fuel->name,
                    'price' => $this->fuel->currentPrice?->price_per_liter,
                ];
            }),
            'pump_id' => $this->pump_id,
            'pump' => $this->whenLoaded('pump', function () {
                return [
                    'id' => $this->pump->id,
                    'code' => $this->pump->code,
                ];
            }),
            'operator_id' => $this->operator_id,
            'operator' => $this->whenLoaded('operator', function () {
                return [
                    'id' => $this->operator->id,
                    'name' => $this->operator->name,
                ];
            }),
            'customer_id' => $this->customer_id,
            'customer' => $this->whenLoaded('customer', function () {
                return [
                    'id' => $this->customer->id,
                    'name' => $this->customer->name,
                ];
            }),
            'quantity_liters' => $this->quantity_liters,
            'price_per_liter' => $this->price_per_liter,
            'total_amount' => $this->total_amount,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'cancelled_by' => $this->cancelled_by,
            'cancellation_reason' => $this->cancellation_reason,
            'vehicle_plate' => $this->vehicle_plate,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

