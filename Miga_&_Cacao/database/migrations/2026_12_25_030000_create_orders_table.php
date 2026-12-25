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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 30)->default('pago_en_revision')->index();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone_prefix', 4);
            $table->string('customer_phone_number', 10);
            $table->string('delivery_type', 20)->default('retiro');
            $table->text('delivery_address')->nullable();
            $table->string('delivery_reference')->nullable();
            $table->text('customer_notes')->nullable();
            $table->decimal('subtotal_usd', 10, 2)->default(0);
            $table->decimal('total_usd', 10, 2)->default(0);
            $table->decimal('exchange_rate', 12, 2)->nullable();
            $table->decimal('total_bs', 14, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
