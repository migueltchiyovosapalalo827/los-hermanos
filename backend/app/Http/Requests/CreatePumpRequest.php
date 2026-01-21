<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePumpRequest extends FormRequest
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
            'code' => ['required', 'string', 'unique:pumps,code'],
            'fuel_id' => ['required', 'integer', 'exists:fuels,id'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'inactive', 'maintenance'])],
            'notes' => ['sometimes', 'string'],
        ];
    }
}

