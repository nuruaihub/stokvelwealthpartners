<template>
    <div
        class="min-h-screen bg-gradient-to-br from-emerald-50 via-teal-50 to-green-50 flex items-center justify-center p-4"
    >
        <!-- Background Decorations -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div
                class="absolute top-20 left-10 w-72 h-72 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"
            ></div>
            <div
                class="absolute top-40 right-10 w-72 h-72 bg-teal-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"
            ></div>
            <div
                class="absolute -bottom-8 left-1/2 w-72 h-72 bg-green-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"
            ></div>
        </div>

        <!-- Auth Card -->
        <div class="relative w-full max-w-md">
            <!-- Logo Header -->
            <div class="text-center mb-8 space-y-4">
                <slot name="logo" />
                <div>
                    <h1
                        class="text-4xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent"
                    >
                        Stokvel Wealth Partners
                    </h1>
                    <p class="text-gray-600 text-sm mt-1">
                        Digitize. Protect. Empower.
                    </p>
                </div>
            </div>

            <!-- Auth Form Card -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 animate-fadeIn">
                <slot />
            </div>

            <!-- Footer -->
            <div class="text-center mt-6 space-y-2">
                <p class="text-sm text-gray-600">
                    Need help?
                    <button
                        class="text-emerald-600 font-medium hover:text-emerald-700 transition-colors"
                    >
                        Contact Support
                    </button>
                </p>
                <div
                    class="flex items-center justify-center gap-4 text-xs text-gray-500"
                >
                    <button class="hover:text-emerald-600 transition-colors">
                        Privacy
                    </button>
                    <span>•</span>
                    <button class="hover:text-emerald-600 transition-colors">
                        Terms
                    </button>
                    <span>•</span>
                    <button class="hover:text-emerald-600 transition-colors">
                        Help
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes blob {
    0%,
    100% {
        transform: translate(0, 0) scale(1);
    }
    33% {
        transform: translate(30px, -50px) scale(1.1);
    }
    66% {
        transform: translate(-20px, 20px) scale(0.9);
    }
}

.animate-fadeIn {
    animation: fadeIn 0.5s ease-out;
}

.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}
</style>
