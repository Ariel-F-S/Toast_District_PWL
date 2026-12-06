<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE `orders`
            MODIFY COLUMN `status_pesanan` ENUM('menunggu', 'siap_diambil', 'selesai', 'dibatalkan')
            NOT NULL DEFAULT 'menunggu'
        ");

        DB::statement("
            ALTER TABLE `orders`
            MODIFY COLUMN `status_pembayaran` ENUM('belum_lunas', 'dp', 'lunas', 'dibatalkan')
            NOT NULL DEFAULT 'belum_lunas'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE `orders`
            MODIFY COLUMN `status_pesanan` ENUM('menunggu', 'siap_diambil', 'selesai')
            NOT NULL DEFAULT 'menunggu'
        ");

        DB::statement("
            ALTER TABLE `orders`
            MODIFY COLUMN `status_pembayaran` ENUM('belum_lunas', 'dp', 'lunas')
            NOT NULL DEFAULT 'belum_lunas'
        ");
    }
};