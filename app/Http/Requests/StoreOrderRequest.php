<?php

namespace App\Http\Requests;

use App\Models\BillingCounter;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();
        if ($user && $user->isBiller() && $user->billing_counter_id) {
            $this->merge([
                'billing_counter_id' => $user->billing_counter_id,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer' => ['required', 'array'],
            'customer.name' => ['required', 'string', 'max:255'],
            'customer.email' => ['required', 'email:rfc', 'max:255'],
            'billing_counter_id' => [
                'required',
                'integer',
                'exists:billing_counters,id',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $counter = BillingCounter::find($value);
                    if ($counter && ! $counter->is_active) {
                        $fail('The selected billing counter is currently inactive and cannot create orders.');
                    }
                },
            ],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'string', 'in:cash,upi,card,other'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer.required' => 'Customer details are required.',
            'customer.name.required' => 'Customer name is required.',
            'customer.email.required' => 'Customer email is required.',
            'customer.email.email' => 'Please provide a valid customer email address.',
            'billing_counter_id.required' => 'Please select a billing counter.',
            'billing_counter_id.exists' => 'The selected billing counter does not exist.',
            'items.required' => 'At least one order item is required.',
            'items.min' => 'At least one order item is required.',
            'items.*.product_id.required' => 'Each item must specify a product.',
            'items.*.product_id.exists' => 'One or more selected products do not exist.',
            'items.*.quantity.required' => 'Each item must specify a quantity.',
            'items.*.quantity.integer' => 'Item quantity must be a whole number.',
            'items.*.quantity.min' => 'Item quantity must be at least 1.',
        ];
    }
}
