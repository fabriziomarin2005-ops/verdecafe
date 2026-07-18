<script setup>
/*
 * Layout principal público.
 * Gestiona la barra de navegación (con estado scrolleado para aplicar un efecto blur de cristal),
 * el menú responsivo para móviles y el pie de página.
 * También controla la inyección y el estado del carrito flotante de compras.
 */
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import { useCart } from '@/Composables/useCart';
import CartSidebar from "@/Components/CartSidebar.vue";

const { totalArticulos } = useCart();

const isScrolled = ref(false);
const isCartOpen = ref(false);
const isMobileMenuOpen = ref(false);

/*
 * Cambia el estado de la barra de navegación cuando el usuario hace scroll.
 * Pasando los 20 pixeles, activa el fondo semitransparente.
 */
const handleScroll = () => {
    isScrolled.value = window.scrollY > 20;
};

onMounted(() => window.addEventListener('scroll', handleScroll));
onUnmounted(() => window.removeEventListener('scroll', handleScroll));
</script>

<template>
    <div class="min-h-screen bg-[#f5f2eb] font-sans text-[#5d4037] selection:bg-[#0a4b33] selection:text-white relative overflow-hidden">

        <!-- Navbar Principal -->
        <nav :class="['fixed w-full z-50 transition-all duration-300 border-b',
            isScrolled ? 'bg-white/80 backdrop-blur-xl border-[#d2cbbe]/50 py-3 shadow-sm' : 'bg-transparent border-transparent py-6']">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">

                <!-- Logotipo -->
                <Link href="/" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 bg-[#0a4b33] rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                        <v-icon color="white" size="small">mdi-leaf</v-icon>
                    </div>
                    <span class="text-2xl font-black tracking-tighter text-[#5d4037]">Verde<span class="text-[#0a4b33]">Café</span></span>
                </Link>

                <!-- Enlaces Desktop en formato Píldora -->
                <div class="hidden md:flex items-center gap-10 bg-white/60 backdrop-blur-md px-8 py-3 rounded-full border border-[#d2cbbe]/40 shadow-sm">
                    <Link href="/" class="font-black text-xs tracking-widest uppercase text-[#5d4037] hover:text-[#0a4b33] transition-colors">Inicio</Link>
                    <a href="/#nosotros" class="font-black text-xs tracking-widest uppercase text-[#5d4037] hover:text-[#0a4b33] transition-colors">Nosotros</a>
                    <a href="/#catalogo" class="font-black text-xs tracking-widest uppercase text-[#5d4037] hover:text-[#0a4b33] transition-colors">Catálogo</a>
                </div>

                <!-- Botones de Acción -->
                <div class="flex items-center gap-2 sm:gap-3">

                    <!-- Botón del Carrito Flotante -->
                    <button @click="isCartOpen = true" class="relative p-3 bg-white/80 hover:bg-white border border-[#d2cbbe]/40 text-[#5d4037] hover:text-[#0a4b33] rounded-full transition-all duration-300 shadow-sm">
                        <v-icon size="small">mdi-basket-outline</v-icon>
                        <span v-if="totalArticulos > 0" class="absolute -top-1 -right-1 bg-[#0a4b33] text-white text-[9px] font-black w-5 h-5 rounded-full flex items-center justify-center shadow-md">
                            {{ totalArticulos }}
                        </span>
                    </button>

                    <!-- Lógica de Sesión Desktop -->
                    <div class="hidden sm:block">
                        <template v-if="$page.props.auth.user">
                            <div class="flex items-center gap-2">
                                <Link :href="route('profile')" class="px-5 py-3 bg-white hover:bg-[#f5f2eb] border border-[#d2cbbe] text-[#5d4037] rounded-full font-black text-[10px] tracking-widest uppercase transition-colors flex items-center gap-2 shadow-sm">
                                    <v-icon size="small">mdi-account-cog-outline</v-icon>
                                    Perfil
                                </Link>
                                <Link :href="route('logout')" method="post" as="button" class="p-3 bg-white hover:bg-[#d32f2f] border border-[#d2cbbe] hover:border-[#d32f2f] text-[#5d4037] hover:text-white rounded-full transition-colors flex items-center justify-center shadow-sm" title="Cerrar Sesión">
                                    <v-icon size="small">mdi-logout</v-icon>
                                </Link>
                            </div>
                        </template>
                        <template v-else>
                            <Link href="/login" class="px-6 py-3 bg-[#0a4b33] text-white rounded-full font-black text-[10px] tracking-widest uppercase hover:bg-[#083a27] hover:scale-105 active:scale-95 transition-all shadow-lg flex items-center gap-2 border border-[#0a4b33]">
                                <v-icon size="small">mdi-account-circle-outline</v-icon>
                                Entrar
                            </Link>
                        </template>
                    </div>

                    <!-- Botón Menú Móvil -->
                    <button @click="isMobileMenuOpen = true" class="md:hidden p-3 bg-white border border-[#d2cbbe]/40 text-[#5d4037] rounded-full hover:text-[#0a4b33] transition-colors shadow-sm">
                        <v-icon size="small">mdi-menu</v-icon>
                    </button>
                </div>
            </div>
        </nav>

        <main>
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-[#d2cbbe] py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center md:text-left grid grid-cols-1 md:grid-cols-3 gap-10">
                <div>
                    <div class="flex items-center justify-center md:justify-start gap-2 mb-4">
                        <v-icon color="#0a4b33">mdi-leaf</v-icon>
                        <span class="text-xl font-black tracking-tighter text-[#5d4037]">Verde<span class="text-[#0a4b33]">Café</span></span>
                    </div>
                    <p class="text-sm font-bold text-[#a68a73]">Cultivando vida para tus espacios.</p>
                </div>
                <div class="flex flex-col gap-3 font-bold text-sm text-[#a68a73]">
                    <h4 class="text-[#5d4037] font-black uppercase tracking-widest mb-2">Legal</h4>
                    <a href="#" class="hover:text-[#0a4b33] transition-colors">Términos y Condiciones</a>
                    <a href="#" class="hover:text-[#0a4b33] transition-colors">Aviso de Privacidad</a>
                </div>
                <div class="flex flex-col gap-3 font-bold text-sm text-[#a68a73]">
                    <h4 class="text-[#5d4037] font-black uppercase tracking-widest mb-2">Contacto</h4>
                    <p class="flex items-center justify-center md:justify-start gap-2"><v-icon size="small">mdi-map-marker</v-icon> Tu Ubicación Aquí</p>
                    <p class="flex items-center justify-center md:justify-start gap-2"><v-icon size="small">mdi-whatsapp</v-icon> +52 123 456 7890</p>
                </div>
            </div>
        </footer>

        <CartSidebar :is-open="isCartOpen" @close="isCartOpen = false" />

        <!-- Overlay Fondo Menú Móvil -->
        <div v-if="isMobileMenuOpen" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[60] md:hidden transition-opacity" @click="isMobileMenuOpen = false"></div>

        <!-- Menú Móvil Lateral -->
        <div :class="['fixed top-0 left-0 h-full w-[85%] max-w-sm bg-[#f5f2eb] z-[70] shadow-2xl transition-transform duration-300 transform flex flex-col md:hidden', isMobileMenuOpen ? 'translate-x-0' : '-translate-x-full']">
            <div class="p-6 border-b border-[#d2cbbe] flex items-center justify-between bg-white">
                <div class="flex items-center gap-2">
                    <v-icon color="#0a4b33" size="large">mdi-leaf</v-icon>
                    <span class="text-xl font-black tracking-tighter text-[#5d4037]">Verde<span class="text-[#0a4b33]">Café</span></span>
                </div>
                <button @click="isMobileMenuOpen = false" class="w-10 h-10 rounded-full bg-[#f5f2eb] text-[#5d4037] flex items-center justify-center hover:bg-[#eae5d9] transition-colors">
                    <v-icon>mdi-close</v-icon>
                </button>
            </div>

            <div class="flex flex-col gap-6 p-8 font-black text-lg tracking-widest uppercase text-[#8b5a2b]">
                <Link href="/" @click="isMobileMenuOpen = false" class="hover:text-[#0a4b33] transition-colors">Inicio</Link>
                <a href="/#nosotros" @click="isMobileMenuOpen = false" class="hover:text-[#0a4b33] transition-colors">Nosotros</a>
                <a href="/#catalogo" @click="isMobileMenuOpen = false" class="hover:text-[#0a4b33] transition-colors">Catálogo</a>
            </div>

            <div class="mt-auto p-8 border-t border-[#d2cbbe] bg-white flex flex-col gap-5">
                <template v-if="$page.props.auth.user">
                    <Link :href="route('profile')" @click="isMobileMenuOpen = false" class="flex items-center gap-3 text-[#5d4037] hover:text-[#0a4b33] transition-colors font-black tracking-widest uppercase">
                        <v-icon>mdi-account-cog-outline</v-icon>
                        Mi Perfil
                    </Link>
                    <Link :href="route('logout')" method="post" as="button" @click="isMobileMenuOpen = false" class="flex items-center gap-3 text-[#5d4037] hover:text-[#d32f2f] transition-colors font-black tracking-widest uppercase text-left w-full">
                        <v-icon>mdi-logout</v-icon>
                        Cerrar Sesión
                    </Link>
                </template>
                <template v-else>
                    <Link href="/login" @click="isMobileMenuOpen = false" class="flex items-center justify-center gap-2 py-4 bg-[#0a4b33] text-white rounded-2xl transition-colors font-black tracking-widest uppercase shadow-lg">
                        <v-icon>mdi-account-circle-outline</v-icon>
                        Entrar a tu cuenta
                    </Link>
                </template>
            </div>
        </div>

    </div>
</template>
