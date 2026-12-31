<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LowStockProductsRequest;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
    ) {}

    public function lowStock(LowStockProductsRequest $request): JsonResponse
    {
        $override = $request->validated('threshold');
        $threshold = $this->inventoryService->getLowStockThreshold(
            $override !== null ? (int) $override : null
        );

        $products = $this->inventoryService->getLowStockProducts($threshold);

        $data = $products->map(fn (Product $product): array => [
            'id' => $product->id,
            'name' => $product->name,
            'code' => $product->code,
            'available_stock' => $product->stock_quantity,
            'threshold' => $threshold,
        ])->values();

        return response()->json([
            'message' => $data->isEmpty()
                ? 'No low-stock products found.'
                : 'Low-stock products retrieved successfully.',
            'threshold' => $threshold,
            'count' => $data->count(),
            'data' => $data,
        ]);
    }
}
