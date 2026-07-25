<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Users, MapPin, DollarSign, Calendar, ShieldCheck, FileText, CheckCircle, Upload, Send } from 'lucide-vue-next';

const props = defineProps({
    stokvel: Object,
    hasExistingRequest: Boolean,
    isAlreadyMember: Boolean,
    auth: Object,
});

const showApplyModal = ref(false);

const form = useForm({
    phone: '',
    id_number: '',
    address: '',
    message: '',
    motivation: '',
    documents: {},
});

const submitApplication = () => {
    form.post(route('marketplace.join', props.stokvel.random_id || props.stokvel.id), {
        onSuccess: () => {
            showApplyModal.value = false;
        },
    });
};

const handleFileUpload = (event, key) => {
    form.documents[key] = event.target.files[0];
};

const formatMoney = (val) => {
    return new Intl.NumberFormat('en-ZA', {
        style: 'currency',
        currency: 'ZAR',
    }).format(val || 0);
};
</script>

<template>
    <AppLayout :title="stokvel.name">
        <div class="max-w-5xl mx-auto space-y-6">
            <!-- Back Button -->
            <Link :href="route('marketplace.index')" class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-wider text-gray-500 hover:text-gray-900 transition">
                <ArrowLeft :size="16" />
                <span>Back to Marketplace</span>
            </Link>

            <!-- Main Stokvel Profile Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-100 shadow-sm space-y-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none"></div>

                <!-- Category & Meta -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-wider">
                        {{ stokvel.category || 'General' }} Stokvel
                    </span>
                    <span class="text-xs font-mono font-semibold text-gray-500">
                        ID: {{ stokvel.random_id || stokvel.id }}
                    </span>
                </div>

                <!-- Title & Location -->
                <div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-2">{{ stokvel.name }}</h1>
                    <p class="text-xs text-gray-500 flex items-center space-x-1 font-medium">
                        <MapPin :size="14" class="text-emerald-600" />
                        <span>{{ stokvel.location }}</span>
                    </p>
                </div>

                <!-- Key Financial Metrics Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 bg-gray-50 rounded-2xl p-6 border border-gray-100">
                    <div>
                        <span class="text-[11px] uppercase font-bold text-gray-400">Monthly Contribution</span>
                        <p class="text-2xl font-black text-emerald-600 mt-1">{{ formatMoney(stokvel.contribution_amount) }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] uppercase font-bold text-gray-400">Contribution Frequency</span>
                        <p class="text-lg font-bold text-gray-900 capitalize mt-1">{{ stokvel.contribution_frequency }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] uppercase font-bold text-gray-400">Active Membership</span>
                        <p class="text-lg font-bold text-gray-900 mt-1">{{ stokvel.members_count || 1 }} Members</p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">About this Stokvel</h3>
                    <p class="text-gray-700 text-sm leading-relaxed whitespace-pre-line">{{ stokvel.description || 'No description provided.' }}</p>
                </div>

                <!-- Governance Guidelines -->
                <div v-if="stokvel.public_rules" class="p-5 bg-amber-50 rounded-2xl border border-amber-200">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-900 mb-1 flex items-center space-x-1.5">
                        <ShieldCheck :size="16" class="text-amber-600" />
                        <span>Group Guidelines & Governance Rules</span>
                    </h3>
                    <p class="text-gray-800 text-xs sm:text-sm whitespace-pre-line leading-relaxed">{{ stokvel.public_rules }}</p>
                </div>

                <!-- Prerequisites -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Required Credentials for Joining</h3>
                    <p class="text-xs text-gray-500 mb-4">The stokvel admin & members require the following documents/information to evaluate your request:</p>

                    <div v-if="stokvel.prerequisites && stokvel.prerequisites.length" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div v-for="req in stokvel.prerequisites" :key="req" class="p-3 bg-gray-50 border border-gray-200 rounded-xl flex items-center space-x-3 text-xs text-gray-800">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="font-semibold capitalize">{{ req.replace('_', ' ') }}</span>
                        </div>
                    </div>
                    <div v-else class="text-xs text-gray-500">Basic contact & ID verification only.</div>
                </div>

                <!-- Action CTA Button -->
                <div class="pt-6 border-t border-gray-100">
                    <template v-if="isAlreadyMember">
                        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 font-semibold text-center text-sm">
                            You are an active member of this Stokvel.
                        </div>
                    </template>
                    <template v-else-if="hasExistingRequest">
                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 font-semibold text-center text-sm">
                            Your application to join this Stokvel is under democratic review by active members.
                        </div>
                    </template>
                    <template v-else>
                        <button
                            @click="showApplyModal = true"
                            class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-base rounded-2xl shadow-lg shadow-emerald-500/20 transition"
                        >
                            Request to Join Stokvel
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Join Request Modal -->
        <div v-if="showApplyModal" class="fixed inset-0 z-50 bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 max-h-[90vh] overflow-y-auto shadow-2xl border border-gray-100">
                <div class="flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
                    <h3 class="text-xl font-bold text-gray-900">Application: {{ stokvel.name }}</h3>
                    <button @click="showApplyModal = false" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                </div>

                <form @submit.prevent="submitApplication" class="space-y-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-700 mb-1">Phone Number *</label>
                        <input v-model="form.phone" type="text" required placeholder="+27 82 000 0000" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-900" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-700 mb-1">National ID / Passport Number *</label>
                        <input v-model="form.id_number" type="text" required placeholder="ID Number" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-900" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-700 mb-1">Residential Address *</label>
                        <textarea v-model="form.address" required rows="2" placeholder="Full residential address..." class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 text-sm text-gray-900"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-700 mb-1">Motivation / Introduction for Members</label>
                        <textarea v-model="form.motivation" rows="3" placeholder="Explain why you want to join and how you will contribute..." class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 text-sm text-gray-900"></textarea>
                    </div>

                    <!-- Uploads -->
                    <div v-if="stokvel.prerequisites && stokvel.prerequisites.length" class="space-y-4 pt-4 border-t border-gray-100">
                        <h4 class="text-xs font-bold text-gray-900 uppercase">Required Verification Documents</h4>

                        <div v-for="req in stokvel.prerequisites" :key="req" class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <label class="block text-xs font-semibold uppercase text-gray-700 mb-2">Upload {{ req.replace('_', ' ') }}</label>
                            <input @change="handleFileUpload($event, req)" type="file" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-gray-200 file:text-gray-800 hover:file:bg-gray-300" />
                        </div>
                    </div>

                    <div class="pt-6 flex justify-end space-x-3">
                        <button type="button" @click="showApplyModal = false" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-semibold">Cancel</button>
                        <button type="submit" :disabled="form.processing" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition">
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
