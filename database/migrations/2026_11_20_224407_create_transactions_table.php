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
        Schema::create('transactions', function (Blueprint $table) {
    $table->id();

    $table->string('transaction_code')->unique();
    $table->string('customer_name')->nullable();

    $table->decimal('total_amount', 10, 2);
    $table->string('payment_method')->default('QR Payment');
    $table->string('payment_status')->default('PENDING');

    $table->timestamp('transaction_date')->useCurrent();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
