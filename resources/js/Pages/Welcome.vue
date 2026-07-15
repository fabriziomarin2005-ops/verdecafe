<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

// 🌿 Recibimos las plantas desde el web.php
defineProps({
    productos: Array
});
</script>

<template>
    <Head title="Inicio" />

    <PublicLayout>
        <!-- 🌿 HERO SECTION (La Portada) -->
        <section class="relative h-screen flex items-center justify-center overflow-hidden">

            <!-- FONDO: Aquí va tu toma aérea de drone -->
            <div class="absolute inset-0 bg-[#eae5d9]">
                <!-- Descomenta esto cuando tengas tu video renderizado -->
                <!-- <video autoplay loop muted playsinline class="w-full h-full object-cover opacity-50">
                    <source src="/videos/portada-vivero.mp4" type="video/mp4">
                </video> -->

                <!-- Degradado sutil para que el texto resalte sobre el video -->
                <div class="absolute inset-0 bg-gradient-to-b from-[#f5f2eb]/60 via-transparent to-[#f5f2eb]"></div>
            </div>

            <!-- CONTENIDO DE LA PORTADA -->
            <div class="relative z-10 text-center px-4 max-w-4xl mx-auto mt-16">
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-[#5d4037] tracking-tighter leading-tight mb-6">
                    Dale vida a tu espacio con <span class="text-[#0a4b33]">naturaleza.</span>
                </h1>

                <p class="text-lg md:text-xl font-bold text-[#8b5a2b] mb-10 max-w-2xl mx-auto leading-relaxed">
                    Plantas cultivadas con pasión para transformar tu hogar y oficina. Encuentra tu conexión con lo natural.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <!-- Botón Principal Esmeralda -->
                    <a href="#catalogo" class="px-8 py-4 bg-[#0a4b33] text-white font-black rounded-full clay-btn hover:scale-[1.02] active:scale-95 transition-all text-sm tracking-widest uppercase">
                        Explorar Catálogo
                    </a>

                    <!-- Botón Secundario Clay (Blanco) -->
                    <a href="#nosotros" class="px-8 py-4 bg-white text-[#5d4037] font-black rounded-full clay-btn-secondary hover:scale-[1.02] active:scale-95 transition-all text-sm tracking-widest uppercase">
                        Conócenos
                    </a>
                </div>
            </div>
        </section>

        <!-- 🌿 SECCIÓN: EL CATÁLOGO -->
        <section id="catalogo" class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-black text-[#5d4037] tracking-tight">Recién Llegadas</h2>
                <div class="w-24 h-1.5 bg-[#0a4b33] mx-auto mt-6 rounded-full opacity-80"></div>
                <p class="mt-4 font-bold text-[#a68a73]">Descubre las plantas que están listas para irse a casa contigo.</p>
            </div>

            <!-- 🌿 GRID DE PRODUCTOS CLAYMORPHISM -->
            <div v-if="productos && productos.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

                <!-- Iteramos sobre cada producto -->
                <div v-for="producto in productos" :key="producto.id" class="bg-white rounded-[32px] p-4 clay-card flex flex-col transition-transform duration-300 hover:-translate-y-2 group">

                    <!-- Contenedor de Imagen -->
                    <div class="relative w-full aspect-square rounded-[24px] overflow-hidden bg-[#f5f2eb] mb-4">
                        <img v-if="producto.image_path" :src="producto.image_path" :alt="producto.name" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                        <v-icon v-else size="100" color="#d2cbbe" class="absolute inset-0 m-auto">mdi-flower-tulip-outline</v-icon>

                        <!-- Tag de Dificultad (Flotante) -->
                        <div v-if="producto.difficulty_level" class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-[#8b5a2b] text-[10px] font-black uppercase tracking-wider px-4 py-2 rounded-full shadow-sm">
                            {{ producto.difficulty_level }}
                        </div>
                    </div>

                    <!-- Información de la Planta -->
                    <div class="flex-1 flex flex-col px-2">
                        <!-- Categoría -->
                        <p class="text-[10px] font-black text-[#a68a73] uppercase tracking-widest mb-1">
                            {{ producto.category ? producto.category.name : 'Vivero' }}
                        </p>

                        <!-- Nombre -->
                        <h3 class="text-xl font-black text-[#5d4037] leading-tight mb-4">
                            {{ producto.name }}
                        </h3>

                        <!-- Precio y Botón de Comprar al fondo -->
                        <div class="mt-auto flex items-center justify-between">
                            <span class="text-2xl font-black text-[#0a4b33]">${{ producto.price }}</span>

                            <button class="w-12 h-12 rounded-full bg-[#f5f2eb] text-[#0a4b33] flex items-center justify-center transition-all clay-btn-add hover:bg-[#0a4b33] hover:text-white group/btn">
                                <v-icon size="small" class="group-hover/btn:scale-110 transition-transform">mdi-basket-plus</v-icon>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Por si aún no hay plantas registradas -->
            <div v-else class="p-20 text-center text-[#a68a73] font-bold border-2 border-dashed border-[#d2cbbe] rounded-[36px]">
                <v-icon size="x-large" color="#a68a73" class="mb-4">mdi-sprout</v-icon>
                <p>El vivero está preparando nuevas plantas. ¡Vuelve pronto!</p>
            </div>

        </section>
    </PublicLayout>
</template>

<style scoped>
/* Botones de la Portada */
.clay-btn {
    box-shadow: 6px 6px 16px rgba(10, 75, 51, 0.35), inset 3px 3px 8px rgba(255,255,255,0.3);
}
.clay-btn-secondary {
    box-shadow: 6px 6px 16px rgba(180, 170, 150, 0.3), inset 3px 3px 8px rgba(255,255,255,0.8);
}

/* 🌿 Nueva Tarjeta de Producto */
.clay-card {
    box-shadow: 12px 12px 24px rgba(210, 203, 190, 0.6),
    -12px -12px 24px #ffffff,
    inset 2px 2px 6px rgba(255,255,255,0.9);
}

/* 🌿 Nuevo Botón de agregar al carrito (pequeño) */
.clay-btn-add {
    box-shadow: 4px 4px 10px rgba(180, 170, 150, 0.4),
    -4px -4px 10px #ffffff,
    inset 2px 2px 5px rgba(255,255,255,0.8);
}
</style>
