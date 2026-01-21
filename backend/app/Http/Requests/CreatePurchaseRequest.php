<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePurchaseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'fuel_id' => ['required', 'integer', 'exists:fuels,id'],
            'quantity_liters' => ['required', 'numeric', 'min:0.01'],
            'price_per_liter' => ['required', 'numeric', 'min:0.01'],
            'invoice_number' => ['sometimes', 'string'],
            'received_at' => ['required', 'date'],
            'notes' => ['sometimes', 'string'],
        ];
    }
}

