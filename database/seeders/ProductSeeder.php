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
                'image' => null,
                'price' => '60.00',
                'tax_percentage' => '5.00',
                'stock_quantity' => 50,
            ],
            [
                'name' => 'Sugar',
                'code' => 'SUGAR-002',
                'image' => null,
                'price' => '45.00',
                'tax_percentage' => '5.00',
                'stock_quantity' => 40,
            ],
            [
                'name' => 'Cooking Oil',
                'code' => 'OIL-003',
                'image' => null,
                'price' => '160.00',
                'tax_percentage' => '12.00',
                'stock_quantity' => 8, // Low stock
            ],
            [
                'name' => 'Wheat Flour',
                'code' => 'FLOUR-004',
                'image' => null,
                'price' => '55.00',
                'tax_percentage' => '5.00',
                'stock_quantity' => 35,
            ],
            [
                'name' => 'Soap',
                'code' => 'SOAP-005',
                'image' => null,
                'price' => '35.00',
                'tax_percentage' => '18.00',
                'stock_quantity' => 6, // Low stock
            ],
            [
                'name' => 'Milk',
                'code' => 'MILK-006',
                'image' => null,
                'price' => '28.00',
                'tax_percentage' => '0.00',
                'stock_quantity' => 60,
            ],
            [
                'name' => 'Biscuits',
                'code' => 'BISC-007',
                'image' => null,
                'price' => '25.00',
                'tax_percentage' => '12.00',
                'stock_quantity' => 9, // Low stock
            ],
            [
                'name' => 'Tea Powder',
                'code' => 'TEA-008',
                'image' => null,
                'price' => '120.00',
                'tax_percentage' => '5.00',
                'stock_quantity' => 24,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['code' => $product['code']],
                $product
            );
        }
    }
}
