<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Panel de Administración | VerdeCafé" />

    <div class="min-h-screen bg-stone-100 flex">

        <!-- Sidebar (Menú Lateral) -->
        <aside class="w-64 bg-emerald-900 text-white flex flex-col">
            <div class="p-6 text-center border-b border-emerald-800">
                <h2 class="text-2xl font-bold tracking-wider">VerdeCafé</h2>
                <p class="text-emerald-400 text-sm mt-1">Panel de Control</p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">
                <Link href="/admin/dashboard" class="block px-4 py-3 rounded-lg bg-emerald-800 text-white font-medium">
                    📊 Dashboard
                </Link>
                <Link href="#" class="block px-4 py-3 rounded-lg text-emerald-100 hover:bg-emerald-800 hover:text-white transition-colors">
                    🌿 Inventario
                </Link>
                <Link href="#" class="block px-4 py-3 rounded-lg text-emerald-100 hover:bg-emerald-800 hover:text-white transition-colors">
                    📦 Pedidos
                </Link>
                <Link href="#" class="block px-4 py-3 rounded-lg text-emerald-100 hover:bg-emerald-800 hover:text-white transition-colors">
                    👥 Clientes
                </Link>
            </nav>

            <div class="p-4 border-t border-emerald-800">
                <Link :href="route('logout')" method="post" as="button" class="w-full text-left px-4 py-2 text-emerald-200 hover:text-white transition-colors">
                    🚪 Cerrar Sesión
                </Link>
            </div>
        </aside>

        <!-- Contenido Principal -->
        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-stone-800">Resumen de Ventas</h1>
                <div class="bg-white px-4 py-2 rounded-lg shadow-sm border border-stone-200 text-stone-600 font-medium">
                    Hola, Admin VerdeCafé
                </div>
            </header>

            <!-- Tarjetas de KPI (Métricas) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-200">
                    <h3 class="text-stone-500 text-sm font-semibold uppercase tracking-wider">Ingresos del Mes</h3>
                    <p class="text-3xl font-black text-emerald-700 mt-2">$0.00</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-200">
                    <h3 class="text-stone-500 text-sm font-semibold uppercase tracking-wider">Órdenes Pendientes</h3>
                    <p class="text-3xl font-black text-emerald-700 mt-2">0</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-200">
                    <h3 class="text-stone-500 text-sm font-semibold uppercase tracking-wider">Plantas sin Stock</h3>
                    <p class="text-3xl font-black text-rose-600 mt-2">0</p>
                </div>
            </div>

            <!-- Área de trabajo central -->
            <div class="bg-white rounded-xl shadow-sm border border-stone-200 p-8 text-center text-stone-500">
                <p>Aquí irá la tabla de las últimas ventas. Por ahora, el sistema está listo.</p>
            </div>
        </main>

    </div>
</template>
