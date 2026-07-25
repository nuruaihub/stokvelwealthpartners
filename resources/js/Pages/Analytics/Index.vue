<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { TrendingUp, Users, Wallet, CreditCard, Gift, Calendar, Sparkles, Activity, Award, ChevronDown, ChevronUp } from 'lucide-vue-next';
import VueApexCharts from 'vue3-apexcharts';
import { useToast } from 'primevue/usetoast';
import Toast from 'primevue/toast';

const props = defineProps({
    hasStokvel: Boolean,
    stokvelName: String,
    isLeader: Boolean,
    metrics: Object,
    charts: Object,
    recentActivity: Array,
});

const toast = useToast();
const aiInsights = ref(null);
const loadingInsights = ref(false);
const showInsights = ref(false);

// Animated counters
const animatedMetrics = ref({
    totalMembers: 0,
    totalContributions: 0,
    totalLoans: 0,
    activeLoans: 0,
});

// Animate numbers on mount
onMounted(() => {
    if (props.hasStokvel) {
        animateValue('totalMembers', props.metrics.totalMembers, 1000);
        animateValue('totalContributions', props.metrics.totalContributions, 1500);
        animateValue('totalLoans', props.metrics.totalLoans, 1500);
        animateValue('activeLoans', props.metrics.activeLoans, 1000);
    }
});

const animateValue = (key, end, duration) => {
    const start = 0;
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= end) {
            animatedMetrics.value[key] = end;
            clearInterval(timer);
        } else {
            animatedMetrics.value[key] = Math.floor(current);
        }
    }, 16);
};

// Chart configurations
const contributionsChartOptions = computed(() => ({
    chart: {
        type: 'area',
        height: 300,
        toolbar: { show: false },
        animations: {
            enabled: true,
            easing: 'easeinout',
            speed: 800,
        }
    },
    colors: ['#10b981'],
    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.7,
            opacityTo: 0.3,
        }
    },
    dataLabels: { enabled: false },
    stroke: { curve: 'smooth', width: 3 },
    xaxis: {
        categories: props.charts?.monthlyContributions?.map(d => d.month) || [],
    },
    yaxis: {
        labels: {
            formatter: (val) => 'R' + val.toLocaleString()
        }
    },
    tooltip: {
        y: {
            formatter: (val) => 'R' + val.toLocaleString()
        }
    }
}));

const contributionsChartSeries = computed(() => [{
    name: 'Contributions',
    data: props.charts?.monthlyContributions?.map(d => d.amount) || []
}]);

const loanDistributionOptions = computed(() => ({
    chart: {
        type: 'donut',
        height: 300,
    },
    labels: props.charts?.loanDistribution?.map(d => d.status) || [],
    colors: ['#3b82f6', '#10b981', '#ef4444'],
    legend: {
        position: 'bottom'
    },
    plotOptions: {
        pie: {
            donut: {
                size: '70%',
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Total Loans'
                    }
                }
            }
        }
    }
}));

const loanDistributionSeries = computed(() => 
    props.charts?.loanDistribution?.map(d => d.count) || []
);

const topContributorsOptions = computed(() => ({
    chart: {
        type: 'bar',
        height: 300,
        toolbar: { show: false },
    },
    colors: ['#8b5cf6'],
    plotOptions: {
        bar: {
            horizontal: true,
            borderRadius: 8,
        }
    },
    dataLabels: {
        enabled: true,
        formatter: (val) => 'R' + val.toLocaleString()
    },
    xaxis: {
        categories: props.charts?.topContributors?.map(d => d.name) || [],
    }
}));

const topContributorsSeries = computed(() => [{
    name: 'Total Contributed',
    data: props.charts?.topContributors?.map(d => d.total) || []
}]);

const getAIInsights = async () => {
    loadingInsights.value = true;
    
    try {
        const response = await axios.post(route('analytics.ai'));
        
        if (response.data.error) {
            throw new Error(response.data.message || response.data.error);
        }

        aiInsights.value = response.data;
        showInsights.value = true;
        
        toast.add({
            severity: 'success',
            summary: 'AI Insights Generated',
            detail: 'Analysis complete!',
            life: 3000
        });
    } catch (error) {
        console.error('AI Insights Error:', error);
        
        let errorMessage = 'Failed to generate AI insights';
        
        if (error.response) {
            // Server responded with error
            errorMessage = error.response.data.message || error.response.data.error || errorMessage;
            console.error('Server Error:', error.response.data);
        } else if (error.request) {
            // Request made but no response
            errorMessage = 'No response from server. Please check your connection.';
            console.error('No Response:', error.request);
        } else {
            // Error in request setup
            errorMessage = error.message || errorMessage;
        }
        
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: errorMessage,
            life: 5000
        });
    } finally {
        loadingInsights.value = false;
    }
};


const getActivityIcon = (type) => {
    const icons = {
        contribution: Wallet,
        loan: CreditCard,
        event: Calendar,
    };
    return icons[type] || Activity;
};

const getActivityColor = (color) => {
    const colors = {
        emerald: 'bg-emerald-100 text-emerald-600',
        blue: 'bg-blue-100 text-blue-600',
        purple: 'bg-purple-100 text-purple-600',
    };
    return colors[color] || 'bg-gray-100 text-gray-600';
};
</script>

<template>
    <AppLayout title="Analytics">
        <Toast />

        <!-- No Stokvel State -->
        <div v-if="!hasStokvel" class="text-center py-12 bg-white rounded-2xl border border-gray-100">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <TrendingUp :size="24" class="text-gray-400" />
            </div>
            <h3 class="text-lg font-medium text-gray-900">No Stokvel Membership</h3>
            <p class="text-gray-500 text-sm mt-1">Join or create a Stokvel to view analytics</p>
        </div>

        <div v-else class="space-y-6">
            <!-- Header -->
            <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-purple-100 text-sm mb-1">{{ stokvelName }}</p>
                        <h2 class="text-3xl font-bold">Analytics Dashboard</h2>
                        <p class="text-purple-100 text-sm mt-1">Performance insights and trends</p>
                    </div>
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm animate-pulse">
                        <TrendingUp :size="32" />
                    </div>
                </div>
                
                <!-- AI Insights Button -->
                <button 
                    @click="getAIInsights"
                    :disabled="loadingInsights"
                    class="w-full bg-white text-purple-600 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2 hover:scale-105 transform"
                >
                    <Sparkles :size="20" :class="{ 'animate-spin': loadingInsights }" />
                    {{ loadingInsights ? 'Analyzing...' : 'Get AI Insights' }}
                </button>
            </div>

            <!-- Metric Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Total Members -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <Users :size="24" />
                        </div>
                        <span v-if="metrics.newMembersThisMonth > 0" class="text-xs bg-white/20 px-2 py-1 rounded-full">
                            +{{ metrics.newMembersThisMonth }} this month
                        </span>
                    </div>
                    <p class="text-blue-100 text-sm mb-1">Total Members</p>
                    <h3 class="text-4xl font-bold">{{ animatedMetrics.totalMembers }}</h3>
                </div>

                <!-- Total Contributions -->
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <Wallet :size="24" />
                        </div>
                    </div>
                    <p class="text-emerald-100 text-sm mb-1">Total Contributions</p>
                    <h3 class="text-4xl font-bold">R{{ animatedMetrics.totalContributions.toLocaleString() }}</h3>
                </div>

                <!-- Active Loans -->
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <CreditCard :size="24" />
                        </div>
                    </div>
                    <p class="text-purple-100 text-sm mb-1">Active Loans</p>
                    <h3 class="text-4xl font-bold">{{ animatedMetrics.activeLoans }}</h3>
                    <p class="text-purple-100 text-xs mt-1">{{ metrics.repaidLoans }} repaid</p>
                </div>

                <!-- Attendance Rate -->
                <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <Calendar :size="24" />
                        </div>
                    </div>
                    <p class="text-pink-100 text-sm mb-1">Event Attendance</p>
                    <h3 class="text-4xl font-bold">{{ metrics.attendanceRate }}%</h3>
                    <p class="text-pink-100 text-xs mt-1">{{ metrics.totalEvents }} events</p>
                </div>
            </div>

            <!-- AI Insights Panel -->
            <div v-if="aiInsights && showInsights" class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 border-2 border-purple-200 shadow-lg">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white">
                            <Sparkles :size="24" />
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">AI Insights</h3> 
                        </div>
                    </div>
                    <button @click="showInsights = false" class="text-gray-400 hover:text-gray-600">
                        <ChevronUp :size="20" />
                    </button>
                </div>

                <!-- Summary -->
                <div class="mb-6">
                    <p class="text-gray-700 leading-relaxed">{{ aiInsights.summary }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Strengths -->
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-green-600 mb-3 flex items-center gap-2">
                            <Award :size="18" />
                            Key Strengths
                        </h4>
                        <ul class="space-y-2">
                            <li v-for="(strength, index) in aiInsights.strengths" :key="index" class="flex items-start gap-2 text-sm text-gray-700">
                                <span class="text-green-500 mt-0.5">✓</span>
                                <span>{{ strength }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Improvements -->
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-orange-600 mb-3 flex items-center gap-2">
                            <TrendingUp :size="18" />
                            Areas for Improvement
                        </h4>
                        <ul class="space-y-2">
                            <li v-for="(improvement, index) in aiInsights.improvements" :key="index" class="flex items-start gap-2 text-sm text-gray-700">
                                <span class="text-orange-500 mt-0.5">→</span>
                                <span>{{ improvement }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Recommendations -->
                <div class="mt-6 bg-white rounded-xl p-4 shadow-sm">
                    <h4 class="font-bold text-purple-600 mb-3 flex items-center gap-2">
                        <Sparkles :size="18" />
                        Recommendations
                    </h4>
                    <ul class="space-y-2">
                        <li v-for="(rec, index) in aiInsights.recommendations" :key="index" class="flex items-start gap-2 text-sm text-gray-700">
                            <span class="text-purple-500 font-bold">{{ index + 1 }}.</span>
                            <span>{{ rec }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Risks -->
                <div v-if="aiInsights.risks && aiInsights.risks.length > 0" class="mt-6 bg-red-50 rounded-xl p-4 border border-red-200">
                    <h4 class="font-bold text-red-600 mb-3">⚠️ Risk Alerts</h4>
                    <ul class="space-y-2">
                        <li v-for="(risk, index) in aiInsights.risks" :key="index" class="text-sm text-red-700">
                            • {{ risk }}
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Contributions Trend -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Contribution Trends</h3>
                    <VueApexCharts 
                        type="area" 
                        height="300" 
                        :options="contributionsChartOptions" 
                        :series="contributionsChartSeries"
                    />
                </div>

                <!-- Loan Distribution -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Loan Status Distribution</h3>
                    <VueApexCharts 
                        type="donut" 
                        height="300" 
                        :options="loanDistributionOptions" 
                        :series="loanDistributionSeries"
                    />
                </div>
            </div>

            <!-- Top Contributors -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Top Contributors</h3>
                <VueApexCharts 
                    type="bar" 
                    height="300" 
                    :options="topContributorsOptions" 
                    :series="topContributorsSeries"
                />
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Activity</h3>
                <div class="space-y-3">
                    <div v-for="activity in recentActivity" :key="activity.time" class="flex items-start gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                        <div :class="['w-10 h-10 rounded-xl flex items-center justify-center', getActivityColor(activity.color)]">
                            <component :is="getActivityIcon(activity.type)" :size="20" />
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 text-sm">{{ activity.title }}</h4>
                            <p class="text-xs text-gray-500">{{ activity.description }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ activity.time }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
