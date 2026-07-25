<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { 
    ArrowLeft, 
    User as UserIcon, 
    Mail, 
    Phone, 
    MapPin,
    Calendar,
    TrendingUp,
    DollarSign,
    CreditCard,
    UserCheck,
    CheckCircle2,
    XCircle,
    Clock,
    Target
} from 'lucide-vue-next';
import TabView from 'primevue/tabview';
import TabPanel from 'primevue/tabpanel';
import { Line } from 'vue-chartjs';
import { Chart as ChartJS, CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend, ArcElement } from 'chart.js';

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend, ArcElement);

const props = defineProps({
    member: Object,
    contributionHistory: Array,
    loans: Array,
    attendance: Array
});

const activeTab = ref(0);

// Chart data for contributions
const contributionsChartData = computed(() => ({
    labels: props.contributionHistory.map(c => c.month),
    datasets: [{
        label: 'Contributions',
        data: props.contributionHistory.map(c => c.amount),
        borderColor: '#10b981',
        backgroundColor: 'rgba(16, 185, 129, 0.1)',
        fill: true,
        tension: 0.4
    }]
}));

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                callback: function(value) {
                    return 'LSL ' + value;
                }
            }
        }
    }
};

const getRoleColor = (role) => {
    switch(role.toLowerCase()) {
        case 'chairperson': return 'bg-purple-100 text-purple-700';
        case 'treasurer': return 'bg-blue-100 text-blue-700';
        case 'secretary': return 'bg-pink-100 text-pink-700';
        default: return 'bg-gray-100 text-gray-700';
    }
};

const getStatusColor = (status) => {
    switch(status.toLowerCase()) {
        case 'active': return 'bg-green-100 text-green-700';
        case 'inactive': return 'bg-gray-100 text-gray-700';
        default: return 'bg-gray-100 text-gray-700';
    }
};
</script>

<template>
    <AppLayout title="Member Profile">
        <div class="space-y-6">
            <!-- Back Button -->
            <Link :href="route('members')" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                <ArrowLeft :size="20" />
                <span class="font-medium">Back to Members</span>
            </Link>

            <!-- Header Card -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <!-- Avatar -->
                    <div class="w-24 h-24 rounded-2xl bg-white/20 backdrop-blur-sm border-2 border-white/30 overflow-hidden">
                        <img :src="member.avatar_url" :alt="member.name" class="w-full h-full object-cover">
                    </div>

                    <!-- Info -->
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h1 class="text-2xl font-bold">{{ member.name }}</h1>
                            <span :class="['px-3 py-1 rounded-full text-xs font-bold', getStatusColor(member.status)]">
                                {{ member.status }}
                            </span>
                        </div>
                        <div class="flex flex-wrap gap-4 text-emerald-100">
                            <div class="flex items-center gap-2">
                                <UserIcon :size="16" />
                                <span class="text-sm font-medium">{{ member.member_id }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span :class="['px-2 py-0.5 rounded-full text-xs font-bold', getRoleColor(member.role)]">
                                    {{ member.role }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <Calendar :size="16" />
                                <span class="text-sm">Joined {{ member.joined_date }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="w-12 h-12 mx-auto bg-white/20 rounded-xl flex items-center justify-center mb-2">
                                <DollarSign :size="20" />
                            </div>
                            <p class="text-2xl font-bold">LSL {{ member.total_contributions }}</p>
                            <p class="text-xs text-emerald-100">Total</p>
                        </div>
                        <div class="text-center">
                            <div class="w-12 h-12 mx-auto bg-white/20 rounded-xl flex items-center justify-center mb-2">
                                <CreditCard :size="20" />
                            </div>
                            <p class="text-2xl font-bold">{{ member.active_loans }}</p>
                            <p class="text-xs text-emerald-100">Loans</p>
                        </div>
                        <div class="text-center">
                            <div class="w-12 h-12 mx-auto bg-white/20 rounded-xl flex items-center justify-center mb-2">
                                <UserCheck :size="20" />
                            </div>
                            <p class="text-2xl font-bold">{{ member.attendance_rate }}%</p>
                            <p class="text-xs text-emerald-100">Attendance</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs Content -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <TabView v-model:activeIndex="activeTab">
                    <!-- Overview Tab -->
                    <TabPanel header="Overview">
                        <div class="p-6 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Contact Information -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">Contact Information</h3>
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                                            <Phone :size="18" class="text-gray-400" />
                                            <div>
                                                <p class="text-xs text-gray-500">Phone</p>
                                                <p class="text-sm font-medium text-gray-900">{{ member.phone }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                                            <Mail :size="18" class="text-gray-400" />
                                            <div>
                                                <p class="text-xs text-gray-500">Email</p>
                                                <p class="text-sm font-medium text-gray-900">{{ member.email }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                                            <MapPin :size="18" class="text-gray-400 mt-0.5" />
                                            <div>
                                                <p class="text-xs text-gray-500">Address</p>
                                                <p class="text-sm font-medium text-gray-900">{{ member.address }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Emergency Contact & Other Info -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-4">Emergency Contact</h3>
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-3 p-3 bg-red-50 rounded-xl border border-red-100">
                                            <UserIcon :size="18" class="text-red-600" />
                                            <div>
                                                <p class="text-xs text-red-600 font-medium">Contact Person</p>
                                                <p class="text-sm font-medium text-gray-900">{{ member.emergency_contact.name }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3 p-3 bg-red-50 rounded-xl border border-red-100">
                                            <Phone :size="18" class="text-red-600" />
                                            <div>
                                                <p class="text-xs text-red-600 font-medium">Phone Number</p>
                                                <p class="text-sm font-medium text-gray-900">{{ member.emergency_contact.phone }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <h3 class="text-lg font-bold text-gray-900 mb-4 mt-6">Stokvel Details</h3>
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-3 p-3 bg-emerald-50 rounded-xl border border-emerald-100">
                                            <DollarSign :size="18" class="text-emerald-600" />
                                            <div>
                                                <p class="text-xs text-emerald-600 font-medium">Monthly Contribution</p>
                                                <p class="text-sm font-medium text-gray-900">LSL {{ member.monthly_contribution }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </TabPanel>

                    <!-- Contributions Tab -->
                    <TabPanel header="Contributions">
                        <div class="p-6 space-y-6">
                            <!-- Chart -->
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">Contribution Trend</h3>
                                <div class="h-64">
                                    <Line :data="contributionsChartData" :options="chartOptions" />
                                </div>
                            </div>

                            <!-- History Table -->
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-4">Payment History</h3>
                                <div class="overflow-auto">
                                    <table class="w-full">
                                        <thead class="bg-gray-50 border-b border-gray-200">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Month</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            <tr v-for="(contribution, index) in contributionHistory" :key="index" class="hover:bg-gray-50">
                                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ contribution.month }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-900 font-semibold">LSL {{ contribution.amount }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-500">{{ contribution.date }}</td>
                                                <td class="px-4 py-3">
                                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full flex items-center gap-1 w-fit">
                                                        <CheckCircle2 :size="12" />
                                                        {{ contribution.status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </TabPanel>

                    <!-- Loans Tab -->
                    <TabPanel header="Loans">
                        <div class="p-6 space-y-4">
                            <div v-for="loan in loans" :key="loan.id" class="bg-gray-50 rounded-xl p-5 border border-gray-200">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-lg">{{ loan.purpose }}</h4>
                                        <p class="text-sm text-gray-500 mt-1">{{ loan.date }}</p>
                                    </div>
                                    <span :class="['px-3 py-1 rounded-full text-xs font-bold', loan.status === 'Active' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700']">
                                        {{ loan.status }}
                                    </span>
                                </div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Loan Amount</p>
                                        <p class="text-lg font-bold text-gray-900">LSL {{ loan.amount }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Monthly Payment</p>
                                        <p class="text-lg font-bold text-gray-900">LSL {{ loan.monthly_payment }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Repayment Progress</p>
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                <div :style="{ width: loan.repayment + '%' }" class="h-full bg-emerald-500 rounded-full"></div>
                                            </div>
                                            <span class="text-sm font-bold text-gray-900">{{ loan.repayment }}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </TabPanel>

                    <!-- Attendance Tab -->
                    <TabPanel header="Attendance">
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div v-for="(record, index) in attendance" :key="index" 
                                     class="flex items-center justify-between p-4 rounded-xl border"
                                     :class="record.attended ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'"
                                >
                                    <div>
                                        <p class="font-medium text-gray-900">{{ record.meeting }}</p>
                                        <p class="text-sm text-gray-500">{{ record.date }}</p>
                                    </div>
                                    <div>
                                        <CheckCircle2 v-if="record.attended" :size="24" class="text-green-600" />
                                        <XCircle v-else :size="24" class="text-red-600" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </TabPanel>

                    <!-- Analytics Tab -->
                    <TabPanel header="Analytics">
                        <div class="p-6 space-y-6">
                            <!-- Performance Metrics -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-5 text-white">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                            <Target :size="20" />
                                        </div>
                                        <p class="text-sm font-medium opacity-90">Payment Reliability</p>
                                    </div>
                                    <p class="text-3xl font-bold">{{ member.payment_reliability }}%</p>
                                </div>

                                <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl p-5 text-white">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                            <TrendingUp :size="20" />
                                        </div>
                                        <p class="text-sm font-medium opacity-90">Loan Repayment</p>
                                    </div>
                                    <p class="text-3xl font-bold">{{ member.loan_repayment_rate }}%</p>
                                </div>

                                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-5 text-white">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                            <DollarSign :size="20" />
                                        </div>
                                        <p class="text-sm font-medium opacity-90">Avg Contribution</p>
                                    </div>
                                    <p class="text-3xl font-bold">LSL {{ member.avg_contribution.member }}</p>
                                </div>

                                <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-5 text-white">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                            <Clock :size="20" />
                                        </div>
                                        <p class="text-sm font-medium opacity-90">Attendance Rate</p>
                                    </div>
                                    <p class="text-3xl font-bold">{{ member.attendance_rate }}%</p>
                                </div>
                            </div>

                            <!-- Comparison with Group -->
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">Performance vs Group Average</h3>
                                <div class="space-y-4">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-sm font-medium text-gray-700">Your Contribution</span>
                                            <span class="text-sm font-bold text-emerald-600">LSL {{ member.avg_contribution.member }}</span>
                                        </div>
                                        <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-emerald-500 rounded-full" :style="{ width: (member.avg_contribution.member / 500 * 100) + '%' }"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-sm font-medium text-gray-700">Group Average</span>
                                            <span class="text-sm font-bold text-gray-600">LSL {{ member.avg_contribution.group }}</span>
                                        </div>
                                        <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-gray-400 rounded-full" :style="{ width: (member.avg_contribution.group / 500 * 100) + '%' }"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </TabPanel>
                </TabView>
            </div>
        </div>
    </AppLayout>
</template>
