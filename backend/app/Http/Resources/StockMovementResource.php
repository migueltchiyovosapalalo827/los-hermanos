<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMovementResource extends JsonResource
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
            'fuel_id' => $this->fuel_id,
            'fuel' => $this->whenLoaded('fuel', function () {
                return [
                    'id' => $this->fuel->id,
                    'name' => $this->fuel->name,
                    'code' => $this->fuel->code,
                    'unit' => $this->fuel->unit,
                ];
            }),
            'type' => $this->type,
            'quantity' => $this->quantity,
            'reference_type' => $this->reference_type,
            'reference_id' => $this->reference_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
