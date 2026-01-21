<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetFinancialMovementsRequest extends FormRequest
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
            'cash_register_id' => ['sometimes', 'integer', 'exists:cash_registers,id'],
            'type' => ['sometimes', 'string', 'in:income,expense'],
            'date_from' => ['sometimes', 'date'],
            'date_to' => ['sometimes', 'date', 'after_or_equal:date_from'],
        ];
    }
}

