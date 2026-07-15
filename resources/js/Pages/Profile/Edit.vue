<script setup>
// 🌿 Cambiamos el layout viejo por tu flamante AdminLayout
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Perfil" />
    <AdminLayout>

        <div class="mb-6 sm:mb-10">
            <h1 class="text-2xl sm:text-3xl font-black text-[#5d4037] tracking-tight">Mi Perfil</h1>
            <p class="mt-1 text-xs sm:text-sm font-medium text-[#a68a73]">Actualiza tu información y contraseña.</p>
        </div>

        <div class="max-w-7xl mx-auto space-y-6">
            <div class="p-4 sm:p-8 bg-white rounded-[32px] clay-card border border-white/80">
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                    class="max-w-xl"
                />
            </div>

            <div class="p-4 sm:p-8 bg-white rounded-[32px] clay-card border border-white/80">
                <UpdatePasswordForm class="max-w-xl" />
            </div>

            <div class="p-4 sm:p-8 bg-white rounded-[32px] clay-card border border-white/80">
                <DeleteUserForm class="max-w-xl" />
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
/* Sombras estilo arcilla para que combine con el resto del sistema */
.clay-card {
    box-shadow: 14px 14px 28px rgba(210, 203, 190, 0.7), -14px -14px 28px #ffffff, inset 4px 4px 10px rgba(255,255,255,0.8);
}
</style>
