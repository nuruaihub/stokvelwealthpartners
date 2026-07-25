<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Bell, Trash2, CheckCheck, Filter } from 'lucide-vue-next';
import ConfirmDialog from 'primevue/confirmdialog';
import { useConfirm } from 'primevue/useconfirm';

const props = defineProps({
    notifications: Object,
    unreadCount: Number,
    filters: {
        type: Object,
        default: () => ({ type: 'all', status: 'all' })
    }
});

const confirm = useConfirm();

const typeFilter = ref(props.filters.type);
const statusFilter = ref(props.filters.status);

const applyFilters = () => {
    router.get(route('notifications'), {
        type: typeFilter.value,
        status: statusFilter.value,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const markAsRead = (notificationId) => {
    router.post(route('notifications.read', notificationId), {}, {
        preserveScroll: true,
    });
};

const deleteNotification = (notificationId, notificationTitle) => {
    confirm.require({
        message: `Are you sure you want to delete this notification?`,
        header: 'Delete Notification',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: () => {
            router.delete(route('notifications.destroy', notificationId), {
                preserveScroll: true,
            });
        }
    });
};

const markAllAsRead = () => {
    confirm.require({
        message: 'Mark all notifications as read?',
        header: 'Mark All as Read',
        icon: 'pi pi-check',
        accept: () => {
            router.post(route('notifications.readAll'));
        }
    });
};

const clearAllRead = () => {
    confirm.require({
        message: 'Delete all read notifications? This action cannot be undone.',
        header: 'Clear Read Notifications',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: () => {
            router.delete(route('notifications.clearRead'));
        }
    });
};

const getTypeIcon = (type) => {
    const icons = {
        event: 'pi pi-calendar',
        loan: 'pi pi-money-bill',
        contribution: 'pi pi-wallet',
        announcement: 'pi pi-megaphone',
        resource: 'pi pi-file',
        rsvp: 'pi pi-check-circle',
    };
    return icons[type] || 'pi pi-bell';
};
</script>

<template>
    <AppLayout title="Notifications">
        <ConfirmDialog />
        <div class="space-y-6">
            <!-- Header -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm border border-white/10">
                            <Bell :size="24" class="text-white" />
                        </div>
                        <div>
                            <h2 class="text-xl font-bold">Notifications</h2>
                            <p class="text-emerald-100 text-sm">{{ unreadCount }} unread notifications</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button 
                            v-if="unreadCount > 0"
                            @click="markAllAsRead"
                            class="px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/10 rounded-xl text-sm font-semibold transition-colors flex items-center gap-2"
                        >
                            <CheckCheck :size="18" />
                            Mark All Read
                        </button>
                        <button 
                            @click="clearAllRead"
                            class="px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/10 rounded-xl text-sm font-semibold transition-colors flex items-center gap-2"
                        >
                            <Trash2 :size="18" />
                            Clear Read
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                        <select 
                            v-model="typeFilter"
                            @change="applyFilters"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        >
                            <option value="all">All Types</option>
                            <option value="event">Events</option>
                            <option value="announcement">Announcements</option>
                            <option value="rsvp">RSVPs</option>
                            <option value="resource">Resources</option>
                            <option value="loan">Loans</option>
                            <option value="contribution">Contributions</option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select 
                            v-model="statusFilter"
                            @change="applyFilters"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        >
                            <option value="all">All</option>
                            <option value="unread">Unread Only</option>
                            <option value="read">Read Only</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Notifications List -->
            <div v-if="notifications.data && notifications.data.length > 0" class="space-y-3">
                <div 
                    v-for="notification in notifications.data" 
                    :key="notification.id"
                    :class="[
                        'bg-white rounded-2xl p-4 shadow-sm border transition-all hover:shadow-md',
                        !notification.is_read ? 'border-emerald-200 bg-emerald-50/30' : 'border-gray-100'
                    ]"
                >
                    <div class="flex items-start gap-4">
                        <!-- Icon -->
                        <div :class="['w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0', notification.color]">
                            <i :class="[getTypeIcon(notification.type), 'text-lg']"></i>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-semibold text-gray-900">{{ notification.title }}</h3>
                                        <span v-if="!notification.is_read" class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">{{ notification.message }}</p>
                                    <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                                        <span>{{ notification.formatted_date }}</span>
                                        <span v-if="notification.stokvel_name" class="px-2 py-0.5 bg-gray-100 rounded-full">{{ notification.stokvel_name }}</span>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-2">
                                    <button 
                                        v-if="!notification.is_read"
                                        @click="markAsRead(notification.id)"
                                        class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors"
                                        title="Mark as read"
                                    >
                                        <CheckCheck :size="18" />
                                    </button>
                                    <button 
                                        @click="deleteNotification(notification.id, notification.title)"
                                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Delete"
                                    >
                                        <Trash2 :size="18" />
                                    </button>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <a 
                                v-if="notification.action_url"
                                :href="notification.action_url"
                                class="inline-flex items-center gap-1 mt-3 text-sm font-medium text-emerald-600 hover:text-emerald-700"
                            >
                                View Details
                                <i class="pi pi-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-12 bg-white rounded-2xl border border-gray-100">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <Bell :size="24" class="text-gray-400" />
                </div>
                <h3 class="text-lg font-medium text-gray-900">No notifications</h3>
                <p class="text-gray-500 text-sm mt-1">You're all caught up!</p>
            </div>

            <!-- Pagination -->
            <div v-if="notifications.data && notifications.data.length > 0" class="flex justify-center gap-2">
                <a 
                    v-for="link in notifications.links" 
                    :key="link.label"
                    :href="link.url"
                    :class="[
                        'px-4 py-2 rounded-xl text-sm font-medium transition-colors',
                        link.active 
                            ? 'bg-emerald-600 text-white' 
                            : link.url 
                                ? 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-200' 
                                : 'bg-gray-100 text-gray-400 cursor-not-allowed'
                    ]"
                    v-html="link.label"
                ></a>
            </div>
        </div>
    </AppLayout>
</template>
