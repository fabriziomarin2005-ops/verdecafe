<script setup>
import { Head, useForm } from '@inertiajs/vue3';
// Importa aquí tu Layout de Administrador, ajusta la ruta si es necesario
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref } from 'vue';

defineProps({
    orders: Array
});

const form = useForm({
    status: ''
});

// Función para enviar el cambio de estado al backend
const updateOrderStatus = (orderId, newStatus) => {
    form.status = newStatus;
    form.patch(route('admin.orders.status', orderId), {
        preserveScroll: true,
        onSuccess: () => {
            // Aquí podrías mostrar un toast de éxito si tienes uno configurado
            console.log('Estado actualizado');
        }
    });
};

// Utilidad para los colores de las etiquetas de estado
const statusColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    shipped: 'bg-blue-100 text-blue-800',
    completed: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800'
};

const statusTraduccion = {
    pending: 'Pendiente',
    shipped: 'Enviado',
    completed: 'Completado',
    cancelled: 'Cancelado'
};
</script>

<template>
    <Head title="Gestión de Órdenes" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-black text-xl text-[#5d4037] leading-tight uppercase tracking-widest">
                Gestión de Órdenes
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-[24px] border border-[#d2cbbe]">

                    <div class="p-6 text-[#5d4037] overflow-x-auto">

                        <div v-if="orders.length === 0" class="text-center py-10 text-[#a68a73] font-bold">
                            <v-icon size="x-large" class="mb-4 opacity-50">mdi-clipboard-text-outline</v-icon>
                            <p>Aún no hay órdenes registradas en el sistema.</p>
                        </div>

                        <table v-else class="w-full text-left border-collapse">
                            <thead>
                            <tr class="border-b-2 border-[#f5f2eb] text-[#a68a73] text-xs uppercase tracking-widest">
                                <th class="p-4 font-black">ID Pedido</th>
                                <th class="p-4 font-black">Cliente</th>
                                <th class="p-4 font-black">Total</th>
                                <th class="p-4 font-black">Fecha</th>
                                <th class="p-4 font-black">Estado</th>
                                <th class="p-4 font-black text-center">Acciones</th>
                            </tr>
                            </thead>
                            <tbody class="text-sm font-bold">
                            <tr v-for="order in orders" :key="order.id" class="border-b border-[#f5f2eb] hover:bg-[#f9f8f5] transition-colors">

                                <td class="p-4 text-[#0a4b33]">#{{ String(order.id).padStart(5, '0') }}</td>

                                <td class="p-4">
                                    <div class="text-[#5d4037]">{{ order.customer_name }}</div>
                                    <div class="text-xs text-[#a68a73]">{{ order.customer_phone }}</div>
                                </td>

                                <td class="p-4 text-[#0a4b33] font-black">${{ order.total_amount }}</td>

                                <td class="p-4 text-[#a68a73]">
                                    {{ new Date(order.created_at).toLocaleDateString('es-MX') }}
                                </td>

                                <td class="p-4">
                                        <span :class="['px-3 py-1 rounded-full text-xs uppercase tracking-wider', statusColors[order.status]]">
                                            {{ statusTraduccion[order.status] }}
                                        </span>
                                </td>

                                <td class="p-4 flex items-center justify-center gap-2">
                                    <select
                                        @change="updateOrderStatus(order.id, $event.target.value)"
                                        :value="order.status"
                                        class="bg-[#f5f2eb] border-none text-[#5d4037] text-xs font-bold rounded-xl focus:ring-[#0a4b33]"
                                    >
                                        <option value="pending">Pendiente</option>
                                        <option value="shipped">Enviado</option>
                                        <option value="completed">Completado</option>
                                        <option value="cancelled">Cancelado</option>
                                    </select>
                                </td>

                            </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
