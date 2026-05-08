<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('players')) {
            return;
        }

        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('player_number')->unique();
            $table->string('name', 100);
            $table->string('password');
            $table->enum('role', ['cliente', 'ventas', 'ruta', 'almacen', 'admin'])->default('cliente');
            $table->string('client_code')->nullable()->unique();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};