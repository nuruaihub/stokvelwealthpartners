<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { CreditCard, Plus, DollarSign, TrendingUp, Search, Calendar, User } from 'lucide-vue-next';
import Dialog from 'primevue/dialog';
import TabView from 'primevue/tabview';
import TabPanel from 'primevue/tabpanel';
import { useToast } from 'primevue/usetoast';

const props = defineProps({
    activeLoans: {
        type: Array,
        default: () => []
    },
    loanHistory: {
        type: Array,
        default: () => []
    },
    totalActiveLoans: {
        type: Number,
        default: 0
    },
    members: {
        type: Array,
        default: () => []
    }
});

const toast = useToast();
const showRequestLoanModal = ref(false);
const showPaymentModal = ref(false);
const showDetailsModal = ref(false);
const selectedLoan = ref(null);
const searchQuery = ref('');
const activeTab = ref(0);

const loanForm = useForm({
    member_id: '',
    amount: '',
    purpose: '',
    duration_months: '',
});

const paymentForm = useForm({
    loan_id: null,
    amount: '',
});

// Computed filtered loans based on search
const allLoans = computed(() => [...props.activeLoans, ...props.loanHistory]);

const filteredLoans = computed(() => {
    let loans = allLoans.value;
    
    // Filter by tab
    if (activeTab.value === 1) {
        loans = props.activeLoans;
    } else if (activeTab.value === 2) {
        loans = props.loanHistory;
    }
    
    // Filter by search
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        loans = loans.filter(loan => 
            loan.member.toLowerCase().includes(query) ||
            loan.purpose.toLowerCase().includes(query)
        );
    }
    
    return loans;
});

const requestLoan = () => {
    loanForm.post(route('loans.store'), {
        onSuccess: () => {
            showRequestLoanModal.value = false;
            loanForm.reset();
            toast.add({
                severity: 'success',
                summary: 'Loan Recorded',
                detail: 'The loan has been successfully recorded!',
                life: 3000
            });
        },
        onError: () => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to record loan. Please try again.',
                life: 3000
            });
        }
    });
};

const openPaymentModal = (loan) => {
    selectedLoan.value = loan;
    paymentForm.loan_id = loan.id;
    paymentForm.amount = loan.monthly_payment;
    showPaymentModal.value = true;
};

const openDetailsModal = (loan) => {
    selectedLoan.value = loan;
    showDetailsModal.value = true;
};

const makePayment = () => {
    if (!selectedLoan.value) return;

    const currentPercentage = selectedLoan.value.repayment_percentage;
    const loanAmount = selectedLoan.value.amount;
    const paymentAmount = parseFloat(paymentForm.amount);
    const paidSoFar = (loanAmount * currentPercentage / 100);
    const newTotal = paidSoFar + paymentAmount;
    const newPercentage = Math.min(100, Math.round((newTotal / loanAmount) * 100));
    
    paymentForm.post(route('loans.payment'), {
        onSuccess: () => {
            showPaymentModal.value = false;
            
            // Show special message if loan is fully paid
            if (newPercentage >= 100) {
                toast.add({
                    severity: 'success',
                    summary: '🎉 Loan Fully Repaid!',
                    detail: `${selectedLoan.value.member} has fully repaid their loan!`,
                    life: 5000
                });
            } else {
                toast.add({
                    severity: 'success',
                    summary: 'Payment Recorded',
                    detail: `Payment recorded. Loan is now ${newPercentage}% repaid.`,
                    life: 3000
                });
            }
            
            paymentForm.reset();
            selectedLoan.value = null;
        },
        onError: () => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to record payment. Please try again.',
                life: 3000
            });
        }
    });
};

const getStatusColor = (status) => {
    if (!status) return 'text-gray-600 bg-gray-100';
    switch(status.toLowerCase()) {
        case 'active': return 'text-blue-600 bg-blue-100';
        case 'overdue': return 'text-red-600 bg-red-100';
        case 'paid': return 'text-green-600 bg-green-100';
        case 'repaid': return 'text-green-600 bg-green-100';
        default: return 'text-gray-600 bg-gray-100';
    }
};

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
};
</script>

<template>
    <AppLayout title="Loans">
        <div class="space-y-6">
            <!-- Header & Stats -->
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="text-blue-100 text-sm mb-1">Total Active Loans</p>
                        <h2 class="text-3xl font-bold">LSL {{ totalActiveLoans.toLocaleString() }}</h2>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                        <CreditCard :size="24" />
                    </div>
                </div>
                <button 
                    @click="showRequestLoanModal = true"
                    class="w-full bg-white text-blue-600 py-3 rounded-xl font-semibold shadow-sm hover:bg-blue-50 transition-colors flex items-center justify-center gap-2"
                >
                    <Plus :size="20" />
                    Record New Loan
                </button>
            </div>

            <!-- Search Bar -->
            <div class="relative">
                <Search :size="20" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                <input 
                    v-model="searchQuery"
                    type="text" 
                    placeholder="Search by member name or purpose..." 
                    class="w-full pl-10 pr-4 py-3 bg-white border-none rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500/20 text-gray-900 placeholder-gray-400"
                >
            </div>

            <!-- Loans Tabs -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <TabView v-model:activeIndex="activeTab">
                    <TabPanel header="All Loans">
                        <div v-if="filteredLoans.length > 0" class="space-y-4">
                            <div v-for="loan in filteredLoans" :key="loan.id" class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-lg">{{ loan.purpose }}</h4>
                                        <p class="text-sm text-gray-500 flex items-center gap-2 mt-1">
                                            <User :size="14" />
                                            {{ loan.member }}
                                        </p>
                                    </div>
                                    <span :class="`text-xs px-3 py-1 rounded-full font-bold ${getStatusColor(loan.status)}`">
                                        {{ loan.status }}
                                    </span>
                                </div>
                                
                                <!-- Progress Bar (only for active loans) -->
                                <div v-if="loan.status === 'Active'" class="mb-4">
                                    <div class="flex items-center justify-between text-sm mb-2">
                                        <span class="text-gray-500">Repayment Progress</span>
                                        <span class="font-bold text-emerald-600">{{ loan.repayment_percentage }}%</span>
                                    </div>
                                    <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
                                        <div 
                                            class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full transition-all duration-500"
                                            :style="`width: ${loan.repayment_percentage}%`"
                                        ></div>
                                    </div>
                                </div>

                                <!-- Loan Details Grid -->
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                                    <div class="bg-white rounded-xl p-3">
                                        <p class="text-xs text-gray-500 mb-1">Amount</p>
                                        <p class="font-bold text-gray-900">LSL {{ loan.amount }}</p>
                                    </div>
                                    <div v-if="loan.monthly_payment" class="bg-white rounded-xl p-3">
                                        <p class="text-xs text-gray-500 mb-1">Monthly</p>
                                        <p class="font-bold text-gray-900">LSL {{ loan.monthly_payment }}</p>
                                    </div>
                                    <div v-if="loan.status === 'Active'" class="bg-white rounded-xl p-3">
                                        <p class="text-xs text-gray-500 mb-1">Balance</p>
                                        <p class="font-bold text-red-600">LSL {{ (loan.amount * (100 - loan.repayment_percentage) / 100).toFixed(2) }}</p>
                                    </div>
                                    <div v-if="loan.date" class="bg-white rounded-xl p-3">
                                        <p class="text-xs text-gray-500 mb-1">Date</p>
                                        <p class="font-semibold text-gray-900 text-sm">{{ loan.date }}</p>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex gap-2">
                                    <button 
                                        v-if="loan.status === 'Active'"
                                        @click="openPaymentModal(loan)"
                                        class="flex-1 bg-emerald-600 text-white py-2.5 rounded-xl font-medium hover:bg-emerald-700 transition-colors flex items-center justify-center gap-2"
                                    >
                                        <DollarSign :size="18" />
                                        Record Payment
                                    </button>
                                    <button 
                                        @click="openDetailsModal(loan)"
                                        class="flex-1 border border-gray-200 rounded-xl text-gray-600 hover:bg-gray-50 transition-colors py-2.5 font-medium"
                                    >
                                        View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div v-else class="py-12 text-center text-gray-500">
                            <CreditCard :size="48" class="mx-auto mb-3 text-gray-300" />
                            <p>No loans found</p>
                        </div>
                    </TabPanel>

                    <TabPanel header="Active">
                        <div v-if="filteredLoans.length > 0" class="space-y-4">
                            <div v-for="loan in filteredLoans" :key="loan.id" class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                <!-- Same loan card content -->
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-lg">{{ loan.purpose }}</h4>
                                        <p class="text-sm text-gray-500 flex items-center gap-2 mt-1">
                                            <User :size="14" />
                                            {{ loan.member }}
                                        </p>
                                    </div>
                                    <span :class="`text-xs px-3 py-1 rounded-full font-bold ${getStatusColor(loan.status)}`">
                                        {{ loan.status }}
                                    </span>
                                </div>
                                <div class="mb-4">
                                    <div class="flex items-center justify-between text-sm mb-2">
                                        <span class="text-gray-500">Repayment Progress</span>
                                        <span class="font-bold text-emerald-600">{{ loan.repayment_percentage }}%</span>
                                    </div>
                                    <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
                                        <div 
                                            class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full transition-all duration-500"
                                            :style="`width: ${loan.repayment_percentage}%`"
                                        ></div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                                    <div class="bg-white rounded-xl p-3">
                                        <p class="text-xs text-gray-500 mb-1">Amount</p>
                                        <p class="font-bold text-gray-900">LSL {{ loan.amount }}</p>
                                    </div>
                                    <div class="bg-white rounded-xl p-3">
                                        <p class="text-xs text-gray-500 mb-1">Monthly</p>
                                        <p class="font-bold text-gray-900">LSL {{ loan.monthly_payment }}</p>
                                    </div>
                                    <div class="bg-white rounded-xl p-3">
                                        <p class="text-xs text-gray-500 mb-1">Balance</p>
                                        <p class="font-bold text-red-600">LSL {{ (loan.amount * (100 - loan.repayment_percentage) / 100).toFixed(2) }}</p>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <button 
                                        @click="openPaymentModal(loan)"
                                        class="flex-1 bg-emerald-600 text-white py-2.5 rounded-xl font-medium hover:bg-emerald-700 transition-colors flex items-center justify-center gap-2"
                                    >
                                        <DollarSign :size="18" />
                                        Record Payment
                                    </button>
                                    <button 
                                        @click="openDetailsModal(loan)"
                                        class="flex-1 border border-gray-200 rounded-xl text-gray-600 hover:bg-gray-50 transition-colors py-2.5 font-medium"
                                    >
                                        View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div v-else class="py-12 text-center text-gray-500">
                            <CreditCard :size="48" class="mx-auto mb-3 text-gray-300" />
                            <p>No active loans</p>
                        </div>
                    </TabPanel>

                    <TabPanel header="Repaid">
                        <div v-if="filteredLoans.length > 0" class="space-y-3">
                            <div v-for="loan in filteredLoans" :key="loan.id" class="bg-gray-50 rounded-xl p-4 border border-gray-100 hover:bg-gray-100 transition-colors cursor-pointer" @click="openDetailsModal(loan)">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <TrendingUp :size="18" class="text-green-600" />
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ loan.purpose }}</p>
                                            <p class="text-xs text-gray-500">{{ loan.member }} • {{ loan.date }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-gray-900">LSL {{ loan.amount }}</p>
                                        <span class="text-xs text-green-600 font-medium">Fully Repaid</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="py-12 text-center text-gray-500">
                            <TrendingUp :size="48" class="mx-auto mb-3 text-gray-300" />
                            <p>No repaid loans</p>
                        </div>
                    </TabPanel>
                </TabView>
            </div>
        </div>

        <!-- Request Loan Modal -->
        <Dialog 
            v-model:visible="showRequestLoanModal" 
            modal 
            header="Record New Loan" 
            :style="{ width: '90vw', maxWidth: '500px' }"
        >
            <form @submit.prevent="requestLoan" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Member</label>
                    <select 
                        v-model="loanForm.member_id"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        required
                    >
                        <option value="">Choose a member...</option>
                        <option v-for="member in members" :key="member.id" :value="member.id">
                            {{ member.name }} ({{ member.member_id }})
                        </option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Select the member receiving this loan</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Loan Amount (LSL)</label>
                    <input 
                        v-model="loanForm.amount"
                        type="number" 
                        step="0.01"
                        min="0"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        placeholder="5000.00"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purpose</label>
                    <input 
                        v-model="loanForm.purpose"
                        type="text" 
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        placeholder="e.g., Business Expansion, Emergency, Education"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Repayment Duration (Months)</label>
                    <input 
                        v-model="loanForm.duration_months"
                        type="number" 
                        min="1"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        placeholder="12"
                        required
                    >
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button 
                        type="button"
                        @click="showRequestLoanModal = false"
                        class="px-6 py-2.5 text-gray-600 font-medium hover:bg-gray-50 rounded-xl transition-colors"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        :disabled="loanForm.processing"
                        class="px-6 py-2.5 bg-emerald-600 text-white font-medium rounded-xl hover:bg-emerald-700 transition-colors disabled:opacity-50"
                    >
                        {{ loanForm.processing ? 'Recording...' : 'Record Loan' }}
                    </button>
                </div>
            </form>
        </Dialog>

        <!-- Make Payment Modal -->
        <Dialog 
            v-model:visible="showPaymentModal" 
            modal 
            header="Record Loan Payment" 
            :style="{ width: '90vw', maxWidth: '450px' }"
        >
            <div v-if="selectedLoan" class="space-y-4">
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <p class="text-sm text-gray-500 mb-1">Loan for {{ selectedLoan.member }}</p>
                    <p class="font-bold text-gray-900">{{ selectedLoan.purpose }}</p>
                    <div class="grid grid-cols-2 gap-4 mt-3">
                        <div>
                            <p class="text-xs text-gray-500">Outstanding</p>
                            <p class="font-semibold text-red-600">LSL {{ (selectedLoan.amount * (100 - selectedLoan.repayment_percentage) / 100).toFixed(2) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Monthly Payment</p>
                            <p class="font-semibold text-gray-900">LSL {{ selectedLoan.monthly_payment }}</p>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="makePayment" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Amount (LSL)</label>
                        <input 
                            v-model="paymentForm.amount"
                            type="number" 
                            step="0.01"
                            min="0"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20 text-lg font-semibold"
                            required
                        >
                        <p class="text-xs text-gray-500 mt-1">Suggested: LSL {{ selectedLoan.monthly_payment }}</p>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button 
                            type="button"
                            @click="showPaymentModal = false"
                            class="px-6 py-2.5 text-gray-600 font-medium hover:bg-gray-50 rounded-xl transition-colors"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            :disabled="paymentForm.processing"
                            class="px-6 py-2.5 bg-emerald-600 text-white font-medium rounded-xl hover:bg-emerald-700 transition-colors disabled:opacity-50 flex items-center gap-2"
                        >
                            <DollarSign :size="18" />
                            {{ paymentForm.processing ? 'Processing...' : 'Record Payment' }}
                        </button>
                    </div>
                </form>
            </div>
        </Dialog>

        <!-- Loan Details Modal -->
        <Dialog 
            v-model:visible="showDetailsModal" 
            modal 
            header="Loan Details" 
            :style="{ width: '90vw', maxWidth: '550px' }"
        >
            <div v-if="selectedLoan" class="space-y-4">
                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl p-6 text-white">
                    <h3 class="text-2xl font-bold mb-2">{{ selectedLoan.purpose }}</h3>
                    <p class="text-blue-100 flex items-center gap-2">
                        <User :size="16" />
                        {{ selectedLoan.member }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500 mb-1">Loan Amount</p>
                        <p class="text-2xl font-bold text-gray-900">LSL {{ selectedLoan.amount }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500 mb-1">Status</p>
                        <span :class="`inline-block px-3 py-1 rounded-full text-sm font-bold ${getStatusColor(selectedLoan.status)}`">
                            {{ selectedLoan.status }}
                        </span>
                    </div>
                </div>

                <div v-if="selectedLoan.status === 'Active'" class="bg-gray-50 rounded-xl p-4">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-sm font-medium text-gray-700">Repayment Progress</p>
                        <p class="text-lg font-bold text-emerald-600">{{ selectedLoan.repayment_percentage }}%</p>
                    </div>
                    <div class="h-4 bg-gray-200 rounded-full overflow-hidden">
                        <div 
                            class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full transition-all"
                            :style="`width: ${selectedLoan.repayment_percentage}%`"
                        ></div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                        <div>
                            <p class="text-xs text-gray-500">Paid</p>
                            <p class="font-semibold text-gray-900">LSL {{ (selectedLoan.amount * selectedLoan.repayment_percentage / 100).toFixed(2) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Outstanding</p>
                            <p class="font-semibold text-red-600">LSL {{ (selectedLoan.amount * (100 - selectedLoan.repayment_percentage) / 100).toFixed(2) }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div v-if="selectedLoan.monthly_payment" class="bg-gray-50 rounded-xl p-4">
                        <p class="text-xs text-gray-500 mb-1">Monthly Payment</p>
                        <p class="text-lg font-bold text-gray-900">LSL {{ selectedLoan.monthly_payment }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-xs text-gray-500 mb-1">Loan Date</p>
                        <p class="text-lg font-semibold text-gray-900">{{ selectedLoan.loan_date || selectedLoan.date }}</p>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button 
                        @click="showDetailsModal = false"
                        class="px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-300 transition-colors"
                    >
                        Close
                    </button>
                </div>
            </div>
        </Dialog>
    </AppLayout>
</template>
