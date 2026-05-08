<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE players MODIFY role ENUM('cliente', 'ventas', 'ruta', 'almacen', 'admin') DEFAULT 'cliente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE players MODIFY role ENUM('Usuario', 'Empleado', 'Admin') DEFAULT 'Usuario'");
    }
};