<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_prediction_histories', function (Blueprint $table) {
            $table->foreignId('source_schedule_id')
                ->nullable()
                ->after('id')
                ->constrained('feeding_schedules')
                ->nullOnDelete();

            $table->unique(
                'source_schedule_id',
                'ai_prediction_schedule_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('ai_prediction_histories', function (Blueprint $table) {
            $table->dropUnique('ai_prediction_schedule_unique');
            $table->dropConstrainedForeignId('source_schedule_id');
        });
    }
};
