<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_prediction_histories', function (Blueprint $table) {
            $table->id();

            // AI input features
            $table->unsignedInteger('day_index');
            $table->unsignedTinyInteger('day_of_week');
            $table->string('feeding_period');
            $table->unsignedTinyInteger('scheduled_hour');
            $table->unsignedInteger('chicken_count');
            $table->decimal('recent_failure_rate', 5, 4);
            $table->boolean('machine_online_before_schedule');
            $table->boolean('wifi_available_before_schedule');

            // AI prediction results
            $table->boolean('backup_needed');
            $table->decimal('backup_probability', 7, 4);
            $table->decimal('threshold', 7, 4);
            $table->string('recommendation');

            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_prediction_histories');
    }
};
