<script setup>
import { ref, onMounted } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ProductoFormModal from "@/Components/productos/ProductoFormModal.vue";
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import RestockModal from "@/Components/productos/RestockModal.vue";

const productos = ref([]);
const categorias = ref([]);
const loading = ref(true); // Carga inicial de la tabla
const procesando = ref(false); // Para el overlay de guardar/eliminar
const mostrarModalRestock = ref(false);
const mostrarModal = ref(false);
const editando = ref(false);
const productoSeleccionado = ref(null);

//  Controladores del Snackbar
const snackbar = ref({
    show: false,
    text: '',
    color: '#0a4b33',
    icon: 'mdi-check-circle'
});

const showSnackbar = (text, color = '#0a4b33', icon = 'mdi-check-circle') => {
    snackbar.value = { show: true, text, color, icon };
};

const apiProductos = '/api/admin/products';
const apiCategorias = '/api/admin/categories';

const fetchData = async () => {
    loading.value = true;
    try {
        const [resProductos, resCategorias] = await Promise.all([
            axios.get(apiProductos),
            axios.get(apiCategorias)
        ]);

        if (resProductos.data.success) productos.value = resProductos.data.data;
        if (resCategorias.data.success) categorias.value = resCategorias.data.data;
    } catch (error) {
        console.error('Error cargando datos:', error);
        showSnackbar('Error al cargar el inventario.', '#9f3636', 'mdi-alert-circle');
    } finally {
        loading.value = false;
    }
};

const abrirModalNuevo = () => {
    editando.value = false;
    productoSeleccionado.value = null;
    mostrarModal.value = true;
};

const abrirModalEditar = (producto) => {
    editando.value = true;
    productoSeleccionado.value = { ...producto };
    mostrarModal.value = true;
};
const ejecutarGuardadoRestock = async (datos) => {
    procesando.value = true;
    try {
        await axios.post('/api/admin/restocks', datos);
        mostrarModalRestock.value = false;
        showSnackbar('¡Lote registrado y stock actualizado!', '#0a4b33', 'mdi-truck-check');
        await fetchData();
    } catch (error) {
        console.error('Error registrando lote:', error);
        showSnackbar('Error al registrar el lote.', '#9f3636', 'mdi-alert-circle');
    } finally {
        procesando.value = false;
    }
}
const ejecutarGuardado = async (datos) => {
    procesando.value = true;

    const formData = new FormData();

    // 1. Metemos todos los campos de texto normales
    Object.keys(datos).forEach(key => {
        if (datos[key] !== null && datos[key] !== undefined && key !== 'image_file') {
            if (typeof datos[key] === 'boolean') {
                formData.append(key, datos[key] ? 1 : 0);
            } else {
                formData.append(key, datos[key]);
            }
        }
    });

    if (datos.image_file) {
        let file = Array.isArray(datos.image_file) ? datos.image_file[0] : datos.image_file;
        if (file) {
            formData.append('image', file);
        }
    }

    try {
        let url = apiProductos;

        if (editando.value) {
            url = `${apiProductos}/${datos.id}`;
            formData.append('_method', 'PUT');
        }

        await axios.post(url, formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });

        mostrarModal.value = false;
        showSnackbar(editando.value ? '¡Planta actualizada correctamente!' : '¡Nueva planta añadida al catálogo!');
        await fetchData();
    } catch (error) {
        console.error('Error guardando:', error.response?.data || error.message);
        showSnackbar('Ocurrió un error al guardar.', '#9f3636', 'mdi-alert-circle');
    } finally {
        procesando.value = false;
    }
};
const eliminarProducto = async (id) => {
    if (confirm('¿Estás seguro de que deseas borrar esta planta del inventario?')) {
        procesando.value = true;
        try {
            await axios.delete(`${apiProductos}/${id}`);
            showSnackbar('Planta eliminada del sistema.', '#5d4037', 'mdi-delete-empty');
            await fetchData();
        } catch (error) {
            console.error('Error eliminando:', error);
            showSnackbar('No se pudo eliminar la planta.', '#9f3636', 'mdi-alert-circle');
        } finally {
            procesando.value = false;
        }
    }
};

onMounted(() => {
    fetchData();
});
</script>

<template>
    <Head title="Productos" />

    <AdminLayout>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 sm:mb-10">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-[#5d4037] tracking-tight">Inventario de Plantas</h1>
                <p class="mt-1 text-xs sm:text-sm font-medium text-[#a68a73]">Gestiona el stock y catálogo de VerdeCafé.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <button @click="mostrarModalRestock = true" class="w-full sm:w-auto py-3.5 px-6 bg-[#8b5a2b] text-white font-black rounded-[20px] shadow-md hover:scale-[1.02] active:scale-95 transition-all text-sm">
                    🚚 Ingresar Lote
                </button>

                <button @click="abrirModalNuevo" class="w-full sm:w-auto py-3.5 px-6 bg-[#0a4b33] text-white font-black rounded-[20px] clay-btn-save hover:scale-[1.02] active:scale-95 transition-all text-sm">
                    🌱 + Nuevo Producto
                </button>
            </div>
        </div>
        <div class="bg-white rounded-[32px] p-4 sm:p-6 clay-card border border-white/80 w-full overflow-hidden">
            <div v-if="loading" class="p-8 sm:p-12 text-center text-[#a68a73] font-bold tracking-wide animate-pulse">
                Cargando inventario...
            </div>

            <v-table v-else class="bg-transparent" hover>
                <thead class="bg-transparent">
                <tr>
                    <th class="text-left font-black text-[#a68a73] uppercase tracking-wider text-xs">Planta</th>
                    <th class="text-left font-black text-[#a68a73] uppercase tracking-wider text-xs">Precio</th>
                    <th class="text-left font-black text-[#a68a73] uppercase tracking-wider text-xs">Stock</th>
                    <th class="text-left font-black text-[#a68a73] uppercase tracking-wider text-xs">Estado</th>
                    <th class="text-right font-black text-[#a68a73] uppercase tracking-wider text-xs">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="producto in productos" :key="producto.id">
                    <td class="font-bold text-[#5d4037]">{{ producto.name }}</td>
                    <td class="text-[#0a4b33] font-bold">${{ producto.price }}</td>
                    <td>
                        <v-chip :color="producto.stock > 0 ? 'success' : 'error'" size="small" variant="tonal" class="font-bold">
                            {{ producto.stock }} en almacén
                        </v-chip>
                    </td>
                    <td>
                        <v-icon :color="producto.is_active ? 'success' : 'grey'" size="small">
                            {{ producto.is_active ? 'mdi-eye' : 'mdi-eye-off' }}
                        </v-icon>
                    </td>
                    <td class="text-right">
                        <v-btn icon="mdi-pencil" size="small" color="blue-darken-1" variant="tonal" class="mr-2" @click="abrirModalEditar(producto)"></v-btn>
                        <v-btn icon="mdi-delete" size="small" color="red-darken-1" variant="tonal" @click="eliminarProducto(producto.id)"></v-btn>
                    </td>
                </tr>
                </tbody>
            </v-table>
        </div>

        <ProductoFormModal
            :mostrar="mostrarModal"
            :editando="editando"
            :productoData="productoSeleccionado"
            :categorias="categorias"
            :procesando="procesando"
            @cerrar="mostrarModal = false"
            @guardar="ejecutarGuardado"
        />
        <RestockModal
            :mostrar="mostrarModalRestock"
            :productos="productos"
            :procesando="procesando"
            @cerrar="mostrarModalRestock = false"
            @guardar="ejecutarGuardadoRestock"
        />
        <v-overlay
            :model-value="procesando"
            class="align-center justify-center"
            persistent
            z-index="3000"
        >
            <div class="flex flex-col items-center">
                <v-progress-circular
                    indeterminate
                    size="64"
                    width="6"
                    color="#0a4b33"
                ></v-progress-circular>
                <span class="mt-4 font-bold text-white tracking-widest uppercase">Procesando...</span>
            </div>
        </v-overlay>
        <v-snackbar
            v-model="snackbar.show"
            :color="snackbar.color"
            elevation="10"
            rounded="pill"
            timeout="3000"
            z-index="4000"
        >
            <div class="flex items-center gap-3 font-bold">
                <v-icon>{{ snackbar.icon }}</v-icon>
                <span>{{ snackbar.text }}</span>
            </div>

            <template v-slot:actions>
                <v-btn color="white" variant="text" icon="mdi-close" @click="snackbar.show = false"></v-btn>
            </template>
        </v-snackbar>
    </AdminLayout>
</template>

<style scoped>
.clay-card { box-shadow: 14px 14px 28px rgba(210, 203, 190, 0.7), -14px -14px 28px #ffffff, inset 4px 4px 10px rgba(255,255,255,0.8); }
.clay-btn-save { box-shadow: 6px 6px 14px rgba(10, 75, 51, 0.3), inset 3px 3px 6px rgba(255,255,255,0.25); }
</style>
