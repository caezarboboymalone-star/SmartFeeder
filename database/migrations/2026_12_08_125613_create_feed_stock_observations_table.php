<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feed_stock_observations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('feed_inventory_id')
                ->constrained('feed_inventory')
                ->cascadeOnDelete();

            $table->decimal('observed_quantity_grams', 12, 2);

            $table->dateTime('observed_at');

            $table->timestamps();

            $table->index(['feed_inventory_id', 'observed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feed_stock_observations');
    }
};
