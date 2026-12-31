<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerOrdersRequest;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\OrderResource;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;

class CustomerOrderApiController extends Controller
{
    public function index(CustomerOrdersRequest $request): JsonResponse
    {
        $email = Customer::normalizeEmail($request->validated('email'));

        $customer = Customer::query()
            ->where('email', $email)
            ->first();

        if (! $customer) {
            return response()->json([
                'message' => "No customer found with email '{$email}'.",
                'data' => null,
            ], 404);
        }

        $orders = $customer->orders()
            ->with(['billingCounter', 'items'])
            ->latest('created_at')
            ->latest('id')
            ->get();

        return response()->json([
            'message' => 'Customer order history retrieved successfully.',
            'customer' => new CustomerResource($customer),
            'total_orders' => $orders->count(),
            'orders' => OrderResource::collection($orders),
        ]);
    }
}
