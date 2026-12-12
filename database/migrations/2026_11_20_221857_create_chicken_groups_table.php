<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        
Schema::create('chicken_groups', function (Blueprint $table) {
    $table->id();
    $table->string('group_name');
    $table->integer('number_of_chickens');
    $table->string('chicken_type')->nullable();
    $table->date('date_added')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chicken_groups');
    }
};
