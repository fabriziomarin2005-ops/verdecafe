<script setup>
import { ref, watch, computed } from 'vue';

const props = defineProps({
    mostrar: Boolean,
    editando: Boolean,
    productoData: Object,
    categorias: Array,
    procesando: Boolean
});

const emit = defineEmits(['cerrar', 'guardar']);

const isDialogOpen = computed({
    get: () => props.mostrar,
    set: (val) => {
        if (!val && !props.procesando) emit('cerrar');
    }
});

const formulario = ref({
    id: null,
    category_id: null,
    name: '',
    description: '',
    price: 0,
    stock: 0,
    sku: '',
    sunlight_requirement: '',
    watering_frequency: '',
    difficulty_level: '',
    is_active: true,
    image_file: null
});

watch(() => props.productoData, (newVal) => {
    if (newVal) {
        formulario.value = { ...newVal, image_file: null };
    } else {
        formulario.value = {
            id: null, category_id: null, name: '', description: '', price: 0,
            stock: 0, sku: '', sunlight_requirement: '', watering_frequency: '',
            difficulty_level: '', is_active: true, image_file: null
        };
    }
}, { deep: true });

const enviar = () => {
    emit('guardar', { ...formulario.value });
};
</script>

<template>
    <v-dialog v-model="isDialogOpen" max-width="800" transition="dialog-bottom-transition" z-index="2000" :persistent="procesando">
        <div class="bg-white rounded-[36px] p-6 sm:p-8 clay-modal border border-white/90">
            <h3 class="text-xl sm:text-2xl font-black text-[#5d4037] mb-6 text-center tracking-tight">
                {{ editando ? '🌿 Editar Producto' : '🌿 Nuevo Producto' }}
            </h3>

            <v-form @submit.prevent="enviar">
                <v-row dense>
                    <v-col cols="12" md="6">
                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Nombre</label>
                        <v-text-field v-model="formulario.name" required variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input mb-2" hide-details="auto"></v-text-field>

                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2 mt-2">Categoría</label>
                        <v-select v-model="formulario.category_id" :items="categorias" item-title="name" item-value="id" required variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input mb-2" hide-details="auto"></v-select>

                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2 mt-2">Precio ($)</label>
                        <v-text-field v-model="formulario.price" type="number" step="0.01" required variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input mb-2" hide-details="auto"></v-text-field>

                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2 mt-2">Stock</label>
                        <v-text-field v-model="formulario.stock" type="number" required variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input mb-2" hide-details="auto"></v-text-field>
                    </v-col>

                    <v-col cols="12" md="6">
                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Foto de la Planta</label>
                        <v-file-input
                            v-model="formulario.image_file"
                            accept="image/*"
                            prepend-icon=""
                            prepend-inner-icon="mdi-camera"
                            label="Subir foto..."
                            variant="solo"
                            elevation="0"
                            bg-color="#f5f2eb"
                            rounded="xl"
                            class="clay-input mb-2"
                            hide-details="auto"
                        ></v-file-input>

                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2 mt-2">Luz Requerida</label>
                        <v-select v-model="formulario.sunlight_requirement" :items="['Sombra', 'Semisombra', 'Sol directo']" variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input mb-2" hide-details="auto"></v-select>

                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2 mt-2">Frecuencia de Riego</label>
                        <v-select v-model="formulario.watering_frequency" :items="['Diario', 'Semanal', 'Quincenal']" variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input mb-2" hide-details="auto"></v-select>

                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2 mt-2">Nivel de Dificultad</label>
                        <v-select v-model="formulario.difficulty_level" :items="['Fácil', 'Medio', 'Experto']" variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input mb-2" hide-details="auto"></v-select>
                    </v-col>

                    <v-col cols="12">
                        <div class="mt-2 pl-2 flex items-center mb-2">
                            <v-switch v-model="formulario.is_active" color="#0a4b33" hide-details></v-switch>
                            <span class="text-sm font-bold text-[#5d4037] ml-2">Producto Activo en Tienda</span>
                        </div>

                        <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2 mt-2">Descripción</label>
                        <v-textarea v-model="formulario.description" rows="2" variant="solo" elevation="0" bg-color="#f5f2eb" rounded="xl" class="clay-input mb-4" hide-details="auto"></v-textarea>
                    </v-col>
                </v-row>

                <v-row dense>
                    <v-col cols="6">
                        <button type="button" @click="isDialogOpen = false" :disabled="procesando" class="w-full py-3.5 bg-[#eae5d9] text-[#6b4e3d] font-black rounded-[20px] clay-btn-cancel hover:scale-[1.02] active:scale-95 disabled:opacity-50 transition-all text-sm">Cancelar</button>
                    </v-col>
                    <v-col cols="6">
                        <button type="submit" :disabled="procesando" class="w-full py-3.5 bg-[#0a4b33] text-white font-black rounded-[20px] clay-btn-save hover:scale-[1.02] active:scale-95 disabled:opacity-50 transition-all text-sm tracking-widest uppercase">
                            {{ procesando ? 'Cargando...' : (editando ? 'Guardar' : 'Crear') }}
                        </button>
                    </v-col>
                </v-row>
            </v-form>
        </div>
    </v-dialog>
</template>

<style scoped>
.clay-modal { box-shadow: 18px 18px 36px rgba(180, 170, 150, 0.4), -18px -18px 36px #ffffff, inset 4px 4px 12px rgba(255,255,255,0.8); }
.clay-input :deep(.v-field) { box-shadow: inset 5px 5px 10px rgba(180, 170, 150, 0.3), inset -5px -5px 10px #ffffff !important; border-radius: 20px !important; }
.clay-btn-cancel { box-shadow: 6px 6px 14px rgba(180, 170, 150, 0.4), -6px -6px 14px #ffffff; }
.clay-btn-save { box-shadow: 6px 6px 14px rgba(10, 75, 51, 0.3), inset 3px 3px 6px rgba(255,255,255,0.25); }
</style>
