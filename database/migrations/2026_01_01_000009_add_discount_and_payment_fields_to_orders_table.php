<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('discount_amount', 12, 2)->default(0.00)->after('tax_amount');
            $table->string('payment_method', 30)->default('cash')->after('status');
            $table->string('payment_status', 20)->default('paid')->after('payment_method');
            $table->decimal('paid_amount', 12, 2)->default(0.00)->after('payment_status');
            $table->decimal('due_amount', 12, 2)->default(0.00)->after('paid_amount');
            $table->decimal('change_amount', 12, 2)->default(0.00)->after('due_amount');
            $table->text('notes')->nullable()->after('change_amount');

            $table->index('payment_status');
            $table->index('payment_method');
        });

        // Backfill existing orders as fully paid
        DB::table('orders')
            ->where('paid_amount', 0)
            ->where('due_amount', 0)
            ->update([
                'paid_amount' => DB::raw('grand_total'),
                'payment_status' => 'paid',
            ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['payment_status']);
            $table->dropIndex(['payment_method']);
            $table->dropColumn([
                'discount_amount',
                'payment_method',
                'payment_status',
                'paid_amount',
                'due_amount',
                'change_amount',
                'notes',
            ]);
        });
    }
};
