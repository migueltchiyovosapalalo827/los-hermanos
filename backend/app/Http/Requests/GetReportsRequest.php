<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetReportsRequest extends FormRequest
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
            'report_type' => ['sometimes', 'string', 'in:sales,financial,stock,clients'],
            'date_from' => ['sometimes', 'date'],
            'date_to' => ['sometimes', 'date', 'after_or_equal:date_from'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', 'after_or_equal:start_date'],
            'fuel_id' => ['sometimes', 'integer', 'exists:fuels,id'],
            'pump_id' => ['sometimes', 'integer', 'exists:pumps,id'],
            'operator_id' => ['sometimes', 'integer', 'exists:users,id'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // Mapear start_date para date_from e end_date para date_to se não existirem
        if ($this->has('start_date') && !$this->has('date_from')) {
            $this->merge(['date_from' => $this->input('start_date')]);
        }
        if ($this->has('end_date') && !$this->has('date_to')) {
            $this->merge(['date_to' => $this->input('end_date')]);
        }
    }
}

