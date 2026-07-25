<script setup>
import { ref, computed } from "vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import {
    Calendar,
    RotateCcw,
    Users,
    CheckCircle2,
    Clock,
    Plus,
    ChevronRight,
    ArrowRight,
    Shield,
    Info,
    Check,
    Lock,
    Search,
} from "lucide-vue-next";

const props = defineProps({
    stokvel: Object,
    isLeader: Boolean,
    activeCycle: Object,
    viewCycleId: Number,
    cycles: Array,
    stokvelMembers: Array,
});

const showRolloverModal = ref(false);
const currentStep = ref(1);
const searchQuery = ref("");

const form = useForm({
    name: `${new Date().getFullYear() + 1} Financial Year`,
    start_date: new Date().toISOString().split("T")[0],
    end_date: "",
    contribution_amount: props.stokvel?.contribution_amount || 0,
    selected_member_ids: props.stokvelMembers ? props.stokvelMembers.map((m) => m.id) : [],
});

const filteredMembers = computed(() => {
    if (!props.stokvelMembers) return [];
    if (!searchQuery.value) return props.stokvelMembers;
    const q = searchQuery.value.toLowerCase();
    return props.stokvelMembers.filter(
        (m) =>
            m.name.toLowerCase().includes(q) ||
            m.email?.toLowerCase().includes(q) ||
            m.role?.toLowerCase().includes(q)
    );
});

const isAllSelected = computed(() => {
    return (
        props.stokvelMembers &&
        form.selected_member_ids.length === props.stokvelMembers.length
    );
});

const toggleSelectAll = () => {
    if (isAllSelected.value) {
        form.selected_member_ids = [];
    } else {
        form.selected_member_ids = props.stokvelMembers.map((m) => m.id);
    }
};

const toggleMember = (id) => {
    const idx = form.selected_member_ids.indexOf(id);
    if (idx > -1) {
        form.selected_member_ids.splice(idx, 1);
    } else {
        form.selected_member_ids.push(id);
    }
};

const switchCycle = (cycleId) => {
    router.post(
        route("stokvels.cycles.switch"),
        { cycle_id: cycleId },
        { preserveScroll: true }
    );
};

const submitRollover = () => {
    form.post(route("stokvels.cycles.store"), {
        onSuccess: () => {
            showRolloverModal.value = false;
            currentStep.value = 1;
        },
    });
};
</script>

<template>
    <AppLayout title="Financial Cycles & Rollover">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- Header Section -->
            <div
                class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm"
            >
                <div>
                    <div class="flex items-center gap-2 text-emerald-600 font-semibold text-sm">
                        <RotateCcw :size="18" />
                        <span>Cycle Management</span>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900 mt-1">
                        Financial Years & Rollover
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Transition {{ stokvel.name }} into a new financial year with a clean slate while preserving all past historical records.
                    </p>
                </div>

                <div v-if="isLeader" class="flex items-center gap-3">
                    <button
                        @click="showRolloverModal = true; currentStep = 1"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-sm flex items-center gap-2 shadow-sm hover:shadow transition-all cursor-pointer"
                    >
                        <Plus :size="18" />
                        <span>Start New Financial Year</span>
                    </button>
                </div>
            </div>

            <!-- Active vs Historical Cycles Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Current Active Cycle Card -->
                <div
                    class="lg:col-span-1 bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 rounded-2xl p-6 text-white shadow-xl flex flex-col justify-between relative overflow-hidden"
                >
                    <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-white/5 rounded-full blur-2xl"></div>

                    <div>
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 bg-emerald-500/20 text-emerald-300 text-xs font-semibold rounded-full border border-emerald-400/30 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                Active Financial Year
                            </span>
                            <span class="text-xs text-emerald-200/80 font-mono">
                                ID: #{{ activeCycle?.id || 'Current' }}
                            </span>
                        </div>

                        <h2 class="text-xl font-bold mt-4 text-white">
                            {{ activeCycle?.name || 'Current Financial Year' }}
                        </h2>

                        <div class="mt-6 space-y-3">
                            <div class="flex items-center justify-between text-sm py-2 border-b border-emerald-700/50">
                                <span class="text-emerald-200/80">Start Date</span>
                                <span class="font-semibold text-white">{{ activeCycle?.start_date || 'N/A' }}</span>
                            </div>

                            <div class="flex items-center justify-between text-sm py-2 border-b border-emerald-700/50">
                                <span class="text-emerald-200/80">Monthly Target</span>
                                <span class="font-semibold text-white">R {{ Number(activeCycle?.contribution_amount || 0).toLocaleString() }}</span>
                            </div>

                            <div class="flex items-center justify-between text-sm py-2">
                                <span class="text-emerald-200/80">Rollover Policy</span>
                                <span class="font-semibold text-emerald-300">Clean Slate + History</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-emerald-700/50 flex items-center gap-3 text-xs text-emerald-200">
                        <Shield :size="16" class="text-emerald-400 shrink-0" />
                        <span>Past years remain archived and safely viewable anytime.</span>
                    </div>
                </div>

                <!-- Cycles History Table / Cards -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <Clock :size="18" class="text-emerald-600" />
                            <span>Financial Years History</span>
                        </h3>
                        <span class="text-xs text-gray-500 font-medium">
                            {{ cycles.length }} Cycle(s) Total
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div
                            v-for="cycle in cycles"
                            :key="cycle.id"
                            :class="[
                                'p-4 rounded-xl border transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4',
                                cycle.id === viewCycleId
                                    ? 'bg-emerald-50/70 border-emerald-300 ring-2 ring-emerald-500/20'
                                    : 'bg-white border-gray-100 hover:border-gray-200'
                            ]"
                        >
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-bold text-gray-900 text-base">
                                        {{ cycle.name }}
                                    </h4>
                                    <span
                                        :class="[
                                            'px-2.5 py-0.5 rounded-full text-xs font-semibold',
                                            cycle.is_active
                                                ? 'bg-emerald-100 text-emerald-800'
                                                : 'bg-gray-100 text-gray-700'
                                        ]"
                                    >
                                        {{ cycle.is_active ? 'Active' : 'Completed' }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500">
                                    Started: {{ cycle.start_date || 'N/A' }} • Ended: {{ cycle.end_date || 'Present' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-4 justify-between sm:justify-end">
                                <div class="text-right">
                                    <p class="text-xs text-gray-400">Total Collected</p>
                                    <p class="text-sm font-bold text-gray-900">
                                        R {{ Number(cycle.total_collected).toLocaleString() }}
                                    </p>
                                </div>

                                <button
                                    @click="switchCycle(cycle.id)"
                                    :class="[
                                        'px-4 py-2 rounded-xl text-xs font-semibold transition-all cursor-pointer flex items-center gap-1.5',
                                        cycle.id === viewCycleId
                                            ? 'bg-emerald-600 text-white shadow-xs'
                                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                    ]"
                                >
                                    <Check v-if="cycle.id === viewCycleId" :size="14" />
                                    <span>{{ cycle.id === viewCycleId ? 'Viewing Now' : 'Switch View' }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rollover Wizard Modal -->
            <Transition
                enter-active-class="transition-all duration-300 ease-out"
                leave-active-class="transition-all duration-200 ease-in"
                enter-from-class="opacity-0 scale-95"
                leave-to-class="opacity-0 scale-95"
            >
                <div
                    v-if="showRolloverModal"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
                >
                    <div
                        class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden border border-gray-100 flex flex-col max-h-[90vh]"
                    >
                        <!-- Modal Header -->
                        <div class="p-6 bg-gradient-to-r from-emerald-800 to-teal-800 text-white flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-bold">Start New Financial Year</h3>
                                <p class="text-xs text-emerald-200 mt-0.5">
                                    Step {{ currentStep }} of 3: {{ currentStep === 1 ? 'Cycle Details' : currentStep === 2 ? 'Member Rollover' : 'Confirmation' }}
                                </p>
                            </div>
                            <button
                                @click="showRolloverModal = false"
                                class="text-white/70 hover:text-white text-xl font-bold px-2 py-1 rounded-lg"
                            >
                                ✕
                            </button>
                        </div>

                        <!-- Progress Bar -->
                        <div class="w-full bg-gray-100 h-1.5 flex">
                            <div
                                class="bg-emerald-500 h-full transition-all duration-300"
                                :style="{ width: `${(currentStep / 3) * 100}%` }"
                            ></div>
                        </div>

                        <!-- Modal Body -->
                        <div class="p-6 overflow-y-auto flex-1 space-y-6">
                            <!-- STEP 1: CYCLE DETAILS -->
                            <div v-if="currentStep === 1" class="space-y-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">
                                        New Financial Year Title
                                    </label>
                                    <input
                                        v-model="form.name"
                                        type="text"
                                        placeholder="e.g. 2026 / 2027 Financial Year"
                                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    />
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">
                                            Start Date
                                        </label>
                                        <input
                                            v-model="form.start_date"
                                            type="date"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">
                                            End Date (Optional)
                                        </label>
                                        <input
                                            v-model="form.end_date"
                                            type="date"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">
                                        Monthly Contribution Amount (R)
                                    </label>
                                    <input
                                        v-model="form.contribution_amount"
                                        type="number"
                                        min="0"
                                        step="50"
                                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    />
                                </div>
                            </div>

                            <!-- STEP 2: MEMBER SELECTION -->
                            <div v-if="currentStep === 2" class="space-y-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm">Select Members to Rollover</h4>
                                        <p class="text-xs text-gray-500">
                                            Chosen members will be active in the new cycle. Unselected members stay in past records.
                                        </p>
                                    </div>
                                    <button
                                        @click="toggleSelectAll"
                                        type="button"
                                        class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 cursor-pointer self-start sm:self-auto"
                                    >
                                        {{ isAllSelected ? 'Deselect All' : 'Select All' }} ({{ form.selected_member_ids.length }}/{{ stokvelMembers.length }})
                                    </button>
                                </div>

                                <div class="relative">
                                    <Search :size="16" class="absolute left-3.5 top-3 text-gray-400" />
                                    <input
                                        v-model="searchQuery"
                                        type="text"
                                        placeholder="Search members by name or email..."
                                        class="w-full pl-9 pr-4 py-2 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-emerald-500"
                                    />
                                </div>

                                <div class="max-h-60 overflow-y-auto space-y-2 border border-gray-100 rounded-xl p-2 bg-gray-50/50">
                                    <div
                                        v-for="member in filteredMembers"
                                        :key="member.id"
                                        @click="toggleMember(member.id)"
                                        :class="[
                                            'p-3 rounded-xl border transition-all flex items-center justify-between cursor-pointer',
                                            form.selected_member_ids.includes(member.id)
                                                ? 'bg-emerald-50 border-emerald-300'
                                                : 'bg-white border-gray-100 opacity-60'
                                        ]"
                                    >
                                        <div class="flex items-center gap-3">
                                            <input
                                                type="checkbox"
                                                :checked="form.selected_member_ids.includes(member.id)"
                                                class="rounded text-emerald-600 focus:ring-emerald-500"
                                                @click.stop="toggleMember(member.id)"
                                            />
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900">{{ member.name }}</p>
                                                <p class="text-xs text-gray-500">{{ member.role }} • {{ member.email }}</p>
                                            </div>
                                        </div>

                                        <span
                                            :class="[
                                                'px-2 py-0.5 text-[10px] font-bold rounded-md uppercase',
                                                form.selected_member_ids.includes(member.id)
                                                    ? 'bg-emerald-100 text-emerald-800'
                                                    : 'bg-gray-200 text-gray-600'
                                            ]"
                                        >
                                            {{ form.selected_member_ids.includes(member.id) ? 'Rolling Over' : 'Opted Out' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- STEP 3: CONFIRMATION -->
                            <div v-if="currentStep === 3" class="space-y-4">
                                <div class="bg-amber-50 border border-amber-200 p-4 rounded-xl flex items-start gap-3">
                                    <Info :size="20" class="text-amber-600 shrink-0 mt-0.5" />
                                    <div class="text-xs text-amber-900 space-y-1">
                                        <p class="font-bold">Clean Slate Transition Summary:</p>
                                        <ul class="list-disc pl-4 space-y-1">
                                            <li>A new cycle named <strong>{{ form.name }}</strong> will be launched as the active financial year.</li>
                                            <li><strong>{{ form.selected_member_ids.length }} members</strong> will roll over into the new cycle.</li>
                                            <li>All existing contributions & loans will reset to a clean slate for this new cycle.</li>
                                            <li>All past records remain completely safe and accessible in read-only mode via the Financial Year switcher.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="p-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                            <button
                                v-if="currentStep > 1"
                                @click="currentStep--"
                                type="button"
                                class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-100"
                            >
                                Back
                            </button>
                            <div v-else></div>

                            <div class="flex items-center gap-2">
                                <button
                                    @click="showRolloverModal = false"
                                    type="button"
                                    class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-600 hover:bg-gray-200"
                                >
                                    Cancel
                                </button>

                                <button
                                    v-if="currentStep < 3"
                                    @click="currentStep++"
                                    type="button"
                                    class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 flex items-center gap-1"
                                >
                                    <span>Next</span>
                                    <ChevronRight :size="16" />
                                </button>

                                <button
                                    v-else
                                    @click="submitRollover"
                                    :disabled="form.processing"
                                    type="button"
                                    class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 flex items-center gap-1 shadow-sm disabled:opacity-50"
                                >
                                    <Check :size="16" />
                                    <span>Confirm & Launch Cycle</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </Transition>
        </div>
    </AppLayout>
</template>
