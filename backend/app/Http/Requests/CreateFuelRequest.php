<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateFuelRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'unique:fuels,code'],
            'unit' => ['sometimes', 'string'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'inactive'])],
            'min_stock_level' => ['sometimes', 'numeric', 'min:0.01'],
            
        ];
    }
}

