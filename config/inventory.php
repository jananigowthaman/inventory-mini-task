<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Low-Stock Threshold
    |--------------------------------------------------------------------------
    |
    | Products with a stock_quantity strictly below this value are considered
    | low-stock across the API and web dashboard.
    |
    */
    'low_stock_threshold' => (int) env('INVENTORY_LOW_STOCK_THRESHOLD', 10),

    /*
    |--------------------------------------------------------------------------
    | Store Metadata
    |--------------------------------------------------------------------------
    */
    'store_name' => env('STORE_NAME', 'Retail Store'),
    'store_address' => env('STORE_ADDRESS', '42 Market Street, Commercial District'),
    'store_phone' => env('STORE_PHONE', '+91 98765 43210'),
    'currency_symbol' => env('STORE_CURRENCY_SYMBOL', '₹'),
];
