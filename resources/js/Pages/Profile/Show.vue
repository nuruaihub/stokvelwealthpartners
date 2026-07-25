<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import DeleteUserForm from '@/Pages/Profile/Partials/DeleteUserForm.vue';
import LogoutOtherBrowserSessionsForm from '@/Pages/Profile/Partials/LogoutOtherBrowserSessionsForm.vue';
import SectionBorder from '@/Components/SectionBorder.vue';
import TwoFactorAuthenticationForm from '@/Pages/Profile/Partials/TwoFactorAuthenticationForm.vue';
import UpdatePasswordForm from '@/Pages/Profile/Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from '@/Pages/Profile/Partials/UpdateProfileInformationForm.vue';
import { User, Shield, Key, LogOut, Trash2 } from 'lucide-vue-next';

defineProps({
    confirmsTwoFactorAuthentication: Boolean,
    sessions: Array,
});
</script>

<template>
    <AppLayout title="Profile">
        <div class="space-y-6">
            <!-- Header -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg mb-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/10">
                        <User :size="32" class="text-white" />
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold">Profile Settings</h2>
                        <p class="text-emerald-100">Manage your account information and security</p>
                    </div>
                </div>
            </div>

            <!-- Profile Information -->
            <div v-if="$page.props.jetstream.canUpdateProfileInformation">
                <UpdateProfileInformationForm :user="$page.props.auth.user" />
                <SectionBorder />
            </div>

            <!-- Password -->
            <div v-if="$page.props.jetstream.canUpdatePassword">
                <UpdatePasswordForm />
                <SectionBorder />
            </div>

            <!-- Two Factor Authentication -->
            <div v-if="$page.props.jetstream.canManageTwoFactorAuthentication">
                <TwoFactorAuthenticationForm
                    :requires-confirmation="confirmsTwoFactorAuthentication"
                />
                <SectionBorder />
            </div>

            <!-- Browser Sessions -->
            <LogoutOtherBrowserSessionsForm :sessions="sessions" />
        </div>
    </AppLayout>
</template>
