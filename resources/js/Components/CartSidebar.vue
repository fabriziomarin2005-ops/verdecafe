<script setup>
import { useCart } from '@/Composables/useCart';
import { Link } from '@inertiajs/vue3';

defineProps({
    isOpen: Boolean
});

const emit = defineEmits(['close']);

const { cart, removerDelCarrito, totalPrecio, totalArticulos } = useCart();
</script>
<template>
    <!-- Fondo oscuro difuminado (clic para cerrar) -->
    <div
        v-if="isOpen"
        class="fixed inset-0 bg-black/20 backdrop-blur-sm z-[60] transition-opacity"
        @click="emit('close')"
    ></div>

    <!-- Panel Lateral que entra desde la derecha -->
    <div
        :class="['fixed top-0 right-0 h-full w-full sm:w-[400px] bg-[#f5f2eb] z-[70] shadow-2xl transition-transform duration-300 transform flex flex-col', isOpen ? 'translate-x-0' : 'translate-x-full']"
    >
        <!-- Encabezado del Carrito -->
        <div class="p-6 border-b border-[#d2cbbe] flex items-center justify-between bg-white">
            <h2 class="text-2xl font-black text-[#5d4037] flex items-center gap-2">
                <v-icon color="#0a4b33">mdi-basket</v-icon>
                Tu Canasta
            </h2>
            <button @click="emit('close')" class="w-10 h-10 rounded-full bg-[#f5f2eb] text-[#5d4037] flex items-center justify-center hover:bg-[#eae5d9] transition-colors">
                <v-icon>mdi-close</v-icon>
            </button>
        </div>

        <!-- Lista de Plantas -->
        <div class="flex-1 overflow-y-auto p-6">
            <div v-if="cart.length === 0" class="h-full flex flex-col items-center justify-center text-center text-[#a68a73]">
                <v-icon size="64" class="mb-4 opacity-50">mdi-flower-outline</v-icon>
                <p class="font-bold">Tu canasta está vacía.</p>
                <p class="text-sm">Agrega unas cuantas plantas para darle vida a tu espacio.</p>
            </div>

            <div v-else class="flex flex-col gap-4">
                <!-- Fila de cada planta -->
                <div v-for="item in cart" :key="item.id" class="bg-white p-4 rounded-[24px] flex items-center gap-4 border border-[#d2cbbe] shadow-sm">
                    <img v-if="item.image_path" :src="item.image_path" class="w-16 h-16 object-cover rounded-[16px] bg-[#f5f2eb]">
                    <div v-else class="w-16 h-16 rounded-[16px] bg-[#eae5d9] flex items-center justify-center">
                        <v-icon color="#d2cbbe">mdi-leaf</v-icon>
                    </div>

                    <div class="flex-1">
                        <h4 class="font-black text-[#5d4037] leading-tight">{{ item.name }}</h4>
                        <p class="text-xs font-bold text-[#a68a73] mb-1">Cant: {{ item.cantidad }}</p>
                        <p class="font-black text-[#0a4b33]">${{ (item.price * item.cantidad).toFixed(2) }}</p>
                    </div>

                    <button @click="removerDelCarrito(item.id)" class="text-red-400 hover:text-red-600 transition-colors">
                        <v-icon size="small">mdi-trash-can-outline</v-icon>
                    </button>
                </div>
            </div>
        </div>

        <!-- Pie de página: Total y Botón de Pago -->
        <div class="p-6 bg-white border-t border-[#d2cbbe]">
            <div class="flex items-center justify-between mb-4">
                <span class="font-bold text-[#a68a73]">Total ({{ totalArticulos }} items):</span>
                <span class="text-2xl font-black text-[#0a4b33]">${{ totalPrecio.toFixed(2) }}</span>
            </div>

            <Link
                v-if="cart.length > 0"
                href="/checkout"
                @click="emit('close')"
                class="w-full py-4 bg-[#0a4b33] text-white font-black rounded-[20px] text-center flex justify-center shadow-md hover:scale-[1.02] active:scale-95 transition-all text-sm tracking-widest uppercase"
            >
                Proceder al pago
            </Link>
        </div>
    </div>
</template>

<style scoped>
.clay-btn-save {
    box-shadow: 4px 4px 10px rgba(10, 75, 51, 0.3), inset 2px 2px 5px rgba(255,255,255,0.25);
}
</style>
