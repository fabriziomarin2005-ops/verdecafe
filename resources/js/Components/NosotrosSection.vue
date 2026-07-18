<script setup>
/*
 * Componente: NosotrosSection.vue
 * Contiene la historia, misión y métricas de confianza de VerdeCafé.
 * Se separó de la vista Welcome para mantener la modularidad y limpieza del código.
 */
</script>

<template>
    <section id="nosotros" class="py-32 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">

                <!-- Columna de Texto -->
                <div class="order-2 lg:order-1">
                    <span class="text-[10px] font-black text-[#a68a73] tracking-[0.3em] uppercase mb-4 block">
                        Conócenos
                    </span>
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-[#5d4037] tracking-tighter mb-8 leading-tight">
                        Más que un vivero, <br>
                        <span class="text-[#0a4b33]">somos raíz.</span>
                    </h2>

                    <div class="space-y-6 text-[#8b5a2b] font-bold leading-relaxed text-lg">
                        <p>
                            En VerdeCafé creemos que cada hoja cuenta una historia. Nacimos con la convicción de reconectar a las personas con la tierra, trayendo un pedazo de bosque directo a la ciudad.
                        </p>
                        <p>
                            Nuestro equipo selecciona y cuida cada planta con técnicas sustentables, asegurando que cuando llegue a tus manos, no solo adquieras decoración, sino un ser vivo listo para crecer contigo.
                        </p>
                    </div>

                    <!-- Métricas de confianza -->
                    <div class="mt-12 grid grid-cols-2 gap-8 pt-10 border-t border-[#f5f2eb]">
                        <div>
                            <h4 class="text-4xl font-black text-[#0a4b33] mb-1">100%</h4>
                            <p class="text-[11px] uppercase tracking-widest text-[#a68a73] font-black">Cultivo Orgánico</p>
                        </div>
                        <div>
                            <h4 class="text-4xl font-black text-[#0a4b33] mb-1">+50</h4>
                            <p class="text-[11px] uppercase tracking-widest text-[#a68a73] font-black">Especies Únicas</p>
                        </div>
                    </div>
                </div>

                <!-- Columna de Imagen -->
                <div class="order-1 lg:order-2 relative">
                    <div class="aspect-[4/5] rounded-[40px] overflow-hidden clay-card relative z-10">
                        <img src="/storage/app/public/Nosotros/1.jpeg" alt="Nuestro Vivero" class="w-full h-full object-cover">
                    </div>

                    <!-- Elementos decorativos de fondo -->
                    <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-[#f5f2eb] rounded-full -z-0"></div>
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-[#0a4b33]/5 rounded-full -z-0 backdrop-blur-3xl"></div>
                </div>

            </div>
        </div>
    </section>
</template>

<style scoped>
.clay-card {
    box-shadow: 15px 15px 30px rgba(210, 203, 190, 0.5),
    -15px -15px 30px #ffffff,
    inset 2px 2px 6px rgba(255,255,255,0.5);
}
</style>
