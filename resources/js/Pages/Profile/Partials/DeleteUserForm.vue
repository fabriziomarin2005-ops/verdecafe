<script setup>
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);
const snackbar = ref(false);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
    nextTick(() => passwordInput.value?.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            snackbar.value = true;
        },
        onError: () => passwordInput.value?.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header class="mb-6">
            <h2 class="text-xl font-black text-[#9f3636] tracking-tight">Eliminar Cuenta</h2>
            <p class="mt-1 text-xs sm:text-sm font-bold text-[#a68a73]">
                Una vez que se elimine tu cuenta, todos sus recursos y datos se eliminarán permanentemente. Antes de eliminar tu cuenta, por favor descarga cualquier dato o información que desees conservar.
            </p>
        </header>

        <!-- Botón para abrir el Modal de Eliminación -->
        <button
            @click="confirmUserDeletion"
            class="px-6 py-3 bg-[#9f3636] text-white font-black rounded-full clay-btn-danger hover:scale-[1.02] active:scale-95 transition-all text-sm tracking-wider uppercase"
        >
            Eliminar Cuenta
        </button>

        <v-dialog v-model="confirmingUserDeletion" max-width="500" persistent>
            <div class="bg-white rounded-[32px] p-6 sm:p-8 clay-card border border-white/80">
                <h2 class="text-xl font-black text-[#5d4037] tracking-tight mb-2">
                    ¿Estás seguro de que deseas eliminar tu cuenta?
                </h2>
                <p class="text-xs sm:text-sm font-bold text-[#a68a73] mb-6">
                    Una vez que tu cuenta sea eliminada, todos tus datos serán borrados permanentemente. Por favor, ingresa tu contraseña para confirmar esta acción.
                </p>

                <div class="mb-6">
                    <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Contraseña</label>
                    <v-text-field
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        placeholder="••••••••"
                        variant="solo"
                        elevation="0"
                        bg-color="#f5f2eb"
                        rounded="xl"
                        class="clay-input"
                        :error-messages="form.errors.password"
                        hide-details="auto"
                        prepend-inner-icon="mdi-lock-outline"
                        @keyup.enter="deleteUser"
                    ></v-text-field>
                </div>

                <div class="flex items-center justify-end gap-4 mt-6">
                    <button
                        @click="closeModal"
                        class="px-6 py-3 bg-[#f5f2eb] text-[#5d4037] font-black rounded-full clay-btn-cancel hover:scale-[1.02] active:scale-95 transition-all text-sm tracking-wider uppercase"
                    >
                        Cancelar
                    </button>

                    <button
                        @click="deleteUser"
                        :disabled="form.processing"
                        class="px-6 py-3 bg-[#9f3636] text-white font-black rounded-full clay-btn-danger hover:scale-[1.02] active:scale-95 disabled:opacity-50 transition-all text-sm tracking-wider uppercase"
                    >
                        Confirmar Eliminación
                    </button>
                </div>
            </div>
        </v-dialog>
        <v-overlay
            :model-value="form.processing"
            class="align-center justify-center"
            persistent
        >
            <div class="flex flex-col items-center">
                <v-progress-circular
                    indeterminate
                    size="64"
                    width="6"
                    color="#9f3636"
                ></v-progress-circular>
                <span class="mt-4 font-bold text-white tracking-widest uppercase">Eliminando...</span>
            </div>
        </v-overlay>
        <v-snackbar
            v-model="snackbar"
            color="#9f3636"
            elevation="10"
            rounded="pill"
            timeout="3000"
        >
            <div class="flex items-center gap-3 font-bold">
                <v-icon>mdi-account-remove</v-icon>
                <span>Cuenta eliminada correctamente.</span>
            </div>

            <template v-slot:actions>
                <v-btn color="white" variant="text" icon="mdi-close" @click="snackbar = false"></v-btn>
            </template>
        </v-snackbar>
    </section>
</template>

<style scoped>
/* Inputs hundidos estilo arcilla */
.clay-input :deep(.v-field) {
    box-shadow: inset 5px 5px 10px rgba(180, 170, 150, 0.25), inset -5px -5px 10px #ffffff !important;
    border-radius: 20px !important;
    color: #5d4037 !important;
    font-weight: 600;
}

/* Ajuste para los mensajes de error de Laravel */
.clay-input :deep(.v-input__details) {
    padding-left: 12px;
    font-weight: bold;
}

/* Botón de peligro (Rojo) inflado */
.clay-btn-danger {
    box-shadow: 6px 6px 16px rgba(159, 54, 54, 0.35), inset 3px 3px 8px rgba(255,255,255,0.3);
}

/* Botón de cancelar inflado */
.clay-btn-cancel {
    box-shadow: 4px 4px 10px rgba(210, 203, 190, 0.5), -4px -4px 10px #ffffff, inset 2px 2px 5px rgba(255,255,255,0.8);
}

/* Modal estilo tarjeta de arcilla */
.clay-card {
    box-shadow: 14px 14px 28px rgba(210, 203, 190, 0.7), -14px -14px 28px #ffffff, inset 4px 4px 10px rgba(255,255,255,0.8);
}
</style>
