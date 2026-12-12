<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feed_refills', function (Blueprint $table) {
            $table->id();

            $table->foreignId('feed_inventory_id')
                ->constrained('feed_inventory')
                ->cascadeOnDelete();

            $table->decimal('quantity_added', 10, 2);
            $table->string('unit')->default('g');
            $table->decimal('previous_quantity', 10, 2);
            $table->decimal('new_quantity', 10, 2);
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feed_refills');
    }
};
