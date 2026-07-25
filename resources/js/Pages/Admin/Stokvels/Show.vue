<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { ref, computed } from "vue";
import { Link } from "@inertiajs/vue3";
import {
    ArrowLeft,
    Layers,
    Users,
    TrendingUp,
    CreditCard,
    Calendar,
    Clock,
    MapPin,
    Search,
    Filter,
    Activity,
    UserCheck,
    MessageSquare,
    DollarSign,
} from "lucide-vue-next";

const props = defineProps({
    stokvel: Object,
    stats: Object,
    members: Array,
    timeline: Array,
});

const activeTab = ref("timeline"); // 'timeline' or 'members'
const selectedCategory = ref("All");
const searchQuery = ref("");

const categories = ["All", "Contributions", "Loans", "Posts", "Members"];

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
            item.actor.name.toLowerCase().includes(query) ||
            (item.actor.email && item.actor.email.toLowerCase().includes(query));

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
    <AdminLayout :title="stokvel.name">
        <div class="space-y-6">
            <!-- Back button & Header -->
            <div class="flex items-center justify-between">
                <Link
                    :href="route('admin.stokvels')"
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-950 border border-slate-800 text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-900 transition-all"
                >
                    <ArrowLeft :size="14" />
                    <span>Back to Stokvels</span>
                </Link>

                <div class="flex items-center gap-2">
                    <span
                        :class="[
                            'px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider',
                            stokvel.is_active ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-red-500/15 text-red-400 border border-red-500/30'
                        ]"
                    >
                        {{ stokvel.is_active ? 'Active Group' : 'Deactivated' }}
                    </span>
                </div>
            </div>

            <!-- Group Overview Banner -->
            <div class="bg-gradient-to-r from-slate-950 via-slate-900 to-emerald-950 p-6 rounded-2xl border border-slate-800 shadow-xl space-y-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-800/80 pb-6">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2.5">
                            <h1 class="text-2xl md:text-3xl font-extrabold text-white">{{ stokvel.name }}</h1>
                            <span class="px-2.5 py-0.5 rounded-md bg-emerald-500/10 text-emerald-400 font-mono font-bold text-xs border border-emerald-500/20">
                                {{ stokvel.invitation_code }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 max-w-xl">
                            {{ stokvel.description || 'No description set for this Stokvel group.' }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="px-4 py-2 bg-slate-900/90 rounded-xl border border-slate-800 text-right">
                            <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider">Group Leader</p>
                            <p class="text-sm font-bold text-white">{{ stokvel.creator_name }}</p>
                        </div>
                    </div>
                </div>

                <!-- Stats summary bar -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800/80">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
                            <Users :size="14" class="text-blue-400" />
                            <span>Total Members</span>
                        </div>
                        <p class="text-xl font-bold text-white mt-1">{{ stats.members_count }}</p>
                    </div>

                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800/80">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
                            <TrendingUp :size="14" class="text-emerald-400" />
                            <span>Group Balance</span>
                        </div>
                        <p class="text-xl font-bold text-emerald-400 mt-1">{{ formatMoney(stats.total_contributions) }}</p>
                    </div>

                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800/80">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
                            <CreditCard :size="14" class="text-purple-400" />
                            <span>Active Loans</span>
                        </div>
                        <p class="text-xl font-bold text-purple-300 mt-1">{{ formatMoney(stats.total_loans) }}</p>
                    </div>

                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800/80">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
                            <Calendar :size="14" class="text-amber-400" />
                            <span>Contribution Dues</span>
                        </div>
                        <p class="text-sm font-bold text-white mt-1">
                            {{ formatMoney(stokvel.contribution_amount) }} <span class="text-[10px] text-slate-400 uppercase">/ {{ stokvel.contribution_frequency }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tabs Header -->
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
                        <span>Audit Timeline ({{ timeline.length }})</span>
                    </button>

                    <button
                        @click="activeTab = 'members'"
                        :class="[
                            'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2',
                            activeTab === 'members'
                                ? 'bg-emerald-600 text-white shadow-md'
                                : 'bg-slate-950 text-slate-400 hover:text-white border border-slate-800'
                        ]"
                    >
                        <Users :size="15" />
                        <span>Members List ({{ members.length }})</span>
                    </button>
                </div>
            </div>

            <!-- Tab 1: Audit Activity Timeline -->
            <div v-if="activeTab === 'timeline'" class="space-y-5">
                <!-- Timeline Controls (Category Filter & Search) -->
                <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <!-- Category Pills -->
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

                    <!-- Search Input -->
                    <div class="relative w-full md:w-64">
                        <Search :size="15" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500" />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Filter timeline activity..."
                            class="w-full pl-10 pr-4 py-1.5 bg-slate-900 border border-slate-800 rounded-xl text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-emerald-500"
                        />
                    </div>
                </div>

                <!-- Timeline Stream -->
                <div class="relative pl-6 md:pl-8 space-y-6 before:absolute before:left-3 md:before:left-4 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-800">
                    <div
                        v-for="item in filteredTimeline"
                        :key="item.id"
                        class="relative flex flex-col sm:flex-row sm:items-start justify-between gap-4 p-5 rounded-2xl bg-slate-950 border border-slate-800 hover:border-slate-700 transition-all shadow-md group"
                    >
                        <!-- Timeline Dot Icon -->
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

                        <!-- Event Content -->
                        <div class="space-y-2 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span :class="['px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase border', getEventBadgeClass(item.type)]">
                                    {{ item.category }}
                                </span>
                                <span class="text-xs text-slate-400 font-mono">{{ item.formatted_date }}</span>
                            </div>

                            <h4 class="text-base font-bold text-white group-hover:text-emerald-400 transition-colors">
                                {{ item.title }}
                            </h4>

                            <p class="text-xs text-slate-300 whitespace-pre-line leading-relaxed">
                                {{ item.description }}
                            </p>

                            <!-- Actor / Performer Info -->
                            <div class="pt-2 flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300 font-bold text-[10px] overflow-hidden">
                                    <img v-if="item.actor.avatar" :src="item.actor.avatar" :alt="item.actor.name" class="w-full h-full object-cover" />
                                    <span v-else>{{ item.actor.name.charAt(0) }}</span>
                                </div>
                                <span class="text-xs font-semibold text-slate-300">Action taken by: <strong class="text-white">{{ item.actor.name }}</strong></span>
                            </div>
                        </div>

                        <!-- Right Details / Amount -->
                        <div v-if="item.amount" class="sm:text-right flex-shrink-0">
                            <span class="text-base font-black text-emerald-400">
                                +{{ formatMoney(item.amount) }}
                            </span>
                            <p class="text-[11px] text-slate-500 uppercase font-semibold mt-0.5">{{ item.status }}</p>
                        </div>
                    </div>

                    <div v-if="filteredTimeline.length === 0" class="p-12 text-center bg-slate-950 rounded-2xl border border-slate-800 text-slate-500 text-xs">
                        No activity timeline events found matching your filter criteria.
                    </div>
                </div>
            </div>

            <!-- Tab 2: Group Members List -->
            <div v-if="activeTab === 'members'" class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden shadow-lg">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead class="bg-slate-900/80 uppercase tracking-wider text-slate-400 font-semibold border-b border-slate-800">
                            <tr>
                                <th class="p-4">Member ID</th>
                                <th class="p-4">Name</th>
                                <th class="p-4">Role</th>
                                <th class="p-4">Total Contributions</th>
                                <th class="p-4">Joined Date</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            <tr v-for="m in members" :key="m.id" class="hover:bg-slate-900/40 transition-colors">
                                <td class="p-4 font-mono text-slate-400">{{ m.member_id || 'SM' }}</td>
                                <td class="p-4 font-bold text-white">{{ m.name }}</td>
                                <td class="p-4 capitalize">
                                    <span :class="['px-2 py-0.5 rounded-full text-[10px] font-bold', m.role === 'leader' ? 'bg-amber-500/15 text-amber-400 border border-amber-500/30' : 'bg-slate-800 text-slate-300']">
                                        {{ m.role || 'member' }}
                                    </span>
                                </td>
                                <td class="p-4 font-bold text-emerald-400">{{ formatMoney(m.contributions_sum) }}</td>
                                <td class="p-4 text-slate-400">{{ m.joined_at }}</td>
                                <td class="p-4 text-right">
                                    <Link
                                        :href="route('admin.users.show', m.user_id)"
                                        class="px-3 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-slate-200 inline-flex items-center gap-1"
                                    >
                                        <span>View Profile</span>
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
