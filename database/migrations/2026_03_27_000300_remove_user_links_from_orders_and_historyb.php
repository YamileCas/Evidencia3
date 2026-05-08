<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('historyb') && Schema::hasColumn('historyb', 'user_id')) {
            Schema::table('historyb', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }

        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'user_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders') && ! Schema::hasColumn('orders', 'user_id') && Schema::hasTable('users')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('player_id')->constrained('users')->nullOnDelete();
            });
        }

        if (Schema::hasTable('historyb') && ! Schema::hasColumn('historyb', 'user_id') && Schema::hasTable('users')) {
            Schema::table('historyb', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('player_id')->constrained('users')->nullOnDelete();
            });
        }
    }
};
