<script setup>
import { ref, onMounted } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import CategoriaFormModal from '@/Components/categorias/CategoriaFormModal.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';

// Estado para las categorías
const categorias = ref([]);
const loading = ref(true);

// Estado del Modal
const mostrarModal = ref(false);
const editando = ref(false);
const categoriaSeleccionada = ref(null);
const apiUrl = '/api/admin/categories';

const fetchCategorias = async () => {
    loading.value = true;
    try {
        const response = await axios.get(apiUrl);
        if (response.data.success) {
            categorias.value = response.data.data;
        }
    } catch (error) {
        console.error('Error cargando categorías:', error);
    } finally {
        loading.value = false;
    }
};

const abrirModalNuevo = () => {
    editando.value = false;
    categoriaSeleccionada.value = null;
    mostrarModal.value = true;
};

const abrirModalEditar = (categoria) => {
    editando.value = true;
    categoriaSeleccionada.value = { ...categoria };
    mostrarModal.value = true;
};

const ejecutarGuardado = async (datosFormulario) => {
    const url = editando.value ? `${apiUrl}/${datosFormulario.id}` : apiUrl;

    try {
        const payload = {
            name: datosFormulario.name,
            description: datosFormulario.description
        };

        if (editando.value) {
            await axios.put(url, payload);
        } else {
            await axios.post(url, payload);
        }

        mostrarModal.value = false;
        fetchCategorias(); // Recargamos la tabla para ver los cambios
    } catch (error) {
        // Axios guarda la respuesta del servidor en error.response
        console.error('Error guardando:', error.response?.data || error.message);
        alert('Ocurrió un error al guardar la categoría.');
    }
};

const eliminarCategoria = async (id) => {
    if (confirm('¿Estás seguro de borrar esta categoría?')) {
        try {
            await axios.delete(`${apiUrl}/${id}`);
            fetchCategorias();
        } catch (error) {
            console.error('Error eliminando:', error.response?.data || error.message);
            alert('No se pudo eliminar la categoría.');
        }
    }
};

onMounted(() => {
    fetchCategorias();
});
</script>
<template>
    <Head title="Categorías" />

    <AdminLayout>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 sm:mb-10">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-[#5d4037] tracking-tight">Categorías</h1>
                <p class="mt-1 text-xs sm:text-sm font-medium text-[#a68a73]">
                    Gestiona las categorías de las plantas del vivero.
                </p>
            </div>
            <button
                @click="abrirModalNuevo"
                class="w-full md:w-auto py-3.5 px-6 bg-[#0a4b33] text-white font-black rounded-[20px] clay-btn-save hover:scale-[1.02] active:scale-95 transition-all text-sm"
            >
                🌿 + Nueva Categoría
            </button>
        </div>

        <div class="bg-white rounded-[32px] p-4 sm:p-6 clay-card border border-white/80 w-full overflow-hidden">
            <div v-if="loading" class="p-8 sm:p-12 text-center text-[#a68a73] font-bold tracking-wide animate-pulse">
                Cargando categorías...
            </div>

            <v-table v-else class="bg-transparent" hover>
                <thead class="bg-transparent">
                <tr>
                    <th class="text-left font-black text-[#a68a73] uppercase tracking-wider text-xs">Nombre</th>
                    <th class="text-left font-black text-[#a68a73] uppercase tracking-wider text-xs hidden sm:table-cell">Descripción</th>
                    <th class="text-left font-black text-[#a68a73] uppercase tracking-wider text-xs">Slug</th>
                    <th class="text-right font-black text-[#a68a73] uppercase tracking-wider text-xs">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="categoria in categorias" :key="categoria.id">
                    <td class="font-bold text-[#5d4037]">{{ categoria.name }}</td>
                    <td class="text-[#8b5a2b] hidden sm:table-cell max-w-[150px] truncate">{{ categoria.description || 'Sin descripción' }}</td>
                    <td>
                        <v-chip color="#0a4b33" size="small" variant="tonal" class="font-bold">
                            {{ categoria.slug }}
                        </v-chip>
                    </td>
                    <td class="text-right">
                        <v-btn
                            icon="mdi-pencil"
                            size="small"
                            color="blue-darken-1"
                            variant="tonal"
                            class="mr-2"
                            @click="abrirModalEditar(categoria)"
                        ></v-btn>
                        <v-btn
                            icon="mdi-delete"
                            size="small"
                            color="red-darken-1"
                            variant="tonal"
                            @click="eliminarCategoria(categoria.id)"
                        ></v-btn>
                    </td>
                </tr>
                </tbody>
            </v-table>
        </div>

        <CategoriaFormModal
            :mostrar="mostrarModal"
            :editando="editando"
            :categoriaData="categoriaSeleccionada"
            @cerrar="mostrarModal = false"
            @guardar="ejecutarGuardado"
        />
    </AdminLayout>
</template>

<style scoped>
/* Estilo Claymorphism puro: Sombras difusas y relieve */
.clay-card {
    box-shadow: 14px 14px 28px rgba(210, 203, 190, 0.7), -14px -14px 28px #ffffff, inset 4px 4px 10px rgba(255,255,255,0.8);
}

.clay-btn-save {
    box-shadow: 6px 6px 14px rgba(10, 75, 51, 0.3), inset 3px 3px 6px rgba(255,255,255,0.25);
}
</style>
