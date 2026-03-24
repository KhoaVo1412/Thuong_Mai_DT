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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custommer_id')->constrained('custommers')->onDelete('cascade'); // Link to unified customers table
            $table->decimal('total_amount', 10, 2); // Total order amount
            $table->string('status')->default('Chưa Duyệt'); // Order status
            $table->string('shipping_address')->nullable(); // Shipping address, can be different from customer address
            $table->string('payment_method')->nullable(); // Payment method
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
