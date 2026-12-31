<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $threshold = $this->inventoryService->getLowStockThreshold();

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('products.index', compact('products', 'search', 'threshold'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Product '{$product->name}' ({$product->code}) created successfully.");
    }

    public function show(Product $product): View
    {
        $threshold = $this->inventoryService->getLowStockThreshold();
        $recentOrderItems = $product->orderItems()
            ->with(['order.customer', 'order.billingCounter', 'order.biller'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('products.show', compact('product', 'threshold', 'recentOrderItems'));
    }

    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $oldImage = $product->image;
            $data['image'] = $request->file('image')->store('products', 'public');

            if ($oldImage && ! str_ends_with($oldImage, '.svg') && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $product->update($data);

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Product '{$product->name}' updated successfully. Historical order snapshots remain unchanged.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            return back()->with(
                'error',
                "Cannot delete '{$product->name}' because it is linked to historical orders. Update its stock to 0 instead."
            );
        }

        if ($product->image && ! str_ends_with($product->image, '.svg') && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', "Product '{$name}' deleted successfully.");
    }
}
