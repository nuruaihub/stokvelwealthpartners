<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { ref } from "vue";
import { useForm, router } from "@inertiajs/vue3";
import { Bell, Plus, Trash2, ShieldAlert } from "lucide-vue-next";

const props = defineProps({
    announcements: Object,
    stokvels: Array,
});

const showModal = ref(false);

const form = useForm({
    title: "",
    content: "",
    priority: "normal",
    stokvel_id: "",
});

const submitAnnouncement = () => {
    form.post(route("admin.announcements.store"), {
        onSuccess: () => {
            form.reset();
            showModal.value = false;
        },
    });
};

const deleteAnnouncement = (id) => {
    if (confirm("Are you sure you want to delete this announcement?")) {
        router.delete(route("admin.announcements.destroy", id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <AdminLayout title="Platform Announcements">
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-white">Broadcast System Announcements</h1>
                    <p class="text-xs text-slate-400 mt-1">Publish platform notifications and notices to members.</p>
                </div>

                <button
                    @click="showModal = true"
                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl transition-all flex items-center gap-2 shadow-lg"
                >
                    <Plus :size="16" />
                    <span>Create Announcement</span>
                </button>
            </div>

            <!-- List of Announcements -->
            <div class="space-y-3">
                <div
                    v-for="a in announcements.data"
                    :key="a.id"
                    class="p-5 rounded-2xl bg-slate-950 border border-slate-800 flex items-start justify-between gap-4"
                >
                    <div class="space-y-1.5 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-900 border border-slate-700 text-slate-300">
                                Target: {{ a.stokvel_name }}
                            </span>
                            <span
                                :class="[
                                    'px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider',
                                    a.priority === 'urgent' ? 'bg-red-500/20 text-red-400 border border-red-500/30' :
                                    a.priority === 'high' ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30' :
                                    'bg-emerald-500/15 text-emerald-400'
                                ]"
                            >
                                {{ a.priority }}
                            </span>
                            <span class="text-xs text-slate-500">• {{ a.created_at }}</span>
                        </div>
                        <h3 class="font-bold text-white text-base">{{ a.title }}</h3>
                        <p class="text-xs text-slate-300 whitespace-pre-line leading-relaxed">{{ a.content }}</p>
                    </div>

                    <button
                        @click="deleteAnnouncement(a.id)"
                        class="p-2 rounded-xl bg-red-500/10 text-red-400 hover:bg-red-500/20 border border-red-500/20 transition-all"
                        title="Delete Announcement"
                    >
                        <Trash2 :size="16" />
                    </button>
                </div>

                <div v-if="announcements.data.length === 0" class="p-12 text-center bg-slate-950 rounded-2xl border border-slate-800 text-slate-500 text-xs">
                    No announcements published yet. Click "Create Announcement" to post your first notice.
                </div>
            </div>

            <!-- Create Modal -->
            <div v-if="showModal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 w-full max-w-lg shadow-2xl space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                        <h3 class="font-bold text-white text-base">New Platform Announcement</h3>
                        <button @click="showModal = false" class="text-slate-400 hover:text-white">✕</button>
                    </div>

                    <form @submit.prevent="submitAnnouncement" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Title</label>
                            <input
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Announcement title..."
                                class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500"
                            />
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Priority Level</label>
                                <select
                                    v-model="form.priority"
                                    class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500"
                                >
                                    <option value="low">Low</option>
                                    <option value="normal">Normal</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Target Group</label>
                                <select
                                    v-model="form.stokvel_id"
                                    class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500"
                                >
                                    <option value="">All Platform Members</option>
                                    <option v-for="s in stokvels" :key="s.id" :value="s.id">{{ s.name }}</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Message Content</label>
                            <textarea
                                v-model="form.content"
                                rows="4"
                                required
                                placeholder="Type the announcement message details here..."
                                class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500"
                            ></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <button
                                type="button"
                                @click="showModal = false"
                                class="px-4 py-2 rounded-xl text-xs font-bold text-slate-400 hover:text-white"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="px-5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl transition-all shadow-md"
                            >
                                Publish Announcement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
