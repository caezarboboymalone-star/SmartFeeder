<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('sensor_readings', 'distance_cm')) {
            Schema::table('sensor_readings', function (Blueprint $table) {
                $table->dropColumn('distance_cm');
            });
        }

        if (Schema::hasColumn('sensor_readings', 'feed_level')) {
            Schema::table('sensor_readings', function (Blueprint $table) {
                $table->dropColumn('feed_level');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('sensor_readings', 'distance_cm')) {
            Schema::table('sensor_readings', function (Blueprint $table) {
                $table->decimal('distance_cm', 8, 2)->nullable();
            });
        }

        if (!Schema::hasColumn('sensor_readings', 'feed_level')) {
            Schema::table('sensor_readings', function (Blueprint $table) {
                $table->decimal('feed_level', 8, 2)->nullable();
            });
        }
    }
};
