<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CashRegisterResource extends JsonResource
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
            'operator_id' => $this->operator_id,
            'operator' => $this->whenLoaded('operator', function () {
                return [
                    'id' => $this->operator->id,
                    'name' => $this->operator->name,
                ];
            }),
            'opening_amount' => $this->opening_amount,
            'closing_amount' => $this->closing_amount,
            'opening_time' => $this->opening_time,
            'closing_time' => $this->closing_time,
            'status' => $this->status,
            'notes' => $this->notes,
            'difference' => $this->when($this->closing_amount !== null, function () {
                return $this->getDifferenceAttribute();
            }),
            'financial_movements' => $this->whenLoaded('financialMovements'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

