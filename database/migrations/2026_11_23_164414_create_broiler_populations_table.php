<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('broiler_populations', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('initial_population')->default(0);
            $table->unsignedInteger('current_population')->default(0);
            $table->timestamps();
        });

        // Transfer existing population totals into one record.
        $initialPopulation = DB::table('chicken_groups')
            ->sum('initial_population');

        $currentPopulation = DB::table('chicken_groups')
            ->sum('number_of_chickens');

        DB::table('broiler_populations')->insert([
            'initial_population' => $initialPopulation,
            'current_population' => $currentPopulation,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('broiler_populations');
    }
};
