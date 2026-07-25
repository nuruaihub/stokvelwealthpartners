<x-guest-layout>
    <!-- Stokvel Detail View Header -->
    <section class="relative bg-gradient-to-br from-primaryDark via-primaryColor to-slate-900 text-white py-16 lg:py-24 px-5 lg:px-20 overflow-hidden">
        <div class="absolute top-0 left-1/3 w-96 h-96 bg-secondaryColor/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto relative z-10">
            <!-- Back Button -->
            <a href="{{ route('marketplace') }}" class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-wider text-secondaryColor hover:text-white transition mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to Marketplace</span>
            </a>

            <!-- Stokvel Header Info -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                <span class="px-4 py-1.5 rounded-full text-xs font-black bg-secondaryColor/20 text-secondaryColor border border-secondaryColor/30 uppercase tracking-widest">
                    {{ $stokvel['category'] ?? 'General' }} Stokvel
                </span>
                <span class="text-xs text-gray-300 flex items-center space-x-1 font-mono">
                    <svg class="w-4 h-4 text-secondaryColor" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                    <span>ID: {{ $stokvel['random_id'] ?? $stokvel['id'] }}</span>
                </span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black leading-tight text-white mb-3">
                {{ $stokvel['name'] }}
            </h1>
            <p class="text-gray-300 text-sm sm:text-base flex items-center space-x-2 mb-8">
                <svg class="w-4 h-4 text-secondaryColor" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>{{ $stokvel['location'] ?? 'Lesotho' }}</span>
            </p>

            <!-- Metrics Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 mb-10">
                <div>
                    <span class="text-xs text-gray-300 uppercase font-bold tracking-wider">Contribution Amount</span>
                    <p class="text-2xl font-black text-secondaryColor mt-1">R {{ number_format($stokvel['contribution_amount'] ?? 0, 2) }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-300 uppercase font-bold tracking-wider">Frequency</span>
                    <p class="text-xl font-extrabold text-white capitalize mt-1">{{ $stokvel['contribution_frequency'] ?? 'monthly' }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-300 uppercase font-bold tracking-wider">Active Members</span>
                    <p class="text-xl font-extrabold text-white mt-1">{{ $stokvel['members_count'] ?? 1 }} Members</p>
                </div>
            </div>

            <!-- Stokvel Description -->
            <div class="bg-white/5 backdrop-blur-md rounded-3xl p-8 border border-white/10 space-y-8">
                <div>
                    <h3 class="text-xl font-extrabold text-white mb-3">About this Stokvel</h3>
                    <p class="text-gray-300 text-base leading-relaxed whitespace-pre-line">{{ $stokvel['description'] ?? 'No detailed description provided.' }}</p>
                </div>

                <!-- Governance & Rules -->
                @if(!empty($stokvel['public_rules']))
                <div class="p-6 bg-slate-900/80 rounded-2xl border border-secondaryColor/30">
                    <h3 class="text-base font-bold text-secondaryColor mb-2 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Group Rules & Governance Guidelines</span>
                    </h3>
                    <p class="text-gray-200 text-sm whitespace-pre-line leading-relaxed">{{ $stokvel['public_rules'] }}</p>
                </div>
                @endif

                <!-- Prerequisites -->
                <div>
                    <h3 class="text-xl font-extrabold text-white mb-3">Required Credentials to Join</h3>
                    <p class="text-sm text-gray-300 mb-4">The stokvel admin & members require the following prerequisites to be submitted during your application:</p>

                    @php
                        $prereqs = $stokvel['prerequisites'] ?? [];
                        if (is_string($prereqs)) {
                            try { $prereqs = json_decode($prereqs, true); } catch(\Exception $e) { $prereqs = ['id_number']; }
                        }
                    @endphp

                    @if(!empty($prereqs) && is_array($prereqs))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($prereqs as $req)
                                <div class="p-4 bg-slate-900 border border-white/10 rounded-xl flex items-center space-x-3 text-sm text-gray-200">
                                    <span class="w-2.5 h-2.5 rounded-full bg-secondaryColor"></span>
                                    <span class="font-semibold capitalize">{{ str_replace('_', ' ', $req) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400">Basic contact & ID verification only.</p>
                    @endif
                </div>

                <!-- CTA Join Action -->
                <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <span class="text-xs text-gray-400">Ready to join this stokvel?</span>
                        <p class="text-sm font-bold text-white">Create an account on the Stokvel Wealth Partners App to submit your credentials.</p>
                    </div>

                    <a href="{{ $appBaseUrl }}/register?code={{ $stokvel['invitation_code'] ?? $stokvel['random_id'] }}" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-secondaryColor to-goldLight text-primaryDark font-black text-base rounded-2xl shadow-xl hover:scale-105 transition-all duration-300 text-center">
                        Apply to Join Stokvel
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
