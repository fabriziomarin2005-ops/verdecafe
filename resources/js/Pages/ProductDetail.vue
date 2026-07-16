<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { useCart } from '@/Composables/useCart';

defineProps({
    producto: {
        type: Object,
        required: true
    }
});

const { agregarAlCarrito } = useCart();
</script>

<template>
    <Head :title="producto.name" />

    <PublicLayout>
        <div class="pt-32 pb-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Botón de regreso -->
            <a href="/#catalogo" class="inline-flex items-center gap-2 text-[#a68a73] hover:text-[#0a4b33] font-bold tracking-wide transition-colors mb-8 uppercase text-xs">
                <v-icon size="small">mdi-arrow-left</v-icon>
                Volver al catálogo
            </a>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20">

                <!-- Columna Izquierda: Galería / Imagen Principal -->
                <div class="relative w-full aspect-square md:aspect-[4/5] rounded-[32px] overflow-hidden bg-white clay-card flex items-center justify-center p-4">
                    <img v-if="producto.image_path" :src="producto.image_path" :alt="producto.name" class="w-full h-full object-cover rounded-[24px]">
                    <v-icon v-else size="150" color="#d2cbbe">mdi-flower-tulip-outline</v-icon>
                </div>

                <!-- Columna Derecha: Información de la Planta -->
                <div class="flex flex-col justify-center">

                    <p class="text-xs font-black text-[#a68a73] uppercase tracking-widest mb-2">
                        {{ producto.category ? producto.category.name : 'Vivero' }}
                    </p>

                    <h1 class="text-4xl md:text-5xl font-black text-[#5d4037] leading-tight mb-4 tracking-tight">
                        {{ producto.name }}
                    </h1>

                    <div class="text-3xl font-black text-[#0a4b33] mb-8">
                        ${{ producto.price }}
                    </div>

                    <!-- Botón de compra grande -->
                    <button
                        @click="agregarAlCarrito(producto)"
                        class="w-full sm:w-auto px-10 py-5 bg-[#0a4b33] text-white font-black rounded-[20px] clay-btn-add hover:scale-[1.02] active:scale-95 transition-all text-sm tracking-widest uppercase mb-10 flex items-center justify-center gap-3"
                    >
                        <v-icon>mdi-basket-plus</v-icon>
                        Agregar a la canasta
                    </button>

                    <!-- Descripción técnica e historia -->
                    <div class="prose prose-p:text-[#8b5a2b] prose-p:font-bold prose-p:leading-relaxed mb-10">
                        <p>{{ producto.description }}</p>
                    </div>

                    <!-- Tarjetas de cuidados -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-[#d2cbbe] pt-8">

                        <div v-if="producto.sunlight_requirement" class="bg-white p-4 rounded-[20px] border border-[#d2cbbe] flex flex-col items-center text-center">
                            <v-icon color="#e6a817" size="large" class="mb-2">mdi-white-balance-sunny</v-icon>
                            <span class="text-[10px] uppercase tracking-widest text-[#a68a73] font-black mb-1">Luz</span>
                            <span class="text-sm font-bold text-[#5d4037]">{{ producto.sunlight_requirement }}</span>
                        </div>

                        <div v-if="producto.watering_frequency" class="bg-white p-4 rounded-[20px] border border-[#d2cbbe] flex flex-col items-center text-center">
                            <v-icon color="#4a90e2" size="large" class="mb-2">mdi-water</v-icon>
                            <span class="text-[10px] uppercase tracking-widest text-[#a68a73] font-black mb-1">Riego</span>
                            <span class="text-sm font-bold text-[#5d4037]">{{ producto.watering_frequency }}</span>
                        </div>

                        <div v-if="producto.difficulty_level" class="bg-white p-4 rounded-[20px] border border-[#d2cbbe] flex flex-col items-center text-center">
                            <v-icon color="#0a4b33" size="large" class="mb-2">mdi-sprout</v-icon>
                            <span class="text-[10px] uppercase tracking-widest text-[#a68a73] font-black mb-1">Dificultad</span>
                            <span class="text-sm font-bold text-[#5d4037]">{{ producto.difficulty_level }}</span>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </PublicLayout>
</template>

<style scoped>
.clay-card {
    box-shadow: 12px 12px 24px rgba(210, 203, 190, 0.6),
    -12px -12px 24px #ffffff,
    inset 2px 2px 6px rgba(255,255,255,0.9);
}

.clay-btn-add {
    box-shadow: 4px 4px 10px rgba(10, 75, 51, 0.3),
    inset 2px 2px 5px rgba(255,255,255,0.25);
}
</style>
