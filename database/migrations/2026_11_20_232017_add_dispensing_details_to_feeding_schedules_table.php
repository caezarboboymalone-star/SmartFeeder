
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feeding_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('feeding_schedules', 'duration_seconds')) {
                $table->decimal('duration_seconds', 8, 2)->default(0);
            }

            if (!Schema::hasColumn('feeding_schedules', 'feed_amount_grams')) {
                $table->decimal('feed_amount_grams', 10, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('feeding_schedules', function (Blueprint $table) {
            $columns = [
                'duration_seconds',
                'feed_amount_grams'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('feeding_schedules', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
