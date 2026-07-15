<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    mostrar: Boolean,
    productos: Array,
    procesando: Boolean
});

const emit = defineEmits(['cerrar', 'guardar']);

const isDialogOpen = computed({
    get: () => props.mostrar,
    set: (val) => {
        if (!val && !props.procesando) emit('cerrar');
    }
});

// Datos de la cabecera (Factura, Proveedor, Notas)
const cabecera = ref({
    reference_code: '',
    supplier: '',
    notes: ''
});

// Lista de plantas que van a entrar
const items = ref([]);

// Formulario temporal para ir agregando plantas a la lista
const tempItem = ref({
    product_id: null,
    quantity: 1,
    unit_cost: 0
});

// Calcular el total del lote dinámicamente
const totalLote = computed(() => {
    return items.value.reduce((total, item) => total + (item.quantity * item.unit_cost), 0);
});

// Buscar el nombre del producto para mostrarlo en la tabla
const getProductName = (id) => {
    const prod = props.productos.find(p => p.id === id);
    return prod ? prod.name : 'Desconocido';
};

const agregarALista = () => {
    if (!tempItem.value.product_id || tempItem.value.quantity < 1 || tempItem.value.unit_cost < 0) {
        alert('Por favor, selecciona una planta y verifica la cantidad/costo.');
        return;
    }

    items.value.push({ ...tempItem.value });

    // Limpiar temporal
    tempItem.value = { product_id: null, quantity: 1, unit_cost: 0 };
};

const removerDeLista = (index) => {
    items.value.splice(index, 1);
};

const enviar = () => {
    if (items.value.length === 0) {
        alert('Debes agregar al menos una planta al lote.');
        return;
    }

    emit('guardar', {
        ...cabecera.value,
        items: items.value
    });

    // Resetear formulario interno tras enviar
    cabecera.value = { reference_code: '', supplier: '', notes: '' };
    items.value = [];
};
</script>

<template>
    <v-dialog v-model="isDialogOpen" max-width="900" transition="dialog-bottom-transition" z-index="2000" :persistent="procesando">
        <div class="bg-white rounded-[36px] p-6 sm:p-8 clay-modal border border-white/90">
            <h3 class="text-xl sm:text-2xl font-black text-[#5d4037] mb-6 text-center tracking-tight">
                🚚 Ingresar Nuevo Lote
            </h3>

            <!-- CABECERA: Datos del Proveedor -->
            <div class="bg-[#f5f2eb] p-4 rounded-[24px] mb-6 border border-[#d2cbbe]">
                <h4 class="text-sm font-black text-[#8b5a2b] uppercase mb-4 tracking-wider"><v-icon size="small" class="mr-1">mdi-clipboard-text</v-icon> Datos de Entrada</h4>
                <v-row dense>
                    <v-col cols="12" md="6">
                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Proveedor / Vivero</label>
                        <v-text-field v-model="cabecera.supplier" placeholder="Ej. Viveros El Edén" variant="solo" elevation="0" bg-color="#ffffff" rounded="xl" class="clay-input" hide-details="auto"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="6">
                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Folio / Referencia</label>
                        <v-text-field v-model="cabecera.reference_code" placeholder="Ej. FAC-204" variant="solo" elevation="0" bg-color="#ffffff" rounded="xl" class="clay-input" hide-details="auto"></v-text-field>
                    </v-col>
                </v-row>
            </div>

            <!--  AGREGAR AL CARRITO -->
            <div class="flex flex-col md:flex-row gap-2 items-end mb-4">
                <div class="flex-1 w-full">
                    <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Seleccionar Planta</label>
                    <v-autocomplete v-model="tempItem.product_id" :items="productos" item-title="name" item-value="id" placeholder="Busca una planta..." variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input" hide-details="auto"></v-autocomplete>
                </div>
                <div class="w-full md:w-24">
                    <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Cant.</label>
                    <v-text-field v-model="tempItem.quantity" type="number" min="1" variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input" hide-details="auto"></v-text-field>
                </div>
                <div class="w-full md:w-32">
                    <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Costo c/u</label>
                    <v-text-field v-model="tempItem.unit_cost" type="number" min="0" step="0.01" prefix="$" variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input" hide-details="auto"></v-text-field>
                </div>
                <button type="button" @click="agregarALista" class="w-full md:w-auto h-[48px] px-6 bg-[#8b5a2b] text-white font-black rounded-xl clay-btn-add hover:scale-[1.02] active:scale-95 transition-all text-sm">
                    + Agregar
                </button>
            </div>

            <!-- LISTA DE DETALLES -->
            <div class="min-h-[150px] bg-white border-2 border-dashed border-[#d2cbbe] rounded-[24px] p-2 mb-6">
                <div v-if="items.length === 0" class="h-full flex items-center justify-center text-[#a68a73] font-bold text-sm py-10">
                    Aún no has agregado plantas a este lote.
                </div>
                <v-table v-else class="bg-transparent" density="compact">
                    <thead>
                    <tr>
                        <th class="text-left text-xs font-black text-[#a68a73]">Planta</th>
                        <th class="text-center text-xs font-black text-[#a68a73]">Cant.</th>
                        <th class="text-right text-xs font-black text-[#a68a73]">Subtotal</th>
                        <th class="text-center text-xs font-black text-[#a68a73]"></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(item, index) in items" :key="index">
                        <td class="font-bold text-[#5d4037] text-sm">{{ getProductName(item.product_id) }}</td>
                        <td class="text-center font-bold text-[#0a4b33] text-sm">{{ item.quantity }}</td>
                        <td class="text-right font-bold text-[#5d4037] text-sm">${{ (item.quantity * item.unit_cost).toFixed(2) }}</td>
                        <td class="text-center">
                            <v-btn icon="mdi-delete" size="x-small" color="red-darken-1" variant="text" @click="removerDeLista(index)"></v-btn>
                        </td>
                    </tr>
                    </tbody>
                </v-table>
            </div>

            <!-- TOTAL Y BOTONES -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">
                <div class="bg-[#e8f3ee] px-6 py-3 rounded-full border border-[#0a4b33]/20">
                    <span class="text-xs font-black text-[#0a4b33] uppercase mr-2">Inversión Total:</span>
                    <span class="text-xl font-black text-[#0a4b33]">${{ totalLote.toFixed(2) }}</span>
                </div>

                <div class="flex gap-2 w-full sm:w-auto">
                    <button type="button" @click="isDialogOpen = false" :disabled="procesando" class="flex-1 sm:flex-none px-6 py-3.5 bg-[#eae5d9] text-[#6b4e3d] font-black rounded-full clay-btn-cancel hover:scale-[1.02] active:scale-95 disabled:opacity-50 transition-all text-sm">Cerrar</button>

                    <button type="button" @click="enviar" :disabled="procesando || items.length === 0" class="flex-1 sm:flex-none px-8 py-3.5 bg-[#0a4b33] text-white font-black rounded-full clay-btn-save hover:scale-[1.02] active:scale-95 disabled:opacity-50 transition-all text-sm tracking-widest uppercase">
                        {{ procesando ? 'Procesando...' : 'Registrar Lote' }}
                    </button>
                </div>
            </div>
        </div>
    </v-dialog>
</template>

<style scoped>
.clay-modal { box-shadow: 18px 18px 36px rgba(180, 170, 150, 0.4), -18px -18px 36px #ffffff, inset 4px 4px 12px rgba(255,255,255,0.8); }
.clay-input :deep(.v-field) { box-shadow: inset 5px 5px 10px rgba(180, 170, 150, 0.2), inset -5px -5px 10px #ffffff !important; border-radius: 16px !important; }
.clay-btn-cancel { box-shadow: 6px 6px 14px rgba(180, 170, 150, 0.4), -6px -6px 14px #ffffff; }
.clay-btn-add { box-shadow: 4px 4px 10px rgba(139, 90, 43, 0.3), inset 2px 2px 5px rgba(255,255,255,0.25); }
.clay-btn-save { box-shadow: 6px 6px 14px rgba(10, 75, 51, 0.3), inset 3px 3px 6px rgba(255,255,255,0.25); }
</style>
