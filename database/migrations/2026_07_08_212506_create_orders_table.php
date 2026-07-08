<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Llave foránea para el usuario (nullable por si compran como invitados)
            $table->unsignedBigInteger('user_id')->nullable();

            // Datos del cliente
            $table->string('customer_name');
            $table->string('customer_phone', 20);
            $table->text('delivery_address');

            // Datos de la compra
            $table->decimal('total_amount', 10, 2);
            $table->string('status', 50)->default('pending');

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
