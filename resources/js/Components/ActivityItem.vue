<template>
    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
        <div class="flex items-center gap-3">
            <div :class="`w-10 h-10 rounded-full flex items-center justify-center ${iconBgColor}`">
                <component :is="icon" :size="18" :class="iconColor" />
            </div>
            <div>
                <p class="font-medium text-gray-900">{{ title || member }}</p>
                <p class="text-sm text-gray-500">{{ title ? member : date }}</p>
                <p v-if="title" class="text-xs text-gray-400">{{ date }}</p>
            </div>
        </div>
        <p :class="`font-semibold ${amountColor}`">
            {{ formattedAmount }}
        </p>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { TrendingUp, CreditCard, Heart } from 'lucide-vue-next';

const props = defineProps({
    type: {
        type: String,
        required: true
    },
    title: {
        type: String,
        default: ''
    },
    member: {
        type: String, // Maps to subtitle
        required: true
    },
    amount: {
        type: Number,
        default: 0
    },
    date: {
        type: String,
        required: true
    }
});

const icon = computed(() => {
    switch (props.type) {
        case 'contribution': return TrendingUp;
        case 'loan': return CreditCard;
        case 'activity': return Heart;
        default: return TrendingUp;
    }
});

const iconBgColor = computed(() => {
    switch (props.type) {
        case 'contribution': return 'bg-green-100';
        case 'loan': return 'bg-blue-100';
        case 'activity': return 'bg-purple-100';
        default: return 'bg-gray-100';
    }
});

const iconColor = computed(() => {
    switch (props.type) {
        case 'contribution': return 'text-green-600';
        case 'loan': return 'text-blue-600';
        case 'activity': return 'text-purple-600';
        default: return 'text-gray-600';
    }
});

const amountColor = computed(() => {
    switch (props.type) {
        case 'contribution': return 'text-green-600';
        case 'loan': return 'text-blue-600';
        case 'activity': return 'text-purple-600';
        default: return 'text-gray-600';
    }
});

const formattedAmount = computed(() => {
    if (!props.amount) return '';
    const prefix = props.type === 'contribution' ? '+' : (props.type === 'loan' ? '-' : '');
    return `${prefix}M${props.amount}`;
});
</script>
