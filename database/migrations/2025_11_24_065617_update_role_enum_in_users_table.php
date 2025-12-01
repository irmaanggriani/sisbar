<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1️⃣ Ubah struktur enum dulu, tambahkan Direktur
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Direktur', 'Manajer Gudang', 'Staff Gudang')");

        // 2️⃣ Baru ubah data Staff Gudang menjadi Direktur
        DB::statement("UPDATE users SET role = 'Direktur' WHERE role = 'Staff Gudang'");

        // 3️⃣ Hapus value Staff Gudang dari enum (optional, kalau tidak ingin tersisa)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Direktur', 'Manajer Gudang')");
    }

    public function down(): void
    {
        // Balikkan enum ke lama, tambahkan kembali Staff Gudang
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Staff Gudang', 'Manajer Gudang', 'Direktur')");

        // Kembalikan data Direktur menjadi Staff Gudang
        DB::statement("UPDATE users SET role = 'Staff Gudang' WHERE role = 'Direktur'");

        // Hapus Direktur dari enum jika rollback
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Staff Gudang', 'Manajer Gudang')");
    }
};
