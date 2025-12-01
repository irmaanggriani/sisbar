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
        Schema::table('products', function (Blueprint $table) {

            $columnsToRemove = [
                'product_code',
                'spesification',
                'size',
                'color',
                'price',
                'name',
                'type_code',
                'type_name',
                'description',
                'purchase_price',
                'selling_price'
            ];

            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            if (!Schema::hasColumn('products', 'product_code')) {
                $table->string('product_code')->nullable();
            }

            if (!Schema::hasColumn('products', 'spesification')) {
                $table->string('spesification')->nullable();
            }

            if (!Schema::hasColumn('products', 'size')) {
                $table->string('size')->nullable();
            }

            if (!Schema::hasColumn('products', 'color')) {
                $table->string('color')->nullable();
            }

            if (!Schema::hasColumn('products', 'price')) {
                $table->decimal('price', 10, 2)->nullable();
            }

            if (!Schema::hasColumn('products', 'name')) {
                $table->string('name')->nullable();
            }

            if (!Schema::hasColumn('products', 'type_code')) {
                $table->integer('type_code')->nullable();
            }

            if (!Schema::hasColumn('products', 'type_name')) {
                $table->string('type_name')->nullable();
            }

            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('products', 'purchase_price')) {
                $table->decimal('purchase_price', 10, 2)->nullable();
            }

            if (!Schema::hasColumn('products', 'selling_price')) {
                $table->decimal('selling_price', 10, 2)->nullable();
            }

        });
    }
};
