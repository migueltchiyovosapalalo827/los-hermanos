<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetPurchasesRequest extends FormRequest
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
            'supplier_id' => ['sometimes', 'integer', 'exists:suppliers,id'],
            'fuel_id' => ['sometimes', 'integer', 'exists:fuels,id'],
        ];
    }
}

