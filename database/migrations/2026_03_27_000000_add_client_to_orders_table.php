<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders') && ! Schema::hasColumn('orders', 'client')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('client', 100)->after('order_number');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'client')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('client');
            });
        }
    }
};
