<script setup>
import { ref } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import AuthenticationCard from "@/Components/AuthenticationCard.vue";
import AuthenticationCardLogo from "@/Components/AuthenticationCardLogo.vue";
import Checkbox from "@/Components/Checkbox.vue";
import InputError from "@/Components/InputError.vue";
import { Mail, Lock, Eye, EyeOff, ArrowRight } from "lucide-vue-next";

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const urlParams = new URLSearchParams(window.location.search);
const codeParam = urlParams.get("code") || "";

const form = useForm({
    email: "",
    password: "",
    remember: false,
    code: codeParam,
});

const showPassword = ref(false);

const submit = () => {
    form.transform((data) => ({
        ...data,
        remember: form.remember ? "on" : "",
    })).post(route("login"), {
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <Head title="Log in" />

    <AuthenticationCard>
        <template #logo>
            <AuthenticationCardLogo />
        </template>

        <div class="space-y-6">
            <!-- Welcome Header -->
            <div class="text-center space-y-2">
                <h2 class="text-3xl font-bold text-gray-900">Welcome Back</h2>
                <p class="text-gray-600">Sign in to your Stokvel Wealth Partners account</p>
            </div>

            <!-- Status Message -->
            <div
                v-if="status"
                class="mb-4 font-medium text-sm text-emerald-600 bg-emerald-50 p-3 rounded-xl"
            >
                {{ status }}
            </div>

            <!-- Login Form -->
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

                <!-- Password -->
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700"
                        >Password</label
                    >
                    <div class="relative">
                        <Lock
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                            :size="20"
                        />
                        <input
                            id="password"
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                            class="w-full pl-11 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                        >
                            <EyeOff v-if="showPassword" :size="20" />
                            <Eye v-else :size="20" />
                        </button>
                    </div>
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <Checkbox
                            v-model:checked="form.remember"
                            name="remember"
                        />
                        <span class="ms-2 text-sm text-gray-600"
                            >Remember me</span
                        >
                    </label>

                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-sm text-emerald-600 font-medium hover:text-emerald-700 transition-colors"
                    >
                        Forgot password?
                    </Link>
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-gradient-to-r from-emerald-500 to-teal-500 text-white py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all flex items-center justify-center gap-2 group disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span>Sign In</span>
                    <ArrowRight
                        :size="20"
                        class="group-hover:translate-x-1 transition-transform"
                    />
                </button>
            </form>

            <!-- Sign Up Link -->
            <div class="text-center pt-4">
                <p class="text-gray-600">
                    Don't have an account?
                    <Link
                        :href="route('register', codeParam ? { code: codeParam } : {})"
                        class="text-emerald-600 font-semibold hover:text-emerald-700 transition-colors ml-1"
                    >
                        Sign up
                    </Link>
                </p>
            </div>
        </div>
    </AuthenticationCard>
</template>
