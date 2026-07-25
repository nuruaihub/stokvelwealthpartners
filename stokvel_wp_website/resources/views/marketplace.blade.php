<x-guest-layout>
    <!-- Hero Section: Marketplace -->
    <section class="relative bg-gradient-to-br from-primaryDark via-primaryColor to-slate-900 text-white py-16 lg:py-24 px-5 lg:px-20 overflow-hidden">
        <!-- Ambient Glow Effects -->
        <div class="absolute top-0 left-1/3 w-96 h-96 bg-secondaryColor/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-extrabold bg-secondaryColor/20 text-secondaryColor border border-secondaryColor/30 uppercase tracking-widest mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Verified Group Directory
            </span>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black leading-tight">
                Stokvel <span class="text-transparent bg-clip-text bg-gradient-to-r from-secondaryColor via-goldLight to-amber-300">Marketplace</span>
            </h1>

            <p class="text-gray-300 text-base sm:text-lg max-w-3xl mx-auto mt-4 leading-relaxed">
                Discover, evaluate, and apply to join trusted, public stokvels across Lesotho. Filter by investment category, view rules and financial targets, and submit your membership application.
            </p>

            <!-- Search & Filter Bar Container (Alpine Component) -->
            <div x-data="marketplaceApp()" class="mt-10 max-w-7xl mx-auto">
                
                <!-- Search Input Bar -->
                <div class="relative bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/20 shadow-2xl flex items-center">
                    <svg class="w-6 h-6 text-gray-400 ml-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input 
                        type="text" 
                        x-model="searchQuery" 
                        placeholder="Search stokvels by name, location, or goal..." 
                        class="w-full bg-transparent border-0 focus:ring-0 text-white placeholder-gray-400 px-4 text-sm sm:text-base font-medium outline-none"
                    />
                    <button 
                        @click="searchQuery = ''" 
                        x-show="searchQuery.length > 0" 
                        class="text-gray-400 hover:text-white px-3 text-xs uppercase font-bold"
                    >
                        Clear
                    </button>
                </div>

                <!-- Category Filters -->
                <div class="mt-6 flex items-center justify-center flex-wrap gap-2 sm:gap-3">
                    <template x-for="cat in categories" :key="cat">
                        <button 
                            @click="selectedCategory = cat" 
                            :class="selectedCategory === cat ? 'bg-secondaryColor text-primaryDark shadow-lg scale-105 font-extrabold border-secondaryColor' : 'bg-white/10 text-gray-200 hover:bg-white/20 font-medium border-white/10'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all border duration-200"
                            x-text="cat"
                        ></button>
                    </template>
                </div>

                <!-- Main Grid Section -->
                <section class="py-16 text-left">
                    <!-- Cards Grid (3 columns per row in max-w-7xl container) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <template x-for="stokvel in filteredStokvels" :key="stokvel.id">
                            <div class="group bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:-translate-y-1 flex flex-col justify-between">
                                
                                <!-- Card Header Image / Gradient Accent -->
                                <div>
                                    <div class="h-32 bg-gradient-to-r from-primaryDark via-primaryColor to-slate-800 relative p-4 flex items-start justify-between">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-md border border-white/30" x-text="stokvel.category"></span>
                                        
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/90 text-white flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Verified Public
                                        </span>
                                    </div>

                                    <!-- Logo & Main Info -->
                                    <div class="px-6 relative pb-4">
                                        <div class="-mt-10 mb-3 w-16 h-16 rounded-2xl bg-white p-1 shadow-md border border-gray-100">
                                            <div class="w-full h-full rounded-xl bg-gradient-to-br from-secondaryColor to-amber-600 flex items-center justify-center text-primaryDark font-black text-2xl" x-text="stokvel.name.charAt(0)"></div>
                                        </div>

                                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-primaryColor transition-colors" x-text="stokvel.name"></h3>
                                        <p class="text-xs text-gray-500 font-medium mt-1" x-text="stokvel.location || 'Maseru, Lesotho'"></p>

                                        <p class="text-sm text-gray-600 mt-3 line-clamp-3 leading-relaxed" x-text="stokvel.description"></p>
                                    </div>
                                </div>

                                <!-- Key Stats Box -->
                                <div class="px-6 pb-6 pt-2 space-y-4">
                                    <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-gray-50 border border-gray-100 text-center">
                                        <div>
                                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">Target Contribution</p>
                                            <p class="text-base font-extrabold text-emerald-600 mt-0.5" x-text="'M' + Number(stokvel.target_amount || 2500).toLocaleString() + '/mo'"></p>
                                        </div>
                                        <div>
                                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">Active Members</p>
                                            <p class="text-base font-extrabold text-gray-800 mt-0.5" x-text="(stokvel.members_count || 18) + ' Members'"></p>
                                        </div>
                                    </div>

                                    <!-- Prerequisites Badges -->
                                    <div class="flex flex-wrap gap-1.5">
                                        <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider w-full">Required Documents:</span>
                                        <template x-for="doc in (stokvel.prerequisites || ['ID Document', 'Proof of Residence'])" :key="doc">
                                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-semibold bg-gray-100 text-gray-700 border border-gray-200" x-text="doc"></span>
                                        </template>
                                    </div>

                                    <!-- View Details Action Link -->
                                    <a 
                                        :href="'/marketplace/' + stokvel.random_id" 
                                        class="w-full py-3 rounded-xl font-bold text-sm bg-gradient-to-r from-primaryColor to-primaryDark text-white hover:from-secondaryColor hover:to-goldLight hover:text-primaryDark transition-all duration-300 shadow-md flex items-center justify-center gap-2 group-hover:shadow-lg"
                                    >
                                        <span>View Stokvel Profile</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </div>

                            </div>
                        </template>
                    </div>

                    <!-- Empty State -->
                    <div x-show="filteredStokvels.length === 0" class="text-center py-16 bg-white rounded-3xl shadow-sm border border-gray-100 mt-8">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <h3 class="text-xl font-bold text-gray-800">No Stokvels Found</h3>
                        <p class="text-gray-500 text-sm mt-1">Try adjusting your search query or category filter.</p>
                        <button @click="searchQuery = ''; selectedCategory = 'All'" class="mt-4 px-6 py-2 rounded-xl bg-primaryColor text-white font-semibold text-sm">Reset Filters</button>
                    </div>

                </section>

                <!-- Detailed View Modal -->
                <div 
                    x-show="showModal" 
                    x-cloak 
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-slate-900/80 backdrop-blur-md overflow-y-auto text-left"
                >
                    <div 
                        @click.away="showModal = false" 
                        class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100 my-8"
                    >
                        <!-- Modal Header -->
                        <div class="bg-gradient-to-r from-primaryDark to-primaryColor p-6 sm:p-8 text-white relative">
                            <button @click="showModal = false" class="absolute top-6 right-6 w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors">
                                ✕
                            </button>

                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-16 rounded-2xl bg-secondaryColor text-primaryDark font-black text-3xl flex items-center justify-center shadow-lg" x-text="activeStokvel?.name?.charAt(0)"></div>
                                <div>
                                    <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-white/20 text-white" x-text="activeStokvel?.category"></span>
                                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-1" x-text="activeStokvel?.name"></h2>
                                    <p class="text-xs text-gray-300" x-text="activeStokvel?.location || 'Maseru, Lesotho'"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Body -->
                        <div class="p-6 sm:p-8 space-y-6 max-h-[60vh] overflow-y-auto">
                            
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">About This Stokvel</h4>
                                <p class="text-gray-700 text-sm leading-relaxed" x-text="activeStokvel?.description"></p>
                            </div>

                            <!-- Financial Overview Grid -->
                            <div class="grid grid-cols-3 gap-3 p-4 rounded-2xl bg-gray-50 border border-gray-100 text-center">
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">Monthly Target</p>
                                    <p class="text-sm font-extrabold text-emerald-600" x-text="'M' + Number(activeStokvel?.target_amount || 2500).toLocaleString()"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">Active Members</p>
                                    <p class="text-sm font-extrabold text-gray-800" x-text="activeStokvel?.members_count || 18"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">Cycle</p>
                                    <p class="text-sm font-extrabold text-primaryColor">2026 Cycle</p>
                                </div>
                            </div>

                            <!-- Public Rules -->
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Constitution & Public Rules</h4>
                                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-900 text-xs sm:text-sm leading-relaxed font-medium">
                                    <p x-text="activeStokvel?.public_rules || 'All members must maintain 100% on-time monthly contributions. Join requests are subject to member voting approval within 7 days of document submission.'"></p>
                                </div>
                            </div>

                            <!-- Prerequisite Verification Requirements -->
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Required Verification Documents</h4>
                                <div class="space-y-2">
                                    <template x-for="req in (activeStokvel?.prerequisites || ['National ID / Passport', 'Proof of Residence', '3-Month Bank Statement'])" :key="req">
                                        <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-gray-700 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                            <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span x-text="req"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                        </div>

                        <!-- Modal Footer CTA -->
                        <div class="p-6 bg-gray-50 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <span class="text-xs text-gray-500 text-center sm:text-left">
                                Submitting a request triggers a democratic vote among active members.
                            </span>

                            <a 
                                href="https://app.stokvelwealthpartners.com/register" 
                                class="w-full sm:w-auto px-8 py-3.5 rounded-xl text-sm font-extrabold bg-gradient-to-r from-secondaryColor to-goldLight text-primaryDark shadow-lg hover:scale-105 transition-all text-center"
                            >
                                Apply to Join Stokvel
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Alpine Controller Script -->
    <script>
        function marketplaceApp() {
            return {
                searchQuery: '',
                selectedCategory: 'All',
                categories: ['All', 'Investment', 'Property', 'Savings', 'Grocery', 'Rotational', 'Burial'],
                showModal: false,
                activeStokvel: null,
                rawStokvels: @json($dbStokvels ?? []),
                
                // Fallback sample marketplace stokvels if DB table is empty
                defaultStokvels: [
                    {
                        id: 101,
                        random_id: 'stk_maseru888',
                        name: 'Maseru High-Yield Capital',
                        category: 'Investment',
                        location: 'Maseru, Lesotho',
                        description: 'A premier investment stokvel pooling capital into commercial real estate, money market assets, and high-interest funds across Southern Africa.',
                        target_amount: 5000,
                        members_count: 24,
                        prerequisites: ['National ID Document', 'Proof of Income / Employment', 'Motivation Statement'],
                        public_rules: 'Members contribute on the 1st of every month. Default incurs a 5% late penalty reinvested into the pool. Voting occurs on new asset acquisitions.'
                    },
                    {
                        id: 102,
                        random_id: 'stk_property777',
                        name: 'Lesotho Property & Land Syndicate',
                        category: 'Property',
                        location: 'Leribe, Lesotho',
                        description: 'Dedicated to acquiring residential plots and development land for members in prime urban and peri-urban locations.',
                        target_amount: 10000,
                        members_count: 14,
                        prerequisites: ['National ID / Passport', 'Proof of Residence', '3-Month Bank Statement'],
                        public_rules: 'Land distribution rotates annually based on member seniority and contribution accuracy. 80% majority approval required for land purchasing.'
                    },
                    {
                        id: 103,
                        random_id: 'stk_farming555',
                        name: 'Thaba-Tseka Livestock & Farming Circle',
                        category: 'Savings',
                        location: 'Thaba-Tseka, Lesotho',
                        description: 'High-performing agricultural savings group focusing on livestock investments, seasonal harvesting pools, and sustainable farming.',
                        target_amount: 3500,
                        members_count: 32,
                        prerequisites: ['National ID Document', 'Proof of Residence'],
                        public_rules: 'Bi-monthly meetings held virtually and in-person. Quarterly payouts distributed after seasonal livestock sales.'
                    },
                    {
                        id: 104,
                        random_id: 'stk_grocery444',
                        name: 'Berea Grocery & Wholesale Collective',
                        category: 'Grocery',
                        location: 'Berea, Lesotho',
                        description: 'Bulk grocery purchasing stokvel ensuring families get wholesale prices on bulk food, household supplies, and festive hampers.',
                        target_amount: 1500,
                        members_count: 45,
                        prerequisites: ['National ID Document'],
                        public_rules: 'Contributions strictly due by the 25th of every month. Annual bulk store vouchers issued in December.'
                    },
                    {
                        id: 105,
                        random_id: 'stk_women333',
                        name: 'Kingdom Women Rotational Savings',
                        category: 'Rotational',
                        location: 'Maseru West, Lesotho',
                        description: 'Empowering women entrepreneurs through structured monthly payouts to expand small businesses and personal ventures.',
                        target_amount: 4000,
                        members_count: 12,
                        prerequisites: ['National ID Document', 'Business Registration / Plan', 'Motivation Statement'],
                        public_rules: 'Payout order determined at cycle inauguration. 100% on-time contribution compliance mandatory.'
                    },
                    {
                        id: 106,
                        random_id: 'stk_burial222',
                        name: 'Kingdom Peace Burial Society',
                        category: 'Burial',
                        location: 'Mafeteng, Lesotho',
                        description: 'Compassionate and dependable community burial support offering comprehensive funeral cover and family emergency payouts.',
                        target_amount: 800,
                        members_count: 60,
                        prerequisites: ['National ID Document', 'Beneficiary Designation Form'],
                        public_rules: 'Immediate payouts disbursed within 24 hours of verified notice. Open to extended family coverage.'
                    }
                ],

                get allStokvels() {
                    if (this.rawStokvels && this.rawStokvels.length > 0) {
                        return this.rawStokvels.map(s => {
                            let prereqs = s.prerequisites;
                            if (typeof prereqs === 'string') {
                                try { prereqs = JSON.parse(prereqs); } catch(e) { prereqs = ['ID Document']; }
                            }
                            return {
                                id: s.id,
                                random_id: s.random_id,
                                name: s.name,
                                category: s.category || 'Investment',
                                location: s.location || 'Lesotho',
                                description: s.description || 'Verified public stokvel community.',
                                target_amount: s.contribution_amount || s.target_amount || 2500,
                                members_count: s.members_count || 15,
                                prerequisites: Array.isArray(prereqs) ? prereqs : ['National ID Document'],
                                public_rules: s.public_rules || 'Standard group constitution and voting rules apply.'
                            };
                        });
                    }
                    return this.defaultStokvels;
                },

                get filteredStokvels() {
                    return this.allStokvels.filter(s => {
                        const matchesCategory = this.selectedCategory === 'All' || s.category.toLowerCase() === this.selectedCategory.toLowerCase();
                        const matchesSearch = !this.searchQuery || 
                            s.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                            s.category.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                            s.description.toLowerCase().includes(this.searchQuery.toLowerCase());
                        return matchesCategory && matchesSearch;
                    });
                },

                openModal(stokvel) {
                    this.activeStokvel = stokvel;
                    this.showModal = true;
                }
            };
        }
    </script>
</x-guest-layout>
