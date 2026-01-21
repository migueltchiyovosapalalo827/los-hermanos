<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'user' => [
                'id' => $this->resource['user']->id ?? null,
                'name' => $this->resource['user']->name ?? null,
                'email' => $this->resource['user']->email ?? null,
                'role' => $this->resource['user']->role ?? null,
            ],
            'token' => $this->resource['token'] ?? null,
        ];
    }
}

