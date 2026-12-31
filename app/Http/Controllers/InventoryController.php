<?php

namespace App\Http\Controllers;

use App\Http\Requests\LowStockProductsRequest;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
    ) {}

    public function index(LowStockProductsRequest $request): View
    {
        $override = $request->validated('threshold');
        $threshold = $this->inventoryService->getLowStockThreshold(
            $override !== null ? (int) $override : null
        );

        $onlyLowStock = $request->boolean('low_stock_only');

        $products = Product::query()
            ->when($onlyLowStock, fn ($q) => $q->lowStock($threshold))
            ->orderBy('stock_quantity')
            ->orderBy('name')
            ->get();

        $lowStockCount = Product::lowStock($threshold)->count();
        $totalUnits = (int) Product::sum('stock_quantity');

        return view('inventory.index', compact('products', 'threshold', 'lowStockCount', 'totalUnits', 'onlyLowStock'));
    }
}
