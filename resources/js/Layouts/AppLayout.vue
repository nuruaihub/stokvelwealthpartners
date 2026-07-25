<script setup>
import { ref, computed, onMounted } from "vue";
import { Head, Link, router } from "@inertiajs/vue3";
import Banner from "@/Components/Banner.vue";
import Toast from "primevue/toast";

import {
    Wallet,
    Home,
    Users,
    CreditCard,
    Gift,
    PieChart,
    FolderOpen,
    Calendar,
    Bell,
    Bot,
    Menu,
    X,
    User as UserIcon,
    LogOut,
    ChevronDown,
    Heart,
    Plus,
    Check,
    Layers,
    ShieldCheck,
    RotateCcw,
} from "lucide-vue-next";

const props = defineProps({
    title: String,
});

const menuOpen = ref(false);
const showProfileDropdown = ref(false);
const showNotificationsDropdown = ref(false);
const showStokvelDropdown = ref(false);
const showCycleDropdown = ref(false);

const switchStokvel = (stokvelId) => {
    showStokvelDropdown.value = false;
    router.post(route("stokvels.switch"), { stokvel_id: stokvelId }, {
        preserveScroll: true,
    });
};

const switchCycle = (cycleId) => {
    showCycleDropdown.value = false;
    router.post(route("stokvels.cycles.switch"), { cycle_id: cycleId }, {
        preserveScroll: true,
    });
};

// Real notifications from backend
const notifications = ref([]);
const unreadCount = ref(0);

// Load notifications from backend
const loadNotifications = async () => {
    try {
        const response = await fetch(route("notifications.recent"));
        const data = await response.json();
        notifications.value = data.notifications;
        unreadCount.value = data.unreadCount;
    } catch (error) {
        console.error("Failed to load notifications:", error);
    }
};

// Mark notification as read and navigate
const handleNotificationClick = async (notification) => {
    if (!notification.is_read) {
        try {
            await fetch(route("notifications.read", notification.id), {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]',
                    ).content,
                },
            });
            // Update local state
            notification.is_read = true;
            unreadCount.value = Math.max(0, unreadCount.value - 1);
        } catch (error) {
            console.error("Failed to mark notification as read:", error);
        }
    }

    // Navigate to action URL
    if (notification.action_url) {
        showNotificationsDropdown.value = false;
        window.location.href = notification.action_url;
    }
};


const logout = () => {
    router.post(route("logout"));
};
</script>

<template>
    <div>
        <Head :title="title" />

        <Banner />
        <Toast />

        <div class="min-h-screen bg-gray-50 relative">
            <!-- Desktop Sidebar -->
            <div
                class="hidden xl:flex flex-col w-64 bg-white border-r border-gray-200 fixed h-full z-30"
            >
                <div class="p-3 border-b border-gray-100 flex justify-center">
                    <Link
                        :href="route('dashboard')"
                        class="flex items-center gap-2"
                    >
                        <div
                            class="w-12 h-12 rounded-xl flex items-center justify-center"
                        >
                            <img
                                src="/img/logo.png"
                                alt="Stokvel Wealth Partners"
                                class="w-full h-full object-contain"
                            />
                        </div>
                        <div>
                            <h1
                                class="text-xl font-bold text-gray-900 tracking-tight"
                            >
                                SWP
                            </h1>
                        </div>
                    </Link>
                </div>

                <nav class="flex-1 overflow-y-auto p-4 space-y-1">
                    <Link
                        :href="route('dashboard')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('dashboard')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <Home
                            :size="20"
                            :class="
                                route().current('dashboard')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Home</span>
                    </Link>

                    <Link
                        :href="route('marketplace.index')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('marketplace.*')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <PieChart
                            :size="20"
                            :class="
                                route().current('marketplace.*')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Marketplace</span>
                    </Link>

                    <Link
                        :href="route('members')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('members')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <Users
                            :size="20"
                            :class="
                                route().current('members')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Members</span>
                    </Link>

                    <Link
                        :href="route('loans')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('loans')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <CreditCard
                            :size="20"
                            :class="
                                route().current('loans')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Loans</span>
                    </Link>

                    <Link
                        :href="route('contributions')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('contributions')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <Wallet
                            :size="20"
                            :class="
                                route().current('contributions')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Contributions</span>
                    </Link>

                    <Link
                        :href="route('vouchers')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('vouchers')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <Gift
                            :size="20"
                            :class="
                                route().current('vouchers')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Vouchers</span>
                    </Link>

                    <Link
                        :href="route('analytics')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('analytics')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <PieChart
                            :size="20"
                            :class="
                                route().current('analytics')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Analytics</span>
                    </Link>

                    <Link
                        :href="route('stokvels.cycles.index')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('stokvels.cycles.index')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <RotateCcw
                            :size="20"
                            :class="
                                route().current('stokvels.cycles.index')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Financial Cycles</span>
                    </Link>

                    <div class="pt-4 pb-2">
                        <p
                            class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider"
                        >
                            Community
                        </p>
                    </div>

                    <Link
                        :href="route('activities')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('activities')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <Heart
                            :size="20"
                            :class="
                                route().current('activities')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Activities</span>
                    </Link>

                    <Link
                        :href="route('resources')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('resources')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <FolderOpen
                            :size="20"
                            :class="
                                route().current('resources')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Resources</span>
                    </Link>

                    <Link
                        :href="route('events')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('events')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <Calendar
                            :size="20"
                            :class="
                                route().current('events')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Events</span>
                    </Link>

                    <Link
                        :href="route('announcements')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('announcements')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <Bell
                            :size="20"
                            :class="
                                route().current('announcements')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>Announcements</span>
                    </Link>

                    <Link
                        :href="route('assistant')"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                            route().current('assistant')
                                ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                        ]"
                    >
                        <Bot
                            :size="20"
                            :class="
                                route().current('assistant')
                                    ? 'text-emerald-600'
                                    : 'text-gray-400 group-hover:text-gray-600'
                            "
                        />
                        <span>AI Assistant</span>
                    </Link>
                </nav>
            </div>

            <!-- Mobile Header -->
            <div
                class="xl:hidden bg-white border-b border-gray-200 p-4 flex items-center justify-between sticky top-0 z-40 w-full"
            >
                <Link
                    :href="route('dashboard')"
                    class="flex items-center gap-3"
                >
                    <div
                        class="w-10 h-10 rounded-xl flex items-center justify-center"
                    >
                        <img
                            src="/img/logo.png"
                            alt="SWP"
                            class="w-full h-full object-contain"
                        />
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">SWP</h1>
                    </div>
                </Link>
                <div class="flex items-center gap-2">
                    <!-- Mobile Notifications -->
                    <div class="relative">
                        <button
                            @click="
                                showNotificationsDropdown =
                                    !showNotificationsDropdown
                            "
                            class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors relative"
                        >
                            <Bell :size="20" class="text-gray-700" />
                            <span
                                v-if="unreadCount > 0"
                                class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"
                            ></span>
                        </button>
                        <!-- Mobile Notifications Dropdown -->
                        <div
                            v-if="showNotificationsDropdown"
                            class="absolute right-0 mt-2 w-[calc(100vw-2rem)] max-w-80 bg-white rounded-xl shadow-xl py-2 z-50 border border-gray-100 max-h-96 overflow-y-auto"
                        >
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900">
                                    Notifications
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ unreadCount }} unread
                                </p>
                            </div>
                            <div v-if="notifications.length > 0">
                                <button
                                    v-for="notification in notifications"
                                    :key="notification.id"
                                    @click="
                                        handleNotificationClick(notification)
                                    "
                                    :class="[
                                        'w-full text-left px-4 py-3 hover:bg-gray-50 transition-colors cursor-pointer border-b border-gray-50',
                                        !notification.is_read
                                            ? 'bg-emerald-50/30'
                                            : '',
                                    ]"
                                >
                                    <div class="flex items-start gap-2">
                                        <div
                                            v-if="!notification.is_read"
                                            class="w-2 h-2 bg-emerald-500 rounded-full mt-1.5 flex-shrink-0"
                                        ></div>
                                        <div class="flex-1 min-w-0">
                                            <p
                                                class="text-sm font-medium text-gray-900 truncate"
                                            >
                                                {{ notification.title }}
                                            </p>
                                            <p
                                                class="text-xs text-gray-600 mt-0.5 line-clamp-2"
                                            >
                                                {{ notification.message }}
                                            </p>
                                            <p
                                                class="text-xs text-gray-400 mt-1"
                                            >
                                                {{
                                                    notification.formatted_date
                                                }}
                                            </p>
                                        </div>
                                    </div>
                                </button>
                            </div>
                            <div v-else class="px-4 py-8 text-center">
                                <Bell
                                    :size="24"
                                    class="text-gray-300 mx-auto mb-2"
                                />
                                <p class="text-sm text-gray-500">
                                    No notifications
                                </p>
                            </div>
                            <div class="border-t border-gray-100 mt-1">
                                <Link
                                    :href="route('notifications')"
                                    @click="showNotificationsDropdown = false"
                                    class="block px-4 py-2.5 text-sm text-center text-emerald-600 hover:bg-emerald-50 transition-colors font-medium"
                                >
                                    View All Notifications
                                </Link>
                            </div>
                        </div>
                    </div>
                    <button
                        @click="menuOpen = !menuOpen"
                        class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors"
                    >
                        <X v-if="menuOpen" :size="20" />
                        <Menu v-else :size="20" />
                    </button>
                </div>
            </div>

            <!-- Mobile Backdrop Overlay -->
            <Transition
                enter-active-class="transition-opacity duration-300"
                leave-active-class="transition-opacity duration-300"
                enter-from-class="opacity-0"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="menuOpen"
                    @click="menuOpen = false"
                    class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 xl:hidden"
                ></div>
            </Transition>

            <!-- Mobile Sliding Menu -->
            <div
                :class="[
                    'fixed top-0 right-0 h-full w-72 bg-white shadow-2xl z-50 transform transition-all duration-300 ease-in-out xl:hidden',
                    menuOpen ? 'translate-x-0 opacity-100' : 'translate-x-full opacity-0 pointer-events-none invisible',
                ]"
            >
                <div class="h-full flex flex-col">
                    <div
                        class="p-5 flex items-center justify-between border-b border-gray-100"
                    >
                        <div class="flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-lg flex items-center justify-center"
                            >
                                <img
                                    src="/img/logo.png"
                                    alt="SWP"
                                    class="w-full h-full object-contain"
                                />
                            </div>
                            <p class="font-bold text-lg text-gray-900">Menu</p>
                        </div>
                        <button
                            @click="menuOpen = false"
                            class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-200 transition-colors"
                        >
                            <X :size="20" />
                        </button>
                    </div>

                    <!-- Mobile Active Stokvel Switcher -->
                    <div class="px-4 py-3 bg-emerald-50/70 border-b border-emerald-100/60">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider">Active Stokvel</span>
                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-emerald-200 text-emerald-800">
                                {{ $page.props.stokvelContext?.stokvelCount || 0 }}/15 Groups
                            </span>
                        </div>
                        <div class="space-y-1">
                            <div
                                v-for="stokvel in ($page.props.stokvelContext?.userStokvels || [])"
                                :key="'m_' + stokvel.id"
                                @click="switchStokvel(stokvel.id); menuOpen = false"
                                :class="[
                                    'p-2 rounded-xl flex items-center justify-between text-xs cursor-pointer transition-colors',
                                    stokvel.id === $page.props.stokvelContext?.activeStokvel?.id
                                        ? 'bg-white font-bold text-emerald-900 shadow-xs border border-emerald-200'
                                        : 'text-gray-700 hover:bg-white/60'
                                ]"
                            >
                                <span class="truncate max-w-[170px]">{{ stokvel.name }}</span>
                                <Check v-if="stokvel.id === $page.props.stokvelContext?.activeStokvel?.id" :size="14" class="text-emerald-600 flex-shrink-0" />
                            </div>
                        </div>

                        <Link
                            :href="route('stokvels.join-or-create')"
                            @click="menuOpen = false"
                            :class="[
                                'mt-2 flex items-center justify-center gap-1.5 w-full py-1.5 px-3 rounded-lg text-xs font-semibold transition-all',
                                ($page.props.stokvelContext?.canAddStokvel ?? true)
                                    ? 'bg-emerald-600 text-white hover:bg-emerald-700'
                                    : 'bg-gray-200 text-gray-500 cursor-not-allowed pointer-events-none'
                            ]"
                        >
                            <Plus :size="14" />
                            <span>Join or Create Group </span>
                        </Link>
                    </div>

                    <nav class="flex-1 overflow-y-auto p-4 space-y-1">
                        <Link
                            :href="route('dashboard')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('dashboard')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <Home
                                :size="20"
                                :class="
                                    route().current('dashboard')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Home</span>
                        </Link>

                        <Link
                            :href="route('members')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('members')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <Users
                                :size="20"
                                :class="
                                    route().current('members')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Members</span>
                        </Link>

                        <Link
                            :href="route('loans')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('loans')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <CreditCard
                                :size="20"
                                :class="
                                    route().current('loans')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Loans</span>
                        </Link>

                        <Link
                            :href="route('contributions')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('contributions')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <Wallet
                                :size="20"
                                :class="
                                    route().current('contributions')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Contributions</span>
                        </Link>

                        <Link
                            :href="route('vouchers')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('vouchers')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <Gift
                                :size="20"
                                :class="
                                    route().current('vouchers')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Vouchers</span>
                        </Link>

                        <Link
                            :href="route('analytics')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('analytics')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <PieChart
                                :size="20"
                                :class="
                                    route().current('analytics')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Analytics</span>
                        </Link>

                        <Link
                            :href="route('stokvels.cycles.index')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('stokvels.cycles.index')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <RotateCcw
                                :size="20"
                                :class="
                                    route().current('stokvels.cycles.index')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Financial Cycles</span>
                        </Link>

                        <div class="pt-4 pb-2">
                            <p
                                class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider"
                            >
                                Community
                            </p>
                        </div>

                        <Link
                            :href="route('activities')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('activities')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <Heart
                                :size="20"
                                :class="
                                    route().current('activities')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Activities</span>
                        </Link>

                        <Link
                            :href="route('resources')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('resources')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <FolderOpen
                                :size="20"
                                :class="
                                    route().current('resources')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Resources</span>
                        </Link>

                        <Link
                            :href="route('events')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('events')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <Calendar
                                :size="20"
                                :class="
                                    route().current('events')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Events</span>
                        </Link>

                        <Link
                            :href="route('announcements')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('announcements')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <Bell
                                :size="20"
                                :class="
                                    route().current('announcements')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>Announcements</span>
                        </Link>

                        <Link
                            :href="route('assistant')"
                            @click="menuOpen = false"
                            :class="[
                                'flex items-center gap-3 px-4 py-3 rounded-xl transition-all group',
                                route().current('assistant')
                                    ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900',
                            ]"
                        >
                            <Bot
                                :size="20"
                                :class="
                                    route().current('assistant')
                                        ? 'text-emerald-600'
                                        : 'text-gray-400 group-hover:text-gray-600'
                                "
                            />
                            <span>AI Assistant</span>
                        </Link>
                    </nav>

                    <div class="p-4 border-t border-gray-100 space-y-1">
                        <Link
                            :href="route('profile.show')"
                            @click="menuOpen = false"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-gray-50 transition-colors"
                        >
                            <UserIcon :size="20" class="text-gray-400" />
                            <span>Profile Settings</span>
                        </Link>
                        <button
                            @click="logout"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition-colors"
                        >
                            <LogOut :size="20" />
                            <span>Logout</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Dropdowns Click Outside Overlay -->
            <div
                v-if="showStokvelDropdown || showNotificationsDropdown || showProfileDropdown || showCycleDropdown"
                @click="showStokvelDropdown = false; showNotificationsDropdown = false; showProfileDropdown = false; showCycleDropdown = false"
                class="fixed inset-0 z-30 bg-transparent"
            ></div>

            <!-- Main Content Area -->
            <div class="xl:ml-64">
                <!-- Desktop Top Header Bar -->
                <div
                    class="hidden xl:block bg-white border-b border-gray-200 sticky top-0 z-50"
                >
                    <div class="flex items-center justify-between px-6 py-3 gap-4">
                        <!-- Stokvel Group Selector Dropdown -->
                        <div class="relative">
                            <button
                                @click="showStokvelDropdown = !showStokvelDropdown"
                                class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100/80 border border-emerald-200/60 text-emerald-900 transition-all shadow-sm group"
                            >
                                <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shadow-xs">
                                    <Layers :size="15" />
                                </div>
                                <div class="text-left">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">Active Stokvel</span>
                                        <span class="inline-flex items-center px-1.5 py-0.2 text-[10px] font-bold rounded-full bg-emerald-200 text-emerald-800">
                                            {{ $page.props.stokvelContext?.stokvelCount || 0 }}/{{ $page.props.stokvelContext?.maxLimit || 15 }}
                                        </span>
                                    </div>
                                    <p class="text-sm font-bold text-gray-900 truncate max-w-[220px]">
                                        {{ $page.props.stokvelContext?.activeStokvel?.name || 'Select Stokvel' }}
                                    </p>
                                </div>
                                <ChevronDown :size="16" class="text-emerald-700 group-hover:translate-y-0.5 transition-transform" />
                            </button>

                            <!-- Dropdown Menu -->
                            <div
                                v-if="showStokvelDropdown"
                                class="absolute left-0 mt-2 w-80 bg-white rounded-2xl shadow-xl py-2 z-50 border border-gray-100"
                            >
                                <div class="px-4 py-2.5 border-b border-gray-100 flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">My Stokvel Groups</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Central Bank Compliant Profile</p>
                                    </div>
                                    <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-gray-100 text-gray-700">
                                        {{ $page.props.stokvelContext?.stokvelCount || 0 }} / 15
                                    </span>
                                </div>

                                <div class="max-h-64 overflow-y-auto py-1">
                                    <button
                                        v-for="stokvel in ($page.props.stokvelContext?.userStokvels || [])"
                                        :key="stokvel.id"
                                        @click="switchStokvel(stokvel.id)"
                                        :class="[
                                            'w-full text-left px-4 py-2.5 flex items-center justify-between hover:bg-emerald-50/50 transition-colors border-b border-gray-50 last:border-0',
                                            stokvel.id === $page.props.stokvelContext?.activeStokvel?.id
                                                ? 'bg-emerald-50/80 font-semibold text-emerald-900'
                                                : 'text-gray-700',
                                        ]"
                                    >
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-600 flex-shrink-0">
                                                <Layers :size="16" />
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm truncate font-medium text-gray-900">{{ stokvel.name }}</p>
                                                <div class="flex items-center gap-2 text-xs text-gray-500">
                                                    <span class="capitalize">{{ stokvel.stokvel_type }}</span>
                                                    <span>•</span>
                                                    <span class="capitalize font-semibold text-emerald-600">{{ stokvel.role }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <Check
                                            v-if="stokvel.id === $page.props.stokvelContext?.activeStokvel?.id"
                                            :size="18"
                                            class="text-emerald-600 flex-shrink-0 ml-2"
                                        />
                                    </button>
                                </div>

                                <div class="border-t border-gray-100 pt-2 px-2 pb-1">
                                    <Link
                                        :href="route('stokvels.join-or-create')"
                                        @click="showStokvelDropdown = false"
                                        :class="[
                                            'flex items-center justify-center gap-2 w-full py-2.5 px-3 rounded-xl text-sm font-semibold transition-all',
                                            ($page.props.stokvelContext?.canAddStokvel ?? true)
                                                ? 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm'
                                                : 'bg-gray-100 text-gray-400 cursor-not-allowed pointer-events-none'
                                        ]"
                                    >
                                        <Plus :size="16" />
                                        <span>Join or Create Stokvel </span>
                                    </Link>
                                    <p v-if="!$page.props.stokvelContext?.canAddStokvel" class="text-[11px] text-amber-600 text-center mt-1.5 font-medium">
                                        Maximum limit of 15 groups reached under microfinance regulations.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Cycle Selector Dropdown -->
                        <div v-if="$page.props.stokvelContext?.cycles?.length" class="relative">
                            <button
                                @click="showCycleDropdown = !showCycleDropdown"
                                :class="[
                                    'flex items-center gap-2 px-3 py-1.5 rounded-xl border text-xs font-semibold transition-all cursor-pointer',
                                    $page.props.stokvelContext?.isReadOnly
                                        ? 'bg-amber-50 border-amber-300 text-amber-900'
                                        : 'bg-gray-50 border-gray-200 text-gray-700 hover:bg-gray-100'
                                ]"
                            >
                                <RotateCcw :size="14" class="text-emerald-600" />
                                <span>{{ $page.props.stokvelContext?.viewCycle?.name || 'Active Cycle' }}</span>
                                <span v-if="$page.props.stokvelContext?.isReadOnly" class="px-1.5 py-0.2 bg-amber-200 text-amber-900 rounded text-[10px] uppercase font-bold">Read-Only</span>
                                <ChevronDown :size="14" class="text-gray-400" />
                            </button>

                            <div
                                v-if="showCycleDropdown"
                                class="absolute left-0 mt-2 w-64 bg-white rounded-2xl shadow-xl py-2 z-50 border border-gray-100 space-y-1"
                            >
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Financial Years</p>
                                </div>
                                <div class="max-h-56 overflow-y-auto px-2 space-y-1">
                                    <button
                                        v-for="cyc in ($page.props.stokvelContext?.cycles || [])"
                                        :key="cyc.id"
                                        @click="switchCycle(cyc.id)"
                                        :class="[
                                            'w-full text-left p-2 rounded-xl flex items-center justify-between text-xs font-medium cursor-pointer transition-colors',
                                            cyc.id === $page.props.stokvelContext?.viewCycle?.id
                                                ? 'bg-emerald-50 text-emerald-900 font-bold border border-emerald-200'
                                                : 'text-gray-700 hover:bg-gray-50'
                                        ]"
                                    >
                                        <div class="truncate pr-2">
                                            <p class="truncate">{{ cyc.name }}</p>
                                            <p class="text-[10px] text-gray-400 font-normal">{{ cyc.status === 'active' ? 'Active' : 'Completed' }}</p>
                                        </div>
                                        <Check v-if="cyc.id === $page.props.stokvelContext?.viewCycle?.id" :size="14" class="text-emerald-600 flex-shrink-0" />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <!-- Notifications Dropdown -->
                        <div class="relative">
                            <button
                                @click="
                                    showNotificationsDropdown =
                                        !showNotificationsDropdown
                                "
                                class="relative p-2 rounded-xl hover:bg-gray-50 transition-colors group"
                            >
                                <Bell
                                    :size="20"
                                    class="text-gray-600 group-hover:text-emerald-600"
                                />
                                <span
                                    v-if="unreadCount > 0"
                                    class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"
                                ></span>
                            </button>

                            <!-- Notifications Dropdown Menu -->
                            <div
                                v-if="showNotificationsDropdown"
                                class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl py-2 z-50 border border-gray-100 max-h-96 overflow-y-auto"
                            >
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p
                                        class="text-sm font-semibold text-gray-900"
                                    >
                                        Notifications
                                    </p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ unreadCount }} unread
                                    </p>
                                </div>

                                <div v-if="notifications.length > 0">
                                    <button
                                        v-for="notification in notifications"
                                        :key="notification.id"
                                        @click="
                                            handleNotificationClick(
                                                notification,
                                            )
                                        "
                                        :class="[
                                            'w-full text-left px-4 py-3 hover:bg-gray-50 transition-colors cursor-pointer border-b border-gray-50',
                                            !notification.is_read
                                                ? 'bg-emerald-50/30'
                                                : '',
                                        ]"
                                    >
                                        <div class="flex items-start gap-2">
                                            <div
                                                v-if="!notification.is_read"
                                                class="w-2 h-2 bg-emerald-500 rounded-full mt-1.5 flex-shrink-0"
                                            ></div>
                                            <div class="flex-1 min-w-0">
                                                <p
                                                    class="text-sm font-medium text-gray-900 truncate"
                                                >
                                                    {{ notification.title }}
                                                </p>
                                                <p
                                                    class="text-xs text-gray-600 mt-0.5 line-clamp-2"
                                                >
                                                    {{ notification.message }}
                                                </p>
                                                <p
                                                    class="text-xs text-gray-400 mt-1"
                                                >
                                                    {{
                                                        notification.formatted_date
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                                <div v-else class="px-4 py-8 text-center">
                                    <Bell
                                        :size="24"
                                        class="text-gray-300 mx-auto mb-2"
                                    />
                                    <p class="text-sm text-gray-500">
                                        No notifications
                                    </p>
                                </div>

                                <div class="border-t border-gray-100 mt-1">
                                    <Link
                                        :href="route('notifications')"
                                        @click="
                                            showNotificationsDropdown = false
                                        "
                                        class="block px-4 py-2.5 text-sm text-center text-emerald-600 hover:bg-emerald-50 transition-colors font-medium"
                                    >
                                        View All Notifications
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- Profile Dropdown -->
                        <div class="relative">
                            <button
                                @click="
                                    showProfileDropdown = !showProfileDropdown
                                "
                                class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-gray-50 transition-colors"
                            >
                                <div
                                    class="w-8 h-8 rounded-full bg-gray-200 overflow-hidden ring-2 ring-transparent hover:ring-emerald-500 transition-all"
                                >
                                    <img
                                        :src="
                                            $page.props.auth.user
                                                .profile_photo_url
                                        "
                                        :alt="$page.props.auth.user.name"
                                        class="w-full h-full object-cover"
                                    />
                                </div>
                                <span
                                    class="text-sm font-medium text-gray-700 hidden lg:block"
                                    >{{ $page.props.auth.user.name }}</span
                                >
                                <ChevronDown :size="16" class="text-gray-500" />
                            </button>

                            <!-- Dropdown Menu -->
                            <div
                                v-if="showProfileDropdown"
                                class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl py-2 z-50 border border-gray-100"
                            >
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p
                                        class="text-sm font-semibold text-gray-900"
                                    >
                                        {{ $page.props.auth.user.name }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $page.props.auth.user.email }}
                                    </p>
                                </div>

                                <Link
                                    v-if="$page.props.auth.isSuperAdmin"
                                    :href="route('admin.dashboard')"
                                    @click="showProfileDropdown = false"
                                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-emerald-700 bg-emerald-50/60 font-semibold hover:bg-emerald-100/80 transition-colors"
                                >
                                    <ShieldCheck :size="16" class="text-emerald-600" />
                                    Admin CMS Panel
                                </Link>

                                <Link
                                    :href="route('profile.show')"
                                    @click="showProfileDropdown = false"
                                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors"
                                >
                                    <UserIcon :size="16" />
                                    Profile Settings
                                </Link>

                                <div
                                    class="border-t border-gray-100 my-1"
                                ></div>
                                <button
                                    @click="logout"
                                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors"
                                >
                                    <LogOut :size="16" />
                                    Logout
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                </div>

                <!-- Page Content -->
                <div class="p-4 md:p-8 pt-4 xl:pt-8">
                    <div class="max-w-5xl mx-auto space-y-4">
                        <div
                            v-if="$page.props.stokvelContext?.isReadOnly"
                            class="bg-amber-500 text-white rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs sm:text-sm font-medium"
                        >
                            <div class="flex items-center gap-2">
                                <RotateCcw :size="18" class="shrink-0" />
                                <span>You are viewing historical data for <strong>{{ $page.props.stokvelContext?.viewCycle?.name }}</strong> (Read-Only Mode).</span>
                            </div>
                            <button
                                @click="switchCycle($page.props.stokvelContext?.activeCycle?.id)"
                                class="px-3 py-1.5 rounded-xl bg-white text-amber-900 font-bold hover:bg-amber-50 transition-colors shadow-xs shrink-0 cursor-pointer self-start sm:self-auto"
                            >
                                Return to Active Cycle
                            </button>
                        </div>

                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
