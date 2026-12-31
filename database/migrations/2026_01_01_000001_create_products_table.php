<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->string('name');
            $table->string('code', 50)->unique();
            $table->decimal('price', 12, 2);
            $table->decimal('tax_percentage', 5, 2)->default(0.00);
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->timestamps();

            $table->index('name');
            $table->index('stock_quantity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
