
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('feeding_records', function (Blueprint $table) {
        $table->enum('feeding_mode', ['AUTOMATIC', 'MANUAL'])
              ->default('AUTOMATIC');

        $table->decimal('duration_seconds', 8, 2)->default(0);

        $table->decimal('actual_feed_grams', 10, 2)->default(0);
    });
}

public function down(): void
{
    Schema::table('feeding_records', function (Blueprint $table) {
        $table->dropColumn([
            'feeding_mode',
            'duration_seconds',
            'actual_feed_grams'
        ]);
    });
}
};
