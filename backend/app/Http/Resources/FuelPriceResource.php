<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FuelPriceResource extends JsonResource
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
                ];
            }),
            'price_per_liter' => $this->price_per_liter,
            'effective_date' => $this->effective_date,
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

