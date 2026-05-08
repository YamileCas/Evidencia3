<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status ENUM('Pendiente', 'En preparación', 'En camino', 'Entregado', 'Cancelado') DEFAULT 'Pendiente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status ENUM('Process', 'Completed', 'Cancelled') DEFAULT 'Process'");
    }
};