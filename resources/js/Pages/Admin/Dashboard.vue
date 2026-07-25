<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Link, router } from "@inertiajs/vue3";
import {
    Layers,
    Users,
    TrendingUp,
    CreditCard,
    ArrowUpRight,
    ShieldCheck,
    Bell,
    FolderOpen,
    Clock,
    CheckCircle,
    XCircle,
} from "lucide-vue-next";

const props = defineProps({
    stats: Object,
    recentStokvels: Array,
    recentUsers: Array,
    pendingMarketplaceStokvels: {
        type: Array,
        default: () => [],
    },
});

const formatMoney = (val) => {
    return new Intl.NumberFormat("en-ZA", {
        style: "currency",
        currency: "ZAR",
    }).format(val || 0);
};

const approvePublic = (id) => {
    router.post(route('admin.stokvels.approve-public', id), {}, { preserveScroll: true });
};
</script>

<template>
    <AdminLayout title="CMS Dashboard">
        <div class="space-y-6">
            <!-- Top Banner Header -->
            <div class="bg-gradient-to-r from-emerald-950 via-slate-900 to-slate-950 p-6 rounded-2xl border border-emerald-500/20 shadow-xl relative overflow-hidden">
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-2">
                        <ShieldCheck :size="20" class="text-emerald-400" />
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Stokvel Wealth Partners CMS</span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-white">System Management Console</h1>
                    <p class="text-sm text-slate-300 mt-1 max-w-2xl">
                        Monitor platform health, verify public marketplace listings, audit stokvel performance, and broadcast system resources.
                    </p>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-slate-950/80 p-5 rounded-2xl border border-slate-800 shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Total Groups</span>
                        <div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                            <Layers :size="18" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-white mt-2">{{ stats.totalStokvels }}</p>
                    <p class="text-xs text-slate-400 mt-1">Registered Stokvels</p>
                </div>

                <!-- Pending Marketplace Verification Badge Card -->
                <Link :href="route('admin.stokvels')" class="bg-amber-950/40 hover:bg-amber-900/30 p-5 rounded-2xl border border-amber-500/30 shadow-md transition group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase text-amber-400 tracking-wider">Marketplace Requests</span>
                        <div class="w-9 h-9 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400">
                            <Clock :size="18" class="animate-pulse" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-amber-300 mt-2">{{ stats.pendingMarketplaceCount || 0 }}</p>
                    <p class="text-xs text-amber-400/80 mt-1 group-hover:underline">Pending Audit Approval &rarr;</p>
                </Link>

                <div class="bg-slate-950/80 p-5 rounded-2xl border border-slate-800 shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Profiles</span>
                        <div class="w-9 h-9 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400">
                            <Users :size="18" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-white mt-2">{{ stats.totalUsers }}</p>
                    <p class="text-xs text-slate-400 mt-1">Platform Members</p>
                </div>

                <div class="bg-slate-950/80 p-5 rounded-2xl border border-slate-800 shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Total Volume</span>
                        <div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                            <TrendingUp :size="18" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-emerald-400 mt-2">{{ formatMoney(stats.totalContributions) }}</p>
                    <p class="text-xs text-slate-400 mt-1">Contributions Volume</p>
                </div>

                <div class="bg-slate-950/80 p-5 rounded-2xl border border-slate-800 shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Active Loans</span>
                        <div class="w-9 h-9 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center text-purple-400">
                            <CreditCard :size="18" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-purple-300 mt-2">{{ formatMoney(stats.totalLoans) }}</p>
                    <p class="text-xs text-slate-400 mt-1">Approved Loans</p>
                </div>
            </div>

            <!-- PENDING MARKETPLACE REQUESTS AUDIT SECTION -->
            <div v-if="pendingMarketplaceStokvels.length" class="bg-amber-950/20 border border-amber-500/30 rounded-2xl p-6 shadow-xl space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <Clock class="text-amber-400" :size="20" />
                        <h2 class="font-bold text-white text-lg">Pending Marketplace Approval Requests</h2>
                    </div>
                    <Link :href="route('admin.stokvels')" class="text-xs font-bold text-amber-400 hover:underline">Manage All &rarr;</Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div
                        v-for="s in pendingMarketplaceStokvels"
                        :key="s.id"
                        class="bg-slate-950 border border-amber-500/20 rounded-xl p-4 flex flex-col justify-between space-y-3"
                    >
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-400 uppercase border border-amber-500/20">{{ s.category || 'General' }}</span>
                                <span class="text-[10px] font-mono text-slate-500">ID: {{ s.random_id }}</span>
                            </div>
                            <h3 class="font-bold text-white text-base">{{ s.name }}</h3>
                            <p class="text-xs text-slate-400">Leader: <strong class="text-slate-200">{{ s.creator }}</strong></p>
                        </div>

                        <div class="pt-2 border-t border-slate-900 flex items-center justify-between">
                            <span class="text-[10px] text-slate-500">Submitted {{ s.created_at }}</span>
                            <button
                                @click="approvePublic(s.id)"
                                class="px-3 py-1 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold rounded-lg text-xs transition flex items-center space-x-1"
                            >
                                <CheckCircle :size="12" />
                                <span>Approve Listing</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Management Shortcuts -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <Link
                    :href="route('admin.announcements')"
                    class="p-5 rounded-2xl bg-slate-950 border border-slate-800 hover:border-emerald-500/40 transition-all group flex items-center justify-between"
                >
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                            <Bell :size="20" />
                        </div>
                        <div>
                            <h3 class="font-bold text-white group-hover:text-emerald-400 transition-colors">Broadcast Announcement</h3>
                            <p class="text-xs text-slate-400">Publish platform news to all members</p>
                        </div>
                    </div>
                    <ArrowUpRight :size="18" class="text-slate-500 group-hover:text-emerald-400 transition-colors" />
                </Link>

                <Link
                    :href="route('admin.resources')"
                    class="p-5 rounded-2xl bg-slate-950 border border-slate-800 hover:border-emerald-500/40 transition-all group flex items-center justify-between"
                >
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400">
                            <FolderOpen :size="20" />
                        </div>
                        <div>
                            <h3 class="font-bold text-white group-hover:text-emerald-400 transition-colors">Upload Shared Resource</h3>
                            <p class="text-xs text-slate-400">Add financial compliance guides & PDFs</p>
                        </div>
                    </div>
                    <ArrowUpRight :size="18" class="text-slate-500 group-hover:text-emerald-400 transition-colors" />
                </Link>
            </div>

            <!-- Tables Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Stokvel Groups -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-5 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold text-white text-base">Recent Stokvel Groups</h2>
                        <Link :href="route('admin.stokvels')" class="text-xs font-semibold text-emerald-400 hover:underline">View All</Link>
                    </div>
                    <div class="space-y-2">
                        <div
                            v-for="s in recentStokvels"
                            :key="s.id"
                            class="p-3 rounded-xl bg-slate-900/60 border border-slate-800/80 flex items-center justify-between text-xs"
                        >
                            <div>
                                <p class="font-bold text-slate-200">{{ s.name }}</p>
                                <p class="text-slate-500">Leader: {{ s.creator }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 font-semibold uppercase text-[10px]">
                                    {{ s.type }}
                                </span>
                                <p class="text-slate-400 text-[11px] mt-1">{{ s.members }} members</p>
                            </div>
                        </div>
                        <div v-if="recentStokvels.length === 0" class="text-center py-6 text-slate-500 text-xs">
                            No Stokvel groups created yet.
                        </div>
                    </div>
                </div>

                <!-- Recent Registered Users -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-5 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold text-white text-base">Recent User Profiles</h2>
                        <Link :href="route('admin.users')" class="text-xs font-semibold text-emerald-400 hover:underline">View All</Link>
                    </div>
                    <div class="space-y-2">
                        <div
                            v-for="u in recentUsers"
                            :key="u.id"
                            class="p-3 rounded-xl bg-slate-900/60 border border-slate-800/80 flex items-center justify-between text-xs"
                        >
                            <div>
                                <p class="font-bold text-slate-200">{{ u.name }}</p>
                                <p class="text-slate-500 font-mono text-[11px]">{{ u.email }}</p>
                            </div>
                            <div class="text-right">
                                <span
                                    v-if="u.is_superadmin"
                                    class="px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-400 font-bold text-[10px]"
                                >
                                    SUPERADMIN
                                </span>
                                <span v-else class="text-slate-400 text-[11px]">{{ u.created_at }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
