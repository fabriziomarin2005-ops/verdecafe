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
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restock_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            $table->integer('quantity'); // Cuántas plantas entraron de este tipo
            $table->decimal('unit_cost', 10, 2)->default(0); // Costo por cada planta
            $table->decimal('total_cost', 10, 2)->default(0); // quantity * unit_cost

            $table->string('type')->default('in'); // 'in' = entrada, 'out' = salida/merma
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};
