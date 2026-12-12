<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeding_commands', function (Blueprint $table) {
            $table->id();

            $table->uuid('command_uuid')->unique();

            $table->foreignId('chicken_group_id')
                ->constrained('chicken_groups')
                ->cascadeOnDelete();

            $table->foreignId('source_schedule_id')
                ->nullable()
                ->constrained('feeding_schedules')
                ->nullOnDelete();

            $table->string('feeding_mode');

            $table->decimal('duration_seconds', 8, 2)->nullable();

            $table->timestamp('scheduled_for')->nullable();

            $table->string('status')->default('pending');

            $table->timestamp('started_at')->nullable();

            $table->timestamp('completed_at')->nullable();

            $table->decimal('actual_feed_grams', 8, 2)->nullable();

            $table->text('result_message')->nullable();

            $table->timestamps();

            $table->unique(
                ['source_schedule_id', 'scheduled_for'],
                'feeding_commands_schedule_time_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeding_commands');
    }
};
