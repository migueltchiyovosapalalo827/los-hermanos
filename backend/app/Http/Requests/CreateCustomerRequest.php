<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCustomerRequest extends FormRequest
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
            'type' => ['required', 'string', 'in:individual,company'],
            'document' => ['required', 'string', 'max:20', 'unique:customers,document'],
            'phone' => ['sometimes', 'string', 'max:20'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:customers,email'],
            'address' => ['sometimes', 'string', 'max:500'],
            'credit_limit' => ['sometimes', 'numeric', 'min:0'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
        ];
    }
}

