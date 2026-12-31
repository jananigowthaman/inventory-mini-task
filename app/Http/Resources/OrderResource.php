<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'subtotal' => (string) $this->subtotal,
            'tax_amount' => (string) $this->tax_amount,
            'discount_amount' => (string) $this->discount_amount,
            'grand_total' => (string) $this->grand_total,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'paid_amount' => (string) $this->paid_amount,
            'due_amount' => (string) $this->due_amount,
            'change_amount' => (string) $this->change_amount,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'billing_counter' => new BillingCounterResource($this->whenLoaded('billingCounter')),
            'biller' => $this->whenLoaded('biller', fn () => $this->biller ? [
                'id' => $this->biller->id,
                'name' => $this->biller->name,
                'email' => $this->biller->email,
                'role' => $this->biller->role,
            ] : null),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
