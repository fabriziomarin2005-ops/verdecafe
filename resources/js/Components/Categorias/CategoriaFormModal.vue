<script setup>
import { ref, watch, computed } from 'vue';

const props = defineProps({
    mostrar: Boolean,
    editando: Boolean,
    categoriaData: Object
});

const emit = defineEmits(['cerrar', 'guardar']);

const isDialogOpen = computed({
    get: () => props.mostrar,
    set: (val) => {
        if (!val) emit('cerrar');
    }
});

const formulario = ref({ id: null, name: '', description: '' });

watch(() => props.categoriaData, (newVal) => {
    if (newVal) {
        formulario.value = { ...newVal };
    } else {
        formulario.value = { id: null, name: '', description: '' };
    }
}, { deep: true });

const enviar = () => {
    emit('guardar', { ...formulario.value });
};
</script>

<template>
    <v-dialog v-model="isDialogOpen" max-width="480" transition="dialog-bottom-transition">
        <div class="bg-white rounded-[36px] p-6 sm:p-8 clay-modal border border-white/90">
            <h3 class="text-xl sm:text-2xl font-black text-[#5d4037] mb-8 text-center tracking-tight">
                {{ editando ? '🌿 Editar Categoría' : '🌿 Nueva Categoría' }}
            </h3>

            <v-form @submit.prevent="enviar">

                <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Nombre</label>
                <v-text-field
                    v-model="formulario.name"
                    required
                    placeholder="Ej. Suculentas"
                    variant="solo"
                    elevation="0"
                    bg-color="#f5f2eb"
                    rounded="xl"
                    class="clay-input mb-4"
                    hide-details="auto"
                ></v-text-field>

                <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2 mt-4">Descripción</label>
                <v-textarea
                    v-model="formulario.description"
                    placeholder="¿Qué caracteriza a este grupo?"
                    variant="solo"
                    elevation="0"
                    bg-color="#f5f2eb"
                    rounded="xl"
                    rows="3"
                    class="clay-input mb-8"
                    hide-details="auto"
                ></v-textarea>

                <v-row dense>
                    <v-col cols="6">
                        <button
                            type="button"
                            @click="isDialogOpen = false"
                            class="w-full py-3.5 bg-[#eae5d9] text-[#6b4e3d] font-black rounded-[20px] clay-btn-cancel hover:scale-[1.02] active:scale-95 transition-all text-sm"
                        >
                            Cancelar
                        </button>
                    </v-col>
                    <v-col cols="6">
                        <button
                            type="submit"
                            class="w-full py-3.5 bg-[#0a4b33] text-white font-black rounded-[20px] clay-btn-save hover:scale-[1.02] active:scale-95 transition-all text-sm"
                        >
                            {{ editando ? 'Guardar' : 'Crear' }}
                        </button>
                    </v-col>
                </v-row>
            </v-form>
        </div>
    </v-dialog>
</template>

<style scoped>
/* Modal contenedor principal */
.clay-modal {
    box-shadow: 18px 18px 36px rgba(180, 170, 150, 0.4), -18px -18px 36px #ffffff, inset 4px 4px 12px rgba(255,255,255,0.8);
}

/* Inputs hundidos en la arcilla */
.clay-input :deep(.v-field) {
    box-shadow: inset 5px 5px 10px rgba(180, 170, 150, 0.3), inset -5px -5px 10px #ffffff !important;
    border-radius: 20px !important;
}

/* Botón secundario (café claro) */
.clay-btn-cancel {
    box-shadow: 6px 6px 14px rgba(180, 170, 150, 0.4), -6px -6px 14px #ffffff;
}

/* Botón primario (verde esmeralda) */
.clay-btn-save {
    box-shadow: 6px 6px 14px rgba(10, 75, 51, 0.3), inset 3px 3px 6px rgba(255,255,255,0.25);
}
</style>
