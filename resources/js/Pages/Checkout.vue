<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { useCart } from '@/Composables/useCart';
import axios from 'axios';

const { cart, totalPrecio, totalArticulos } = useCart();

const form = ref({
    customer_name: '',
    customer_phone: '',
    delivery_address: ''
});

const isProcessing = ref(false);
const errorMessage = ref('');

const submitOrder = async () => {
    if (cart.value.length === 0) return;

    isProcessing.value = true;
    errorMessage.value = '';

    try {
        const payload = {
            customer_name: form.value.customer_name,
            customer_phone: form.value.customer_phone,
            delivery_address: form.value.delivery_address,
            items: cart.value.map(item => ({
                id: item.id,
                cantidad: item.cantidad
            }))
        };

        const response = await axios.post('/checkout/process', payload);

        if (response.status === 201) {
            cart.value.splice(0, cart.value.length);
            router.visit('/');
        }
    } catch (error) {
        errorMessage.value = error.response?.data?.message || 'Ocurrió un error al procesar tu orden. Intenta nuevamente.';
    } finally {
        isProcessing.value = false;
    }
};
</script>

<template>
    <Head title="Caja" />

    <PublicLayout>
        <div class="pt-32 pb-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-black text-[#5d4037] mb-10 tracking-tight">Finalizar Compra</h1>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                <!-- Columna Izquierda: Formulario de Envío -->
                <div class="bg-white p-8 rounded-[32px] border border-[#d2cbbe] shadow-sm">
                    <h2 class="text-2xl font-black text-[#5d4037] mb-6">Datos de Entrega</h2>

                    <form @submit.prevent="submitOrder" class="flex flex-col gap-6">
                        <div>
                            <label class="block text-sm font-bold text-[#a68a73] mb-2 uppercase tracking-wide">Nombre Completo</label>
                            <input
                                v-model="form.customer_name"
                                type="text"
                                required
                                class="w-full bg-[#f5f2eb] border-none rounded-[16px] p-4 text-[#5d4037] font-bold focus:ring-2 focus:ring-[#0a4b33]"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#a68a73] mb-2 uppercase tracking-wide">Teléfono</label>
                            <input
                                v-model="form.customer_phone"
                                type="text"
                                required
                                class="w-full bg-[#f5f2eb] border-none rounded-[16px] p-4 text-[#5d4037] font-bold focus:ring-2 focus:ring-[#0a4b33]"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#a68a73] mb-2 uppercase tracking-wide">Dirección de Envío</label>
                            <textarea
                                v-model="form.delivery_address"
                                required
                                rows="3"
                                class="w-full bg-[#f5f2eb] border-none rounded-[16px] p-4 text-[#5d4037] font-bold focus:ring-2 focus:ring-[#0a4b33] resize-none"
                            ></textarea>
                        </div>

                        <div v-if="errorMessage" class="p-4 bg-red-100 text-red-600 rounded-[16px] font-bold text-sm">
                            {{ errorMessage }}
                        </div>

                        <button
                            type="submit"
                            :disabled="isProcessing || cart.length === 0"
                            class="w-full py-5 bg-[#0a4b33] text-white font-black rounded-[20px] shadow-md hover:scale-[1.02] active:scale-95 transition-all text-sm tracking-widest uppercase mt-4 disabled:opacity-50"
                        >
                            {{ isProcessing ? 'Procesando...' : 'Confirmar Pedido' }}
                        </button>
                    </form>
                </div>

                <!-- Columna Derecha: Resumen del Carrito -->
                <div class="bg-[#f5f2eb] p-8 rounded-[32px]">
                    <h2 class="text-2xl font-black text-[#5d4037] mb-6">Resumen del Pedido</h2>

                    <div v-if="cart.length === 0" class="text-[#a68a73] font-bold">
                        Tu carrito está vacío.
                    </div>

                    <div v-else class="flex flex-col gap-6">
                        <div v-for="item in cart" :key="item.id" class="flex items-center gap-4 border-b border-[#d2cbbe] pb-4">
                            <img v-if="item.image_path" :src="item.image_path" class="w-16 h-16 object-cover rounded-[16px] bg-white">
                            <div v-else class="w-16 h-16 rounded-[16px] bg-white flex items-center justify-center">
                                <v-icon color="#d2cbbe">mdi-leaf</v-icon>
                            </div>

                            <div class="flex-1">
                                <h4 class="font-black text-[#5d4037]">{{ item.name }}</h4>
                                <p class="text-xs font-bold text-[#a68a73]">Cant: {{ item.cantidad }}</p>
                            </div>
                            <div class="font-black text-[#0a4b33]">
                                ${{ (item.price * item.cantidad).toFixed(2) }}
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4">
                            <span class="text-lg font-bold text-[#a68a73]">Total ({{ totalArticulos }} items)</span>
                            <span class="text-3xl font-black text-[#0a4b33]">${{ totalPrecio.toFixed(2) }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </PublicLayout>
</template>
