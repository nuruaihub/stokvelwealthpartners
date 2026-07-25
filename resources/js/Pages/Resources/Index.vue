<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import { FileText, Download, Search, FolderOpen, File, Plus, X, Trash2, User } from 'lucide-vue-next';
import Dialog from 'primevue/dialog';
import Button from 'primevue/button';
import ConfirmDialog from 'primevue/confirmdialog';
import { useConfirm } from 'primevue/useconfirm';

const props = defineProps({
    resources: {
        type: Array,
        default: () => []
    },
    hasStokvel: {
        type: Boolean,
        default: false
    },
    stokvelName: {
        type: String,
        default: ''
    }
});

const confirm = useConfirm();
const search = ref('');
const selectedCategory = ref('All');
const showAddModal = ref(false);

const categories = ['All', 'Legal', 'Forms', 'Minutes', 'Policy', 'Financial', 'Other'];
const formCategories = ['Legal', 'Forms', 'Minutes', 'Policy', 'Financial', 'Other'];

const form = useForm({
    title: '',
    description: '',
    category: '',
    file: null,
});

const filteredResources = computed(() => {
    return props.resources.filter(resource => {
        const matchesSearch = resource.title.toLowerCase().includes(search.value.toLowerCase());
        const matchesCategory = selectedCategory.value === 'All' || resource.category === selectedCategory.value;
        return matchesSearch && matchesCategory;
    });
});

const getFileIcon = (type) => {
    return type === 'PDF' ? FileText : File;
};

const submit = () => {
    form.post(route('resources.store'), {
        onSuccess: () => {
            showAddModal.value = false;
            form.reset();
        },
    });
};

const handleFileUpload = (event) => {
    form.file = event.target.files[0];
};

const downloadResource = (resourceId) => {
    window.location.href = route('resources.download', resourceId);
};

const deleteResource = (resourceId, resourceTitle) => {
    confirm.require({
        message: `Are you sure you want to delete "${resourceTitle}"? This action cannot be undone.`,
        header: 'Delete Resource',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: () => {
            router.delete(route('resources.destroy', resourceId), {
                preserveScroll: true,
            });
        }
    });
};
</script>

<template>
    <AppLayout title="Resources">
        <ConfirmDialog />
        <div class="space-y-6">
            <!-- Header -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm border border-white/10">
                            <FolderOpen :size="24" class="text-white" />
                        </div>
                        <div>
                            <h2 class="text-xl font-bold">Resources & Documents</h2>
                            <p v-if="hasStokvel" class="text-emerald-100 text-sm">{{ stokvelName }}</p>
                            <p v-else class="text-emerald-100 text-sm">Access important forms, minutes, and policies</p>
                        </div>
                    </div>
                    <button 
                        v-if="hasStokvel"
                        @click="showAddModal = true"
                        class="px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/10 rounded-xl text-sm font-semibold transition-colors flex items-center gap-2"
                    >
                        <Plus :size="18" />
                        Add Resource
                    </button>
                </div>
            </div>

            <!-- No Stokvel Warning -->
            <div v-if="!hasStokvel" class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <FolderOpen :size="32" class="text-yellow-600" />
                </div>
                <h3 class="text-lg font-semibold text-yellow-900 mb-2">No Stokvel Membership Found</h3>
                <p class="text-yellow-700 text-sm">You need to join or create a Stokvel to access resources.</p>
            </div>

            <template v-else>
                <!-- Filters -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="relative flex-1">
                        <Search :size="20" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                        <input 
                            v-model="search"
                            type="text" 
                            placeholder="Search documents..." 
                            class="w-full pl-10 pr-4 py-2.5 bg-white border-none rounded-xl shadow-sm focus:ring-2 focus:ring-emerald-500/20 text-sm"
                        >
                    </div>
                    <div class="flex gap-2 overflow-x-auto pb-2 sm:pb-0 no-scrollbar">
                        <button 
                            v-for="category in categories" 
                            :key="category"
                            @click="selectedCategory = category"
                            :class="[
                                'px-4 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-colors',
                                selectedCategory === category 
                                    ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' 
                                    : 'bg-white text-gray-600 hover:bg-gray-50 shadow-sm'
                            ]"
                        >
                            {{ category }}
                        </button>
                    </div>
                </div>

                <!-- Resources Grid -->
                <div v-if="filteredResources.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div 
                        v-for="resource in filteredResources" 
                        :key="resource.id"
                        class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group"
                    >
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                                <component :is="getFileIcon(resource.file_type)" :size="20" />
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-1 bg-emerald-50 text-emerald-700 text-[10px] font-medium rounded-full">
                                    {{ resource.category }}
                                </span>
                                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-[10px] font-medium rounded-full">
                                    {{ resource.file_type }}
                                </span>
                            </div>
                        </div>
                        
                        <h3 class="font-semibold text-gray-900 mb-1 line-clamp-1" :title="resource.title">{{ resource.title }}</h3>
                        
                        <p v-if="resource.description" class="text-xs text-gray-600 mb-2 line-clamp-2">{{ resource.description }}</p>
                        
                        <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
                            <span>{{ resource.date }}</span>
                            <span>•</span>
                            <span>{{ resource.size }}</span>
                            <span v-if="resource.downloads > 0">•</span>
                            <span v-if="resource.downloads > 0">{{ resource.downloads }} downloads</span>
                        </div>

                        <!-- Uploader Info -->
                        <div v-if="resource.uploader" class="flex items-center gap-2 mb-3 pb-3 border-b border-gray-100">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center">
                                <User :size="14" class="text-emerald-600" />
                            </div>
                            <span class="text-xs text-gray-600">Uploaded by {{ resource.uploader.name }}</span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-2">
                            <button 
                                @click="downloadResource(resource.id)"
                                class="flex-1 py-2 flex items-center justify-center gap-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl text-sm font-medium transition-colors"
                            >
                                <Download :size="16" />
                                Download
                            </button>
                            <button 
                                v-if="resource.can_delete"
                                @click="deleteResource(resource.id, resource.title)"
                                class="py-2 px-3 flex items-center justify-center bg-red-50 hover:bg-red-100 text-red-600 rounded-xl text-sm font-medium transition-colors"
                                title="Delete resource"
                            >
                                <Trash2 :size="16" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <Search :size="24" class="text-gray-400" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">No resources found</h3>
                    <p class="text-gray-500 text-sm mt-1">
                        {{ search || selectedCategory !== 'All' ? 'Try adjusting your search or category filter' : 'Upload your first resource to get started' }}
                    </p>
                </div>
            </template>
        </div>

        <!-- Add Resource Modal -->
        <Dialog 
            v-model:visible="showAddModal" 
            modal 
            header="Add New Resource" 
            :style="{ width: '90vw', maxWidth: '500px' }"
            :pt="{
                root: { class: 'bg-white rounded-2xl shadow-2xl border border-gray-100' },
                header: { class: 'p-6 border-b border-gray-100' },
                title: { class: 'text-lg font-bold text-gray-900' },
                content: { class: 'p-6' },
                footer: { class: 'p-6 border-t border-gray-100 flex justify-end gap-2' },
                closeButton: { class: 'text-gray-400 hover:text-gray-600' }
            }"
        >
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Document Title *</label>
                    <input 
                        v-model="form.title"
                        type="text" 
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        placeholder="e.g., Annual Financial Report"
                        required
                    >
                    <p v-if="form.errors.title" class="mt-1 text-xs text-red-600">{{ form.errors.title }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea 
                        v-model="form.description"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20 resize-none"
                        placeholder="Brief description of the resource (optional)"
                        rows="3"
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-1 text-xs text-red-600">{{ form.errors.description }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                    <select 
                        v-model="form.category"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        required
                    >
                        <option value="" disabled>Select a category...</option>
                        <option v-for="cat in formCategories" :key="cat" :value="cat">{{ cat }}</option>
                    </select>
                    <p v-if="form.errors.category" class="mt-1 text-xs text-red-600">{{ form.errors.category }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload File *</label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-emerald-500/50 transition-colors cursor-pointer relative">
                        <input 
                            type="file" 
                            @change="handleFileUpload"
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            required
                        >
                        <div v-if="form.file" class="flex items-center justify-center gap-2 text-emerald-600 font-medium">
                            <FileText :size="20" />
                            <span class="truncate max-w-[200px]">{{ form.file.name }}</span>
                        </div>
                        <div v-else class="text-gray-500">
                            <Download :size="24" class="mx-auto mb-2 text-gray-400" />
                            <p class="text-sm">Click or drag to upload</p>
                            <p class="text-xs text-gray-400 mt-1">PDF, DOC, DOCX, XLS, XLSX, PNG, JPG up to 10MB</p>
                        </div>
                    </div>
                    <p v-if="form.errors.file" class="mt-1 text-xs text-red-600">{{ form.errors.file }}</p>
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
                        {{ form.processing ? 'Uploading...' : 'Upload Resource' }}
                    </button>
                </div>
            </form>
        </Dialog>
    </AppLayout>
</template>
