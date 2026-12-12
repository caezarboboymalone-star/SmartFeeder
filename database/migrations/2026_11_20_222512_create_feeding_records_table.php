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
        
Schema::create('feeding_records', function (Blueprint $table) {
    $table->id();

    $table->foreignId('chicken_group_id')
          ->constrained('chicken_groups')
          ->cascadeOnDelete();

    $table->dateTime('feeding_datetime');
    $table->decimal('feed_amount', 8, 2);
    $table->string('feeding_status')->default('completed');
    $table->text('remarks')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeding_records');
    }
};
