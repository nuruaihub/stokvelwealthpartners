<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Wallet, Plus, Search, User, Calendar, Edit, Trash2, TrendingUp, DollarSign } from 'lucide-vue-next';
import Dialog from 'primevue/dialog';
import ConfirmDialog from 'primevue/confirmdialog';
import { useConfirm } from 'primevue/useconfirm';
import { useToast } from 'primevue/usetoast';
import Toast from 'primevue/toast';

const props = defineProps({
    contributions: {
        type: Array,
        default: () => []
    },
    totalContributions: {
        type: Number,
        default: 0
    },
    members: {
        type: Array,
        default: () => []
    },
    hasStokvel: {
        type: Boolean,
        default: false
    },
    stokvelName: String,
    isLeader: {
        type: Boolean,
        default: false
    },
    userStats: Object,
    monthlyBreakdown: {
        type: Array,
        default: () => []
    }
});

const toast = useToast();
const confirm = useConfirm();
const showRecordModal = ref(false);
const showEditModal = ref(false);
const searchQuery = ref('');
const selectedMonth = ref('all');
const editingContribution = ref(null);

const form = ref({
    member_id: '',
    amount: '',
    date: new Date().toISOString().split('T')[0],
    notes: '',
});

const editForm = ref({
    amount: '',
    date: '',
    status: '',
    notes: '',
});

const filteredContributions = computed(() => {
    let filtered = props.contributions;
    
    // Filter by search query
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        filtered = filtered.filter(c => 
            c.member.toLowerCase().includes(query) ||
            (c.type && c.type.toLowerCase().includes(query))
        );
    }
    
    // Filter by month
    if (selectedMonth.value !== 'all') {
        filtered = filtered.filter(c => c.month_year === selectedMonth.value);
    }
    
    return filtered;
});

const uniqueMonths = computed(() => {
    const months = [...new Set(props.contributions.map(c => c.month_year))];
    return months.sort().reverse();
});

const submitContribution = () => {
    router.post(route('contributions.store'), form.value, {
        onSuccess: () => {
            showRecordModal.value = false;
            resetForm();
            toast.add({
                severity: 'success',
                summary: 'Contribution Recorded',
                detail: 'The contribution has been successfully recorded!',
                life: 3000
            });
        },
        onError: () => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to record contribution. Please try again.',
                life: 3000
            });
        }
    });
};

const openEditModal = (contribution) => {
    editingContribution.value = contribution;
    editForm.value = {
        amount: contribution.amount,
        date: contribution.contribution_date,
        status: contribution.status,
        notes: contribution.type,
    };
    showEditModal.value = true;
};

const submitEdit = () => {
    router.put(route('contributions.update', editingContribution.value.id), editForm.value, {
        onSuccess: () => {
            showEditModal.value = false;
            editingContribution.value = null;
            toast.add({
                severity: 'success',
                summary: 'Contribution Updated',
                detail: 'The contribution has been successfully updated!',
                life: 3000
            });
        },
        onError: () => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to update contribution. Please try again.',
                life: 3000
            });
        }
    });
};

const deleteContribution = (contribution) => {
    confirm.require({
        message: `Are you sure you want to delete this contribution of ${contribution.formatted_amount}?`,
        header: 'Delete Contribution',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: () => {
            router.delete(route('contributions.destroy', contribution.id), {
                onSuccess: () => {
                    toast.add({
                        severity: 'success',
                        summary: 'Contribution Deleted',
                        detail: 'The contribution has been deleted.',
                        life: 3000
                    });
                }
            });
        }
    });
};

const resetForm = () => {
    form.value = {
        member_id: '',
        amount: '',
        date: new Date().toISOString().split('T')[0],
        notes: '',
    };
};
</script>

<template>
    <AppLayout title="Contributions">
        <Toast />
        <ConfirmDialog />
        
        <!-- No Stokvel State -->
        <div v-if="!hasStokvel" class="text-center py-12 bg-white rounded-2xl border border-gray-100">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <Wallet :size="24" class="text-gray-400" />
            </div>
            <h3 class="text-lg font-medium text-gray-900">No Stokvel Membership</h3>
            <p class="text-gray-500 text-sm mt-1">Join or create a Stokvel to manage contributions</p>
        </div>

        <div v-else class="space-y-6">
            <!-- Header & Stats -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="text-emerald-100 text-sm mb-1">{{ stokvelName }}</p>
                        <h2 class="text-3xl font-bold">R {{ totalContributions.toLocaleString() }}</h2>
                        <p class="text-emerald-100 text-xs mt-1">Total Contributions</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                        <Wallet :size="24" />
                    </div>
                </div>
                <button 
                    v-if="isLeader"
                    @click="showRecordModal = true"
                    class="w-full bg-white text-emerald-600 py-3 rounded-xl font-semibold shadow-sm hover:bg-emerald-50 transition-colors flex items-center justify-center gap-2"
                >
                    <Plus :size="20" />
                    Record Contribution
                </button>
            </div>

            <!-- User Stats Card -->
            <div v-if="userStats" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl p-4 border border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <DollarSign :size="20" class="text-emerald-600" />
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Your Total</p>
                            <p class="text-lg font-bold text-gray-900">R {{ userStats.total.toLocaleString() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-4 border border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <TrendingUp :size="20" class="text-blue-600" />
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Contributions</p>
                            <p class="text-lg font-bold text-gray-900">{{ userStats.count }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-4 border border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <Calendar :size="20" class="text-purple-600" />
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Last Contribution</p>
                            <p class="text-sm font-semibold text-gray-900">{{ userStats.last_contribution }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="relative flex-1">
                    <Search :size="20" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                    <input 
                        v-model="searchQuery"
                        type="text" 
                        placeholder="Search by member name..." 
                        class="w-full pl-10 pr-4 py-3 bg-white border-none rounded-xl shadow-sm focus:ring-2 focus:ring-emerald-500/20 text-gray-900 placeholder-gray-400"
                    >
                </div>
                <select 
                    v-model="selectedMonth"
                    class="px-4 py-3 bg-white border-none rounded-xl shadow-sm focus:ring-2 focus:ring-emerald-500/20 text-gray-900"
                >
                    <option value="all">All Months</option>
                    <option v-for="month in uniqueMonths" :key="month" :value="month">{{ month }}</option>
                </select>
            </div>

            <!-- Contributions List -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div v-if="filteredContributions.length > 0" class="divide-y divide-gray-100">
                    <div v-for="contribution in filteredContributions" :key="contribution.id" class="p-5 hover:bg-gray-50 transition-colors">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 sm:gap-0">
                            <div class="flex items-center gap-4 w-full sm:flex-1">
                                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 flex-shrink-0">
                                    <User :size="20" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-gray-900 truncate">{{ contribution.member }}</h4>
                                    <p class="text-sm text-gray-500 flex items-center gap-2">
                                        <Calendar :size="14" />
                                        {{ contribution.date }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">{{ contribution.type }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between w-full sm:w-auto gap-3 mt-2 sm:mt-0">
                                <div class="text-right">
                                    <p class="font-bold text-emerald-600 text-lg">{{ contribution.formatted_amount }}</p>
                                    <span :class="['text-xs px-2 py-1 rounded-full font-medium', contribution.status_color]">
                                        {{ contribution.status }}
                                    </span>
                                </div>
                                <div v-if="isLeader" class="flex gap-2">
                                    <button 
                                        @click="openEditModal(contribution)"
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="Edit"
                                    >
                                        <Edit :size="18" />
                                    </button>
                                    <button 
                                        @click="deleteContribution(contribution)"
                                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Delete"
                                    >
                                        <Trash2 :size="18" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="py-12 text-center text-gray-500">
                    <Wallet :size="48" class="mx-auto mb-3 text-gray-300" />
                    <p>No contributions found</p>
                </div>
            </div>
        </div>

        <!-- Record Contribution Modal -->
        <Dialog 
            v-model:visible="showRecordModal" 
            modal 
            header="Record Contribution" 
            :style="{ width: '90vw', maxWidth: '500px' }"
            :pt="{
                root: { class: 'bg-white rounded-2xl shadow-xl border-none' },
                header: { class: 'p-6 border-b border-gray-100' },
                title: { class: 'text-xl font-bold text-gray-900' },
                content: { class: 'p-6' }
            }"
        >
            <form @submit.prevent="submitContribution" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Member</label>
                    <select 
                        v-model="form.member_id"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        required
                    >
                        <option value="" disabled>Select a member</option>
                        <option v-for="member in members" :key="member.id" :value="member.id">
                            {{ member.name }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Amount (R)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">R</span>
                        <input 
                            v-model="form.amount"
                            type="number" 
                            step="0.01"
                            class="w-full pl-8 rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                            placeholder="0.00"
                            required
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input 
                        v-model="form.date"
                        type="date" 
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                    <textarea 
                        v-model="form.notes"
                        rows="3"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        placeholder="e.g., Monthly Contribution"
                    ></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button 
                        type="button" 
                        @click="showRecordModal = false"
                        class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-xl transition-colors"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        class="px-6 py-2 bg-emerald-600 text-white rounded-xl font-medium hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-200"
                    >
                        Record Contribution
                    </button>
                </div>
            </form>
        </Dialog>

        <!-- Edit Contribution Modal -->
        <Dialog 
            v-model:visible="showEditModal" 
            modal 
            header="Edit Contribution" 
            :style="{ width: '90vw', maxWidth: '500px' }"
            :pt="{
                root: { class: 'bg-white rounded-2xl shadow-xl border-none' },
                header: { class: 'p-6 border-b border-gray-100' },
                title: { class: 'text-xl font-bold text-gray-900' },
                content: { class: 'p-6' }
            }"
        >
            <form @submit.prevent="submitEdit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Amount (R)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">R</span>
                        <input 
                            v-model="editForm.amount"
                            type="number" 
                            step="0.01"
                            class="w-full pl-8 rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                            required
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input 
                        v-model="editForm.date"
                        type="date" 
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select 
                        v-model="editForm.status"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        required
                    >
                        <option value="Paid">Paid</option>
                        <option value="Pending">Pending</option>
                        <option value="Late">Late</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea 
                        v-model="editForm.notes"
                        rows="3"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                    ></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button 
                        type="button" 
                        @click="showEditModal = false"
                        class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-xl transition-colors"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 transition-colors shadow-sm"
                    >
                        Update Contribution
                    </button>
                </div>
            </form>
        </Dialog>
    </AppLayout>
</template>
