<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FuelResource extends JsonResource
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
            'name' => $this->name,
            'code' => $this->code,
            'unit' => $this->unit,
            'status' => $this->status,
            'price'=> $this->currentPrice?->price_per_liter,
            'stock'=> $this->stock?->current_quantity,
            'min_stock_level'=> $this->min_stock_level,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

