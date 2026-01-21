<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateSaleRequest extends FormRequest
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
            'fuel_id' => ['required', 'integer', 'exists:fuels,id'],
            'pump_id' => ['required', 'integer', 'exists:pumps,id'],
            'customer_id' => ['sometimes', 'integer', 'exists:customers,id'],
            'quantity_liters' => ['required_without:total_amount', 'numeric', 'min:0.01'],
            'total_amount' => ['required_without:quantity_liters', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', Rule::in(['cash', 'debit_card', 'credit_card', 'transfer', 'check'])],
            'vehicle_plate' => ['sometimes', 'string', 'max:10'],
            'notes' => ['sometimes', 'string'],
        ];
    }
}

