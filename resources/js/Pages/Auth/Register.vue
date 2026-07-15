<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Registrarse" />

    <v-app class="bg-[#f5f2eb] flex items-center justify-center min-h-screen pa-4">

        <div class="w-full max-w-[500px] bg-white rounded-[40px] p-6 sm:p-10 clay-login border border-white/90 mx-auto mt-10 mb-10">

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center bg-[#f5f2eb] w-20 h-20 rounded-[28px] clay-logo-box mb-4 text-4xl">
                    🌱
                </div>
                <h2 class="text-3xl font-black text-[#5d4037] tracking-tight">VerdeCafé</h2>
                <p class="text-xs sm:text-sm font-bold text-[#a68a73] mt-1">Crear nueva cuenta</p>
            </div>

            <v-form @submit.prevent="submit">
                <div class="mb-4">
                    <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Nombre Completo</label>
                    <v-text-field
                        v-model="form.name"
                        type="text"
                        required
                        autofocus
                        placeholder="Ej. Fabrizio Marin"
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

                <div class="mb-4">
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

                <div class="mb-4">
                    <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Contraseña</label>
                    <v-text-field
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

                <div class="mb-8">
                    <label class="block text-xs font-black text-[#a68a73] uppercase tracking-wider mb-2 pl-2">Confirmar Contraseña</label>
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

                <div class="flex flex-col gap-4">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-4 bg-[#0a4b33] text-white font-black rounded-[24px] clay-btn-login hover:scale-[1.02] active:scale-95 disabled:opacity-50 transition-all text-sm tracking-wider uppercase"
                    >
                        {{ form.processing ? 'Creando cuenta...' : 'Registrar Cuenta' }}
                    </button>

                    <div class="text-center mt-2">
                        <Link
                            :href="route('login')"
                            class="text-sm font-bold text-[#8b5a2b] hover:text-[#5d4037] transition-colors underline"
                        >
                            ¿Ya tienes una cuenta? Inicia sesión
                        </Link>
                    </div>
                </div>
            </v-form>
        </div>
    </v-app>
</template>

<style scoped>
/* Contenedor tipo arcilla blanca */
.clay-login {
    box-shadow: 20px 20px 40px rgba(210, 203, 190, 0.7), -20px -20px 40px #ffffff, inset 4px 4px 12px rgba(255,255,255,0.8);
}

/* El recuadro del emoji/logo */
.clay-logo-box {
    box-shadow: 6px 6px 14px rgba(210, 203, 190, 0.5), -6px -6px 14px #ffffff, inset 3px 3px 6px rgba(255,255,255,0.6);
}

/* Inputs hundidos */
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
.clay-btn-login {
    box-shadow: 6px 6px 16px rgba(10, 75, 51, 0.35), inset 3px 3px 8px rgba(255,255,255,0.3);
}
</style>
