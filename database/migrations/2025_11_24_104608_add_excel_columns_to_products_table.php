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

            if (!Schema::hasColumn('products', 'kode_produk')) {
                $table->string('kode_produk')->nullable()->after('id');
            }

            if (!Schema::hasColumn('products', 'sku')) {
                $table->string('sku')->nullable()->after('kode_produk');
            }

            if (!Schema::hasColumn('products', 'no_jenis')) {
                $table->integer('no_jenis')->nullable()->after('sku');
            }

            if (!Schema::hasColumn('products', 'jenis_produk')) {
                $table->string('jenis_produk')->nullable()->after('no_jenis');
            }

            if (!Schema::hasColumn('products', 'kategori')) {
                $table->string('kategori')->nullable()->after('jenis_produk');
            }

            if (!Schema::hasColumn('products', 'kode')) {
                $table->string('kode')->nullable()->after('kategori');
            }

            if (!Schema::hasColumn('products', 'merk')) {
                $table->string('merk')->nullable()->after('kode');
            }

            if (!Schema::hasColumn('products', 'spesifikasi')) {
                $table->string('spesifikasi')->nullable()->after('merk');
            }

            if (!Schema::hasColumn('products', 'ukuran')) {
                $table->string('ukuran')->nullable()->after('spesifikasi');
            }

            if (!Schema::hasColumn('products', 'warna')) {
                $table->string('warna')->nullable()->after('ukuran');
            }

            if (!Schema::hasColumn('products', 'quantity')) {
                $table->integer('quantity')->default(0)->after('warna');
            }

            if (!Schema::hasColumn('products', 'harga')) {
                $table->decimal('harga', 10, 2)->nullable()->after('quantity');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $columns = [
                'kode_produk',
                'sku',
                'no_jenis',
                'jenis_produk',
                'kategori',
                'kode',
                'merk',
                'spesifikasi',
                'ukuran',
                'warna',
                'quantity',
                'harga'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
