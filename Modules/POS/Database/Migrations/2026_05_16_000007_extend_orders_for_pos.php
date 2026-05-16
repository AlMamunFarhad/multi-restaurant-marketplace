<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'sales_channel')) {
                $table->string('sales_channel')->nullable()->after('tnx_info'); // web|api|pos
            }
            if (!Schema::hasColumn('orders', 'pos_terminal_id')) {
                $table->unsignedBigInteger('pos_terminal_id')->nullable()->after('sales_channel');
            }
            if (!Schema::hasColumn('orders', 'pos_shift_id')) {
                $table->unsignedBigInteger('pos_shift_id')->nullable()->after('pos_terminal_id');
            }
            if (!Schema::hasColumn('orders', 'cashier_id')) {
                $table->unsignedBigInteger('cashier_id')->nullable()->after('pos_shift_id');
            }
            if (!Schema::hasColumn('orders', 'receipt_number')) {
                $table->string('receipt_number')->nullable()->after('cashier_id');
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('receipt_number');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['restaurant_id', 'sales_channel', 'created_at'], 'orders_restaurant_channel_created_idx');
            $table->index(['receipt_number'], 'orders_receipt_number_idx');
            $table->index(['pos_shift_id'], 'orders_pos_shift_idx');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'paid_at')) {
                $table->dropColumn('paid_at');
            }
            if (Schema::hasColumn('orders', 'receipt_number')) {
                $table->dropColumn('receipt_number');
            }
            if (Schema::hasColumn('orders', 'cashier_id')) {
                $table->dropColumn('cashier_id');
            }
            if (Schema::hasColumn('orders', 'pos_shift_id')) {
                $table->dropColumn('pos_shift_id');
            }
            if (Schema::hasColumn('orders', 'pos_terminal_id')) {
                $table->dropColumn('pos_terminal_id');
            }
            if (Schema::hasColumn('orders', 'sales_channel')) {
                $table->dropColumn('sales_channel');
            }
        });
    }
};

