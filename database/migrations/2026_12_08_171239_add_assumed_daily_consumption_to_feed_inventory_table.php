<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feed_inventory', function (Blueprint $table) {
            $table->decimal('assumed_daily_consumption_kg', 10, 3)
                ->nullable()
                ->after('minimum_stock');
        });
    }

    public function down(): void
    {
        Schema::table('feed_inventory', function (Blueprint $table) {
            $table->dropColumn('assumed_daily_consumption_kg');
        });
    }
};