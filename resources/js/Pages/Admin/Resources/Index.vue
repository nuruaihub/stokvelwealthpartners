<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { ref } from "vue";
import { useForm, router } from "@inertiajs/vue3";
import { FolderOpen, Plus, Trash2, FileText, Download } from "lucide-vue-next";

const props = defineProps({
    resources: Object,
    stokvels: Array,
});

const showModal = ref(false);

const form = useForm({
    title: "",
    description: "",
    file: null,
    stokvel_id: "",
});

const handleFileChange = (e) => {
    form.file = e.target.files[0];
};

const submitResource = () => {
    form.post(route("admin.resources.store"), {
        onSuccess: () => {
            form.reset();
            showModal.value = false;
        },
    });
};

const deleteResource = (id) => {
    if (confirm("Are you sure you want to delete this resource?")) {
        router.delete(route("admin.resources.destroy", id), {
            preserveScroll: true,
        });
    }
};

const formatSize = (bytes) => {
    if (!bytes) return "0 B";
    const k = 1024;
    const sizes = ["B", "KB", "MB", "GB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + " " + sizes[i];
};
</script>

<template>
    <AdminLayout title="Global Resources">
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-white">Global Platform Resources</h1>
                    <p class="text-xs text-slate-400 mt-1">Manage compliance documents, guides, and shared resources.</p>
                </div>

                <button
                    @click="showModal = true"
                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl transition-all flex items-center gap-2 shadow-lg"
                >
                    <Plus :size="16" />
                    <span>Upload Resource</span>
                </button>
            </div>

            <!-- List of Resources -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                    v-for="r in resources.data"
                    :key="r.id"
                    class="p-5 rounded-2xl bg-slate-950 border border-slate-800 flex items-start justify-between gap-4"
                >
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400 flex-shrink-0">
                            <FileText :size="20" />
                        </div>
                        <div class="min-w-0 space-y-1">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-900 border border-slate-700 text-slate-300">
                                {{ r.stokvel_name }}
                            </span>
                            <h3 class="font-bold text-white text-sm truncate">{{ r.title }}</h3>
                            <p v-if="r.description" class="text-xs text-slate-400 line-clamp-2">{{ r.description }}</p>
                            <div class="flex items-center gap-2 text-[11px] text-slate-500 font-mono pt-1">
                                <span>{{ r.file_type.toUpperCase() }}</span>
                                <span>•</span>
                                <span>{{ formatSize(r.file_size) }}</span>
                                <span>•</span>
                                <span>{{ r.created_at }}</span>
                            </div>
                        </div>
                    </div>

                    <button
                        @click="deleteResource(r.id)"
                        class="p-2 rounded-xl bg-red-500/10 text-red-400 hover:bg-red-500/20 border border-red-500/20 transition-all flex-shrink-0"
                        title="Delete Resource"
                    >
                        <Trash2 :size="16" />
                    </button>
                </div>

                <div v-if="resources.data.length === 0" class="col-span-full p-12 text-center bg-slate-950 rounded-2xl border border-slate-800 text-slate-500 text-xs">
                    No resources uploaded yet. Click "Upload Resource" to add platform compliance files.
                </div>
            </div>

            <!-- Upload Modal -->
            <div v-if="showModal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 w-full max-w-lg shadow-2xl space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                        <h3 class="font-bold text-white text-base">Upload Platform Resource</h3>
                        <button @click="showModal = false" class="text-slate-400 hover:text-white">✕</button>
                    </div>

                    <form @submit.prevent="submitResource" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Title</label>
                            <input
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Resource document title..."
                                class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Scope</label>
                            <select
                                v-model="form.stokvel_id"
                                class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500"
                            >
                                <option value="">Global Resource (All Members)</option>
                                <option v-for="s in stokvels" :key="s.id" :value="s.id">{{ s.name }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Description (Optional)</label>
                            <textarea
                                v-model="form.description"
                                rows="2"
                                placeholder="Short description of this document..."
                                class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500"
                            ></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Select File</label>
                            <input
                                type="file"
                                required
                                @change="handleFileChange"
                                class="w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500 cursor-pointer"
                            />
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
                                Upload Document
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
