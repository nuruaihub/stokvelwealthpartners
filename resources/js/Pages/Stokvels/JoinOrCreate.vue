<script setup>
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';
import { 
    Users, UserPlus, ArrowRight, ArrowLeft, Check, 
    Calendar, MapPin, DollarSign, Hash, Info, Phone, FileText, MessageSquare, Clock 
} from 'lucide-vue-next';
import Dialog from 'primevue/dialog';

const props = defineProps({
    pendingRequest: {
        type: Object,
        default: null
    },
    canAddStokvel: {
        type: Boolean,
        default: true
    }
});

const onboardingType = ref(null); // null | 'join' | 'create'
const currentStep = ref(1);
const showCodePreview = ref(false);
const stokvPreview = ref(null);

const joinForm = useForm({
    invitation_code: '',
    phone: '',
    id_number: '',
    address: '',
    message: '',
});

const showJoinDetailsModal = ref(false);

const createForm = useForm({
    group_name: '',
    group_type: 'savings',
    group_description: '',
    location: '',
    contribution_amount: '',
    contribution_frequency: 'monthly',
    expected_members: '',
    meeting_day: '',
    meeting_time: '',
    phone: '',
    id_number: '',
    address: '',
    emergency_contact_name: '',
    emergency_contact_phone: '',
});

const totalSteps = 4;
const progress = computed(() => (currentStep.value / totalSteps) * 100);

const goToNextStep = () => {
    currentStep.value++;
};

const goToPreviousStep = () => {
    if (currentStep.value === 1) {
        onboardingType.value = null;
    } else {
        currentStep.value--;
    }
};

// Validate invitation code via AJAX
const validateCode = async () => {
    if (joinForm.invitation_code.length < 10) return;

    try {
        const response = await fetch('/stokvels/join-or-create/validate-code', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ code: joinForm.invitation_code }),
        });

        if (response.ok) {
            const data = await response.json();
            showCodePreview.value = true;
            stokvPreview.value = data.stokvel;
        } else {
            showCodePreview.value = false;
            stokvPreview.value = null;
        }
    } catch (error) {
        showCodePreview.value = false;
        stokvPreview.value = null;
    }
};

const submitJoin = () => {
    showJoinDetailsModal.value = true;
};

const confirmJoin = () => {
    joinForm.post(route('stokvels.join-or-create.join'), {
        onSuccess: () => {
            showJoinDetailsModal.value = false;
            onboardingType.value = null;
        }
    });
};

const submitCreate = () => {
    createForm.post(route('stokvels.join-or-create.create'));
};
</script>

<template>
    <AppLayout title="Join or Create Stokvel">
        <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
            <div class="bg-white rounded-3xl shadow-xl p-6 sm:p-10 relative border border-gray-100">

                <!-- Limit Exceeded Warning -->
                <div v-if="!canAddStokvel" class="space-y-6 text-center py-6">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-amber-100 mb-2">
                        <Info :size="40" class="text-amber-600" />
                    </div>
                    <div class="space-y-2">
                        <h2 class="text-2xl font-bold text-gray-900">Maximum Groups Limit Reached</h2>
                        <p class="text-gray-600 max-w-md mx-auto">
                            You have reached the maximum allowed limit of 15 Stokvel groups per individual financial profile under central microfinance regulations.
                        </p>
                    </div>
                </div>

                <!-- Pending Request State -->
                <div v-else-if="pendingRequest" class="space-y-6 text-center py-6">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-amber-100 mb-2 animate-pulse">
                        <Clock :size="40" class="text-amber-600" />
                    </div>
                    
                    <div class="space-y-2">
                        <h2 class="text-2xl font-bold text-gray-900">Request Pending</h2>
                        <p class="text-gray-600 max-w-md mx-auto">
                            You have requested to join <span class="font-semibold text-gray-900">{{ pendingRequest.stokvel_name }}</span>.
                        </p>
                        <p class="text-sm text-gray-500">
                            Sent {{ pendingRequest.created_at }}
                        </p>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 max-w-md mx-auto text-left flex gap-3">
                        <Info :size="20" class="text-blue-600 flex-shrink-0 mt-0.5" />
                        <p class="text-sm text-blue-800">
                            Please wait for the group leader to approve your request. You will be able to access the group once approved.
                        </p>
                    </div>
                </div>

                <!-- Choice Screen -->
                <div v-else-if="!onboardingType" class="space-y-6">
                    <div class="text-center space-y-2 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900">Join or Create a Stokvel</h2>
                        <p class="text-gray-600">Choose how you would like to proceed</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Join Existing Stokvel -->
                        <button
                            @click="onboardingType = 'join'"
                            class="group p-8 rounded-2xl border-2 border-gray-200 hover:border-emerald-500 hover:bg-emerald-50/50 transition-all text-left"
                        >
                            <div class="flex flex-col items-center gap-4 text-center">
                                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-400 to-blue-500 flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg">
                                    <UserPlus :size="36" class="text-white" />
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">Join a Stokvel</h3>
                                    <p class="text-gray-600 text-sm">
                                        Have an invitation code? Join an existing stokvel group and start contributing.
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 text-emerald-600 font-semibold mt-2 group-hover:gap-3 transition-all">
                                    <span>Continue</span>
                                    <ArrowRight :size="20" />
                                </div>
                            </div>
                        </button>

                        <!-- Create New Stokvel -->
                        <button
                            @click="onboardingType = 'create'"
                            class="group p-8 rounded-2xl border-2 border-gray-200 hover:border-emerald-500 hover:bg-emerald-50/50 transition-all text-left"
                        >
                            <div class="flex flex-col items-center gap-4 text-center">
                                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-500 flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg">
                                    <Users :size="36" class="text-white" />
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">Create a Stokvel</h3>
                                    <p class="text-gray-600 text-sm">
                                        Start your own stokvel group, invite members, and manage contributions together.
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 text-emerald-600 font-semibold mt-2 group-hover:gap-3 transition-all">
                                    <span>Continue</span>
                                    <ArrowRight :size="20" />
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Join Stokvel Flow -->
                <div v-else-if="onboardingType === 'join'" class="space-y-6">
                    <div class="text-center space-y-2 mb-6">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-400 to-blue-500 mb-4">
                            <UserPlus :size="32" class="text-white" />
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Join a Stokvel</h2>
                        <p class="text-gray-600">Enter the invitation code shared by your group leader</p>
                    </div>

                    <form @submit.prevent="submitJoin" class="space-y-4 max-w-xl mx-auto">
                        <!-- Stokvel Code Input -->
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-700">Stokvel Invitation Code</label>
                            <div class="relative">
                                <Hash class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                <input
                                    v-model="joinForm.invitation_code"
                                    @input="validateCode"
                                    type="text"
                                    placeholder="e.g., SWP-MSR-2024-001"
                                    class="w-full pl-11 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all text-lg font-mono tracking-wider"
                                />
                            </div>
                            <p class="text-xs text-gray-500 flex items-start gap-1">
                                <Info :size="14" class="mt-0.5 flex-shrink-0" />
                                <span>Ask your group leader for the invitation code. It should look like SWP-XXX-XXXX-XXX</span>
                            </p>
                            <InputError :message="joinForm.errors.invitation_code" />
                        </div>

                        <!-- Preview Card -->
                        <div v-if="showCodePreview && stokvPreview" class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-6 border-2 border-emerald-200 animate-fadeIn">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-emerald-500 flex items-center justify-center flex-shrink-0">
                                    <Users :size="24" class="text-white" />
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900 mb-1">{{ stokvPreview.name }}</h4>
                                    <p class="text-sm text-gray-600 mb-3">Led by {{ stokvPreview.leader }}</p>
                                    <div class="grid grid-cols-2 gap-3 text-sm">
                                        <div>
                                            <p class="text-gray-500">Members</p>
                                            <p class="font-semibold text-gray-900">{{ stokvPreview.members_count }} people</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-500">Contribution</p>
                                            <p class="font-semibold text-gray-900">M{{ stokvPreview.contribution_amount }}/{{ stokvPreview.contribution_frequency }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-emerald-200">
                                <div class="flex items-center gap-2 text-emerald-700 text-sm">
                                    <Check :size="16" />
                                    <span class="font-medium">Valid invitation code</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button
                                type="button"
                                @click="goToPreviousStep"
                                class="flex-1 py-3 px-4 border-2 border-gray-200 rounded-xl font-semibold text-gray-700 hover:bg-gray-50 transition-all flex items-center justify-center gap-2"
                            >
                                <ArrowLeft :size="20" />
                                <span>Back</span>
                            </button>
                            <button
                                type="submit"
                                :disabled="!joinForm.invitation_code || joinForm.invitation_code.length < 10 || joinForm.processing"
                                class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-500 text-white py-3 px-4 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
                            >
                                <span>Join Stokvel</span>
                                <ArrowRight :size="20" />
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Create Stokvel Flow -->
                <div v-else-if="onboardingType === 'create'" class="space-y-6">
                    <!-- Header with Progress -->
                    <div class="text-center space-y-4 mb-6">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-500 mb-2">
                            <Users :size="32" class="text-white" />
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Create Your Stokvel</h2>
                            <p class="text-gray-600 text-sm">Step {{ currentStep }} of {{ totalSteps }}</p>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="max-w-xs mx-auto">
                            <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div 
                                    class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all duration-500 rounded-full"
                                    :style="{ width: `${progress}%` }"
                                />
                            </div>
                        </div>
                    </div>

                    <form @submit.prevent="submitCreate" class="max-w-xl mx-auto">
                        <!-- Step 1: Basic Information -->
                        <div v-if="currentStep === 1" class="space-y-4">
                            <h3 class="font-semibold text-gray-900 text-lg">Basic Information</h3>
                            
                            <!-- Group Name -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Stokvel Name *</label>
                                <input
                                    v-model="createForm.group_name"
                                    type="text"
                                    placeholder="e.g., Maseru Women's Stokvel"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                />
                                <InputError :message="createForm.errors.group_name" />
                            </div>

                            <!-- Group Type -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Stokvel Type *</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <button
                                        v-for="type in [
                                            { value: 'savings', label: 'Savings', icon: '💰' },
                                            { value: 'lending', label: 'Lending', icon: '💸' },
                                            { value: 'investment', label: 'Investment', icon: '📈' }
                                        ]"
                                        :key="type.value"
                                        type="button"
                                        @click="createForm.group_type = type.value"
                                        :class="[
                                            'p-3 rounded-xl border-2 transition-all',
                                            createForm.group_type === type.value
                                                ? 'border-emerald-500 bg-emerald-50'
                                                : 'border-gray-200 hover:border-gray-300'
                                        ]"
                                    >
                                        <div class="text-2xl mb-1">{{ type.icon }}</div>
                                        <div :class="[
                                            'text-sm font-medium',
                                            createForm.group_type === type.value ? 'text-emerald-600' : 'text-gray-700'
                                        ]">
                                            {{ type.label }}
                                        </div>
                                    </button>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Description (Optional)</label>
                                <textarea
                                    v-model="createForm.group_description"
                                    placeholder="Tell members what your stokvel is about..."
                                    rows="3"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none"
                                />
                            </div>

                            <!-- Location -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Location *</label>
                                <div class="relative">
                                    <MapPin class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                    <input
                                        v-model="createForm.location"
                                        type="text"
                                        placeholder="e.g., Maseru Central"
                                        class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                    />
                                </div>
                                <InputError :message="createForm.errors.location" />
                            </div>
                        </div>

                        <!-- Step 2: Contribution Details -->
                        <div v-if="currentStep === 2" class="space-y-4">
                            <h3 class="font-semibold text-gray-900 text-lg">Contribution Details</h3>
                            
                            <!-- Contribution Amount -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Contribution Amount (per member) *</label>
                                <div class="relative">
                                    <DollarSign class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                    <input
                                        v-model="createForm.contribution_amount"
                                        type="number"
                                        placeholder="500"
                                        class="w-full pl-11 pr-16 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                    />
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">LSL</span>
                                </div>
                                <InputError :message="createForm.errors.contribution_amount" />
                            </div>

                            <!-- Contribution Frequency -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Contribution Frequency *</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <button
                                        v-for="freq in ['weekly', 'monthly', 'quarterly']"
                                        :key="freq"
                                        type="button"
                                        @click="createForm.contribution_frequency = freq"
                                        :class="[
                                            'py-3 px-4 rounded-xl border-2 transition-all font-medium capitalize',
                                            createForm.contribution_frequency === freq
                                                ? 'border-emerald-500 bg-emerald-50 text-emerald-600'
                                                : 'border-gray-200 text-gray-700 hover:border-gray-300'
                                        ]"
                                    >
                                        {{ freq }}
                                    </button>
                                </div>
                            </div>

                            <!-- Expected Members -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Expected Number of Members *</label>
                                <div class="relative">
                                    <Users class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                    <input
                                        v-model="createForm.expected_members"
                                        type="number"
                                        placeholder="e.g., 10"
                                        class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                    />
                                </div>
                                <InputError :message="createForm.errors.expected_members" />
                            </div>

                            <!-- Info Box -->
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex gap-3">
                                <Info :size="20" class="text-blue-600 flex-shrink-0 mt-0.5" />
                                <p class="text-sm text-blue-800">
                                    You can adjust contribution amounts and frequency later. Start with what works for your group.
                                </p>
                            </div>
                        </div>

                        <!-- Step 3: Meeting Schedule -->
                        <div v-if="currentStep === 3" class="space-y-4">
                            <h3 class="font-semibold text-gray-900 text-lg">Meeting Schedule</h3>
                            
                            <!-- Meeting Day -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Regular Meeting Day *</label>
                                <select
                                    v-model="createForm.meeting_day"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                >
                                    <option value="">Select a day</option>
                                    <option value="monday">Monday</option>
                                    <option value="tuesday">Tuesday</option>
                                    <option value="wednesday">Wednesday</option>
                                    <option value="thursday">Thursday</option>
                                    <option value="friday">Friday</option>
                                    <option value="saturday">Saturday</option>
                                    <option value="sunday">Sunday</option>
                                </select>
                                <InputError :message="createForm.errors.meeting_day" />
                            </div>

                            <!-- Meeting Time -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Meeting Time *</label>
                                <div class="relative">
                                    <Calendar class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                    <input
                                        v-model="createForm.meeting_time"
                                        type="time"
                                        class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                    />
                                </div>
                                <InputError :message="createForm.errors.meeting_time" />
                            </div>
                        </div>

                        <!-- Step 4: Personal Details -->
                        <div v-if="currentStep === 4" class="space-y-4">
                            <h3 class="font-semibold text-gray-900 text-lg">Your Personal Details</h3>
                            <p class="text-sm text-gray-600">These details are required for your membership record.</p>

                            <!-- Phone -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Phone Number *</label>
                                <div class="relative">
                                    <Phone class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                    <input
                                        v-model="createForm.phone"
                                        type="tel"
                                        placeholder="+266 5800 0000"
                                        class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                    />
                                </div>
                                <InputError :message="createForm.errors.phone" />
                            </div>

                            <!-- ID Number -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">ID Number *</label>
                                <div class="relative">
                                    <FileText class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                    <input
                                        v-model="createForm.id_number"
                                        type="text"
                                        placeholder="ID Number"
                                        class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                    />
                                </div>
                                <InputError :message="createForm.errors.id_number" />
                            </div>

                            <!-- Address -->
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Physical Address *</label>
                                <div class="relative">
                                    <MapPin class="absolute left-3 top-3 text-gray-400" :size="20" />
                                    <textarea
                                        v-model="createForm.address"
                                        rows="2"
                                        placeholder="Your physical address"
                                        class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none"
                                    ></textarea>
                                </div>
                                <InputError :message="createForm.errors.address" />
                            </div>

                            <!-- Emergency Contact -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-sm font-medium text-gray-700">Emergency Contact Name *</label>
                                    <input
                                        v-model="createForm.emergency_contact_name"
                                        type="text"
                                        placeholder="Name"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                    />
                                    <InputError :message="createForm.errors.emergency_contact_name" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-medium text-gray-700">Emergency Contact Phone *</label>
                                    <input
                                        v-model="createForm.emergency_contact_phone"
                                        type="tel"
                                        placeholder="Phone"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                    />
                                    <InputError :message="createForm.errors.emergency_contact_phone" />
                                </div>
                            </div>

                            <!-- Summary Card -->
                            <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-6 border-2 border-emerald-200 mt-6">
                                <h4 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                    <Check :size="20" class="text-emerald-600" />
                                    <span>Stokvel Summary</span>
                                </h4>
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Name:</span>
                                        <span class="font-medium text-gray-900">{{ createForm.group_name || 'Not set' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Type:</span>
                                        <span class="font-medium text-gray-900 capitalize">{{ createForm.group_type }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Location:</span>
                                        <span class="font-medium text-gray-900">{{ createForm.location || 'Not set' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Contribution:</span>
                                        <span class="font-medium text-gray-900">
                                            LSL {{ createForm.contribution_amount || '0' }} / {{ createForm.contribution_frequency }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Expected Members:</span>
                                        <span class="font-medium text-gray-900">{{ createForm.expected_members || '0' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Meeting:</span>
                                        <span class="font-medium text-gray-900 capitalize">
                                            {{ createForm.meeting_day || 'Not set' }} {{ createForm.meeting_time && `at ${createForm.meeting_time}` }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button
                                type="button"
                                @click="goToPreviousStep"
                                class="flex-1 py-3 px-4 border-2 border-gray-200 rounded-xl font-semibold text-gray-700 hover:bg-gray-50 transition-all flex items-center justify-center gap-2"
                            >
                                <ArrowLeft :size="20" />
                                <span>Back</span>
                            </button>
                            <button
                                v-if="currentStep < totalSteps"
                                type="button"
                                @click="goToNextStep"
                                class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-500 text-white py-3 px-4 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all flex items-center justify-center gap-2"
                            >
                                <span>Continue</span>
                                <ArrowRight :size="20" />
                            </button>
                            <button
                                v-else
                                type="submit"
                                :disabled="createForm.processing"
                                class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-500 text-white py-3 px-4 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all flex items-center justify-center gap-2 disabled:opacity-50"
                            >
                                <span>Create Stokvel</span>
                                <Check :size="20" />
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Join Details Modal -->
                <Dialog 
                    v-model:visible="showJoinDetailsModal" 
                    modal 
                    :closable="true"
                    :draggable="false"
                    :pt="{
                        root: { class: 'max-w-xl w-full mx-4' },
                        mask: { class: 'backdrop-blur-sm bg-black/30' },
                        header: { class: 'bg-gradient-to-br from-emerald-500 to-teal-500 text-white rounded-t-2xl p-6 border-0' },
                        content: { class: 'bg-white rounded-b-2xl p-6 border-0' },
                        closeButton: { class: 'text-white hover:bg-white/20 w-8 h-8 rounded-lg' }
                    }"
                >
                    <template #header>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                                <UserPlus :size="20" />
                            </div>
                            <div>
                                <h3 class="text-xl font-bold">Request to Join</h3>
                                <p class="text-emerald-50 text-sm">Provide your details for the group leader</p>
                            </div>
                        </div>
                    </template>

                    <div class="space-y-5">
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex gap-3">
                            <Info :size="20" class="text-blue-600 flex-shrink-0 mt-0.5" />
                            <p class="text-sm text-blue-800">
                                Your request will be sent to the group leader for approval. Please provide accurate contact details.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                            <div class="relative">
                                <Phone class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                <input 
                                    v-model="joinForm.phone" 
                                    type="tel" 
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all" 
                                    placeholder="+266 5800 0000"
                                />
                            </div>
                            <InputError :message="joinForm.errors.phone" />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">ID Number</label>
                            <div class="relative">
                                <FileText class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                <input 
                                    v-model="joinForm.id_number" 
                                    type="text" 
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all" 
                                    placeholder="ID Number"
                                />
                            </div>
                            <InputError :message="joinForm.errors.id_number" />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Residential Address</label>
                            <div class="relative">
                                <MapPin class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                <textarea 
                                    v-model="joinForm.address" 
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none" 
                                    rows="2"
                                    placeholder="Your physical address"
                                ></textarea>
                            </div>
                            <InputError :message="joinForm.errors.address" />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Message (Optional)</label>
                            <div class="relative">
                                <MessageSquare class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" :size="20" />
                                <textarea 
                                    v-model="joinForm.message" 
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none" 
                                    rows="3"
                                    placeholder="Introduce yourself to the group leader..."
                                ></textarea>
                            </div>
                            <InputError :message="joinForm.errors.message" />
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button 
                                @click="showJoinDetailsModal = false" 
                                type="button"
                                class="flex-1 px-6 py-3 border-2 border-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition-all"
                            >
                                Cancel
                            </button>
                            <button 
                                @click="confirmJoin" 
                                type="button"
                                :disabled="joinForm.processing"
                                class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-500 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                Submit Request
                            </button>
                        </div>
                    </div>
                </Dialog>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fadeIn {
    animation: fadeIn 0.5s ease-out;
}
</style>
