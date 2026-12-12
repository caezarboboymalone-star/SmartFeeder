<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'ai_prediction_histories',
        'feed_inventory',
        'feeding_commands',
        'feeding_records',
        'feeding_schedules',
    ];

    public function up(): void
    {
        // Preserve existing chicken group associations before removing them.
        Schema::create('legacy_chicken_group_links', function (Blueprint $table) {
            $table->id();
            $table->string('source_table');
            $table->unsignedBigInteger('source_id');
            $table->unsignedBigInteger('chicken_group_id');
            $table->unique(['source_table', 'source_id']);
        });

        foreach ($this->tables as $tableName) {
            $rows = DB::table($tableName)
                ->whereNotNull('chicken_group_id')
                ->get(['id', 'chicken_group_id']);

            foreach ($rows as $row) {
                DB::table('legacy_chicken_group_links')->insert([
                    'source_table' => $tableName,
                    'source_id' => $row->id,
                    'chicken_group_id' => $row->chicken_group_id,
                ]);
            }
        }

        // Remove foreign keys and group columns.
        $foreignKeys = [
            'ai_prediction_histories' => 'ai_prediction_histories_chicken_group_id_foreign',
            'feed_inventory' => 'feed_inventory_chicken_group_id_foreign',
            'feeding_commands' => 'feeding_commands_chicken_group_id_foreign',
            'feeding_records' => 'feeding_records_chicken_group_id_foreign',
            'feeding_schedules' => 'feeding_schedules_chicken_group_id_foreign',
        ];

        foreach ($foreignKeys as $tableName => $foreignKey) {
            Schema::table($tableName, function (Blueprint $table) use ($foreignKey) {
                $table->dropForeign($foreignKey);
                $table->dropColumn('chicken_group_id');
            });
        }

        // Actual feed weight is no longer measured.
        Schema::table('feeding_records', function (Blueprint $table) {
            $table->decimal('feed_amount', 8, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Restore the group ID columns as nullable columns.
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->unsignedBigInteger('chicken_group_id')->nullable();
            });
        }

        // Restore the historical group associations.
        foreach (DB::table('legacy_chicken_group_links')->get() as $link) {
            DB::table($link->source_table)
                ->where('id', $link->source_id)
                ->update(['chicken_group_id' => $link->chicken_group_id]);
        }

        // Restore foreign key constraints.
        $foreignKeys = [
            'ai_prediction_histories',
            'feed_inventory',
            'feeding_commands',
            'feeding_records',
            'feeding_schedules',
        ];

        foreach ($foreignKeys as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreign('chicken_group_id')
                    ->references('id')
                    ->on('chicken_groups')
                    ->cascadeOnDelete();
            });
        }

        // Restore the original NOT NULL behavior for feed_amount.
        DB::table('feeding_records')
            ->whereNull('feed_amount')
            ->update(['feed_amount' => 0]);

        Schema::table('feeding_records', function (Blueprint $table) {
            $table->decimal('feed_amount', 8, 2)->nullable(false)->change();
        });

        Schema::dropIfExists('legacy_chicken_group_links');
    }
};
