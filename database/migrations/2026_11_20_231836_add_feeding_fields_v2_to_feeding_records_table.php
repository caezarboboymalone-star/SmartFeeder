<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feeding_records', function (Blueprint $table) {
            if (!Schema::hasColumn('feeding_records', 'feeding_mode')) {
                $table->enum('feeding_mode', ['AUTOMATIC', 'MANUAL'])
                      ->default('AUTOMATIC');
            }

            if (!Schema::hasColumn('feeding_records', 'duration_seconds')) {
                $table->decimal('duration_seconds', 8, 2)->default(0);
            }

            if (!Schema::hasColumn('feeding_records', 'actual_feed_grams')) {
                $table->decimal('actual_feed_grams', 10, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('feeding_records', function (Blueprint $table) {
            $columns = [
                'feeding_mode',
                'duration_seconds',
                'actual_feed_grams'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('feeding_records', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};