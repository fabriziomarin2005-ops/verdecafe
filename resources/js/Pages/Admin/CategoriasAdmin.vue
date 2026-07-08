<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative">
        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Categorías</h1>
                <p class="mt-2 text-sm text-gray-700">
                    Gestiona las categorías de las plantas del vivero.
                </p>
            </div>
            <div class="mt-4 sm:mt-0">
                <button
                    @click="abrirModalNuevo"
                    class="inline-flex items-center justify-center rounded-md border border-transparent bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 sm:w-auto"
                >
                    + Nueva Categoría
                </button>
            </div>
        </div>

        <div class="mt-8 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                        <div v-if="loading" class="p-6 text-center text-gray-500">
                            Cargando categorías...
                        </div>
                        <table v-else class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900">Nombre</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Descripción</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Slug</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6"><span class="sr-only">Acciones</span></th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="categoria in categorias" :key="categoria.id">
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">{{ categoria.name }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ categoria.description || 'Sin descripción' }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">
                                            {{ categoria.slug }}
                                        </span>
                                </td>
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                    <button @click="abrirModalEditar(categoria)" class="text-blue-600 hover:text-blue-900 mr-4">Editar</button>
                                    <button @click="eliminarCategoria(categoria.id)" class="text-red-600 hover:text-red-900">Borrar</button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="mostrarModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
                <h3 class="text-lg font-medium text-gray-900 mb-4">
                    {{ editando ? 'Editar Categoría' : 'Nueva Categoría' }}
                </h3>

                <form @submit.prevent="guardarCategoria">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Nombre</label>
                        <input v-model="formulario.name" type="text" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm py-2 px-3 border" placeholder="Ej. Suculentas">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Descripción</label>
                        <textarea v-model="formulario.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm py-2 px-3 border" placeholder="Opcional..."></textarea>
                    </div>

                    <div class="mt-5 sm:mt-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 sm:ml-3 sm:w-auto sm:text-sm">
                            Guardar
                        </button>
                        <button @click="cerrarModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const categorias = ref([]);
const loading = ref(true);

// Variables del Modal
const mostrarModal = ref(false);
const editando = ref(false);
const formulario = ref({ id: null, name: '', description: '' });

// API URL (Asegúrate de que el puerto coincida con tu php artisan serve)
const apiUrl = 'http://127.0.0.1:8000/api/admin/categories';

const fetchCategorias = async () => {
    try {
        const response = await fetch(apiUrl);
        const result = await response.json();
        if (result.success) categorias.value = result.data;
    } catch (error) {
        console.error('Error:', error);
    } finally {
        loading.value = false;
    }
};

const abrirModalNuevo = () => {
    editando.value = false;
    formulario.value = { id: null, name: '', description: '' };
    mostrarModal.value = true;
};

const abrirModalEditar = (categoria) => {
    editando.value = true;
    formulario.value = { id: categoria.id, name: categoria.name, description: categoria.description };
    mostrarModal.value = true;
};

const cerrarModal = () => {
    mostrarModal.value = false;
};

const guardarCategoria = async () => {
    const url = editando.value ? `${apiUrl}/${formulario.value.id}` : apiUrl;
    const metodo = editando.value ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: metodo,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
                name: formulario.value.name,
                description: formulario.value.description
            })
        });

        if (response.ok) {
            cerrarModal();
            fetchCategorias(); // Recargar la tabla
        }
    } catch (error) {
        console.error('Error guardando:', error);
    }
};

const eliminarCategoria = async (id) => {
    if (confirm('¿Estás seguro de borrar esta categoría?')) {
        try {
            const response = await fetch(`${apiUrl}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            });
            if (response.ok) fetchCategorias();
        } catch (error) {
            console.error('Error eliminando:', error);
        }
    }
};

onMounted(() => {
    fetchCategorias();
});
</script>
