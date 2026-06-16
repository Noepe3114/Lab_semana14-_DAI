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
            $table->foreignId('product_id')->constrained(); // <-- Relación con productos
            $table->string('customer_name');               // <-- Nombre del estudiante/cliente
            $table->decimal('total', 8, 2);                // <-- Total de la compra
            $table->string('status')->default('pending');  // <-- Estado del pago
            $table->string('stripe_payment_id')->nullable(); // <-- Código de Stripe pi_...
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