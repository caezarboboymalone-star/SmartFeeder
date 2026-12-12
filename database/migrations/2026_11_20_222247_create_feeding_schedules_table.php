<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       
Schema::create('feeding_schedules', function (Blueprint $table) {
    $table->id();

    $table->foreignId('chicken_group_id')
          ->constrained('chicken_groups')
          ->cascadeOnDelete();

    $table->time('feeding_time');
    $table->decimal('feed_amount', 8, 2);
    $table->string('days')->nullable();
    $table->boolean('is_active')->default(true);
    $table->text('notes')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeding_schedules');
    }
};
