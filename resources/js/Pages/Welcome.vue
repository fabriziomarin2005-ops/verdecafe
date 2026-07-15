<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import ProductCatalog from '@/Components/ProductCatalog.vue';

defineProps({
    productos: Array
});
</script>

<template>
    <Head title="Inicio" />

    <PublicLayout>
        <section class="relative h-screen flex items-center justify-center overflow-hidden">

            <div class="absolute inset-0 bg-[#eae5d9]">
                <!-- <video autoplay loop muted playsinline class="w-full h-full object-cover opacity-50">
                    <source src="/videos/portada-vivero.mp4" type="video/mp4">
                </video> -->
                <div class="absolute inset-0 bg-gradient-to-b from-[#f5f2eb]/60 via-transparent to-[#f5f2eb]"></div>
            </div>

            <div class="relative z-10 text-center px-4 max-w-4xl mx-auto mt-16">
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-[#5d4037] tracking-tighter leading-tight mb-6">
                    Dale vida a tu espacio con <span class="text-[#0a4b33]">naturaleza.</span>
                </h1>

                <p class="text-lg md:text-xl font-bold text-[#8b5a2b] mb-10 max-w-2xl mx-auto leading-relaxed">
                    Plantas cultivadas con pasión para transformar tu hogar y oficina. Encuentra tu conexión con lo natural.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#catalogo" class="px-8 py-4 bg-[#0a4b33] text-white font-black rounded-full clay-btn hover:scale-[1.02] active:scale-95 transition-all text-sm tracking-widest uppercase">
                        Explorar Catálogo
                    </a>

                    <a href="#nosotros" class="px-8 py-4 bg-white text-[#5d4037] font-black rounded-full clay-btn-secondary hover:scale-[1.02] active:scale-95 transition-all text-sm tracking-widest uppercase">
                        Conócenos
                    </a>
                </div>
            </div>
        </section>

        <!-- Inyección del componente hijo -->
        <ProductCatalog :productos="productos" />

    </PublicLayout>
</template>

<style scoped>
.clay-btn {
    box-shadow: 6px 6px 16px rgba(10, 75, 51, 0.35), inset 3px 3px 8px rgba(255,255,255,0.3);
}

.clay-btn-secondary {
    box-shadow: 6px 6px 16px rgba(180, 170, 150, 0.3), inset 3px 3px 8px rgba(255,255,255,0.8);
}
</style>
