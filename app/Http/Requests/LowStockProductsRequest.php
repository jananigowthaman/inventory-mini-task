<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LowStockProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'threshold' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'threshold.integer' => 'The low-stock threshold must be an integer.',
            'threshold.min' => 'The low-stock threshold must be at least 1.',
            'threshold.max' => 'The low-stock threshold is too large.',
        ];
    }
}
