<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import AuthenticationCard from "@/Components/AuthenticationCard.vue";
import AuthenticationCardLogo from "@/Components/AuthenticationCardLogo.vue";
import InputError from "@/Components/InputError.vue";
import { Mail, ArrowRight } from "lucide-vue-next";

defineProps({
    status: String,
});

const form = useForm({
    email: "",
});

const submit = () => {
    form.post(route("password.email"));
};
</script>

<template>
    <Head title="Forgot Password" />

    <AuthenticationCard>
        <template #logo>
            <AuthenticationCardLogo />
        </template>

        <div class="space-y-6">
            <!-- Header -->
            <div class="text-center space-y-2">
                <h2 class="text-3xl font-bold text-gray-900">
                    Forgot Password
                </h2>
                <p class="text-gray-600 text-sm">
                    No problem. Just enter your email address and we'll send you
                    a password reset link.
                </p>
            </div>

            <!-- Status Message -->
            <div
                v-if="status"
                class="font-medium text-sm text-emerald-600 bg-emerald-50 p-3 rounded-xl"
            >
                {{ status }}
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-4">
                <!-- Email -->
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700"
                        >Email</label
                    >
                    <div class="relative">
                        <Mail
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                            :size="20"
                        />
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            placeholder="your.email@example.com"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                        />
                    </div>
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-gradient-to-r from-emerald-500 to-teal-500 text-white py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all flex items-center justify-center gap-2 group disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span>Email Password Reset Link</span>
                    <ArrowRight
                        :size="20"
                        class="group-hover:translate-x-1 transition-transform"
                    />
                </button>
            </form>

            <!-- Back to Login Link -->
            <div class="text-center pt-4">
                <p class="text-gray-600">
                    Remember your password?
                    <Link
                        :href="route('login')"
                        class="text-emerald-600 font-semibold hover:text-emerald-700 transition-colors ml-1"
                    >
                        Sign in
                    </Link>
                </p>
            </div>
        </div>
    </AuthenticationCard>
</template>
