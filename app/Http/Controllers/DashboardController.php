<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->isBiller()) {
            return redirect()->route('orders.create');
        }

        $threshold = $this->inventoryService->getLowStockThreshold();

        $ordersQuery = Order::query()
            ->when($user->isBiller(), fn ($q) => $q->where('biller_id', $user->id));

        $stats = [
            'total_products' => Product::count(),
            'total_customers' => Customer::count(),
            'total_orders' => (clone $ordersQuery)->count(),
            'total_inventory_units' => (int) Product::sum('stock_quantity'),
            'low_stock_products' => Product::lowStock($threshold)->count(),
            'total_sales' => (string) ((clone $ordersQuery)->sum('grand_total') ?? '0.00'),
        ];

        $recentOrders = (clone $ordersQuery)
            ->with(['customer', 'billingCounter', 'biller'])
            ->withCount('items')
            ->latest('created_at')
            ->latest('id')
            ->limit(8)
            ->get();

        $lowStockItems = $this->inventoryService->getLowStockProducts($threshold)->take(6);

        return view('dashboard.index', compact('stats', 'recentOrders', 'lowStockItems', 'threshold'));
    }
}
