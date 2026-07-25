<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import { Bell, AlertCircle, Clock, User, Plus, Edit, Trash2, Megaphone } from 'lucide-vue-next';
import Dialog from 'primevue/dialog';
import ConfirmDialog from 'primevue/confirmdialog';
import { useConfirm } from 'primevue/useconfirm';

const props = defineProps({
    announcements: {
        type: Array,
        default: () => []
    },
    hasStokvel: {
        type: Boolean,
        default: false
    },
    isLeader: {
        type: Boolean,
        default: false
    },
    stokvelName: {
        type: String,
        default: ''
    }
});

const confirm = useConfirm();
const showAddModal = ref(false);
const showEditModal = ref(false);
const editingAnnouncement = ref(null);
const priorities = ['Normal', 'High', 'Urgent'];

const form = useForm({
    title: '',
    content: '',
    priority: 'Normal',
});

const submit = () => {
    form.post(route('announcements.store'), {
        onSuccess: () => {
            showAddModal.value = false;
            form.reset();
        },
    });
};

const openEditModal = (announcement) => {
    editingAnnouncement.value = announcement;
    form.title = announcement.title;
    form.content = announcement.content;
    form.priority = announcement.priority;
    showEditModal.value = true;
};

const updateAnnouncement = () => {
    form.put(route('announcements.update', editingAnnouncement.value.id), {
        onSuccess: () => {
            showEditModal.value = false;
            editingAnnouncement.value = null;
            form.reset();
        },
    });
};

const deleteAnnouncement = (announcementId, announcementTitle) => {
    confirm.require({
        message: `Are you sure you want to delete "${announcementTitle}"?`,
        header: 'Delete Announcement',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: () => {
            router.delete(route('announcements.destroy', announcementId), {
                preserveScroll: true,
            });
        }
    });
};
</script>

<template>
    <AppLayout title="Announcements">
        <ConfirmDialog />
        <div class="space-y-6">
            <!-- Header -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm border border-white/10">
                            <Megaphone :size="24" class="text-white" />
                        </div>
                        <div>
                            <h2 class="text-xl font-bold">Announcements</h2>
                            <p v-if="hasStokvel" class="text-emerald-100 text-sm">{{ stokvelName }}</p>
                            <p v-else class="text-emerald-100 text-sm">Stay updated with the latest news</p>
                        </div>
                    </div>
                    <button 
                        v-if="isLeader"
                        @click="showAddModal = true"
                        class="px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/10 rounded-xl text-sm font-semibold transition-colors flex items-center gap-2"
                    >
                        <Plus :size="18" />
                        Post Announcement
                    </button>
                </div>
            </div>

            <!-- No Stokvel Warning -->
            <div v-if="!hasStokvel" class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <Megaphone :size="32" class="text-yellow-600" />
                </div>
                <h3 class="text-lg font-semibold text-yellow-900 mb-2">No Stokvel Membership Found</h3>
                <p class="text-yellow-700 text-sm">You need to join or create a Stokvel to view announcements.</p>
            </div>

            <template v-else>
                <!-- Announcements Feed -->
                <div v-if="announcements.length > 0" class="space-y-4">
                    <div 
                        v-for="announcement in announcements" 
                        :key="announcement.id"
                        class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow"
                    >
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-3 flex-wrap">
                                <span :class="['px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wide border', announcement.priority_color]">
                                    {{ announcement.priority }}
                                </span>
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <Clock :size="14" />
                                    {{ announcement.date }}
                                </span>
                            </div>
                            <div v-if="announcement.can_edit" class="flex gap-2">
                                <button 
                                    @click="openEditModal(announcement)"
                                    class="p-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors"
                                    title="Edit announcement"
                                >
                                    <Edit :size="16" />
                                </button>
                                <button 
                                    @click="deleteAnnouncement(announcement.id, announcement.title)"
                                    class="p-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors"
                                    title="Delete announcement"
                                >
                                    <Trash2 :size="16" />
                                </button>
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ announcement.title }}</h3>
                        <p class="text-gray-600 leading-relaxed mb-4 whitespace-pre-wrap">{{ announcement.content }}</p>

                        <div class="flex items-center gap-2 pt-4 border-t border-gray-50 text-sm text-gray-500">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center">
                                <User :size="14" class="text-emerald-700" />
                            </div>
                            <span>Posted by {{ announcement.author.name }}</span>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <Megaphone :size="24" class="text-gray-400" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">No announcements yet</h3>
                    <p class="text-gray-500 text-sm mt-1">
                        {{ isLeader ? 'Post your first announcement to get started' : 'Check back later for updates' }}
                    </p>
                </div>
            </template>
        </div>

        <!-- Add Announcement Modal -->
        <Dialog 
            v-model:visible="showAddModal" 
            modal 
            header="Post Announcement" 
            :style="{ width: '90vw', maxWidth: '500px' }"
            :pt="{
                root: { class: 'bg-white rounded-2xl shadow-2xl border border-gray-100' },
                header: { class: 'p-6 border-b border-gray-100' },
                title: { class: 'text-lg font-bold text-gray-900' },
                content: { class: 'p-6' },
                closeButton: { class: 'text-gray-400 hover:text-gray-600' }
            }"
        >
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                    <input 
                        v-model="form.title"
                        type="text" 
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        placeholder="e.g., Important Update regarding..."
                        required
                    >
                    <p v-if="form.errors.title" class="mt-1 text-xs text-red-600">{{ form.errors.title }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Priority *</label>
                    <select 
                        v-model="form.priority"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        required
                    >
                        <option v-for="priority in priorities" :key="priority" :value="priority">{{ priority }}</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content *</label>
                    <textarea 
                        v-model="form.content"
                        rows="5"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20 resize-none"
                        placeholder="Write your announcement here..."
                        required
                    ></textarea>
                    <p v-if="form.errors.content" class="mt-1 text-xs text-red-600">{{ form.errors.content }}</p>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button 
                        type="button" 
                        @click="showAddModal = false"
                        class="px-4 py-2 text-gray-600 font-medium hover:bg-gray-50 rounded-xl transition-colors"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="px-4 py-2 bg-emerald-600 text-white font-medium rounded-xl hover:bg-emerald-700 transition-colors disabled:opacity-50"
                    >
                        {{ form.processing ? 'Posting...' : 'Post Announcement' }}
                    </button>
                </div>
            </form>
        </Dialog>

        <!-- Edit Announcement Modal -->
        <Dialog 
            v-model:visible="showEditModal" 
            modal 
            header="Edit Announcement" 
            :style="{ width: '90vw', maxWidth: '500px' }"
            :pt="{
                root: { class: 'bg-white rounded-2xl shadow-2xl border border-gray-100' },
                header: { class: 'p-6 border-b border-gray-100' },
                title: { class: 'text-lg font-bold text-gray-900' },
                content: { class: 'p-6' },
                closeButton: { class: 'text-gray-400 hover:text-gray-600' }
            }"
        >
            <form @submit.prevent="updateAnnouncement" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                    <input 
                        v-model="form.title"
                        type="text" 
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Priority *</label>
                    <select 
                        v-model="form.priority"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        required
                    >
                        <option v-for="priority in priorities" :key="priority" :value="priority">{{ priority }}</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content *</label>
                    <textarea 
                        v-model="form.content"
                        rows="5"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20 resize-none"
                        required
                    ></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button 
                        type="button" 
                        @click="showEditModal = false"
                        class="px-4 py-2 text-gray-600 font-medium hover:bg-gray-50 rounded-xl transition-colors"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="px-4 py-2 bg-emerald-600 text-white font-medium rounded-xl hover:bg-emerald-700 transition-colors disabled:opacity-50"
                    >
                        {{ form.processing ? 'Updating...' : 'Update Announcement' }}
                    </button>
                </div>
            </form>
        </Dialog>
    </AppLayout>
</template>
