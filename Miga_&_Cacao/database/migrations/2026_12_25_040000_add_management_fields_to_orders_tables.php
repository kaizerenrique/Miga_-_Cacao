<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('customer_notes');
            $table->timestamp('cancelled_at')->nullable()->after('total_bs');
            $table->timestamp('stock_restored_at')->nullable()->after('cancelled_at');
        });

        Schema::table('order_payments', function (Blueprint $table) {
            $table->timestamp('verified_at')->nullable()->after('status');
            $table->foreignId('verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            $table->text('review_notes')->nullable()->after('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn(['verified_at', 'review_notes']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['admin_notes', 'cancelled_at', 'stock_restored_at']);
        });
    }
};
