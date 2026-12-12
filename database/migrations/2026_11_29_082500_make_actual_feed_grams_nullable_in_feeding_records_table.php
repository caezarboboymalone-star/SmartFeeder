<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feeding_records', function (Blueprint $table) {
            $table->decimal('actual_feed_grams', 10, 2)
                ->nullable()
                ->default(null)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('feeding_records', function (Blueprint $table) {
            $table->decimal('actual_feed_grams', 10, 2)
                ->default(0)
                ->nullable(false)
                ->change();
        });
    }
};
