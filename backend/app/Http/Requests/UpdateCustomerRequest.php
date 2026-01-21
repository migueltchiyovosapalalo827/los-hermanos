<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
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
        $customerId = $this->route('id');
        
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'type' => ['sometimes', 'string', 'in:individual,company'],
            'document' => ['sometimes', 'string', 'max:20', 'unique:customers,document,' . $customerId],
            'phone' => ['sometimes', 'string', 'max:20'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:customers,email,' . $customerId],
            'address' => ['sometimes', 'string', 'max:500'],
            'credit_limit' => ['sometimes', 'numeric', 'min:0'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
        ];
    }
}

