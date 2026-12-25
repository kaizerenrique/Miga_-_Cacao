<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('type', 20)->default('insumo')->after('category_id')->index();
            $table->string('unit', 50)->nullable()->after('price');
            $table->unsignedInteger('stock')->nullable()->after('unit');
        });

        DB::table('products')
            ->whereIn('category_id', function ($query) {
                $query->select('id')->from('categories')->where('slug', 'postres-por-encargo');
            })
            ->update(['type' => 'por_encargo', 'stock' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn(['type', 'unit', 'stock']);
        });
    }
};
