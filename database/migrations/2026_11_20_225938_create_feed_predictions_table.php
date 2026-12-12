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
       Schema::create('feed_predictions', function (Blueprint $table) {
    $table->id();

    $table->decimal('current_feed_grams', 10, 2);
    $table->decimal('predicted_daily_consumption', 10, 2);
    $table->decimal('predicted_remaining_days', 8, 2)->nullable();

    $table->date('predicted_depletion_date')->nullable();

    $table->decimal('predicted_remaining_grams', 10, 2)->nullable();
    $table->timestamp('prediction_generated_at')->useCurrent();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feed_predictions');
    }
};
