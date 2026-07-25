<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Search, Users, MapPin, DollarSign, Filter, ArrowRight, ShieldCheck, FileText, Plus } from 'lucide-vue-next';

const props = defineProps({
    stokvels: Object,
    categories: Array,
    filters: Object,
    auth: Object,
});

const search = ref(props.filters?.search || '');
const selectedCategory = ref(props.filters?.category || '');
const selectedFrequency = ref(props.filters?.frequency || '');

const applyFilters = () => {
    router.get(route('marketplace.index'), {
        search: search.value,
        category: selectedCategory.value,
        frequency: selectedFrequency.value,
    }, { preserveState: true, replace: true });
};

const clearFilters = () => {
    search.value = '';
    selectedCategory.value = '';
    selectedFrequency.value = '';
    applyFilters();
};

const getCategoryBadgeClass = (category) => {
    switch (category) {
        case 'Property': return 'bg-emerald-100 text-emerald-700 border-emerald-200';
        case 'Investment': return 'bg-purple-100 text-purple-700 border-purple-200';
        case 'Grocery': return 'bg-amber-100 text-amber-700 border-amber-200';
        case 'Savings': return 'bg-blue-100 text-blue-700 border-blue-200';
        default: return 'bg-gray-100 text-gray-700 border-gray-200';
    }
};

const formatMoney = (val) => {
    return new Intl.NumberFormat('en-ZA', {
        style: 'currency',
        currency: 'ZAR',
    }).format(val || 0);
};
</script>

<template>
    <AppLayout title="Stokvel Marketplace">
        <div class="space-y-6">
            <!-- Hero Header Card -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-8 text-white shadow-lg relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 max-w-3xl">
                    <span class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-xs font-bold uppercase tracking-wider text-white mb-4">
                        <ShieldCheck :size="14" />
                        <span>Verified Public Groups</span>
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Public Stokvel Marketplace</h1>
                    <p class="mt-2 text-emerald-50 text-sm sm:text-base leading-relaxed">
                        Discover open investment pools, real estate syndicates, and savings co-ops. Evaluate contribution terms, review governance rules, and request membership.
                    </p>
                </div>
            </div>

            <!-- Search & Filters Bar -->
            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-100 shadow-sm space-y-4">
                <form @submit.prevent="applyFilters" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <!-- Search Input -->
                    <div class="sm:col-span-2 relative">
                        <Search :size="18" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search by stokvel name, location, or goal..."
                            class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                        />
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <select
                            v-model="selectedCategory"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                        >
                            <option value="">All Categories</option>
                            <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
                        </select>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center space-x-2">
                        <button
                            type="submit"
                            class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl transition text-sm flex items-center justify-center space-x-2 shadow-md shadow-emerald-500/20"
                        >
                            <span>Filter</span>
                        </button>
                        <button
                            type="button"
                            @click="clearFilters"
                            class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition text-sm"
                        >
                            Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- Stokvels Grid -->
            <div v-if="stokvels.data.length === 0" class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-sm">
                <Users :size="48" class="mx-auto text-gray-300 mb-3" />
                <h3 class="text-lg font-bold text-gray-900">No Public Stokvels Found</h3>
                <p class="text-sm text-gray-500 mt-1">Try resetting search filters to explore available groups.</p>
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="stokvel in stokvels.data"
                    :key="stokvel.id"
                    class="bg-white rounded-2xl border border-gray-100 hover:border-emerald-200 shadow-sm hover:shadow-md transition-all duration-300 p-6 flex flex-col justify-between group cursor-pointer"
                >
                    <div>
                        <!-- Category Badge & Members Count -->
                        <div class="flex items-center justify-between mb-4">
                            <span :class="['px-3 py-1 text-xs font-bold rounded-full border', getCategoryBadgeClass(stokvel.category)]">
                                {{ stokvel.category || 'General' }}
                            </span>
                            <span class="text-xs font-semibold text-gray-500 flex items-center space-x-1">
                                <Users :size="14" class="text-emerald-600" />
                                <span>{{ stokvel.members_count || 1 }} Members</span>
                            </span>
                        </div>

                        <!-- Stokvel Title & Location -->
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-emerald-600 transition-colors mb-1">
                            {{ stokvel.name }}
                        </h3>
                        <p class="text-xs text-gray-500 flex items-center space-x-1 mb-4">
                            <MapPin :size="14" class="text-gray-400" />
                            <span>{{ stokvel.location }}</span>
                        </p>

                        <!-- Description -->
                        <p class="text-sm text-gray-600 line-clamp-3 mb-6 leading-relaxed">
                            {{ stokvel.description || 'No description provided.' }}
                        </p>

                        <!-- Prerequisites Tags -->
                        <div v-if="stokvel.prerequisites && stokvel.prerequisites.length" class="mb-6">
                            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block mb-2">Required Credentials:</span>
                            <div class="flex flex-wrap gap-1.5">
                                <span
                                    v-for="req in stokvel.prerequisites"
                                    :key="req"
                                    class="px-2.5 py-1 text-[11px] bg-gray-50 text-gray-700 rounded-lg border border-gray-200 font-medium capitalize"
                                >
                                    {{ req.replace('_', ' ') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Details & Action -->
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-gray-400 block">Contribution</span>
                            <span class="text-base font-extrabold text-emerald-600">
                                {{ formatMoney(stokvel.contribution_amount) }}
                                <span class="text-xs font-normal text-gray-500">/ {{ stokvel.contribution_frequency }}</span>
                            </span>
                        </div>

                        <Link
                            :href="route('marketplace.show', stokvel.random_id || stokvel.id)"
                            class="px-4 py-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-bold rounded-xl text-xs transition-colors flex items-center space-x-1"
                        >
                            <span>View Profile</span>
                            <ArrowRight :size="14" />
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
