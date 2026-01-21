<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetSalesRequest extends FormRequest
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
            'fuel_id' => ['sometimes', 'integer', 'exists:fuels,id'],
            'pump_id' => ['sometimes', 'integer', 'exists:pumps,id'],
            'operator_id' => ['sometimes', 'integer', 'exists:users,id'],
            'date_from' => ['sometimes', 'date'],
            'date_to' => ['sometimes', 'date', 'after_or_equal:date_from'],
        ];
    }
}

