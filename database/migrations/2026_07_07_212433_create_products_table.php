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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');

            // Datos comerciales
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->string('sku')->unique()->nullable();

            // Atributos específicos del vivero
            $table->string('sunlight_requirement')->nullable(); // Ej: Sombra, Sol directo, Media sombra
            $table->string('watering_frequency')->nullable(); // Ej: 1 vez por semana
            $table->string('difficulty_level')->nullable(); // Ej: Principiante, Experto

            // Control de visualización
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true); // Para ocultar plantas sin borrarlas

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
