<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Panel de Control" />

    <AdminLayout>
        <div class="flex flex-col sm:flex-row justify-between items-center mb-10 gap-4">
            <h1 class="text-3xl font-black text-[#5d4037] tracking-tight">Resumen de Ventas</h1>
            <div class="px-6 py-3 bg-white rounded-3xl font-bold text-[#8b5a2b] clay-card text-sm text-center">
                👋 Hola, Admin VerdeCafé
            </div>
        </div>

        <v-row>
            <v-col cols="12" md="4">
                <div class="bg-white p-6 sm:p-8 rounded-[32px] clay-card text-center sm:text-left transition-transform hover:scale-[1.02]">
                    <h3 class="text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2">Ingresos del Mes</h3>
                    <p class="text-4xl font-black text-[#0a4b33]">$0.00</p>
                </div>
            </v-col>
            <v-col cols="12" md="4">
                <div class="bg-white p-6 sm:p-8 rounded-[32px] clay-card text-center sm:text-left transition-transform hover:scale-[1.02]">
                    <h3 class="text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2">Órdenes Pendientes</h3>
                    <p class="text-4xl font-black text-[#0a4b33]">0</p>
                </div>
            </v-col>
            <v-col cols="12" md="4">
                <div class="bg-white p-6 sm:p-8 rounded-[32px] clay-card text-center sm:text-left transition-transform hover:scale-[1.02]">
                    <h3 class="text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2">Plantas sin Stock</h3>
                    <p class="text-4xl font-black text-red-500">0</p>
                </div>
            </v-col>
        </v-row>

        <div class="mt-8 bg-white rounded-[32px] p-10 text-center clay-card text-[#8b5a2b] font-bold border border-white/80">
            Aquí irá la tabla de las últimas ventas. Por ahora, el sistema está listo.
        </div>
    </AdminLayout>
</template>

<style scoped>
/* Estilo Claymorphism puro: Sombras difusas y relieve */
.clay-card {
    box-shadow: 14px 14px 28px rgba(210, 203, 190, 0.7), -14px -14px 28px #ffffff, inset 4px 4px 10px rgba(255,255,255,0.8);
}
</style>
