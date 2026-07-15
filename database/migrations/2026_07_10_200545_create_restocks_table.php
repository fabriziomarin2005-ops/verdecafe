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
        Schema::create('restocks', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->nullable(); // Ej: "FACTURA-104", "LOTE-01"
            $table->string('supplier')->nullable(); // Nombre del proveedor o vivero
            $table->decimal('total_cost', 10, 2)->default(0); // Costo total del viaje/compra
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restocks');
    }
};
