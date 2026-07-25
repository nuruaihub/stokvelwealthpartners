<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Heart, MessageCircle, Trash2, X, Plus, Upload, ChevronLeft, ChevronRight } from 'lucide-vue-next';
import { useToast } from 'primevue/usetoast';
import { useConfirm } from 'primevue/useconfirm';
import Toast from 'primevue/toast';
import ConfirmDialog from 'primevue/confirmdialog';
import Dialog from 'primevue/dialog';

const props = defineProps({
    hasStokvel: Boolean,
    stokvelName: String,
    posts: Object,
    categories: Array,
    currentCategory: String,
});

const toast = useToast();
const confirm = useConfirm();
const showCreateModal = ref(false);
const showImageViewer = ref(false);
const viewerImages = ref([]);
const currentImageIndex = ref(0);
const expandedComments = ref({});

// Form data
const form = ref({
    title: '',
    description: '',
    category: 'Other',
    amount: null,
    purchase_date: new Date().toISOString().split('T')[0],
    images: [],
});

const imagePreviews = ref([]);
const newComment = ref({});

// Handle image selection
const handleImageSelect = (event) => {
    const files = Array.from(event.target.files);
    if (form.value.images.length + files.length > 5) {
        toast.add({
            severity: 'warn',
            summary: 'Too Many Images',
            detail: 'Maximum 5 images allowed',
            life: 3000
        });
        return;
    }

    files.forEach(file => {
        if (file.size > 2048000) {
            toast.add({
                severity: 'warn',
                summary: 'File Too Large',
                detail: `${file.name} exceeds 2MB`,
                life: 3000
            });
            return;
        }

        form.value.images.push(file);
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreviews.value.push(e.target.result);
        };
        reader.readAsDataURL(file);
    });
};

const removeImage = (index) => {
    form.value.images.splice(index, 1);
    imagePreviews.value.splice(index, 1);
};

const submitCreate = () => {
    const formData = new FormData();
    formData.append('title', form.value.title);
    formData.append('description', form.value.description);
    formData.append('category', form.value.category);
    if (form.value.amount) formData.append('amount', form.value.amount);
    formData.append('purchase_date', form.value.purchase_date);
    
    form.value.images.forEach((image, index) => {
        formData.append(`images[${index}]`, image);
    });

    router.post(route('activities.store'), formData, {
        onSuccess: () => {
            showCreateModal.value = false;
            form.value = {
                title: '',
                description: '',
                category: 'Other',
                amount: null,
                purchase_date: new Date().toISOString().split('T')[0],
                images: [],
            };
            imagePreviews.value = [];
            toast.add({
                severity: 'success',
                summary: 'Success',
                detail: 'Activity posted!',
                life: 3000
            });
        },
        onError: () => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to post activity',
                life: 3000
            });
        }
    });
};

const toggleLike = async (postId) => {
    try {
        const response = await axios.post(route('activities.like', postId));
        // Update the post in the list
        const post = props.posts.data.find(p => p.id === postId);
        if (post) {
            post.is_liked_by_user = response.data.is_liked;
            post.likes_count = response.data.likes_count;
        }
    } catch (error) {
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: 'Failed to like post',
            life: 3000
        });
    }
};

const addComment = async (postId) => {
    if (!newComment.value[postId] || !newComment.value[postId].trim()) return;

    try {
        const response = await axios.post(route('activities.comment', postId), {
            comment: newComment.value[postId]
        });

        const post = props.posts.data.find(p => p.id === postId);
        if (post) {
            post.comments.unshift(response.data.comment);
            post.comments_count = response.data.comments_count;
        }

        newComment.value[postId] = '';
        
        toast.add({
            severity: 'success',
            summary: 'Comment Added',
            detail: 'Your comment has been posted',
            life: 3000
        });
    } catch (error) {
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: 'Failed to add comment',
            life: 3000
        });
    }
};

const deletePost = (postId) => {
    confirm.require({
        message: 'Are you sure you want to delete this activity?',
        header: 'Delete Confirmation',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: () => {
            router.delete(route('activities.destroy', postId), {
                onSuccess: () => {
                    toast.add({
                        severity: 'success',
                        summary: 'Deleted',
                        detail: 'Activity deleted successfully',
                        life: 3000
                    });
                }
            });
        }
    });
};

const openImageViewer = (images, index) => {
    viewerImages.value = images;
    currentImageIndex.value = index;
    showImageViewer.value = true;
};

const nextImage = () => {
    currentImageIndex.value = (currentImageIndex.value + 1) % viewerImages.value.length;
};

const prevImage = () => {
    currentImageIndex.value = (currentImageIndex.value - 1 + viewerImages.value.length) % viewerImages.value.length;
};

const filterByCategory = (category) => {
    router.get(route('activities'), { category }, { preserveState: true });
};

const toggleComments = (postId) => {
    expandedComments.value[postId] = !expandedComments.value[postId];
};

const getCategoryColor = (category) => {
    const colors = {
        Clothing: 'bg-purple-100 text-purple-700',
        Food: 'bg-green-100 text-green-700',
        Books: 'bg-blue-100 text-blue-700',
        Stationery: 'bg-yellow-100 text-yellow-700',
        Equipment: 'bg-orange-100 text-orange-700',
        Furniture: 'bg-amber-100 text-amber-700',
        Electronics: 'bg-indigo-100 text-indigo-700',
        Other: 'bg-gray-100 text-gray-700',
    };
    return colors[category] || colors.Other;
};
</script>

<template>
    <AppLayout title="Activities Feed">
        <Toast />
        <ConfirmDialog />

        <!-- No Stokvel State -->
        <div v-if="!hasStokvel" class="text-center py-12 bg-white rounded-2xl border border-gray-100">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <Heart :size="24" class="text-gray-400" />
            </div>
            <h3 class="text-lg font-medium text-gray-900">No Stokvel Membership</h3>
            <p class="text-gray-500 text-sm mt-1">Join or create a Stokvel to view activities</p>
        </div>

        <div v-else class="space-y-6">
            <!-- Header -->
            <div class="bg-gradient-to-br from-pink-500 via-purple-500 to-indigo-500 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm mb-1">{{ stokvelName }}</p>
                        <h2 class="text-3xl font-bold">Activities Feed</h2>
                        <p class="text-purple-100 text-sm mt-1">Share your Stokvel purchases and activities</p>
                    </div>
                    <button 
                        @click="showCreateModal = true"
                        class="bg-white text-purple-600 px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all flex items-center gap-2 hover:scale-105 transform"
                    >
                        <Plus :size="20" />
                        Create Post
                    </button>
                </div>
            </div>

            <!-- Category Filter -->
            <div class="flex gap-2 overflow-x-auto pb-2">
                <button
                    v-for="category in categories"
                    :key="category"
                    @click="filterByCategory(category)"
                    :class="[
                        'px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all',
                        currentCategory === category
                            ? 'bg-purple-600 text-white shadow-lg'
                            : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-200'
                    ]"
                >
                    {{ category }}
                </button>
            </div>

            <!-- Empty State -->
            <div v-if="posts.data.length === 0" class="text-center py-12 bg-white rounded-2xl border border-gray-100">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <MessageCircle :size="24" class="text-gray-400" />
                </div>
                <h3 class="text-lg font-medium text-gray-900">No activities yet</h3>
                <p class="text-gray-500 text-sm mt-1">Be the first to share your Stokvel activity!</p>
                <button 
                    @click="showCreateModal = true"
                    class="mt-4 text-purple-600 font-medium hover:text-purple-700 text-sm"
                >
                    Create a post
                </button>
            </div>

            <!-- Posts Grid -->
            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div v-for="post in posts.data" :key="post.id" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <!-- Post Header -->
                    <div class="p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                                {{ post.user.name.charAt(0) }}
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ post.user.name }}</h4>
                                <p class="text-xs text-gray-500">{{ new Date(post.created_at).toLocaleDateString() }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span :class="['px-3 py-1 rounded-full text-xs font-medium', getCategoryColor(post.category)]">
                                {{ post.category }}
                            </span>
                            <button 
                                v-if="post.user_id === $page.props.auth.user.id"
                                @click="deletePost(post.id)"
                                class="text-gray-400 hover:text-red-600 transition-colors"
                            >
                                <Trash2 :size="18" />
                            </button>
                        </div>
                    </div>

                    <!-- Images Grid -->
                    <div v-if="post.images.length > 0" class="relative">
                        <div :class="[
                            'grid gap-1',
                            post.images.length === 1 ? 'grid-cols-1' : '',
                            post.images.length === 2 ? 'grid-cols-2' : '',
                            post.images.length >= 3 ? 'grid-cols-2' : ''
                        ]">
                            <div 
                                v-for="(image, index) in post.images.slice(0, 4)" 
                                :key="image.id"
                                @click="openImageViewer(post.images.map(img => img.image_url), index)"
                                :class="[
                                    'relative cursor-pointer overflow-hidden',
                                    post.images.length === 1 ? 'aspect-[4/3]' : 'aspect-square',
                                    post.images.length === 3 && index === 0 ? 'col-span-2' : ''
                                ]"
                            >
                                <img 
                                    :src="image.image_url" 
                                    :alt="`Image ${index + 1}`"
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                                />
                                <div v-if="index === 3 && post.images.length > 4" class="absolute inset-0 bg-black/60 flex items-center justify-center text-white text-2xl font-bold">
                                    +{{ post.images.length - 4 }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Post Content -->
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-900 mb-1">{{ post.title }}</h3>
                        <p v-if="post.description" class="text-gray-600 text-sm mb-2">{{ post.description }}</p>
                        <p v-if="post.formatted_amount" class="text-purple-600 font-semibold">{{ post.formatted_amount }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="px-4 py-3 border-t border-gray-100 flex items-center gap-4">
                        <button 
                            @click="toggleLike(post.id)"
                            :class="[
                                'flex items-center gap-2 transition-all',
                                post.is_liked_by_user ? 'text-red-500' : 'text-gray-500 hover:text-red-500'
                            ]"
                        >
                            <Heart :size="20" :fill="post.is_liked_by_user ? 'currentColor' : 'none'" />
                            <span class="text-sm font-medium">{{ post.likes_count }}</span>
                        </button>
                        <button 
                            @click="toggleComments(post.id)"
                            class="flex items-center gap-2 text-gray-500 hover:text-blue-500 transition-colors"
                        >
                            <MessageCircle :size="20" />
                            <span class="text-sm font-medium">{{ post.comments_count }}</span>
                        </button>
                    </div>

                    <!-- Comments Section -->
                    <div v-if="expandedComments[post.id]" class="px-4 pb-4 border-t border-gray-100">
                        <div class="space-y-3 mt-3 max-h-60 overflow-y-auto">
                            <div v-for="comment in post.comments" :key="comment.id" class="flex gap-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                    {{ comment.user.name.charAt(0) }}
                                </div>
                                <div class="flex-1 bg-gray-50 rounded-lg p-2">
                                    <p class="font-semibold text-sm text-gray-900">{{ comment.user.name }}</p>
                                    <p class="text-sm text-gray-700">{{ comment.comment }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ comment.time_ago }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2 mt-3">
                            <input
                                v-model="newComment[post.id]"
                                @keyup.enter="addComment(post.id)"
                                type="text"
                                placeholder="Add a comment..."
                                class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                            />
                            <button 
                                @click="addComment(post.id)"
                                class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors"
                            >
                                Post
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Post Modal -->
        <Dialog v-model:visible="showCreateModal" modal header="Create Activity Post" :style="{ width: '600px' }">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                    <input
                        v-model="form.title"
                        type="text"
                        placeholder="e.g., New school uniforms"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        placeholder="Tell us about this purchase..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                    ></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                        <select
                            v-model="form.category"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >
                            <option v-for="cat in categories.filter(c => c !== 'All')" :key="cat" :value="cat">{{ cat }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                        <input
                            v-model="form.amount"
                            type="number"
                            step="0.01"
                            placeholder="0.00"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Images (Max 5)</label>
                    <div class="grid grid-cols-5 gap-2 mb-2">
                        <div v-for="(preview, index) in imagePreviews" :key="index" class="relative aspect-square">
                            <img :src="preview" class="w-full h-full object-cover rounded-lg" />
                            <button
                                @click="removeImage(index)"
                                class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600"
                            >
                                <X :size="14" />
                            </button>
                        </div>
                    </div>
                    <label class="flex items-center justify-center gap-2 w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-purple-500 transition-colors">
                        <Upload :size="20" class="text-gray-400" />
                        <span class="text-sm text-gray-600">Click to upload images</span>
                        <input
                            type="file"
                            multiple
                            accept="image/*"
                            @change="handleImageSelect"
                            class="hidden"
                        />
                    </label>
                </div>

                <div class="flex gap-2 justify-end pt-4">
                    <button
                        @click="showCreateModal = false"
                        class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitCreate"
                        :disabled="!form.title || !form.category"
                        class="px-6 py-2 bg-purple-600 text-white rounded-lg font-medium hover:bg-purple-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Post Activity
                    </button>
                </div>
            </div>
        </Dialog>

        <!-- Fullscreen Image Viewer -->
        <Dialog v-model:visible="showImageViewer" modal :closable="false" :style="{ width: '100vw', height: '100vh', maxWidth: '100vw' }" class="p-0">
            <div class="relative w-full h-screen bg-black flex items-center justify-center">
                <button
                    @click="showImageViewer = false"
                    class="absolute top-4 right-4 z-50 w-10 h-10 bg-white/10 backdrop-blur-sm text-white rounded-full flex items-center justify-center hover:bg-white/20 transition-colors"
                >
                    <X :size="24" />
                </button>

                <button
                    v-if="viewerImages.length > 1"
                    @click="prevImage"
                    class="absolute left-4 z-50 w-12 h-12 bg-white/10 backdrop-blur-sm text-white rounded-full flex items-center justify-center hover:bg-white/20 transition-colors"
                >
                    <ChevronLeft :size="24" />
                </button>

                <img
                    :src="viewerImages[currentImageIndex]"
                    class="max-w-full max-h-full object-contain"
                />

                <button
                    v-if="viewerImages.length > 1"
                    @click="nextImage"
                    class="absolute right-4 z-50 w-12 h-12 bg-white/10 backdrop-blur-sm text-white rounded-full flex items-center justify-center hover:bg-white/20 transition-colors"
                >
                    <ChevronRight :size="24" />
                </button>

                <div v-if="viewerImages.length > 1" class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-2">
                    <div
                        v-for="(img, index) in viewerImages"
                        :key="index"
                        :class="[
                            'w-2 h-2 rounded-full transition-all',
                            index === currentImageIndex ? 'bg-white w-8' : 'bg-white/50'
                        ]"
                    ></div>
                </div>
            </div>
        </Dialog>
    </AppLayout>
</template>
