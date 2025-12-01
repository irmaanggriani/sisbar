<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1️⃣ Tambah semua nilai enum lama + baru (supaya tidak error)
        DB::statement("
            ALTER TABLE users 
            MODIFY COLUMN role ENUM(
                'Admin',
                'Direktur',
                'Manajer',
                'Manajer Gudang',
                'Karyawan'
            ) NOT NULL
        ");

        // 2️⃣ Update role
        DB::statement("UPDATE users SET role = 'Manajer' WHERE role = 'Admin'");
        DB::statement("UPDATE users SET role = 'Karyawan' WHERE role = 'Manajer Gudang'");

        // 3️⃣ Set enum final (tanpa User)
        DB::statement("
            ALTER TABLE users 
            MODIFY COLUMN role ENUM(
                'Direktur',
                'Manajer',
                'Karyawan'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        // Tambah semua lagi agar aman rollback
        DB::statement("
            ALTER TABLE users 
            MODIFY COLUMN role ENUM(
                'Direktur',
                'Admin',
                'Manajer Gudang',
                'Manajer',
                'Karyawan'
            ) NOT NULL
        ");

        // Kembalikan data
        DB::statement("UPDATE users SET role = 'Admin' WHERE role = 'Manajer'");
        DB::statement("UPDATE users SET role = 'Manajer Gudang' WHERE role = 'Karyawan'");

        // Enum rollback final
        DB::statement("
            ALTER TABLE users 
            MODIFY COLUMN role ENUM(
                'Admin',
                'Direktur',
                'Manajer Gudang'
            ) NOT NULL
        ");
    }
};
