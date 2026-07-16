<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
const drawer = ref(null);
</script>

<template>
    <v-app class="bg-[#f5f2eb]">

        <v-app-bar color="#0a4b33" elevation="0" class="shadow-[0_4px_12px_rgba(10,75,51,0.2)]">
            <v-app-bar-nav-icon @click="drawer = !drawer" color="white"></v-app-bar-nav-icon>
            <v-app-bar-title class="font-black text-white tracking-widest">VerdeCafé</v-app-bar-title>
            <v-spacer></v-spacer>
            <Link :href="route('logout')" method="post" as="button" class="mr-4 text-white font-bold hover:text-[#d4a373] transition-colors">
                Salir
            </Link>
        </v-app-bar>

        <v-navigation-drawer v-model="drawer" color="#0a4b33" border="0" elevation="6">
            <div class="p-6 text-center border-b border-[#0f6b4a] mb-2">
                <h2 class="text-2xl font-black tracking-wider text-white">VerdeCafé</h2>
                <p class="text-sm text-[#d4a373] mt-1 font-bold">Panel de Control</p>
            </div>

            <v-list density="compact" nav class="px-4">
                <Link :href="route('profile')">
                    <v-list-item
                        prepend-icon="mdi-account-outline"
                        title="Perfil"
                        class="text-white hover:bg-[#0f6b4a] rounded-2xl mb-3 clay-nav transition-all"
                    ></v-list-item>
                </Link>
                <Link :href="route('admin.dashboard')">
                    <v-list-item
                        prepend-icon="mdi-view-dashboard"
                        title="Dashboard"
                        class="text-white hover:bg-[#0f6b4a] rounded-2xl mb-3 clay-nav transition-all"
                    ></v-list-item>
                </Link>

                <Link :href="route('admin.categorias')">
                    <v-list-item
                        prepend-icon="mdi-leaf"
                        title="Categorías"
                        class="text-white hover:bg-[#0f6b4a] rounded-2xl mb-3 clay-nav transition-all"
                    ></v-list-item>
                </Link>

                <Link :href="route('admin.products')">
                    <v-list-item
                        prepend-icon="mdi-sprout"
                        title="Productos"
                        class="text-white hover:bg-[#0f6b4a] rounded-2xl mb-3 clay-nav transition-all"
                    ></v-list-item>
                </Link>

                <Link :href="route('admin.orders')">
                    <v-list-item
                        prepend-icon="mdi-package-variant-closed"
                        title="Pedidos"
                        class="text-white hover:bg-[#0f6b4a] rounded-2xl mb-3 clay-nav cursor-pointer transition-all"
                    ></v-list-item>
                </Link>
            </v-list>
        </v-navigation-drawer>

        <v-main>
            <v-container fluid class="pa-4 sm:pa-8">
                <slot />
            </v-container>
        </v-main>
    </v-app>
</template>

<style scoped>
/* Sombra interna para los botones del menú */
.clay-nav {
    box-shadow: inset 2px 2px 6px rgba(255,255,255,0.1), inset -2px -2px 6px rgba(0,0,0,0.15);
}
</style>
