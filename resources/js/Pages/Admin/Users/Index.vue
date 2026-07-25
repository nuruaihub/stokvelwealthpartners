<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { ref, watch } from "vue";
import { router, Link } from "@inertiajs/vue3";
import { Users, Search, Shield } from "lucide-vue-next";

const props = defineProps({
    users: Object,
    filters: Object,
});

const search = ref(props.filters?.search || "");

watch(search, (val) => {
    router.get(
        route("admin.users"),
        { search: val },
        { preserveState: true, replace: true }
    );
});
</script>

<template>
    <AdminLayout title="Financial Profiles">
        <div class="space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-white">Financial Profiles Registry</h1>
                    <p class="text-xs text-slate-400 mt-1">Platform user profiles and regulatory microfinance membership stats (1 to 15 groups rule).</p>
                </div>

                <!-- Search Input -->
                <div class="relative w-full md:w-72">
                    <Search :size="16" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search profiles or email..."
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
                                <th class="p-4">User ID</th>
                                <th class="p-4">Full Name</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Stokvel Groups</th>
                                <th class="p-4">Onboarding</th>
                                <th class="p-4">Role</th>
                                <th class="p-4">Joined Date</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            <tr v-for="u in users.data" :key="u.id" class="hover:bg-slate-900/40 transition-colors">
                                <td class="p-4 font-mono text-slate-400">
                                    {{ u.random_id || 'ID_' + u.id }}
                                </td>
                                <td class="p-4 font-bold text-white">
                                    {{ u.name }}
                                </td>
                                <td class="p-4 font-mono text-slate-300">
                                    {{ u.email }}
                                </td>
                                <td class="p-4 font-semibold">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-bold">
                                        {{ u.stokvels_count }} / 15
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span
                                        :class="[
                                            'px-2 py-0.5 rounded-full font-bold text-[10px]',
                                            u.onboarding_completed ? 'bg-emerald-500/15 text-emerald-400' : 'bg-amber-500/15 text-amber-400'
                                        ]"
                                    >
                                        {{ u.onboarding_completed ? 'COMPLETED' : 'PENDING' }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span v-if="u.is_superadmin" class="px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-400 border border-amber-500/20 font-bold text-[10px]">
                                        SUPERADMIN
                                    </span>
                                    <span v-else class="text-slate-400">Member Profile</span>
                                </td>
                                <td class="p-4 text-slate-400">
                                    {{ u.created_at }}
                                </td>
                                <td class="p-4 text-right">
                                    <Link
                                        :href="route('admin.users.show', u.id)"
                                        class="px-3 py-1 bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-slate-200 rounded-lg transition-all"
                                    >
                                        Profile & Activity
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="users.data.length === 0">
                                <td colspan="7" class="p-8 text-center text-slate-500">
                                    No user profiles found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
