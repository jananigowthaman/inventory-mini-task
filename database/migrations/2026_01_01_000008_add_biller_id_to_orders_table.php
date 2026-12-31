<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('biller_id')
                ->nullable()
                ->after('billing_counter_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->index('biller_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['biller_id']);
            $table->dropIndex(['biller_id']);
            $table->dropColumn('biller_id');
        });
    }
};
