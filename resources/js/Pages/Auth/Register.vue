<script setup>
import { ref } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import AuthenticationCard from "@/Components/AuthenticationCard.vue";
import AuthenticationCardLogo from "@/Components/AuthenticationCardLogo.vue";
import Checkbox from "@/Components/Checkbox.vue";
import InputError from "@/Components/InputError.vue";
import { User, Mail, Lock, Eye, EyeOff, ArrowRight } from "lucide-vue-next";

const urlParams = new URLSearchParams(window.location.search);
const codeParam = urlParams.get("code") || "";

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
    terms: false,
    code: codeParam,
});

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const submit = () => {
    form.post(route("register"), {
        onFinish: () => form.reset("password", "password_confirmation"),
    });
};
</script>

<template>
    <Head title="Register" />

    <AuthenticationCard>
        <template #logo>
            <AuthenticationCardLogo />
        </template>

        <div class="space-y-6">
            <!-- Welcome Header -->
            <div class="text-center space-y-2">
                <h2 class="text-3xl font-bold text-gray-900">Join Stokvel Wealth Partners</h2>
                <p class="text-gray-600">Create your account and get started</p>
            </div>

            <!-- Registration Form -->
            <form @submit.prevent="submit" class="space-y-4">
                <!-- Full Name -->
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700"
                        >Full Name</label
                    >
                    <div class="relative">
                        <User
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                            :size="20"
                        />
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            placeholder="Enter your full name"
                            required
                            autofocus
                            autocomplete="name"
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                        />
                    </div>
                    <InputError class="mt-2" :message="form.errors.name" />
                </div>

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
                            placeholder="Create a strong password"
                            required
                            autocomplete="new-password"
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

                <!-- Confirm Password -->
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700"
                        >Confirm Password</label
                    >
                    <div class="relative">
                        <Lock
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                            :size="20"
                        />
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            :type="showConfirmPassword ? 'text' : 'password'"
                            placeholder="Re-enter your password"
                            required
                            autocomplete="new-password"
                            class="w-full pl-11 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                        />
                        <button
                            type="button"
                            @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                        >
                            <EyeOff v-if="showConfirmPassword" :size="20" />
                            <Eye v-else :size="20" />
                        </button>
                    </div>
                    <InputError
                        class="mt-2"
                        :message="form.errors.password_confirmation"
                    />
                </div>

                <!-- Terms & Conditions -->
                <div
                    v-if="$page.props.jetstream.hasTermsAndPrivacyPolicyFeature"
                    class="flex items-start gap-3 p-4 bg-gray-50 rounded-xl"
                >
                    <div class="relative flex items-center">
                        <Checkbox
                            id="terms"
                            v-model:checked="form.terms"
                            name="terms"
                            required
                        />
                    </div>
                    <label for="terms" class="text-sm text-gray-600">
                        I agree to the
                        <a
                            target="_blank"
                            :href="route('terms.show')"
                            class="text-emerald-600 font-medium hover:text-emerald-700"
                        >
                            Terms & Conditions
                        </a>
                        and
                        <a
                            target="_blank"
                            :href="route('policy.show')"
                            class="text-emerald-600 font-medium hover:text-emerald-700"
                        >
                            Privacy Policy
                        </a>
                    </label>
                    <InputError class="mt-2" :message="form.errors.terms" />
                </div>

                <!-- Register Button -->
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-gradient-to-r from-emerald-500 to-teal-500 text-white py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all flex items-center justify-center gap-2 group disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span>Create Account</span>
                    <ArrowRight
                        :size="20"
                        class="group-hover:translate-x-1 transition-transform"
                    />
                </button>
            </form>

            <!-- Login Link -->
            <div class="text-center pt-4">
                <p class="text-gray-600">
                    Already have an account?
                    <Link
                        :href="route('login', codeParam ? { code: codeParam } : {})"
                        class="text-emerald-600 font-semibold hover:text-emerald-700 transition-colors ml-1"
                    >
                        Sign in
                    </Link>
                </p>
            </div>
        </div>
    </AuthenticationCard>
</template>
