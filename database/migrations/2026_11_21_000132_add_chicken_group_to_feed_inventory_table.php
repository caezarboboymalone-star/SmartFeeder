<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('feed_inventory', 'chicken_group_id')) {
            Schema::table('feed_inventory', function (Blueprint $table) {
                $table->foreignId('chicken_group_id')
                      ->nullable()
                      ->constrained('chicken_groups')
                      ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        // Keep the existing column.
    }
};
