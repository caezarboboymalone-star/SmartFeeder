<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backup_feeding_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('feeding_command_id')
                ->nullable()
                ->constrained('feeding_commands')
                ->nullOnDelete();

            $table->foreignId('source_schedule_id')
                ->nullable()
                ->constrained('feeding_schedules')
                ->nullOnDelete();

            $table->string('event_type');
            $table->string('status')->default('pending');
            $table->text('details')->nullable();
            $table->timestamp('occurred_at')->useCurrent();

            $table->timestamps();

            $table->index('event_type');
            $table->index('occurred_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_feeding_histories');
    }
};
