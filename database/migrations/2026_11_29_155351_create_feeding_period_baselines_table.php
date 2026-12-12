<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeding_period_baselines', function (Blueprint $table) {
            $table->id();
            $table->string('period_name');
            $table->time('expected_time');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('period_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeding_period_baselines');
    }
};
