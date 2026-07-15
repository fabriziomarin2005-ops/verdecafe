<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

// Controladores para la UI de VerdeCafé
const snackbar = ref(false);

const form = useForm({
    name: user.name,
    email: user.email,
});

const updateProfile = () => {
    form.patch(route('profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            // Disparamos el snackbar esmeralda de éxito
            snackbar.value = true;
        },
    });
};
</script>

<template>
    <section>
        <header class="mb-6">
            <h2 class="text-xl font-black text-[#5d4037] tracking-tight">Información del Perfil</h2>
            <p class="mt-1 text-xs sm:text-sm font-bold text-[#a68a73]">
                Actualiza la información del perfil y la dirección de correo electrónico de tu cuenta.
            </p>
        </header>

        <v-form @submit.prevent="updateProfile">
            <!-- Campo Nombre -->
            <div class="mb-4">
                <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Nombre Completo</label>
                <v-text-field
                    v-model="form.name"
                    type="text"
                    required
                    autofocus
                    placeholder="Tu nombre completo"
                    variant="solo"
                    elevation="0"
                    bg-color="#f5f2eb"
                    rounded="xl"
                    class="clay-input"
                    :error-messages="form.errors.name"
                    hide-details="auto"
                    prepend-inner-icon="mdi-account-outline"
                ></v-text-field>
            </div>

            <!-- Campo Correo -->
            <div class="mb-6">
                <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Correo Electrónico</label>
                <v-text-field
                    v-model="form.email"
                    type="email"
                    required
                    placeholder="admin@verdecafe.com"
                    variant="solo"
                    elevation="0"
                    bg-color="#f5f2eb"
                    rounded="xl"
                    class="clay-input"
                    :error-messages="form.errors.email"
                    hide-details="auto"
                    prepend-inner-icon="mdi-email-outline"
                ></v-text-field>
            </div>

            <!-- Verificación de Correo (Solo visible si es necesario) -->
            <div v-if="mustVerifyEmail && user.email_verified_at === null" class="mb-6 p-4 bg-[#f5f2eb] rounded-2xl border border-[#d2cbbe]">
                <p class="text-sm text-[#5d4037] font-bold">
                    Tu dirección de correo electrónico no está verificada.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="text-[#8b5a2b] hover:text-[#0a4b33] underline ml-1 transition-colors"
                    >
                        Haz clic aquí para reenviar el correo de verificación.
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 font-black text-sm text-[#0a4b33]"
                >
                    Se ha enviado un nuevo enlace de verificación a tu dirección de correo electrónico.
                </div>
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

        <!-- 🌿 Overlay de Carga -->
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

        <!-- 🌿 Snackbar de Éxito -->
        <v-snackbar
            v-model="snackbar"
            color="#0a4b33"
            elevation="10"
            rounded="pill"
            timeout="3000"
        >
            <div class="flex items-center gap-3 font-bold">
                <v-icon>mdi-account-check</v-icon>
                <span>¡Perfil actualizado correctamente!</span>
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
