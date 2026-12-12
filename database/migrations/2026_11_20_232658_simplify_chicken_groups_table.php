
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chicken_groups', function (Blueprint $table) {
            $table->dropColumn('group_name');
        });

        Schema::table('chicken_groups', function (Blueprint $table) {
            $table->string('chicken_type')->default('Broiler')->change();
        });
    }

    public function down(): void
    {
        Schema::table('chicken_groups', function (Blueprint $table) {
            $table->string('group_name')->nullable();
            $table->string('chicken_type')->nullable()->change();
        });
    }
};
