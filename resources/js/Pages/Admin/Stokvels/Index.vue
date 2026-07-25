<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { ref, watch } from "vue";
import { router, Link, useForm } from "@inertiajs/vue3";
import { Layers, Search, CheckCircle, XCircle, Globe, Lock, ShieldCheck } from "lucide-vue-next";

const props = defineProps({
    stokvels: Object,
    filters: Object,
});

const search = ref(props.filters?.search || "");
const selectedStokvelForRejection = ref(null);
const rejectionReason = ref("");

watch(search, (val) => {
    router.get(
        route("admin.stokvels"),
        { search: val },
        { preserveState: true, replace: true }
    );
});

const toggleStatus = (stokvelId) => {
    router.post(route("admin.stokvels.toggle-status", stokvelId), {}, { preserveScroll: true });
};

const approvePublic = (stokvelId) => {
    router.post(route("admin.stokvels.approve-public", stokvelId), {}, { preserveScroll: true });
};

const rejectPublic = () => {
    if (!selectedStokvelForRejection.value || !rejectionReason.value) return;
    router.post(
        route("admin.stokvels.reject-public", selectedStokvelForRejection.value.id),
        { reason: rejectionReason.value },
        {
            preserveScroll: true,
            onSuccess: () => {
                selectedStokvelForRejection.value = null;
                rejectionReason.value = "";
            }
        }
    );
};

const formatMoney = (val) => {
    return new Intl.NumberFormat("en-ZA", {
        style: "currency",
        currency: "ZAR",
    }).format(val || 0);
};
</script>

<template>
    <AdminLayout title="Manage Stokvel Groups & Marketplace Verification">
        <div class="space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-white">Stokvel Groups & Marketplace Verification</h1>
                    <p class="text-xs text-slate-400 mt-1">Verify public marketplace stokvel listings, audit rules, and manage platform-wide statuses.</p>
                </div>

                <!-- Search Input -->
                <div class="relative w-full md:w-72">
                    <Search :size="16" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search groups or codes..."
                        class="w-full pl-10 pr-4 py-2 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-emerald-500"
                    />
                </div>
            </div>

            <!-- Table -->
            <div class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden shadow-lg">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead class="bg-slate-900/80 uppercase tracking-wider text-slate-400 font-semibold border-b border-slate-800">
                            <tr>
                                <th class="p-4">Group Name / ID</th>
                                <th class="p-4">Category</th>
                                <th class="p-4">Contribution</th>
                                <th class="p-4">Leader</th>
                                <th class="p-4">Members</th>
                                <th class="p-4">Marketplace Status</th>
                                <th class="p-4">App Status</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            <tr v-for="s in stokvels.data" :key="s.id" class="hover:bg-slate-900/40 transition-colors">
                                <td class="p-4 font-bold text-white">
                                    <div>{{ s.name }}</div>
                                    <span class="text-[10px] font-mono text-emerald-400 font-normal">ID: {{ s.random_id || s.invitation_code }}</span>
                                </td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded-full bg-slate-900 border border-slate-700 text-slate-300">
                                        {{ s.category || s.type }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    {{ formatMoney(s.contribution_amount) }} <span class="text-[10px] text-slate-500">/ {{ s.contribution_frequency }}</span>
                                </td>
                                <td class="p-4">{{ s.creator_name }}</td>
                                <td class="p-4 font-semibold text-slate-200">{{ s.members_count }}</td>

                                <!-- Marketplace Public Status Badge -->
                                <td class="p-4">
                                    <div v-if="s.is_public || s.public_status !== 'none'">
                                        <span v-if="s.public_status === 'pending_approval'" class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-500/20 text-amber-400 border border-amber-500/30 inline-flex items-center space-x-1">
                                            <span>PENDING VERIFICATION</span>
                                        </span>
                                        <span v-else-if="s.public_status === 'approved'" class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 inline-flex items-center space-x-1">
                                            <span>PUBLIC APPROVED</span>
                                        </span>
                                        <span v-else-if="s.public_status === 'rejected'" class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-red-500/20 text-red-400 border border-red-500/30 inline-flex items-center space-x-1">
                                            <span>PUBLIC DECLINED</span>
                                        </span>
                                    </div>
                                    <div v-else>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-900 text-slate-500 border border-slate-800">Private</span>
                                    </div>
                                </td>

                                <td class="p-4">
                                    <span
                                        :class="[
                                            'px-2 py-0.5 rounded-full font-bold text-[10px]',
                                            s.is_active ? 'bg-emerald-500/15 text-emerald-400' : 'bg-red-500/15 text-red-400'
                                        ]"
                                    >
                                        {{ s.is_active ? 'ACTIVE' : 'DEACTIVATED' }}
                                    </span>
                                </td>

                                <td class="p-4 text-right flex items-center justify-end gap-2">
                                    <!-- Public Approve / Decline Buttons -->
                                    <template v-if="s.public_status === 'pending_approval'">
                                        <button
                                            @click="approvePublic(s.id)"
                                            class="px-2.5 py-1 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold rounded-lg text-xs transition-all flex items-center space-x-1 shadow-sm"
                                        >
                                            <CheckCircle :size="12" />
                                            <span>Approve</span>
                                        </button>
                                        <button
                                            @click="selectedStokvelForRejection = s"
                                            class="px-2.5 py-1 bg-red-500/20 hover:bg-red-500/30 text-red-400 font-bold rounded-lg text-xs border border-red-500/30 transition-all flex items-center space-x-1"
                                        >
                                            <XCircle :size="12" />
                                            <span>Decline</span>
                                        </button>
                                    </template>

                                    <Link
                                        :href="route('admin.stokvels.show', s.id)"
                                        class="px-3 py-1 bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-slate-200 rounded-lg transition-all"
                                    >
                                        Members & Audit
                                    </Link>
                                    <button
                                        @click="toggleStatus(s.id)"
                                        :class="[
                                            'px-3 py-1 rounded-lg text-xs font-semibold transition-all inline-flex items-center gap-1.5',
                                            s.is_active
                                                ? 'bg-red-500/10 text-red-400 hover:bg-red-500/20 border border-red-500/20'
                                                : 'bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 border border-emerald-500/20'
                                        ]"
                                    >
                                        <span>{{ s.is_active ? 'Deactivate' : 'Activate' }}</span>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="stokvels.data.length === 0">
                                <td colspan="8" class="p-8 text-center text-slate-500">
                                    No Stokvel groups found matching your search.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Rejection Reason Modal -->
        <div v-if="selectedStokvelForRejection" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                <h3 class="text-lg font-bold text-white">Decline Public Stokvel Request</h3>
                <p class="text-xs text-slate-400">Specify why the public marketplace request for <strong class="text-white">{{ selectedStokvelForRejection.name }}</strong> is being declined:</p>

                <textarea
                    v-model="rejectionReason"
                    rows="3"
                    placeholder="Enter reason for rejection (visible to stokvel admin)..."
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl p-3 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-red-500"
                ></textarea>

                <div class="flex justify-end space-x-2 pt-2">
                    <button @click="selectedStokvelForRejection = null" class="px-4 py-2 bg-slate-800 text-slate-300 rounded-xl text-xs font-semibold">Cancel</button>
                    <button @click="rejectPublic" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl text-xs">Confirm Decline</button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
