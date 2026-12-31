<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class InventoryService
{
    public function getLowStockThreshold(?int $override = null): int
    {
        if ($override !== null) {
            return $override;
        }

        return (int) config('inventory.low_stock_threshold', 10);
    }

    /**
     * Retrieve products whose stock is strictly below the threshold.
     *
     * @return Collection<int, Product>
     */
    public function getLowStockProducts(?int $threshold = null): Collection
    {
        $limit = $this->getLowStockThreshold($threshold);

        return Product::query()
            ->lowStock($limit)
            ->orderBy('stock_quantity')
            ->orderBy('name')
            ->get();
    }

    /**
     * Lock product rows in a consistent ascending ID order inside an active transaction
     * to prevent deadlocks and overselling across concurrent billing counters.
     *
     * @param  array<int>  $productIds
     * @return Collection<int, Product>
     */
    public function lockProductsInOrder(array $productIds): Collection
    {
        $sortedIds = array_values(array_unique(array_map('intval', $productIds)));
        sort($sortedIds);

        return Product::query()
            ->whereIn('id', $sortedIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
    }

    /**
     * Validate stock for a locked product row and deduct the requested quantity.
     *
     * @throws InsufficientStockException
     */
    public function deductStock(Product $product, int $quantity): void
    {
        if ($product->stock_quantity < $quantity) {
            throw new InsufficientStockException(
                productId: $product->id,
                productName: $product->name,
                productCode: $product->code,
                requested: $quantity,
                available: $product->stock_quantity,
            );
        }

        $product->decrement('stock_quantity', $quantity);
    }
}
