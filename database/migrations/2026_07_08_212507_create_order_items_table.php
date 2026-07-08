<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Relación con la tabla orders (Si se borra la orden, se borran sus items)
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            // Relación con tu tabla de productos
            $table->foreignId('product_id')->constrained();

            // Detalle de lo que llevó
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2); // El precio al momento exacto de la compra

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
