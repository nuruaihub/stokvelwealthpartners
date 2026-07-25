<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { ref, computed } from "vue";
import { Link } from "@inertiajs/vue3";
import {
    ArrowLeft,
    Users,
    TrendingUp,
    CreditCard,
    Calendar,
    Activity,
    Search,
    Shield,
    DollarSign,
    Layers,
    MessageSquare,
    UserCheck,
} from "lucide-vue-next";

const props = defineProps({
    user: Object,
    stats: Object,
    stokvelGroups: Array,
    timeline: Array,
});

const activeTab = ref("timeline"); // 'timeline' or 'groups'
const selectedCategory = ref("All");
const searchQuery = ref("");

const categories = ["All", "Contributions", "Loans", "Posts", "Memberships"];

const filteredTimeline = computed(() => {
    return props.timeline.filter((item) => {
        const matchesCategory =
            selectedCategory.value === "All" ||
            item.category === selectedCategory.value;

        const query = searchQuery.value.toLowerCase().trim();
        if (!query) return matchesCategory;

        const matchesSearch =
            item.title.toLowerCase().includes(query) ||
            item.description.toLowerCase().includes(query) ||
            item.stokvel_name.toLowerCase().includes(query);

        return matchesCategory && matchesSearch;
    });
});

const formatMoney = (val) => {
    return new Intl.NumberFormat("en-ZA", {
        style: "currency",
        currency: "ZAR",
    }).format(val || 0);
};

const getEventIcon = (type) => {
    switch (type) {
        case "contribution":
            return DollarSign;
        case "loan":
            return CreditCard;
        case "activity":
            return MessageSquare;
        case "member_joined":
            return UserCheck;
        default:
            return Activity;
    }
};

const getEventBadgeClass = (type) => {
    switch (type) {
        case "contribution":
            return "bg-emerald-500/15 text-emerald-400 border-emerald-500/30";
        case "loan":
            return "bg-purple-500/15 text-purple-400 border-purple-500/30";
        case "activity":
            return "bg-blue-500/15 text-blue-400 border-blue-500/30";
        case "member_joined":
            return "bg-amber-500/15 text-amber-400 border-amber-500/30";
        default:
            return "bg-slate-800 text-slate-300 border-slate-700";
    }
};
</script>

<template>
    <AdminLayout :title="user.name">
        <div class="space-y-6">
            <!-- Back Button & Header -->
            <div class="flex items-center justify-between">
                <Link
                    :href="route('admin.users')"
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-950 border border-slate-800 text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-900 transition-all"
                >
                    <ArrowLeft :size="14" />
                    <span>Back to Financial Profiles</span>
                </Link>

                <span
                    :class="[
                        'px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider',
                        user.onboarding_completed ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border border-amber-500/30'
                    ]"
                >
                    {{ user.onboarding_completed ? 'Onboarding Complete' : 'Onboarding Pending' }}
                </span>
            </div>

            <!-- Profile Summary Banner -->
            <div class="bg-gradient-to-r from-slate-950 via-slate-900 to-slate-950 p-6 rounded-2xl border border-slate-800 shadow-xl space-y-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-800/80 pb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-600/20 border border-emerald-500/40 flex items-center justify-center text-emerald-400 font-bold text-xl overflow-hidden">
                            <img v-if="user.avatar" :src="user.avatar" :alt="user.name" class="w-full h-full object-cover" />
                            <span v-else>{{ user.name.charAt(0) }}</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-2xl font-extrabold text-white">{{ user.name }}</h1>
                                <span v-if="user.is_superadmin" class="px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-400 border border-amber-500/30 text-[10px] font-bold">
                                    SUPERADMIN
                                </span>
                            </div>
                            <p class="text-xs font-mono text-slate-400 mt-0.5">{{ user.email }} • {{ user.random_id }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="px-3.5 py-1.5 rounded-xl bg-slate-900 border border-slate-800 text-xs">
                            <span class="text-slate-400">Profile Joined:</span>
                            <span class="font-bold text-white ml-1.5">{{ user.created_at }}</span>
                        </div>
                    </div>
                </div>

                <!-- Stats summary grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800/80">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
                            <Layers :size="14" class="text-blue-400" />
                            <span>Stokvel Groups</span>
                        </div>
                        <p class="text-xl font-bold text-white mt-1">{{ stats.stokvels_count }} <span class="text-xs text-slate-500">/ {{ stats.max_allowed }}</span></p>
                    </div>

                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800/80">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
                            <TrendingUp :size="14" class="text-emerald-400" />
                            <span>Total Contributions</span>
                        </div>
                        <p class="text-xl font-bold text-emerald-400 mt-1">{{ formatMoney(stats.total_contributions) }}</p>
                    </div>

                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800/80">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
                            <CreditCard :size="14" class="text-purple-400" />
                            <span>Total Loans</span>
                        </div>
                        <p class="text-xl font-bold text-purple-300 mt-1">{{ formatMoney(stats.total_loans) }}</p>
                    </div>

                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800/80">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
                            <Activity :size="14" class="text-amber-400" />
                            <span>Total Activity Logs</span>
                        </div>
                        <p class="text-xl font-bold text-white mt-1">{{ timeline.length }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div class="flex items-center gap-2">
                    <button
                        @click="activeTab = 'timeline'"
                        :class="[
                            'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2',
                            activeTab === 'timeline'
                                ? 'bg-emerald-600 text-white shadow-md'
                                : 'bg-slate-950 text-slate-400 hover:text-white border border-slate-800'
                        ]"
                    >
                        <Activity :size="15" />
                        <span>User Activity Timeline ({{ timeline.length }})</span>
                    </button>

                    <button
                        @click="activeTab = 'groups'"
                        :class="[
                            'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2',
                            activeTab === 'groups'
                                ? 'bg-emerald-600 text-white shadow-md'
                                : 'bg-slate-950 text-slate-400 hover:text-white border border-slate-800'
                        ]"
                    >
                        <Layers :size="15" />
                        <span>Joined Groups ({{ stokvelGroups.length }})</span>
                    </button>
                </div>
            </div>

            <!-- Tab 1: User Activity Timeline -->
            <div v-if="activeTab === 'timeline'" class="space-y-5">
                <!-- Timeline Controls -->
                <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            v-for="cat in categories"
                            :key="cat"
                            @click="selectedCategory = cat"
                            :class="[
                                'px-3 py-1.5 rounded-xl text-xs font-semibold transition-all',
                                selectedCategory === cat
                                    ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 font-bold'
                                    : 'bg-slate-900 text-slate-400 hover:text-slate-200 border border-slate-800/80'
                            ]"
                        >
                            {{ cat }}
                        </button>
                    </div>

                    <div class="relative w-full md:w-64">
                        <Search :size="15" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500" />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Filter user activities..."
                            class="w-full pl-10 pr-4 py-1.5 bg-slate-900 border border-slate-800 rounded-xl text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-emerald-500"
                        />
                    </div>
                </div>

                <!-- Timeline Feed -->
                <div class="relative pl-6 md:pl-8 space-y-6 before:absolute before:left-3 md:before:left-4 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-800">
                    <div
                        v-for="item in filteredTimeline"
                        :key="item.id"
                        class="relative flex flex-col sm:flex-row sm:items-start justify-between gap-4 p-5 rounded-2xl bg-slate-950 border border-slate-800 hover:border-slate-700 transition-all shadow-md group"
                    >
                        <div
                            :class="[
                                'absolute -left-9 md:-left-11 top-4 w-7 h-7 rounded-full border-2 flex items-center justify-center text-xs shadow-md z-10',
                                item.type === 'contribution' ? 'bg-emerald-950 border-emerald-500 text-emerald-400' :
                                item.type === 'loan' ? 'bg-purple-950 border-purple-500 text-purple-400' :
                                item.type === 'activity' ? 'bg-blue-950 border-blue-500 text-blue-400' :
                                'bg-amber-950 border-amber-500 text-amber-400'
                            ]"
                        >
                            <component :is="getEventIcon(item.type)" :size="13" />
                        </div>

                        <div class="space-y-2 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span :class="['px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase border', getEventBadgeClass(item.type)]">
                                    {{ item.category }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-slate-900 border border-slate-800 text-[10px] font-bold text-slate-300">
                                    {{ item.stokvel_name }}
                                </span>
                                <span class="text-xs text-slate-400 font-mono">• {{ item.formatted_date }}</span>
                            </div>

                            <h4 class="text-base font-bold text-white group-hover:text-emerald-400 transition-colors">
                                {{ item.title }}
                            </h4>

                            <p class="text-xs text-slate-300 whitespace-pre-line leading-relaxed">
                                {{ item.description }}
                            </p>
                        </div>

                        <div v-if="item.amount" class="sm:text-right flex-shrink-0">
                            <span class="text-base font-black text-emerald-400">
                                {{ formatMoney(item.amount) }}
                            </span>
                            <p class="text-[11px] text-slate-500 uppercase font-semibold mt-0.5">{{ item.status }}</p>
                        </div>
                    </div>

                    <div v-if="filteredTimeline.length === 0" class="p-12 text-center bg-slate-950 rounded-2xl border border-slate-800 text-slate-500 text-xs">
                        No activity events logged for this user matching your filters.
                    </div>
                </div>
            </div>

            <!-- Tab 2: Joined Stokvel Groups Grid -->
            <div v-if="activeTab === 'groups'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                    v-for="g in stokvelGroups"
                    :key="g.id"
                    class="p-5 rounded-2xl bg-slate-950 border border-slate-800 space-y-3 flex flex-col justify-between"
                >
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="px-2 py-0.5 rounded-full bg-slate-900 border border-slate-800 text-[10px] font-bold text-slate-400 uppercase">
                                {{ g.type }}
                            </span>
                            <h3 class="font-bold text-white text-base mt-1">{{ g.name }}</h3>
                        </div>
                        <span :class="['px-2.5 py-1 rounded-full text-xs font-bold capitalize', g.role === 'leader' ? 'bg-amber-500/15 text-amber-400 border border-amber-500/30' : 'bg-slate-800 text-slate-300']">
                            {{ g.role }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between border-t border-slate-800/80 pt-3 text-xs">
                        <div>
                            <span class="text-slate-400">User's Paid Contributions:</span>
                            <p class="font-bold text-emerald-400 text-sm mt-0.5">{{ formatMoney(g.contributions_sum) }}</p>
                        </div>
                        <Link
                            :href="route('admin.stokvels.show', g.id)"
                            class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800 transition-all"
                        >
                            View Group Activity
                        </Link>
                    </div>
                </div>

                <div v-if="stokvelGroups.length === 0" class="col-span-full p-12 text-center bg-slate-950 rounded-2xl border border-slate-800 text-slate-500 text-xs">
                    This user is not currently a member of any Stokvel groups.
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
