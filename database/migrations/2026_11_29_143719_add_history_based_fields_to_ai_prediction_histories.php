<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_prediction_histories', function (Blueprint $table) {

            $table->foreignId('chicken_group_id')
                ->nullable()
                ->after('source_schedule_id')
                ->constrained('chicken_groups')
                ->nullOnDelete();

            $table->dateTime('expected_feeding_at')
                ->nullable()
                ->after('chicken_group_id');

            $table->foreignId('backup_command_id')
                ->nullable()
                ->after('expected_feeding_at')
                ->constrained('feeding_commands')
                ->nullOnDelete();

            $table->unique(
                ['chicken_group_id', 'expected_feeding_at'],
                'ai_prediction_group_period_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('ai_prediction_histories', function (Blueprint $table) {

            $table->dropUnique(
                'ai_prediction_group_period_unique'
            );

            $table->dropConstrainedForeignId('backup_command_id');

            $table->dropConstrainedForeignId('chicken_group_id');

            $table->dropColumn('expected_feeding_at');
        });
    }
};
