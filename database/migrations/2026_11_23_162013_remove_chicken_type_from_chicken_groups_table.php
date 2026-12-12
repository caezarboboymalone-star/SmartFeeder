<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Keep existing flock records but remove the chicken type category.
        Schema::table('chicken_groups', function (Blueprint $table) {
            $table->dropColumn('chicken_type');
        });
    }

    public function down(): void
    {
        Schema::table('chicken_groups', function (Blueprint $table) {
            $table->string('chicken_type')->default('Broiler');
        });
    }
};
