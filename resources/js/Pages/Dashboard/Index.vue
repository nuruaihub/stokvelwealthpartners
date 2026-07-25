<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import StatCard from "@/Components/StatCard.vue";
import ActivityItem from "@/Components/ActivityItem.vue";
import {
    Wallet,
    Users,
    TrendingUp,
    Shield,
    Gift,
    CreditCard,
    Plus,
    Heart,
    X,
    Upload,
    Copy,
    Check,
    UserPlus,
    Calendar,
} from "lucide-vue-next";
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import Dialog from "primevue/dialog";
import { useToast } from "primevue/usetoast";
import Toast from "primevue/toast";

const props = defineProps({
    groupData: {
        type: Object,
        required: true,
    },
    recentActivity: {
        type: Array,
        default: () => [],
    },
    upcomingDues: {
        type: Array,
        default: () => [],
    },
    members: {
        type: Array,
        default: () => [],
    },
    joinRequests: {
        type: Array,
        default: () => [],
    },
    invitationCode: {
        type: String,
        default: "",
    },
});

const toast = useToast();

// Modals State
const showContributionModal = ref(false);
const showLoanModal = ref(false);
const showActivityModal = ref(false);

// Contribution Form
const contributionForm = useForm({
    member_id: "",
    amount: "",
    date: new Date().toISOString().split("T")[0],
    notes: "",
});

const submitContribution = () => {
    contributionForm.post(route("contributions.store"), {
        onSuccess: () => {
            showContributionModal.value = false;
            contributionForm.reset();
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Contribution added successfully",
                life: 3000,
            });
        },
    });
};

// Loan Form
const loanForm = useForm({
    member_id: "",
    amount: "",
    purpose: "",
    duration_months: "",
});

const submitLoan = () => {
    // Leaders create loans directly, members request loans
    const routeName = props.groupData.isLeader
        ? "loans.store"
        : "loans.request";
    loanForm.post(route(routeName), {
        onSuccess: () => {
            showLoanModal.value = false;
            loanForm.reset();
            const message = props.groupData.isLeader
                ? "Loan created successfully"
                : "Loan request submitted successfully";
            toast.add({
                severity: "success",
                summary: "Success",
                detail: message,
                life: 3000,
            });
        },
    });
};

// Activity Form
const activityForm = useForm({
    title: "",
    description: "",
    category: "Other",
    amount: null,
    images: [],
});

const imagePreviews = ref([]);

const handleImageSelect = (event) => {
    const files = Array.from(event.target.files);
    if (activityForm.images.length + files.length > 5) return;

    files.forEach((file) => {
        activityForm.images.push(file);
        const reader = new FileReader();
        reader.onload = (e) => imagePreviews.value.push(e.target.result);
        reader.readAsDataURL(file);
    });
};

const removeImage = (index) => {
    activityForm.images.splice(index, 1);
    imagePreviews.value.splice(index, 1);
};

const submitActivity = () => {
    activityForm.post(route("activities.store"), {
        onSuccess: () => {
            showActivityModal.value = false;
            activityForm.reset();
            imagePreviews.value = [];
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Activity posted successfully",
                life: 3000,
            });
        },
    });
};

const categories = [
    "Clothing",
    "Food",
    "Books",
    "Stationery",
    "Equipment",
    "Furniture",
    "Electronics",
    "Other",
];

// Invitation Code Logic
const copied = ref(false);
const copyCode = () => {
    navigator.clipboard.writeText(props.invitationCode);
    copied.value = true;
    toast.add({
        severity: "success",
        summary: "Copied",
        detail: "Invitation code copied to clipboard",
        life: 2000,
    });
    setTimeout(() => (copied.value = false), 2000);
};

// Join Request Logic
const processingRequest = ref(null);

const handleRequest = (id, action) => {
    processingRequest.value = id;
    const routeName =
        action === "approve" ? "join-requests.approve" : "join-requests.reject";

    useForm({}).post(route(routeName, id), {
        onSuccess: () => {
            toast.add({
                severity: "success",
                summary: "Success",
                detail: `Request ${action}d successfully`,
                life: 3000,
            });
            processingRequest.value = null;
        },
        onError: () => {
            processingRequest.value = null;
        },
    });
};
</script>

<template>
    <AppLayout title="Dashboard">
        <Toast />
        <div class="space-y-6">
            <!-- Hero Card -->
            <div
                class="bg-gradient-to-br from-emerald-500 to-teal-500 rounded-3xl p-6 text-white shadow-lg"
            >
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-emerald-100 text-sm">Group Balance</p>
                        <h2 class="text-4xl font-bold">
                            M{{ groupData.balance.toLocaleString() }}
                        </h2>
                    </div>
                    <div
                        class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm"
                    >
                        <Wallet :size="32" />
                    </div>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <Users :size="16" />
                        <span>{{ groupData.members }} Members</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <Shield :size="16" />
                        <span>Bailout: M{{ groupData.bailoutFund }}</span>
                    </div>
                    <a :href="route('marketplace.index')" target="_blank" class="ml-auto flex items-center space-x-1.5 px-3 py-1 bg-white/20 hover:bg-white/30 rounded-full backdrop-blur-sm text-xs font-semibold transition">
                        <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                        <span>Marketplace</span>
                    </a>
                </div>
            </div>

            <!-- Invitation Code & Pending Requests -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Invitation Code Card -->
                <div
                    class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl p-6 text-white shadow-lg relative overflow-hidden"
                >
                    <div
                        class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 blur-2xl"
                    ></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-4">
                            <div
                                class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm"
                            >
                                <UserPlus :size="20" />
                            </div>
                            <h3 class="font-bold text-lg">Invite Members</h3>
                        </div>
                        <p class="text-indigo-100 text-sm mb-4">
                            Share this code with people you want to join your
                            stokvel.
                        </p>

                        <div
                            class="bg-white/10 backdrop-blur-md rounded-xl p-1 flex items-center justify-between border border-white/20"
                        >
                            <code
                                class="px-3 font-mono font-bold text-lg tracking-wider"
                                >{{ invitationCode }}</code
                            >
                            <button
                                @click="copyCode"
                                class="p-2 hover:bg-white/20 rounded-lg transition-colors"
                                :title="
                                    copied ? 'Copied!' : 'Copy to clipboard'
                                "
                            >
                                <Check
                                    v-if="copied"
                                    :size="18"
                                    class="text-green-300"
                                />
                                <Copy v-else :size="18" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Pending Requests -->
                <div
                    class="md:col-span-2 bg-white rounded-3xl p-6 shadow-sm border border-gray-100"
                >
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-bold text-gray-900">
                                Join Requests
                            </h3>
                            <span
                                v-if="joinRequests.length > 0"
                                class="px-2 py-0.5 bg-red-100 text-red-600 text-xs font-bold rounded-full"
                            >
                                {{ joinRequests.length }}
                            </span>
                        </div>
                    </div>

                    <div v-if="joinRequests.length > 0" class="space-y-4">
                        <div
                            v-for="req in joinRequests"
                            :key="req.id"
                            class="p-4 rounded-2xl bg-gray-50 border border-gray-100 hover:border-indigo-100 transition-colors"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h4 class="font-bold text-gray-900">
                                        {{ req.user.name }}
                                    </h4>
                                    <p class="text-sm text-gray-500 mb-2">
                                        {{ req.user.email }} • {{ req.phone }}
                                    </p>

                                    <div
                                        class="flex flex-wrap gap-2 text-xs text-gray-600 mb-3"
                                    >
                                        <span
                                            class="px-2 py-1 bg-white rounded-lg border border-gray-200"
                                            >ID: {{ req.id_number }}</span
                                        >
                                        <span
                                            class="px-2 py-1 bg-white rounded-lg border border-gray-200"
                                            >{{ req.address }}</span
                                        >
                                    </div>

                                    <p
                                        v-if="req.message"
                                        class="text-sm text-gray-600 italic bg-white p-2 rounded-lg border border-gray-100"
                                    >
                                        "{{ req.message }}"
                                    </p>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <button
                                        @click="
                                            handleRequest(req.id, 'approve')
                                        "
                                        :disabled="processingRequest === req.id"
                                        class="px-4 py-2 bg-emerald-500 text-white text-sm font-semibold rounded-xl hover:bg-emerald-600 transition-colors shadow-sm disabled:opacity-50 flex items-center justify-center gap-2 min-w-[100px]"
                                    >
                                        <Check :size="16" />
                                        Accept
                                    </button>
                                    <button
                                        @click="handleRequest(req.id, 'reject')"
                                        :disabled="processingRequest === req.id"
                                        class="px-4 py-2 bg-white text-red-500 border border-red-100 text-sm font-semibold rounded-xl hover:bg-red-50 transition-colors disabled:opacity-50 flex items-center justify-center gap-2 min-w-[100px]"
                                    >
                                        <X :size="16" />
                                        Decline
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        v-else
                        class="flex flex-col items-center justify-center py-8 text-gray-400"
                    >
                        <div
                            class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mb-3"
                        >
                            <UserPlus :size="24" class="opacity-50" />
                        </div>
                        <p>No pending requests</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <!-- Leaders: Add Contribution -->
                <button
                    v-if="$page.props.auth.isLeader"
                    @click="showContributionModal = true"
                    class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-4 rounded-2xl shadow-lg hover:shadow-xl transition-all flex flex-col items-center gap-2"
                >
                    <Plus :size="24" />
                    <span class="font-semibold">Add Contribution</span>
                </button>

                <!-- Leaders: Record Loan -->
                <button
                    v-if="$page.props.auth.isLeader"
                    @click="showLoanModal = true"
                    class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-4 rounded-2xl shadow-lg hover:shadow-xl transition-all flex flex-col items-center gap-2"
                >
                    <CreditCard :size="24" />
                    <span class="font-semibold">Create Loan</span>
                </button>

                <!-- Members: Request Loan -->
                <button
                    v-if="!$page.props.auth.isLeader"
                    @click="showLoanModal = true"
                    class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-4 rounded-2xl shadow-lg hover:shadow-xl transition-all flex flex-col items-center gap-2"
                >
                    <CreditCard :size="24" />
                    <span class="font-semibold">Request a Loan</span>
                </button>

                <!-- All: Post Activity -->
                <button
                    @click="showActivityModal = true"
                    class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-4 rounded-2xl shadow-lg hover:shadow-xl transition-all flex flex-col items-center gap-2"
                >
                    <Heart :size="24" />
                    <span class="font-semibold">Post Activity</span>
                </button>

                <!-- All: Members (navigation button) -->
                <button
                    class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-4 rounded-2xl shadow-lg hover:shadow-xl transition-all flex flex-col items-center gap-2"
                >
                    <Users :size="24" />
                    <span class="font-semibold">Members</span>
                </button>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 gap-4">
                <StatCard
                    :icon="Shield"
                    label="Bailout Fund"
                    :value="`M${groupData.bailoutFund}`"
                    color="from-green-400 to-emerald-500"
                />
                <StatCard
                    :icon="Users"
                    label="Active Members"
                    :value="groupData.members"
                    color="from-blue-400 to-blue-500"
                />
            </div>

            <!-- Recent Activity -->
            <div
                class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100"
            >
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">
                        Recent Activity
                    </h3>
                    <button class="text-emerald-600 text-sm font-medium">
                        View All
                    </button>
                </div>
                <div v-if="recentActivity.length > 0" class="space-y-3">
                    <ActivityItem
                        v-for="activity in recentActivity"
                        :key="activity.id"
                        :type="activity.type"
                        :title="activity.title"
                        :member="activity.subtitle"
                        :amount="Number(activity.amount)"
                        :date="new Date(activity.date).toLocaleDateString()"
                    />
                </div>
                <div v-else class="text-center py-8 text-gray-500">
                    No recent activity
                </div>
            </div>

            <!-- Upcoming Dues -->
            <div
                class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100"
            >
                <h3 class="text-lg font-bold text-gray-900 mb-4">
                    Upcoming Dues
                </h3>
                <div v-if="upcomingDues.length > 0" class="space-y-3">
                    <div
                        v-for="(due, idx) in upcomingDues"
                        :key="idx"
                        class="flex items-center justify-between p-3 bg-amber-50 rounded-xl"
                    >
                        <div>
                            <p class="font-medium text-gray-900">
                                {{ due.member }}
                            </p>
                            <p class="text-sm text-gray-500">
                                Due: {{ due.dueDate }}
                            </p>
                        </div>
                        <p class="font-semibold text-amber-600">
                            M{{ due.amount }}
                        </p>
                    </div>
                </div>
                <div v-else class="text-center py-8 text-gray-500">
                    No upcoming dues
                </div>
            </div>
        </div>

        <!-- Contribution Modal -->
        <Dialog
            v-model:visible="showContributionModal"
            modal
            :closable="true"
            :draggable="false"
            class="contribution-modal"
            :pt="{
                root: { class: 'max-w-2xl' },
                mask: { class: 'backdrop-blur-sm bg-black/30' },
                header: {
                    class: 'bg-gradient-to-br from-emerald-500 to-teal-500 text-white rounded-t-2xl p-6 border-0',
                },
                content: { class: 'bg-white rounded-b-2xl p-6 border-0' },
                closeButton: {
                    class: 'text-white hover:bg-white/20 w-8 h-8 rounded-lg',
                },
            }"
        >
            <template #header>
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm"
                    >
                        <Plus :size="20" />
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Add Contribution</h3>
                        <p class="text-emerald-50 text-sm">
                            Submit your monthly contribution
                        </p>
                    </div>
                </div>
            </template>

            <div class="space-y-5">
                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Member</label
                    >
                    <select
                        v-model="contributionForm.member_id"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all appearance-none cursor-pointer"
                        required
                    >
                        <option value="" disabled>Select a member</option>
                        <option
                            v-for="member in members"
                            :key="member.id"
                            :value="member.id"
                        >
                            {{ member.name }}
                        </option>
                    </select>
                </div>

                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Amount (M)</label
                    >
                    <div class="relative">
                        <span
                            class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold"
                            >M</span
                        >
                        <input
                            v-model="contributionForm.amount"
                            type="number"
                            step="0.01"
                            class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                            placeholder="0.00"
                            required
                        />
                    </div>
                </div>

                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Date</label
                    >
                    <div class="relative">
                        <Calendar
                            :size="20"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                        />
                        <input
                            v-model="contributionForm.date"
                            type="date"
                            class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                            required
                        />
                    </div>
                </div>

                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Notes (Optional)</label
                    >
                    <textarea
                        v-model="contributionForm.notes"
                        rows="3"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none"
                        placeholder="e.g., Monthly Contribution"
                    ></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button
                        @click="showContributionModal = false"
                        class="flex-1 px-6 py-3 border-2 border-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition-all"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitContribution"
                        :disabled="contributionForm.processing"
                        class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-500 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Submit
                    </button>
                </div>
            </div>
        </Dialog>

        <!-- Loan Modal -->
        <Dialog
            v-model:visible="showLoanModal"
            modal
            :closable="true"
            :draggable="false"
            style="min-width: 400px"
            :pt="{
                mask: { class: 'backdrop-blur-sm bg-black/30' },
                header: {
                    class: 'bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-t-2xl p-6 border-0',
                },
                content: { class: 'bg-white rounded-b-2xl p-6 border-0' },
                closeButton: {
                    class: 'text-white hover:bg-white/20 w-8 h-8 rounded-lg',
                },
            }"
        >
            <template #header>
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm"
                    >
                        <CreditCard :size="20" />
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">
                            {{
                                $page.props.auth.isLeader
                                    ? "Create New Loan"
                                    : "Request a Loan"
                            }}
                        </h3>
                        <p class="text-blue-50 text-sm">
                            {{
                                $page.props.auth.isLeader
                                    ? "Record a loan from the group fund"
                                    : "Submit a loan request to stokvel leaders"
                            }}
                        </p>
                    </div>
                </div>
            </template>

            <div class="space-y-5">
                <!-- Member Selection (Leaders only) -->
                <div v-if="$page.props.auth.isLeader">
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Select Member</label
                    >
                    <select
                        v-model="loanForm.member_id"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all appearance-none cursor-pointer"
                        required
                    >
                        <option value="">Choose a member...</option>
                        <option
                            v-for="member in members"
                            :key="member.id"
                            :value="member.id"
                        >
                            {{ member.name }} ({{ member.member_id }})
                        </option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                        Select the member receiving this loan
                    </p>
                </div>

                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Loan Amount (M)</label
                    >
                    <div class="relative">
                        <span
                            class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold"
                            >M</span
                        >
                        <input
                            v-model="loanForm.amount"
                            type="number"
                            step="0.01"
                            min="0"
                            class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            placeholder="5000.00"
                            required
                        />
                    </div>
                </div>

                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Purpose</label
                    >
                    <input
                        v-model="loanForm.purpose"
                        type="text"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        placeholder="e.g., Business Expansion, Emergency, Education"
                        required
                    />
                </div>

                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Repayment Duration (Months)</label
                    >
                    <input
                        v-model="loanForm.duration_months"
                        type="number"
                        min="1"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        placeholder="12"
                        required
                    />
                </div>

                <div class="flex gap-3 pt-4">
                    <button
                        @click="showLoanModal = false"
                        class="flex-1 px-6 py-3 border-2 border-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition-all"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitLoan"
                        :disabled="loanForm.processing"
                        class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {{
                            $page.props.auth.isLeader
                                ? "Create Loan"
                                : "Submit Request"
                        }}
                    </button>
                </div>
            </div>
        </Dialog>

        <!-- Activity Modal -->
        <Dialog
            v-model:visible="showActivityModal"
            modal
            :closable="true"
            :draggable="false"
            :pt="{
                root: { class: 'max-w-2xl' },
                mask: { class: 'backdrop-blur-sm bg-black/30' },
                header: {
                    class: 'bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-t-2xl p-6 border-0',
                },
                content: { class: 'bg-white rounded-b-2xl p-6 border-0' },
                closeButton: {
                    class: 'text-white hover:bg-white/20 w-8 h-8 rounded-lg',
                },
            }"
        >
            <template #header>
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm"
                    >
                        <Heart :size="20" />
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Post Activity</h3>
                        <p class="text-purple-50 text-sm">
                            Share your group activities with members
                        </p>
                    </div>
                </div>
            </template>

            <div class="space-y-5">
                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Title</label
                    >
                    <input
                        v-model="activityForm.title"
                        type="text"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                        placeholder="Give your activity a title"
                    />
                </div>

                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Description</label
                    >
                    <textarea
                        v-model="activityForm.description"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all resize-none"
                        rows="4"
                        placeholder="Describe what happened..."
                    ></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label
                            class="block text-sm font-semibold text-gray-700 mb-2"
                            >Category</label
                        >
                        <select
                            v-model="activityForm.category"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all appearance-none cursor-pointer"
                        >
                            <option
                                v-for="cat in categories"
                                :key="cat"
                                :value="cat"
                            >
                                {{ cat }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label
                            class="block text-sm font-semibold text-gray-700 mb-2"
                            >Amount (Optional)</label
                        >
                        <div class="relative">
                            <span
                                class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold"
                                >M</span
                            >
                            <input
                                v-model="activityForm.amount"
                                type="number"
                                step="0.01"
                                class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                                placeholder="0.00"
                            />
                        </div>
                    </div>
                </div>

                <div>
                    <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                        >Images (Max 5)</label
                    >
                    <div
                        v-if="imagePreviews.length > 0"
                        class="grid grid-cols-5 gap-2 mb-3"
                    >
                        <div
                            v-for="(preview, index) in imagePreviews"
                            :key="index"
                            class="relative aspect-square group"
                        >
                            <img
                                :src="preview"
                                class="w-full h-full object-cover rounded-xl border-2 border-gray-200"
                            />
                            <button
                                @click="removeImage(index)"
                                type="button"
                                class="absolute -top-2 -right-2 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-colors shadow-lg"
                            >
                                <X :size="14" />
                            </button>
                        </div>
                    </div>
                    <input
                        type="file"
                        multiple
                        accept="image/*"
                        @change="handleImageSelect"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-purple-50 file:text-purple-700 file:font-semibold hover:file:bg-purple-100 file:cursor-pointer cursor-pointer"
                    />
                </div>

                <div class="flex gap-3 pt-4">
                    <button
                        @click="showActivityModal = false"
                        class="flex-1 px-6 py-3 border-2 border-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition-all"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitActivity"
                        :disabled="activityForm.processing"
                        class="flex-1 bg-gradient-to-r from-purple-500 to-purple-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Post Activity
                    </button>
                </div>
            </div>
        </Dialog>
    </AppLayout>
</template>
