<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'image',
        'price',
        'tax_percentage',
        'stock_quantity',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'tax_percentage' => 'decimal:2',
            'stock_quantity' => 'integer',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeLowStock(Builder $query, ?int $threshold = null): Builder
    {
        $limit = $threshold ?? (int) config('inventory.low_stock_threshold', 10);

        return $query->where('stock_quantity', '<', $limit);
    }

    public function isLowStock(?int $threshold = null): bool
    {
        $limit = $threshold ?? (int) config('inventory.low_stock_threshold', 10);

        return $this->stock_quantity < $limit;
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }

        return asset('images/product-placeholder.svg');
    }
}
