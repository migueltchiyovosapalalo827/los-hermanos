<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePumpRequest extends FormRequest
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
        $pumpId = $this->route('id');
        
        return [
            'code' => ['sometimes', 'string', Rule::unique('pumps', 'code')->ignore($pumpId)],
            'fuel_id' => ['sometimes', 'integer', 'exists:fuels,id'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'inactive', 'maintenance'])],
            'notes' => ['sometimes', 'string'],
        ];
    }
}

