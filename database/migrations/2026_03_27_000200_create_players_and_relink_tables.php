<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('players')) {
            Schema::create('players', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('player_number')->unique();
                $table->string('name', 100);
                $table->string('password');
                $table->enum('role', ['Usuario', 'Empleado', 'Admin'])->default('Usuario');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('orders') && ! Schema::hasColumn('orders', 'player_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('player_id')->nullable()->after('order_number')->constrained('players')->nullOnDelete();
            });
        }

        if (Schema::hasTable('historyb') && ! Schema::hasColumn('historyb', 'player_id')) {
            Schema::table('historyb', function (Blueprint $table) {
                $table->foreignId('player_id')->nullable()->after('id')->constrained('players')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('historyb') && Schema::hasColumn('historyb', 'player_id')) {
            Schema::table('historyb', function (Blueprint $table) {
                $table->dropConstrainedForeignId('player_id');
            });
        }

        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'player_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropConstrainedForeignId('player_id');
            });
        }

        Schema::dropIfExists('players');
    }
};
