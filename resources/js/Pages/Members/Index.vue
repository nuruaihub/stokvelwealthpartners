<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Users, Search, Plus, UserCheck, ThumbsUp, ThumbsDown, MessageSquare, Globe, Lock, FileText, CheckCircle, XCircle } from 'lucide-vue-next';
import { ref, computed } from 'vue';
import { Link, useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    members: {
        type: Array,
        default: () => []
    },
    pendingRequests: {
        type: Array,
        default: () => []
    },
    stokvel: Object,
    currentUser: Object,
});

const searchQuery = ref('');
const activeTab = ref('members'); // 'members' | 'requests' | 'settings'

const filteredMembers = computed(() => {
    if (!searchQuery.value) return props.members;
    const query = searchQuery.value.toLowerCase();
    return props.members.filter(member => 
        member.name.toLowerCase().includes(query) || 
        member.role.toLowerCase().includes(query)
    );
});

const commentText = ref({});

const getRoleColor = (role) => {
    switch(role.toLowerCase()) {
        case 'chairperson': return 'bg-purple-100 text-purple-700';
        case 'treasurer': return 'bg-blue-100 text-blue-700';
        case 'secretary': return 'bg-pink-100 text-pink-700';
        default: return 'bg-gray-100 text-gray-700';
    }
};

const submitVote = (requestId, voteType) => {
    router.post(route('join-requests.vote', requestId), {
        vote: voteType,
    }, { preserveScroll: true });
};

const submitComment = (requestId) => {
    if (!commentText.value[requestId]) return;
    router.post(route('join-requests.comment', requestId), {
        comment: commentText.value[requestId],
    }, {
        preserveScroll: true,
        onSuccess: () => {
            commentText.value[requestId] = '';
        }
    });
};

const approveRequest = (requestId) => {
    router.post(route('join-requests.approve', requestId), {}, { preserveScroll: true });
};

const rejectRequest = (requestId) => {
    router.post(route('join-requests.reject', requestId), {}, { preserveScroll: true });
};

// Stokvel Public Visibility Settings Form
const publicSettingsForm = useForm({
    is_public: props.stokvel?.is_public || false,
    category: props.stokvel?.category || 'Savings',
    prerequisites: props.stokvel?.prerequisites || ['id_number', 'proof_of_residence'],
    public_rules: props.stokvel?.public_rules || '',
});

const updatePublicSettings = () => {
    publicSettingsForm.post(route('stokvels.public-settings'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout title="Members & Join Requests">
        <div class="space-y-6">
            <!-- Header & Stats Bar -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-gradient-to-br from-orange-400 to-orange-500 rounded-2xl p-6 text-white shadow-lg">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <Users :size="20" />
                        </div>
                        <span class="font-medium text-orange-50">Active Members</span>
                    </div>
                    <p class="text-3xl font-bold">{{ members.length }}</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                            <UserCheck :size="20" class="text-emerald-600" />
                        </div>
                        <span class="font-medium text-gray-500">Pending Requests</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-900">{{ pendingRequests.length }}</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase text-gray-400 block mb-1">Marketplace Visibility</span>
                        <div class="flex items-center space-x-2">
                            <span :class="['w-2.5 h-2.5 rounded-full', stokvel?.is_public ? 'bg-emerald-500' : 'bg-gray-400']"></span>
                            <span class="font-bold text-gray-900 text-lg">{{ stokvel?.is_public ? 'Public' : 'Private' }}</span>
                        </div>
                    </div>
                    <button @click="activeTab = 'settings'" class="px-3 py-1.5 text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg transition">
                        Manage Settings
                    </button>
                </div>
            </div>

            <!-- Tabs Header -->
            <div class="flex border-b border-gray-200">
                <button
                    @click="activeTab = 'members'"
                    :class="['px-6 py-3 font-semibold text-sm border-b-2 transition-all', activeTab === 'members' ? 'border-emerald-500 text-emerald-600' : 'border-transparent text-gray-500 hover:text-gray-700']"
                >
                    Current Members ({{ members.length }})
                </button>
                <button
                    @click="activeTab = 'requests'"
                    :class="['px-6 py-3 font-semibold text-sm border-b-2 transition-all flex items-center space-x-2', activeTab === 'requests' ? 'border-emerald-500 text-emerald-600' : 'border-transparent text-gray-500 hover:text-gray-700']"
                >
                    <span>Marketplace Join Requests</span>
                    <span v-if="pendingRequests.length" class="px-2 py-0.5 text-xs bg-emerald-500 text-white rounded-full font-bold">
                        {{ pendingRequests.length }}
                    </span>
                </button>
                <button
                    v-if="currentUser?.is_leader"
                    @click="activeTab = 'settings'"
                    :class="['px-6 py-3 font-semibold text-sm border-b-2 transition-all', activeTab === 'settings' ? 'border-emerald-500 text-emerald-600' : 'border-transparent text-gray-500 hover:text-gray-700']"
                >
                    Marketplace & Prerequisite Settings
                </button>
            </div>

            <!-- TAB 1: Current Members -->
            <div v-if="activeTab === 'members'" class="space-y-6">
                <!-- Actions Bar -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <Search :size="20" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                        <input 
                            v-model="searchQuery"
                            type="text" 
                            placeholder="Search members..." 
                            class="w-full pl-10 pr-4 py-3 bg-white border-none rounded-xl shadow-sm focus:ring-2 focus:ring-emerald-500/20 text-gray-900 placeholder-gray-400"
                        >
                    </div>
                    <Link v-if="currentUser?.is_leader" :href="route('members.create')" class="bg-gray-900 text-white px-6 rounded-xl shadow-lg hover:bg-gray-800 transition-colors flex items-center justify-center gap-2">
                        <Plus :size="20" />
                        <span class="font-medium">Add Member</span>
                    </Link>
                </div>

                <!-- Members Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <Link 
                        v-for="member in filteredMembers" 
                        :key="member.id"
                        :href="route('members.show', member.id)"
                        class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-emerald-200 transition-all group cursor-pointer"
                    >
                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-14 h-14 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0 ring-2 ring-transparent group-hover:ring-emerald-500 transition-all">
                                <img :src="member.avatar_url" :alt="member.name" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-gray-900 mb-1 truncate group-hover:text-emerald-600 transition-colors">{{ member.name }}</h3>
                                <span :class="['px-2.5 py-1 rounded-full text-xs font-semibold inline-block', getRoleColor(member.role)]">
                                    {{ member.role }}
                                </span>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                            <span>Joined {{ member.joined_date }}</span>
                            <span class="font-semibold text-emerald-600">R {{ Number(member.contributions).toLocaleString() }}</span>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- TAB 2: Marketplace Join Requests & Voting / Discussion -->
            <div v-else-if="activeTab === 'requests'" class="space-y-6">
                <div v-if="pendingRequests.length === 0" class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-sm">
                    <UserCheck :size="48" class="mx-auto text-gray-300 mb-3" />
                    <h3 class="text-lg font-bold text-gray-900">No Pending Join Requests</h3>
                    <p class="text-sm text-gray-500 mt-1">When prospective members apply via the public marketplace, their applications will appear here for voting and review.</p>
                </div>

                <div v-else class="space-y-6">
                    <div
                        v-for="req in pendingRequests"
                        :key="req.id"
                        class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm space-y-6"
                    >
                        <!-- Request Header -->
                        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">{{ req.user?.name }}</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Applied {{ new Date(req.created_at).toLocaleDateString() }} • {{ req.phone }} • {{ req.user?.email }}</p>
                            </div>

                            <div class="flex items-center space-x-2">
                                <span class="px-3 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-full border border-amber-200">
                                    Pending Member Review
                                </span>
                            </div>
                        </div>

                        <!-- Applicant Motivation & Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl text-sm">
                            <div>
                                <span class="text-xs font-semibold text-gray-500 uppercase block mb-1">Motivation / Introduction</span>
                                <p class="text-gray-800 italic">"{{ req.motivation || req.message || 'No motivation provided.' }}"</p>
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-gray-500 uppercase block mb-1">Applicant Details</span>
                                <p class="text-gray-700"><strong>ID Number:</strong> {{ req.id_number }}</p>
                                <p class="text-gray-700"><strong>Address:</strong> {{ req.address }}</p>
                            </div>
                        </div>

                        <!-- Submitted Prerequisite Documents -->
                        <div v-if="req.submitted_documents && Object.keys(req.submitted_documents).length">
                            <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Submitted Prerequisite Verification Documents</h4>
                            <div class="flex flex-wrap gap-2">
                                <div
                                    v-for="(doc, key) in req.submitted_documents"
                                    :key="key"
                                    class="px-3 py-2 bg-emerald-50 border border-emerald-200 rounded-xl text-xs flex items-center space-x-2"
                                >
                                    <FileText :size="16" class="text-emerald-600" />
                                    <span class="font-medium text-emerald-900 capitalize">{{ key.replace('_', ' ') }}:</span>
                                    <span class="text-emerald-700 font-mono">{{ doc.name || 'Submitted' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Member Voting Bar -->
                        <div class="p-4 bg-emerald-50/60 rounded-xl border border-emerald-100 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <h4 class="text-xs font-bold text-emerald-900 uppercase">Member Votes</h4>
                                <div class="flex items-center space-x-4 mt-1 text-sm font-semibold text-gray-700">
                                    <span class="text-emerald-600 flex items-center space-x-1">
                                        <ThumbsUp :size="16" />
                                        <span>{{ req.votes?.filter(v => v.vote === 'approve').length || 0 }} Approve</span>
                                    </span>
                                    <span class="text-red-500 flex items-center space-x-1">
                                        <ThumbsDown :size="16" />
                                        <span>{{ req.votes?.filter(v => v.vote === 'reject').length || 0 }} Reject</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Vote Buttons -->
                            <div class="flex items-center space-x-2">
                                <button
                                    @click="submitVote(req.id, 'approve')"
                                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-xs flex items-center space-x-1 transition shadow-sm"
                                >
                                    <ThumbsUp :size="14" />
                                    <span>Vote Yes</span>
                                </button>
                                <button
                                    @click="submitVote(req.id, 'reject')"
                                    class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 font-semibold rounded-xl text-xs flex items-center space-x-1 transition"
                                >
                                    <ThumbsDown :size="14" />
                                    <span>Vote No</span>
                                </button>
                            </div>
                        </div>

                        <!-- Discussion / Comments -->
                        <div class="space-y-3 pt-2">
                            <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider flex items-center space-x-1">
                                <MessageSquare :size="14" />
                                <span>Member Discussion ({{ req.comments?.length || 0 }})</span>
                            </h4>

                            <div class="space-y-2 max-h-40 overflow-y-auto pr-1">
                                <div v-for="c in req.comments" :key="c.id" class="p-3 bg-gray-50 rounded-xl text-xs border border-gray-100">
                                    <span class="font-bold text-gray-900">{{ c.user?.name }}:</span>
                                    <span class="text-gray-700 ml-1">{{ c.comment }}</span>
                                    <span class="text-[10px] text-gray-400 block mt-0.5">{{ new Date(c.created_at).toLocaleTimeString() }}</span>
                                </div>
                            </div>

                            <div class="flex space-x-2">
                                <input
                                    v-model="commentText[req.id]"
                                    type="text"
                                    placeholder="Add a comment for other members..."
                                    class="flex-1 px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500"
                                    @keyup.enter="submitComment(req.id)"
                                />
                                <button
                                    @click="submitComment(req.id)"
                                    class="px-3 py-2 bg-gray-900 text-white rounded-xl text-xs font-semibold hover:bg-gray-800"
                                >
                                    Comment
                                </button>
                            </div>
                        </div>

                        <!-- Final Admin Action -->
                        <div v-if="currentUser?.is_leader" class="pt-4 border-t border-gray-100 flex items-center justify-end space-x-3">
                            <button
                                @click="rejectRequest(req.id)"
                                class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 font-semibold rounded-xl text-xs flex items-center space-x-1"
                            >
                                <XCircle :size="14" />
                                <span>Reject Applicant</span>
                            </button>
                            <button
                                @click="approveRequest(req.id)"
                                class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs flex items-center space-x-1 shadow-md shadow-emerald-500/20"
                            >
                                <CheckCircle :size="14" />
                                <span>Final Approve & Admit Member</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: Stokvel Public Settings (Leader Only) -->
            <div v-else-if="activeTab === 'settings' && currentUser?.is_leader" class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
                <div class="border-b border-gray-100 pb-4">
                    <h3 class="text-xl font-bold text-gray-900">Stokvel Marketplace Settings</h3>
                    <p class="text-xs text-gray-500">Manage whether your stokvel appears on the public marketplace and set prerequisite join credentials.</p>
                </div>

                <form @submit.prevent="updatePublicSettings" class="space-y-6 max-w-2xl">
                    <!-- Public Toggle -->
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">List Stokvel Publicly</h4>
                            <p class="text-xs text-gray-500">Allow public visitors on the landing page/marketplace to discover your stokvel and apply.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" v-model="publicSettingsForm.is_public" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                        </label>
                    </div>

                    <!-- Category -->
                    <div class="space-y-2">
                        <label class="text-xs font-semibold uppercase text-gray-700">Marketplace Category</label>
                        <select v-model="publicSettingsForm.category" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-900">
                            <option value="Property">Property</option>
                            <option value="Investment">Investment</option>
                            <option value="Grocery">Grocery</option>
                            <option value="Savings">Savings</option>
                            <option value="Rotational">Rotational</option>
                            <option value="Social">Social</option>
                            <option value="Burial">Burial</option>
                        </select>
                    </div>

                    <!-- Prerequisites -->
                    <div class="space-y-2">
                        <label class="text-xs font-semibold uppercase text-gray-700">Required Prerequisite Documents for Applicants</label>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <label v-for="prereq in [
                                { id: 'id_number', label: 'National ID / Passport' },
                                { id: 'proof_of_residence', label: 'Proof of Residence' },
                                { id: 'proof_of_employment', label: 'Employment Confirmation' },
                                { id: 'bank_statement', label: '3 Months Bank Statement' },
                                { id: 'motivation', label: 'Motivation Letter' },
                            ]" :key="prereq.id" class="flex items-center space-x-2 bg-gray-50 p-3 rounded-xl border border-gray-200 cursor-pointer">
                                <input type="checkbox" :value="prereq.id" v-model="publicSettingsForm.prerequisites" class="rounded text-emerald-600 focus:ring-emerald-500">
                                <span class="text-gray-800 font-medium">{{ prereq.label }}</span>
                            </label>
                        </div>
                    </div>

                    <!-- Public Governance Rules -->
                    <div class="space-y-2">
                        <label class="text-xs font-semibold uppercase text-gray-700">Public Guidelines & Rules</label>
                        <textarea v-model="publicSettingsForm.public_rules" rows="4" placeholder="Enter membership criteria, rules, or obligations shown to applicants..." class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm text-gray-900"></textarea>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit" :disabled="publicSettingsForm.processing" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-emerald-500/20">
                            Save Public Marketplace Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
