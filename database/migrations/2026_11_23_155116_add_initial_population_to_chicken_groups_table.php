
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chicken_groups', function (Blueprint $table) {
            $table->unsignedInteger('initial_population')
                ->nullable()
                ->after('number_of_chickens');
        });

        // Preserve existing population values.
        DB::table('chicken_groups')->update([
            'initial_population' => DB::raw('number_of_chickens')
        ]);
    }

    public function down(): void
    {
        Schema::table('chicken_groups', function (Blueprint $table) {
            $table->dropColumn('initial_population');
        });
    }
};
