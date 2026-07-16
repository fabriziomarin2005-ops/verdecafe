<script setup>
import { useCart } from '@/Composables/useCart';
import { Link } from '@inertiajs/vue3';
defineProps({
    productos: {
        type: Array,
        required: true
    }
});

const { agregarAlCarrito } = useCart();
</script>

<template>
    <section id="catalogo" class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-black text-[#5d4037] tracking-tight">Recién Llegadas</h2>
            <div class="w-24 h-1.5 bg-[#0a4b33] mx-auto mt-6 rounded-full opacity-80"></div>
            <p class="mt-4 font-bold text-[#a68a73]">Descubre las plantas que están listas para irse a casa contigo.</p>
        </div>

        <div v-if="productos && productos.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

            <div v-for="producto in productos" :key="producto.id" class="bg-white rounded-[32px] p-4 clay-card flex flex-col transition-transform duration-300 hover:-translate-y-2 group">


                <div class="relative w-full aspect-square rounded-[24px] overflow-hidden bg-[#f5f2eb] mb-4">
                    <Link :href="route('producto.show', producto.slug)" class="block w-full h-full">
                        <img v-if="producto.image_path" :src="producto.image_path" :alt="producto.name" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                        <v-icon v-else size="100" color="#d2cbbe" class="absolute inset-0 m-auto">mdi-flower-tulip-outline</v-icon>
                    </Link>

                    <div v-if="producto.difficulty_level" class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-[#8b5a2b] text-[10px] font-black uppercase tracking-wider px-4 py-2 rounded-full shadow-sm pointer-events-none">
                        {{ producto.difficulty_level }}
                    </div>
                </div>

                <div class="flex-1 flex flex-col px-2">
                    <p class="text-[10px] font-black text-[#a68a73] uppercase tracking-widest mb-1">
                        {{ producto.category ? producto.category.name : 'Vivero' }}
                    </p>


                    <h3 class="text-xl font-black text-[#5d4037] leading-tight mb-4 hover:text-[#0a4b33] transition-colors">
                        <Link :href="route('producto.show', producto.slug)">
                            {{ producto.name }}
                        </Link>
                    </h3>

                    <div class="mt-auto flex items-center justify-between">
                        <span class="text-2xl font-black text-[#0a4b33]">${{ producto.price }}</span>

                        <button @click="agregarAlCarrito(producto)" class="w-12 h-12 rounded-full bg-[#f5f2eb] text-[#0a4b33] flex items-center justify-center transition-all clay-btn-add hover:bg-[#0a4b33] hover:text-white group/btn">
                            <v-icon size="small" class="group-hover/btn:scale-110 transition-transform">mdi-basket-plus</v-icon>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="p-20 text-center text-[#a68a73] font-bold border-2 border-dashed border-[#d2cbbe] rounded-[36px]">
            <v-icon size="x-large" color="#a68a73" class="mb-4">mdi-sprout</v-icon>
            <p>El vivero está preparando nuevas plantas. ¡Vuelve pronto!</p>
        </div>

    </section>
</template>

<style scoped>
.clay-card {
    box-shadow: 12px 12px 24px rgba(210, 203, 190, 0.6),
    -12px -12px 24px #ffffff,
    inset 2px 2px 6px rgba(255,255,255,0.9);
}

.clay-btn-add {
    box-shadow: 4px 4px 10px rgba(180, 170, 150, 0.4),
    -4px -4px 10px #ffffff,
    inset 2px 2px 5px rgba(255,255,255,0.8);
}
</style>
