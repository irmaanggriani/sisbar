<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();

            // Karyawan yang mengajukan permintaan
            $table->unsignedBigInteger('user_id');

            // Produk yang diminta
            $table->unsignedBigInteger('product_id');

            // Jumlah barang yang diminta
            $table->integer('quantity')->default(1);

            // Alasan permintaan
            $table->text('reason')->nullable();

            // Status permintaan: pending/approved/rejected
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Tanggal persetujuan / penolakan
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();

            // Catatan dari manajer
            $table->text('manager_note')->nullable();

            // Relasi foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
