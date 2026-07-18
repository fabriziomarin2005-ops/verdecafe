<script setup>
/*
 * Componente: ProductCatalog.vue
 * Contiene la cuadrícula de productos y la barra de filtros superior.
 * El filtrado es reactivo pero delega la carga al backend mediante Inertia.
 */
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { useCart } from '@/Composables/useCart';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    productos: Array,
    // Recibimos el estado actual de los filtros desde el backend para mantener los selectores en su lugar
    filtros: {
        type: Object,
        default: () => ({})
    }
});

const { agregarAlCarrito } = useCart();

// Estado reactivo inicializado con los valores que la URL le mandó al backend
const form = ref({
    categoria: props.filtros.categoria || '',
    luz: props.filtros.luz || '',
    dificultad: props.filtros.dificultad || ''
});

// Función que empuja los parámetros a la URL sin recargar la página completa
const aplicarFiltros = () => {

    // 1. Creamos un objeto vacío
    let parametrosLimpios = {};

    // 2. Solo agregamos al objeto los filtros que realmente tengan texto
    if (form.value.categoria) parametrosLimpios.categoria = form.value.categoria;
    if (form.value.luz) parametrosLimpios.luz = form.value.luz;
    if (form.value.dificultad) parametrosLimpios.dificultad = form.value.dificultad;

    // 3. Mandamos la petición con la URL impecable
    router.get('/', parametrosLimpios, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
};

// Resetea el estado mutando las propiedades directamente para no romper la reactividad
const limpiarFiltros = () => {
    form.value.categoria = '';
    form.value.luz = '';
    form.value.dificultad = '';

    aplicarFiltros();
};
</script>

<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Barra de Filtros -->
        <div class="mb-12 bg-white p-4 rounded-[24px] border border-[#d2cbbe] shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between z-20 relative">

            <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                <div class="flex items-center gap-2 bg-[#f5f2eb] px-4 py-2 rounded-[16px]">
                    <v-icon size="small" color="#a68a73">mdi-shape-outline</v-icon>
                    <select v-model="form.categoria" @change="aplicarFiltros" class="bg-transparent border-none focus:ring-0 text-sm font-bold text-[#5d4037] w-full sm:w-32 cursor-pointer">
                        <option value="">Categoría</option>
                        <option value="Interior">Interior</option>
                        <option value="Exterior">Exterior</option>
                        <option value="Suculentas">Suculentas</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 bg-[#f5f2eb] px-4 py-2 rounded-[16px]">
                    <v-icon size="small" color="#e6a817">mdi-white-balance-sunny</v-icon>
                    <select v-model="form.luz" @change="aplicarFiltros" class="bg-transparent border-none focus:ring-0 text-sm font-bold text-[#5d4037] w-full sm:w-32 cursor-pointer">
                        <option value="">Luz</option>
                        <option value="Sol directo">Sol directo</option>
                        <option value="Semisombra">Semisombra</option>
                        <option value="Sombra">Sombra</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 bg-[#f5f2eb] px-4 py-2 rounded-[16px]">
                    <v-icon size="small" color="#0a4b33">mdi-sprout</v-icon>
                    <select v-model="form.dificultad" @change="aplicarFiltros" class="bg-transparent border-none focus:ring-0 text-sm font-bold text-[#5d4037] w-full sm:w-32 cursor-pointer">
                        <option value="">Dificultad</option>
                        <option value="Fácil">Fácil</option>
                        <option value="Intermedia">Intermedia</option>
                        <option value="Experto">Experto</option>
                    </select>
                </div>
            </div>

            <button v-if="form.categoria || form.luz || form.dificultad" @click="limpiarFiltros" class="text-[10px] font-black uppercase tracking-widest text-[#d32f2f] hover:text-[#5d4037] transition-colors px-4 py-2">
                Limpiar Filtros
            </button>
        </div>

        <!-- Estado de carga/vacío -->
        <div v-if="productos.length === 0" class="text-center py-20">
            <v-icon size="80" color="#d2cbbe" class="mb-4">mdi-leaf-off</v-icon>
            <h3 class="text-2xl font-black text-[#5d4037] mb-2">Sin resultados</h3>
            <p class="text-[#8b5a2b] font-bold">No encontramos plantas con estas especificaciones.</p>
        </div>

        <!-- Grid de Productos -->
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div v-for="producto in productos" :key="producto.id" class="group bg-white rounded-[32px] p-4 flex flex-col clay-card hover:-translate-y-2 transition-transform duration-300">

                <Link :href="route('producto.show', producto.slug)" class="relative aspect-square mb-6 rounded-[24px] overflow-hidden bg-[#f5f2eb] flex items-center justify-center">
                    <img v-if="producto.image_path" :src="producto.image_path" :alt="producto.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <v-icon v-else size="100" color="#d2cbbe">mdi-flower-tulip-outline</v-icon>

                    <div class="absolute top-3 right-3 bg-white/80 backdrop-blur-md px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest text-[#0a4b33]">
                        {{ producto.category ? producto.category.name : 'Vivero' }}
                    </div>
                </Link>

                <div class="flex-1 flex flex-col justify-between px-2">
                    <div>
                        <Link :href="route('producto.show', producto.slug)">
                            <h3 class="text-lg font-black text-[#5d4037] leading-tight mb-1 group-hover:text-[#0a4b33] transition-colors">{{ producto.name }}</h3>
                        </Link>
                        <p class="text-xl font-black text-[#0a4b33] mb-4">${{ producto.price }}</p>
                    </div>

                    <button @click="agregarAlCarrito(producto)" class="w-full py-4 bg-[#f5f2eb] text-[#0a4b33] font-black rounded-[16px] hover:bg-[#0a4b33] hover:text-white transition-colors text-[10px] tracking-widest uppercase flex items-center justify-center gap-2">
                        <v-icon size="small">mdi-basket-plus</v-icon>
                        Agregar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.clay-card {
    box-shadow: 10px 10px 20px rgba(210, 203, 190, 0.4),
    -10px -10px 20px #ffffff,
    inset 2px 2px 5px rgba(255,255,255,0.8);
}
</style>
