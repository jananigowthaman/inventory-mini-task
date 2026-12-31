<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Rice',
                'code' => 'RICE-001',
                'image' => 'products/rice.svg',
                'price' => '60.00',
                'tax_percentage' => '5.00',
                'stock_quantity' => 50,
            ],
            [
                'name' => 'Sugar',
                'code' => 'SUGAR-002',
                'image' => 'products/sugar.svg',
                'price' => '45.00',
                'tax_percentage' => '5.00',
                'stock_quantity' => 40,
            ],
            [
                'name' => 'Cooking Oil',
                'code' => 'OIL-003',
                'image' => 'products/cooking-oil.svg',
                'price' => '160.00',
                'tax_percentage' => '12.00',
                'stock_quantity' => 8, // Low stock
            ],
            [
                'name' => 'Wheat Flour',
                'code' => 'FLOUR-004',
                'image' => 'products/wheat-flour.svg',
                'price' => '55.00',
                'tax_percentage' => '5.00',
                'stock_quantity' => 35,
            ],
            [
                'name' => 'Soap',
                'code' => 'SOAP-005',
                'image' => 'products/soap.svg',
                'price' => '35.00',
                'tax_percentage' => '18.00',
                'stock_quantity' => 6, // Low stock
            ],
            [
                'name' => 'Milk',
                'code' => 'MILK-006',
                'image' => 'products/milk.svg',
                'price' => '28.00',
                'tax_percentage' => '0.00',
                'stock_quantity' => 60,
            ],
            [
                'name' => 'Biscuits',
                'code' => 'BISC-007',
                'image' => 'products/biscuits.svg',
                'price' => '25.00',
                'tax_percentage' => '12.00',
                'stock_quantity' => 9, // Low stock
            ],
            [
                'name' => 'Tea Powder',
                'code' => 'TEA-008',
                'image' => 'products/tea-powder.svg',
                'price' => '120.00',
                'tax_percentage' => '5.00',
                'stock_quantity' => 24,
            ],
        ];

        foreach ($products as $product) {
            $existing = Product::where('code', $product['code'])->first();

            if ($existing) {
                // Attach default artwork if no image was set yet (repeatable without overwriting stock/edits)
                if (! $existing->image) {
                    $existing->update(['image' => $product['image']]);
                }
            } else {
                Product::create($product);
            }
        }
    }
}
