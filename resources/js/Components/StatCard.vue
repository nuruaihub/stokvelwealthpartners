<template>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div :class="`w-12 h-12 rounded-xl bg-gradient-to-br ${color} flex items-center justify-center mb-4`">
            <component :is="icon" :size="24" class="text-white" />
        </div>
        <p class="text-gray-600 text-sm mb-1">{{ label }}</p>
        <p class="text-2xl font-bold text-gray-900">{{ value }}</p>
    </div>
</template>

<script setup>
defineProps({
    icon: {
        type: [Object, Function],
        required: true
    },
    label: {
        type: String,
        required: true
    },
    value: {
        type: [String, Number],
        required: true
    },
    color: {
        type: String,
        default: 'from-emerald-400 to-emerald-500'
    }
});
</script>
