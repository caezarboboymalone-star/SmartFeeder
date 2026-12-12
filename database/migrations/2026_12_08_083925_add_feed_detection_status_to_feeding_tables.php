<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('feeding_commands', 'feed_detection_status')) {
            Schema::table('feeding_commands', function (Blueprint $table) {
                $table->string('feed_detection_status', 30)
                    ->nullable();
            });
        }

        if (! Schema::hasColumn('feeding_records', 'feed_detection_status')) {
            Schema::table('feeding_records', function (Blueprint $table) {
                $table->string('feed_detection_status', 30)
                    ->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('feeding_commands', 'feed_detection_status')) {
            Schema::table('feeding_commands', function (Blueprint $table) {
                $table->dropColumn('feed_detection_status');
            });
        }

        if (Schema::hasColumn('feeding_records', 'feed_detection_status')) {
            Schema::table('feeding_records', function (Blueprint $table) {
                $table->dropColumn('feed_detection_status');
            });
        }
    }
};
