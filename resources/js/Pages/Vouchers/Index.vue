<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Gift, Tag, Copy, Plus, Edit, Trash2, Filter, Star } from 'lucide-vue-next';
import Dialog from 'primevue/dialog';
import ConfirmDialog from 'primevue/confirmdialog';
import { useConfirm } from 'primevue/useconfirm';
import { useToast } from 'primevue/usetoast';
import Toast from 'primevue/toast';

const props = defineProps({
    vouchers: Array,
    myVouchers: Array,
    pointsBalance: Number,
    hasStokvel: Boolean,
    stokvelName: String,
    isLeader: Boolean,
    filters: Object,
});

const toast = useToast();
const confirm = useConfirm();
const activeTab = ref('available');
const showCreateModal = ref(false);
const showEditModal = ref(false);
const editingVoucher = ref(null);
const categoryFilter = ref(props.filters?.category || 'all');

const form = ref({
    title: '',
    description: '',
    points_required: '',
    value: '',
    category: 'Other',
    stock_quantity: '',
    expiry_date: '',
    image: null,
});

const imagePreview = ref(null);

const editForm = ref({
    title: '',
    description: '',
    points_required: '',
    value: '',
    category: '',
    stock_quantity: '',
    is_active: true,
});

const categories = ['All', 'Grocery', 'Electricity', 'Airtime', 'Fuel', 'Shopping', 'Other'];

const filteredVouchers = computed(() => {
    if (categoryFilter.value === 'all') return props.vouchers;
    return props.vouchers.filter(v => v.category === categoryFilter.value);
});

const applyFilter = () => {
    router.get(route('vouchers'), {
        category: categoryFilter.value,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const handleImageSelect = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.value.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const removeImage = () => {
    form.value.image = null;
    imagePreview.value = null;
};

const redeemVoucher = (voucher) => {
    if (!voucher.can_redeem) {
        toast.add({
            severity: 'error',
            summary: 'Cannot Redeem',
            detail: voucher.is_available ? 'You do not have enough points' : 'This voucher is no longer available',
            life: 3000
        });
        return;
    }

    confirm.require({
        message: `Redeem ${voucher.title} for ${voucher.points_required} points?`,
        header: 'Confirm Redemption',
        icon: 'pi pi-question-circle',
        accept: () => {
            router.post(route('vouchers.redeem', voucher.id), {}, {
                onSuccess: () => {
                    toast.add({
                        severity: 'success',
                        summary: 'Voucher Redeemed!',
                        detail: 'Check "My Vouchers" for your code',
                        life: 5000
                    });
                },
                onError: () => {
                    toast.add({
                        severity: 'error',
                        summary: 'Redemption Failed',
                        detail: 'Please try again',
                        life: 3000
                    });
                }
            });
        }
    });
};

const submitCreate = () => {
    const formData = new FormData();
    formData.append('title', form.value.title);
    formData.append('description', form.value.description);
    formData.append('points_required', form.value.points_required);
    formData.append('value', form.value.value);
    formData.append('category', form.value.category);
    if (form.value.stock_quantity) formData.append('stock_quantity', form.value.stock_quantity);
    if (form.value.expiry_date) formData.append('expiry_date', form.value.expiry_date);
    if (form.value.image) formData.append('image', form.value.image);

    router.post(route('vouchers.store'), formData, {
        onSuccess: () => {
            showCreateModal.value = false;
            resetForm();
            toast.add({
                severity: 'success',
                summary: 'Voucher Created',
                detail: 'New voucher is now available!',
                life: 3000
            });
        }
    });
};

const openEditModal = (voucher) => {
    editingVoucher.value = voucher;
    editForm.value = {
        title: voucher.title,
        description: voucher.description,
        points_required: voucher.points_required,
        value: voucher.value,
        category: voucher.category,
        stock_quantity: voucher.stock_quantity,
        is_active: voucher.is_available,
    };
    showEditModal.value = true;
};

const submitEdit = () => {
    router.put(route('vouchers.update', editingVoucher.value.id), editForm.value, {
        onSuccess: () => {
            showEditModal.value = false;
            toast.add({
                severity: 'success',
                summary: 'Voucher Updated',
                life: 3000
            });
        }
    });
};

const deleteVoucher = (voucher) => {
    confirm.require({
        message: `Delete ${voucher.title}?`,
        header: 'Delete Voucher',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: () => {
            router.delete(route('vouchers.destroy', voucher.id));
        }
    });
};

const copyCode = (code) => {
    navigator.clipboard.writeText(code);
    toast.add({
        severity: 'success',
        summary: 'Code Copied!',
        detail: code,
        life: 2000
    });
};

const resetForm = () => {
    form.value = {
        title: '',
        description: '',
        points_required: '',
        value: '',
        category: 'Other',
        stock_quantity: '',
        expiry_date: '',
        image: null,
    };
    imagePreview.value = null;
};
</script>

<template>
    <AppLayout title="Vouchers">
        <Toast />
        <ConfirmDialog />

        <!-- No Stokvel State -->
        <div v-if="!hasStokvel" class="text-center py-12 bg-white rounded-2xl border border-gray-100">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <Gift :size="24" class="text-gray-400" />
            </div>
            <h3 class="text-lg font-medium text-gray-900">No Stokvel Membership</h3>
            <p class="text-gray-500 text-sm mt-1">Join or create a Stokvel to access vouchers</p>
        </div>

        <div v-else class="space-y-6">
            <!-- Header & Points -->
            <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-purple-100 text-sm mb-1">{{ stokvelName }}</p>
                        <h2 class="text-3xl font-bold">{{ pointsBalance.toLocaleString() }} Points</h2>
                        <p class="text-purple-100 text-xs mt-1">Available Balance</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                        <Gift :size="24" />
                    </div>
                </div>
                <button 
                    v-if="isLeader"
                    @click="showCreateModal = true"
                    class="w-full bg-white text-purple-600 py-3 rounded-xl font-semibold shadow-sm hover:bg-purple-50 transition-colors flex items-center justify-center gap-2"
                >
                    <Plus :size="20" />
                    Create Voucher
                </button>
            </div>

            <!-- Tabs -->
            <div class="flex gap-2 border-b border-gray-200 overflow-x-auto pb-2 no-scrollbar">
                <button 
                    @click="activeTab = 'available'"
                    :class="['px-4 py-2 font-medium transition-colors', activeTab === 'available' ? 'text-purple-600 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-700']"
                >
                    Available Vouchers
                </button>
                <button 
                    @click="activeTab = 'my-vouchers'"
                    :class="['px-4 py-2 font-medium transition-colors', activeTab === 'my-vouchers' ? 'text-purple-600 border-b-2 border-purple-600' : 'text-gray-500 hover:text-gray-700']"
                >
                    My Vouchers ({{ myVouchers.length }})
                </button>
            </div>

            <!-- Available Vouchers Tab -->
            <div v-if="activeTab === 'available'">
                <!-- Category Filter -->
                <div class="flex gap-2 overflow-x-auto pb-2">
                    <button 
                        v-for="category in categories" 
                        :key="category"
                        @click="categoryFilter = category.toLowerCase(); applyFilter()"
                        :class="['px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors', categoryFilter === category.toLowerCase() ? 'bg-purple-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
                    >
                        {{ category }}
                    </button>
                </div>

                <!-- Vouchers Grid -->
                <div v-if="filteredVouchers.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="voucher in filteredVouchers" :key="voucher.id" class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 flex flex-col">
                        <div class="h-32 bg-gradient-to-br from-purple-400 to-pink-500 relative">
                            <img v-if="voucher.image_url" :src="voucher.image_url" :alt="voucher.title" class="w-full h-full object-cover">
                            <div class="absolute top-2 right-2 bg-black/50 backdrop-blur-sm text-white text-xs px-3 py-1 rounded-full font-medium flex items-center gap-1">
                                <Star :size="12" fill="currentColor" />
                                {{ voucher.points_required }} pts
                            </div>
                            <div :class="['absolute top-2 left-2 text-white text-xs px-2 py-1 rounded-full font-medium', voucher.category_color]">
                                {{ voucher.category }}
                            </div>
                        </div>
                        <div class="p-4 flex-1 flex flex-col">
                            <h4 class="font-bold text-gray-900 mb-1">{{ voucher.title }}</h4>
                            <p class="text-xs text-gray-500 mb-2">{{ voucher.formatted_value }} value</p>
                            <p class="text-xs text-gray-600 mb-3 line-clamp-2 flex-1">{{ voucher.description }}</p>
                            
                            <div v-if="voucher.stock_quantity !== null" class="text-xs text-gray-500 mb-2">
                                Stock: {{ voucher.stock_quantity }}
                            </div>

                            <div class="flex gap-2">
                                <button 
                                    @click="redeemVoucher(voucher)"
                                    :disabled="!voucher.can_redeem"
                                    :class="['flex-1 py-2 rounded-lg text-sm font-semibold transition-colors', voucher.can_redeem ? 'bg-purple-600 text-white hover:bg-purple-700' : 'bg-gray-100 text-gray-400 cursor-not-allowed']"
                                >
                                    {{ voucher.can_redeem ? 'Redeem' : (voucher.is_available ? 'Not Enough Points' : 'Unavailable') }}
                                </button>
                                <button 
                                    v-if="isLeader"
                                    @click="openEditModal(voucher)"
                                    class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                >
                                    <Edit :size="18" />
                                </button>
                                <button 
                                    v-if="isLeader"
                                    @click="deleteVoucher(voucher)"
                                    class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                >
                                    <Trash2 :size="18" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="text-center py-12 bg-white rounded-2xl border border-gray-100">
                    <Gift :size="48" class="mx-auto mb-3 text-gray-300" />
                    <p class="text-gray-500">No vouchers available</p>
                </div>
            </div>

            <!-- My Vouchers Tab -->
            <div v-if="activeTab === 'my-vouchers'">
                <div v-if="myVouchers.length > 0" class="space-y-3">
                    <div v-for="voucher in myVouchers" :key="voucher.id" class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4 flex-1">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600">
                                    <Tag :size="24" />
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900">{{ voucher.title }}</h4>
                                    <p class="text-xs text-gray-500">Redeemed {{ voucher.redeemed_at }} • Expires {{ voucher.expiry }}</p>
                                    <span :class="['text-xs px-2 py-0.5 rounded-full font-medium mt-1 inline-block', voucher.status_color]">
                                        {{ voucher.status }}
                                    </span>
                                </div>
                            </div>
                            <button 
                                @click="copyCode(voucher.voucher_code)"
                                class="flex items-center gap-2 px-3 py-2 bg-gray-50 hover:bg-gray-100 rounded-lg text-sm font-mono font-medium text-gray-700 transition-colors"
                            >
                                {{ voucher.voucher_code }}
                                <Copy :size="14" />
                            </button>
                        </div>
                    </div>
                </div>
                <div v-else class="text-center py-12 bg-white rounded-2xl border border-gray-100">
                    <Tag :size="48" class="mx-auto mb-3 text-gray-300" />
                    <p class="text-gray-500">No redeemed vouchers yet</p>
                    <button @click="activeTab = 'available'" class="mt-4 px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700">
                        Browse Vouchers
                    </button>
                </div>
            </div>
        </div>

        <!-- Create Voucher Modal -->
        <Dialog 
            v-model:visible="showCreateModal" 
            modal 
            header="Create Voucher" 
            :style="{ width: '90vw', maxWidth: '600px' }"
        >
            <form @submit.prevent="submitCreate" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input v-model="form.title" type="text" class="w-full rounded-xl border-gray-300" required>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea v-model="form.description" rows="3" class="w-full rounded-xl border-gray-300" required></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Points Required</label>
                        <input v-model="form.points_required" type="number" class="w-full rounded-xl border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Value (R)</label>
                        <input v-model="form.value" type="number" step="0.01" class="w-full rounded-xl border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select v-model="form.category" class="w-full rounded-xl border-gray-300" required>
                            <option value="Grocery">Grocery</option>
                            <option value="Electricity">Electricity</option>
                            <option value="Airtime">Airtime</option>
                            <option value="Fuel">Fuel</option>
                            <option value="Shopping">Shopping</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock (Optional)</label>
                        <input v-model="form.stock_quantity" type="number" class="w-full rounded-xl border-gray-300">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Voucher Image</label>
                        
                        <!-- Image Preview -->
                        <div v-if="imagePreview" class="mb-3 relative">
                            <img :src="imagePreview" alt="Preview" class="w-full h-48 object-cover rounded-xl">
                            <button 
                                type="button"
                                @click="removeImage"
                                class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Upload Button -->
                        <div v-else class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-purple-400 transition-colors cursor-pointer" @click="$refs.imageInput.click()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-sm text-gray-600">Click to upload image</p>
                            <p class="text-xs text-gray-400 mt-1">PNG, JPG, GIF up to 2MB</p>
                        </div>
                        <input 
                            ref="imageInput"
                            type="file" 
                            accept="image/*"
                            @change="handleImageSelect"
                            class="hidden"
                        >
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-xl font-medium hover:bg-purple-700">Create Voucher</button>
                </div>
            </form>
        </Dialog>

        <!-- Edit Voucher Modal -->
        <Dialog 
            v-model:visible="showEditModal" 
            modal 
            header="Edit Voucher" 
            :style="{ width: '90vw', maxWidth: '600px' }"
        >
            <form @submit.prevent="submitEdit" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input v-model="editForm.title" type="text" class="w-full rounded-xl border-gray-300" required>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea v-model="editForm.description" rows="3" class="w-full rounded-xl border-gray-300" required></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Points Required</label>
                        <input v-model="editForm.points_required" type="number" class="w-full rounded-xl border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Value (R)</label>
                        <input v-model="editForm.value" type="number" step="0.01" class="w-full rounded-xl border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select v-model="editForm.category" class="w-full rounded-xl border-gray-300" required>
                            <option value="Grocery">Grocery</option>
                            <option value="Electricity">Electricity</option>
                            <option value="Airtime">Airtime</option>
                            <option value="Fuel">Fuel</option>
                            <option value="Shopping">Shopping</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                        <input v-model="editForm.stock_quantity" type="number" class="w-full rounded-xl border-gray-300">
                    </div>
                    <div class="col-span-2">
                        <label class="flex items-center gap-2">
                            <input v-model="editForm.is_active" type="checkbox" class="rounded border-gray-300">
                            <span class="text-sm font-medium text-gray-700">Active</span>
                        </label>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" @click="showEditModal = false" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700">Update Voucher</button>
                </div>
            </form>
        </Dialog>
    </AppLayout>
</template>
