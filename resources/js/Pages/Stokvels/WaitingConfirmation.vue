<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Clock, ShieldAlert, LogOut, RefreshCw } from 'lucide-vue-next';

const props = defineProps({
    stokvel: Object,
});

const logout = () => {
    useForm({}).post(route('logout'));
};
</script>

<template>
    <Head title="Awaiting Verification - Public Stokvel" />

    <div class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center p-4 selection:bg-emerald-500 selection:text-slate-950 font-sans">
        <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Icon Header -->
            <div class="w-20 h-20 mx-auto rounded-3xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center mb-6 shadow-xl">
                <Clock :size="36" class="animate-pulse" />
            </div>

            <!-- Rejection Notice or Pending Notice -->
            <template v-if="stokvel?.public_status === 'rejected'">
                <h2 class="text-2xl font-extrabold text-white mb-2">Public Request Declined</h2>
                <p class="text-xs text-slate-400 mb-6">Super Admin reviewed your public listing request and provided feedback.</p>

                <div class="p-4 bg-red-500/10 border border-red-500/20 rounded-2xl text-red-300 text-xs text-left mb-6 space-y-1">
                    <span class="font-bold block uppercase text-[10px] text-red-400">Reason for Rejection:</span>
                    <p class="italic">"{{ stokvel?.public_rejection_reason || 'Does not comply with community guidelines.' }}"</p>
                </div>
            </template>
            <template v-else>
                <h2 class="text-2xl font-extrabold text-white mb-2">Awaiting Verification</h2>
                <p class="text-sm text-slate-400 mb-6">Your public stokvel <strong class="text-emerald-400">{{ stokvel?.name }}</strong> has been submitted and is currently pending verification by Super Admin.</p>

                <div class="p-4 bg-slate-950 border border-slate-800 rounded-2xl text-xs text-slate-300 text-left mb-6 space-y-2">
                    <div class="flex items-center space-x-2 text-amber-400 font-semibold">
                        <ShieldAlert :size="16" />
                        <span>Security & Governance Audit</span>
                    </div>
                    <p class="text-slate-400 text-[11px] leading-relaxed">
                        To maintain high quality on the Public Stokvel Marketplace, our administration team reviews all new public groups before making them accessible to members.
                    </p>
                </div>
            </template>

            <!-- Actions -->
            <div class="space-y-3">
                <button
                    @click="window.location.reload()"
                    class="w-full py-3 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl text-sm transition flex items-center justify-center space-x-2"
                >
                    <RefreshCw :size="16" />
                    <span>Check Verification Status</span>
                </button>

                <button
                    @click="logout"
                    class="w-full py-3 bg-red-500/10 hover:bg-red-500/20 text-red-400 font-semibold rounded-xl text-sm transition flex items-center justify-center space-x-2 border border-red-500/20"
                >
                    <LogOut :size="16" />
                    <span>Sign Out</span>
                </button>
            </div>
        </div>
    </div>
</template>
