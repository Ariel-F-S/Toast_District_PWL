<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `status_pesanan` ENUM('menunggu', 'siap_diambil', 'selesai') NOT NULL DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `status_pesanan` ENUM('menunggu', 'selesai') NOT NULL DEFAULT 'menunggu'");
    }
};