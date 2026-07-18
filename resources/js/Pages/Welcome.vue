<script setup>
/*
 * Vista principal de la tienda (Landing Page).
 * Renderiza el Hero (portada), importa el componente de Nosotros y finalmente
 * inyecta el catálogo de productos dinámico.
 */
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import NosotrosSection from '@/Components/NosotrosSection.vue';
import ProductCatalog from '@/Components/ProductCatalog.vue';

defineProps({
    productos: Array
});
</script>

<template>
    <Head title="Inicio" />

    <PublicLayout>

        <!-- Sección 1: Hero (Portada Principal) -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
            <!-- Capas de fondo (Imagen de prueba y degradado) -->
            <div class="absolute inset-0 bg-[#eae5d9]">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1604762524889-3e2fcc145683?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-[#f5f2eb]/90 via-[#f5f2eb]/60 to-[#f5f2eb] z-10"></div>
            </div>

            <div class="relative z-20 text-center px-4 max-w-5xl mx-auto flex flex-col items-center">

                <span class="text-[10px] sm:text-xs font-black text-[#0a4b33] tracking-[0.3em] uppercase mb-8 px-5 py-2 bg-white/60 backdrop-blur-md rounded-full border border-white/50 shadow-sm">
                    Vivero Boutique
                </span>

                <h1 class="text-6xl md:text-8xl lg:text-9xl font-black text-[#5d4037] tracking-tighter leading-[0.9] mb-8">
                    Respiras <br class="md:hidden"><span class="text-[#0a4b33]">naturaleza.</span>
                </h1>

                <p class="text-lg md:text-2xl font-bold text-[#8b5a2b] mb-12 max-w-2xl mx-auto leading-relaxed">
                    Cultivamos vida para transformar tus espacios. Encuentra la planta perfecta para tu hogar u oficina.
                </p>

                <div class="flex flex-col sm:flex-row gap-5 justify-center w-full sm:w-auto">
                    <a href="#catalogo" class="px-10 py-5 bg-[#0a4b33] text-white font-black rounded-[24px] clay-btn hover:scale-[1.03] active:scale-95 transition-all duration-300 text-sm tracking-[0.15em] uppercase flex items-center justify-center gap-2">
                        Ver Catálogo
                        <v-icon size="small">mdi-arrow-down</v-icon>
                    </a>
                    <a href="#nosotros" class="px-10 py-5 bg-white text-[#5d4037] font-black rounded-[24px] clay-btn-secondary hover:scale-[1.03] active:scale-95 transition-all duration-300 text-sm tracking-[0.15em] uppercase flex items-center justify-center">
                        Nuestra Historia
                    </a>
                </div>
            </div>
        </section>

        <!-- Sección 2: Nosotros (Inyección del componente) -->
        <NosotrosSection />

        <!-- Sección 3: Catálogo (Inyección de productos) -->
        <div id="catalogo" class="bg-[#f5f2eb] pt-24 pb-32">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16 text-center">
                <span class="text-[10px] font-black text-[#a68a73] tracking-[0.3em] uppercase mb-4 block">
                    Tienda en línea
                </span>
                <h2 class="text-4xl md:text-5xl font-black text-[#5d4037] tracking-tighter mb-4">
                    Nuestra <span class="text-[#0a4b33]">Colección</span>
                </h2>
                <p class="text-[#8b5a2b] font-bold text-lg">Encuentra la compañera perfecta para tu espacio.</p>
            </div>

            <ProductCatalog :productos="productos" />
        </div>

    </PublicLayout>
</template>

<style scoped>
.clay-btn {
    box-shadow: 8px 8px 16px rgba(10, 75, 51, 0.25),
    inset 2px 2px 6px rgba(255,255,255,0.2);
}

.clay-btn-secondary {
    box-shadow: 8px 8px 16px rgba(210, 203, 190, 0.4),
    inset 2px 2px 6px rgba(255,255,255,0.9);
}
</style>
