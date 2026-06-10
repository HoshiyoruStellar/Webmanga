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
            $table->string('phone', 25);
            $table->text('location');
            $table->text('notes')->nullable();
            $table->longText('cart'); // JSON data
            $table->integer('total');
            $table->enum('status', ['pending', 'confirmed', 'preparing', 'on_the_way', 'delivered', 'cancelled'])->default('pending');
            $table->timestamps();
            $table->index('phone');
            $table->index('status');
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
