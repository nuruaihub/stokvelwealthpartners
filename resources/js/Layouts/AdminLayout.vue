<script setup>
import { ref } from "vue";
import { Head, Link, router } from "@inertiajs/vue3";
import Banner from "@/Components/Banner.vue";
import Toast from "primevue/toast";

import {
    LayoutDashboard,
    Layers,
    Users,
    Bell,
    FolderOpen,
    Shield,
    LogOut,
    ArrowLeft,
    Menu,
    X,
    User as UserIcon,
    ChevronDown,
    Building2,
} from "lucide-vue-next";

const props = defineProps({
    title: String,
});

const menuOpen = ref(false);
const showProfileDropdown = ref(false);

const logout = () => {
    router.post(route("logout"));
};
</script>

<template>
    <div>
        <Head :title="title ? `${title} - Admin Panel` : 'Admin Panel - SWP'" />

        <Banner />
        <Toast />

        <div class="min-h-screen bg-slate-900 text-slate-100 lg:flex">
            <!-- Desktop Sidebar -->
            <div class="hidden xl:flex flex-col w-64 bg-slate-950 border-r border-slate-800 fixed h-full z-30">
                <div class="p-4 border-b border-slate-800 flex items-center justify-between">
                    <Link :href="route('admin.dashboard')" class="flex items-center gap-3">
                        <img src="/img/logo.png" alt="Stokvel Wealth Partners" class="h-10 w-auto object-contain bg-white/90 p-1 rounded-lg" />
                        <div>
                            <h1 class="text-xs font-bold text-white tracking-tight">Admin CMS</h1>
                            <p class="text-[10px] font-semibold text-emerald-400 uppercase tracking-wider">Super Admin</p>
                        </div>
                    </Link>
                </div>

                <nav class="flex-1 overflow-y-auto p-4 space-y-1">
                    <div class="pb-2">
                        <p class="px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Management</p>
                    </div>

                    <Link
                        :href="route('admin.dashboard')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all group',
                            route().current('admin.dashboard')
                                ? 'bg-emerald-500/15 text-emerald-400 font-semibold border border-emerald-500/30'
                                : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200',
                        ]"
                    >
                        <LayoutDashboard :size="18" :class="route().current('admin.dashboard') ? 'text-emerald-400' : 'text-slate-500 group-hover:text-slate-400'" />
                        <span>Overview</span>
                    </Link>

                    <Link
                        :href="route('admin.stokvels')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all group',
                            route().current('admin.stokvels*')
                                ? 'bg-emerald-500/15 text-emerald-400 font-semibold border border-emerald-500/30'
                                : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200',
                        ]"
                    >
                        <Layers :size="18" :class="route().current('admin.stokvels*') ? 'text-emerald-400' : 'text-slate-500 group-hover:text-slate-400'" />
                        <span>Stokvels & Marketplace</span>
                    </Link>

                    <Link
                        :href="route('admin.users')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all group',
                            route().current('admin.users')
                                ? 'bg-emerald-500/15 text-emerald-400 font-semibold border border-emerald-500/30'
                                : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200',
                        ]"
                    >
                        <Users :size="18" :class="route().current('admin.users') ? 'text-emerald-400' : 'text-slate-500 group-hover:text-slate-400'" />
                        <span>Financial Profiles</span>
                    </Link>

                    <div class="pt-4 pb-2">
                        <p class="px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Platform Content</p>
                    </div>

                    <Link
                        :href="route('admin.announcements')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all group',
                            route().current('admin.announcements')
                                ? 'bg-emerald-500/15 text-emerald-400 font-semibold border border-emerald-500/30'
                                : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200',
                        ]"
                    >
                        <Bell :size="18" :class="route().current('admin.announcements') ? 'text-emerald-400' : 'text-slate-500 group-hover:text-slate-400'" />
                        <span>Announcements</span>
                    </Link>

                    <Link
                        :href="route('admin.resources')"
                        :class="[
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all group',
                            route().current('admin.resources')
                                ? 'bg-emerald-500/15 text-emerald-400 font-semibold border border-emerald-500/30'
                                : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200',
                        ]"
                    >
                        <FolderOpen :size="18" :class="route().current('admin.resources') ? 'text-emerald-400' : 'text-slate-500 group-hover:text-slate-400'" />
                        <span>Global Resources</span>
                    </Link>
                </nav>

                <div class="p-4 border-t border-slate-800">
                    <button
                        @click="logout"
                        class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 text-xs font-bold text-red-400 transition-all w-full justify-center"
                    >
                        <LogOut :size="16" />
                        <span>Logout System</span>
                    </button>
                </div>
            </div>

            <!-- Mobile Header -->
            <div class="xl:hidden bg-slate-950 border-b border-slate-800 p-4 flex items-center justify-between sticky top-0 z-40 w-full">
                <Link :href="route('admin.dashboard')" class="flex items-center gap-2.5">
                    <img src="/img/logo.png" alt="Stokvel Wealth Partners" class="h-8 w-auto object-contain bg-white/90 p-1 rounded-md" />
                    <span class="font-bold text-white text-sm">SWP Admin</span>
                </Link>
                <button
                    @click="menuOpen = !menuOpen"
                    class="w-9 h-9 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300"
                >
                    <X v-if="menuOpen" :size="18" />
                    <Menu v-else :size="18" />
                </button>
            </div>

            <!-- Mobile Slide-out Menu -->
            <div
                :class="[
                    'fixed top-0 right-0 h-full w-72 bg-slate-950 shadow-2xl z-50 transform transition-transform duration-300 ease-in-out xl:hidden border-l border-slate-800',
                    menuOpen ? 'translate-x-0' : 'translate-x-full',
                ]"
            >
                <div class="h-full flex flex-col p-4">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                        <span class="font-bold text-white">Admin Navigation</span>
                        <button @click="menuOpen = false" class="text-slate-400 hover:text-white">
                            <X :size="18" />
                        </button>
                    </div>

                    <nav class="flex-1 py-4 space-y-1 overflow-y-auto">
                        <Link :href="route('admin.dashboard')" @click="menuOpen = false" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-900">Overview</Link>
                        <Link :href="route('admin.stokvels')" @click="menuOpen = false" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-900">Stokvel Groups</Link>
                        <Link :href="route('admin.users')" @click="menuOpen = false" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-900">Financial Profiles</Link>
                        <Link :href="route('admin.announcements')" @click="menuOpen = false" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-900">Announcements</Link>
                        <Link :href="route('admin.resources')" @click="menuOpen = false" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-900">Global Resources</Link>
                    </nav>

                    <div class="pt-4 border-t border-slate-800">
                        <button @click="logout" class="w-full text-center py-2.5 bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 text-xs font-bold rounded-xl flex items-center justify-center gap-2">
                            <LogOut :size="16" />
                            <span>Logout System</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 xl:ml-64">
                <!-- Top Desktop Header Bar -->
                <div class="hidden xl:block bg-slate-950/80 backdrop-blur-md border-b border-slate-800 sticky top-0 z-20">
                    <div class="flex items-center justify-between px-6 py-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                Platform Control Center
                            </span>
                            <span class="text-xs text-slate-400">• Microfinance Compliance Active</span>
                        </div>

                        <!-- User Profile Info -->
                        <div class="flex items-center gap-3">
                            <div class="text-right">
                                <p class="text-xs font-bold text-white">{{ $page.props.auth.user.name }}</p>
                                <p class="text-[10px] text-emerald-400 font-mono">{{ $page.props.auth.user.email }}</p>
                            </div>
                            <button @click="logout" class="p-2 rounded-lg bg-slate-900 border border-slate-800 text-slate-400 hover:text-red-400 hover:border-red-500/30 transition-all" title="Logout">
                                <LogOut :size="16" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Page View Slot -->
                <div class="p-4 md:p-8">
                    <div class="max-w-6xl mx-auto">
                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
