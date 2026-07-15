<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const snackbar = ref(false);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            snackbar.value = true;
        },
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value?.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value?.focus();
            }
        },
    });
};
</script>

<template>
    <section>
        <header class="mb-6">
            <h2 class="text-xl font-black text-[#5d4037] tracking-tight">Actualizar Contraseña</h2>
            <p class="mt-1 text-xs sm:text-sm font-bold text-[#a68a73]">
                Asegúrate de que tu cuenta esté usando una contraseña larga y aleatoria para mantenerte seguro.
            </p>
        </header>

        <v-form @submit.prevent="updatePassword">
            <!-- Contraseña Actual -->
            <div class="mb-4">
                <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Contraseña Actual</label>
                <v-text-field
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    required
                    placeholder="••••••••"
                    variant="solo"
                    elevation="0"
                    bg-color="#f5f2eb"
                    rounded="xl"
                    class="clay-input"
                    :error-messages="form.errors.current_password"
                    hide-details="auto"
                    prepend-inner-icon="mdi-lock-clock"
                ></v-text-field>
            </div>

            <!-- Nueva Contraseña -->
            <div class="mb-4">
                <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Nueva Contraseña</label>
                <v-text-field
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    required
                    placeholder="••••••••"
                    variant="solo"
                    elevation="0"
                    bg-color="#f5f2eb"
                    rounded="xl"
                    class="clay-input"
                    :error-messages="form.errors.password"
                    hide-details="auto"
                    prepend-inner-icon="mdi-lock-outline"
                ></v-text-field>
            </div>

            <!-- Confirmar Contraseña -->
            <div class="mb-8">
                <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Confirmar Nueva Contraseña</label>
                <v-text-field
                    v-model="form.password_confirmation"
                    type="password"
                    required
                    placeholder="••••••••"
                    variant="solo"
                    elevation="0"
                    bg-color="#f5f2eb"
                    rounded="xl"
                    class="clay-input"
                    :error-messages="form.errors.password_confirmation"
                    hide-details="auto"
                    prepend-inner-icon="mdi-lock-check-outline"
                ></v-text-field>
            </div>

            <!-- Botón de Guardar -->
            <div class="flex items-center gap-4">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="px-8 py-3 bg-[#0a4b33] text-white font-black rounded-full clay-btn hover:scale-[1.02] active:scale-95 disabled:opacity-50 transition-all text-sm tracking-wider uppercase"
                >
                    Guardar Cambios
                </button>
            </div>
        </v-form>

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
                    color="#0a4b33"
                ></v-progress-circular>
                <span class="mt-4 font-bold text-white tracking-widest uppercase">Actualizando...</span>
            </div>
        </v-overlay>

        <v-snackbar
            v-model="snackbar"
            color="#0a4b33"
            elevation="10"
            rounded="pill"
            timeout="3000"
        >
            <div class="flex items-center gap-3 font-bold">
                <v-icon>mdi-check-circle</v-icon>
                <span>¡Contraseña actualizada correctamente!</span>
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

/* Botón Esmeralda inflado */
.clay-btn {
    box-shadow: 6px 6px 16px rgba(10, 75, 51, 0.35), inset 3px 3px 8px rgba(255,255,255,0.3);
}
</style>
