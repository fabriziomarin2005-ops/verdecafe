<script setup>
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import { useCart } from '@/Composables/useCart';
import CartSidebar from "@/Components/CartSidebar.vue";

const { totalArticulos } = useCart();

const isScrolled = ref(false);
const isCartOpen = ref(false);
const isMobileMenuOpen = ref(false); // Estado para el menú móvil

const handleScroll = () => {
    isScrolled.value = window.scrollY > 50;
};

onMounted(() => window.addEventListener('scroll', handleScroll));
onUnmounted(() => window.removeEventListener('scroll', handleScroll));
</script>

<template>
    <div class="min-h-screen bg-[#f5f2eb] font-sans text-[#5d4037] selection:bg-[#0a4b33] selection:text-white relative overflow-hidden">

        <!-- Navbar -->
        <nav :class="['fixed w-full z-50 transition-all duration-500', isScrolled ? 'bg-white/90 backdrop-blur-md shadow-sm py-3' : 'bg-transparent py-5']">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">

                <Link href="/" class="flex items-center gap-2">
                    <v-icon color="#0a4b33" size="x-large">mdi-leaf</v-icon>
                    <span class="text-2xl font-black tracking-tighter text-[#5d4037]">Verde<span class="text-[#0a4b33]">Café</span></span>
                </Link>

                <!-- Enlaces Desktop -->
                <div class="hidden md:flex items-center gap-8 font-black text-xs tracking-widest uppercase text-[#8b5a2b]">
                    <Link href="/" class="hover:text-[#0a4b33] transition-colors">Inicio</Link>
                    <a href="/#catalogo" class="hover:text-[#0a4b33] transition-colors">Catálogo</a>
                    <a href="/#nosotros" class="hover:text-[#0a4b33] transition-colors">Nosotros</a>
                </div>

                <!-- Botones de Acción -->
                <div class="flex items-center gap-4">

                    <Link href="/login" class="flex items-center gap-1 p-2 text-[#5d4037] hover:text-[#0a4b33] transition-colors">
                        <v-icon>mdi-account-circle-outline</v-icon>
                        <span class="hidden sm:inline font-black text-[10px] tracking-widest uppercase">Entrar</span>
                    </Link>

                    <!-- Botón del Carrito -->
                    <button @click="isCartOpen = true" class="relative p-2 text-[#5d4037] hover:text-[#0a4b33] transition-colors">
                        <v-icon>mdi-basket-outline</v-icon>
                        <span v-if="totalArticulos > 0" class="absolute top-0 right-0 bg-[#0a4b33] text-white text-[10px] font-black w-4 h-4 rounded-full flex items-center justify-center">
                            {{ totalArticulos }}
                        </span>
                    </button>

                    <!-- Botón Menú Móvil -->
                    <button @click="isMobileMenuOpen = true" class="md:hidden p-2 text-[#5d4037] hover:text-[#0a4b33] transition-colors">
                        <v-icon>mdi-menu</v-icon>
                    </button>
                </div>
            </div>
        </nav>

        <main>
            <slot />
        </main>

        <footer class="bg-white border-t border-[#d2cbbe] py-16 mt-20">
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

        <!-- INYECCIÓN: Panel Lateral Derecho (Carrito) -->
        <CartSidebar :is-open="isCartOpen" @close="isCartOpen = false" />

        <!-- INYECCIÓN: Fondo oscuro del Menú Móvil -->
        <div
            v-if="isMobileMenuOpen"
            class="fixed inset-0 bg-black/20 backdrop-blur-sm z-[60] md:hidden transition-opacity"
            @click="isMobileMenuOpen = false"
        ></div>

        <!-- INYECCIÓN: Panel Lateral Izquierdo (Menú Móvil) -->
        <div
            :class="['fixed top-0 left-0 h-full w-[80%] max-w-sm bg-[#f5f2eb] z-[70] shadow-2xl transition-transform duration-300 transform flex flex-col md:hidden', isMobileMenuOpen ? 'translate-x-0' : '-translate-x-full']"
        >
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
                <a href="/#catalogo" @click="isMobileMenuOpen = false" class="hover:text-[#0a4b33] transition-colors">Catálogo</a>
                <a href="/#nosotros" @click="isMobileMenuOpen = false" class="hover:text-[#0a4b33] transition-colors">Nosotros</a>
            </div>

            <div class="mt-auto p-8 border-t border-[#d2cbbe] bg-white">
                <Link href="/login" @click="isMobileMenuOpen = false" class="flex items-center gap-2 text-[#5d4037] hover:text-[#0a4b33] transition-colors font-black tracking-widest uppercase">
                    <v-icon>mdi-account-circle-outline</v-icon>
                    Entrar a tu cuenta
                </Link>
            </div>
        </div>

    </div>
</template>
