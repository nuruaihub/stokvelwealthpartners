<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { UserPlus, Sparkles, Upload, Phone, Mail, MapPin, CreditCard, User as UserIcon, Lock, Eye, EyeOff } from 'lucide-vue-next';
import axios from 'axios';

const form = useForm({
    member_id: '',
    full_name: '',
    id_number: '',
    phone: '',
    email: '',
    password: '',
    password_confirmation: '',
    address: '',
    role: 'Member',
    monthly_contribution: '',
    emergency_contact_name: '',
    emergency_contact_phone: '',
    profile_photo: null,
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const roles = ['Member', 'Chairperson', 'Treasurer', 'Secretary'];
const generating = ref(false);

const generateMemberId = async () => {
    generating.value = true;
    try {
        const response = await axios.post(route('members.generate-id'));
        form.member_id = response.data.member_id;
    } catch (error) {
        console.error('Error generating member ID:', error);
    } finally {
        generating.value = false;
    }
};

const submit = () => {
    form.post(route('members.store'));
};
</script>

<template>
    <AppLayout title="Add New Member">
        <div class="max-w-3xl mx-auto space-y-6">
            <!-- Header -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm border border-white/10">
                        <UserPlus :size="24" class="text-white" />
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">Add New Member</h2>
                        <p class="text-emerald-100 text-sm">Register a new stokvel member</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
                <!-- Member ID Section -->
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-xl p-5 border border-purple-100">
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Member ID</label>
                    <div class="flex gap-2">
                        <input 
                            v-model="form.member_id"
                            type="text" 
                            readonly
                            class="flex-1 rounded-xl border-purple-200 bg-white/80 focus:border-purple-500 focus:ring-purple-500/20 font-mono text-lg font-bold"
                            placeholder="NUL-YYYY-XXXX"
                            required
                        >
                        <p v-if="form.errors.member_id" class="text-xs text-red-600 mt-1">{{ form.errors.member_id }}</p>
                        <button 
                            type="button"
                            @click="generateMemberId"
                            :disabled="generating"
                            class="px-4 py-2 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-xl hover:from-purple-700 hover:to-blue-700 transition-all font-medium flex items-center gap-2 disabled:opacity-50 shadow-lg shadow-purple-500/20"
                        >
                            <Sparkles :size="18" :class="{ 'animate-spin': generating }" />
                            {{ generating ? 'Generating...' : 'Generate ID' }}
                        </button>
                    </div>
                    <p class="text-xs text-purple-600 mt-2">Click "Generate ID" to automatically create a unique member identifier</p>
                </div>

                <!-- Personal Information -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <UserIcon :size="20" class="text-emerald-600" />
                        Personal Information
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input 
                                v-model="form.full_name"
                                type="text" 
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                placeholder="e.g., Mamokete Lesia"
                                required
                            >
                            <p v-if="form.errors.full_name" class="text-xs text-red-600 mt-1">{{ form.errors.full_name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">ID Number</label>
                            <input 
                                v-model="form.id_number"
                                type="text" 
                                maxlength="13"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20 font-mono"
                                placeholder="9012345678901"
                                required
                            >
                            <p v-if="form.errors.id_number" class="text-xs text-red-600 mt-1">{{ form.errors.id_number }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <div class="relative">
                                <Phone :size="18" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input 
                                    v-model="form.phone"
                                    type="tel" 
                                    class="w-full pl-10 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                    placeholder="+27 82 123 4567"
                                    required
                                >
                            </div>
                            <p v-if="form.errors.phone" class="text-xs text-red-600 mt-1">{{ form.errors.phone }}</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <div class="relative">
                                <Mail :size="18" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input 
                                    v-model="form.email"
                                    type="email" 
                                    class="w-full pl-10 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                    placeholder="member@email.com"
                                    required
                                >
                            </div>
                            <p v-if="form.errors.email" class="text-xs text-red-600 mt-1">{{ form.errors.email }}</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Physical Address</label>
                            <div class="relative">
                                <MapPin :size="18" class="absolute left-3 top-3 text-gray-400" />
                                <textarea 
                                    v-model="form.address"
                                    rows="2"
                                    class="w-full pl-10 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                    placeholder="123 Main Street, City, Country"
                                    required
                                ></textarea>
                            </div>
                            <p v-if="form.errors.address" class="text-xs text-red-600 mt-1">{{ form.errors.address }}</p>
                        </div>
                    </div>
                </div>

                <!-- Login Credentials -->
                <div class="pt-4 border-t border-gray-100">
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-4">
                        <div class="flex gap-3">
                            <Lock :size="20" class="text-blue-600 flex-shrink-0 mt-0.5" />
                            <div>
                                <h4 class="font-semibold text-blue-900 mb-1">Login Credentials</h4>
                                <p class="text-sm text-blue-700">The email address will be used as the member's login username. Set a temporary password below that they can change after first login.</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <Lock :size="18" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input 
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'" 
                                    class="w-full pl-10 pr-10 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                    placeholder="Min. 8 characters"
                                    minlength="8"
                                    required
                                >
                            <p v-if="form.errors.monthly_contribution" class="text-xs text-red-600 mt-1">{{ form.errors.monthly_contribution }}</p>
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <EyeOff v-if="showPassword" :size="18" />
                                    <Eye v-else :size="18" />
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
                            <p v-if="form.errors.password" class="text-xs text-red-600 mt-1">{{ form.errors.password }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                            <div class="relative">
                                <Lock :size="18" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input 
                                    v-model="form.password_confirmation"
                                    :type="showPasswordConfirmation ? 'text' : 'password'" 
                                    class="w-full pl-10 pr-10 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                    placeholder="Re-enter password"
                                    minlength="8"
                                    required
                                >
                                <button
                                    type="button"
                                    @click="showPasswordConfirmation = !showPasswordConfirmation"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <EyeOff v-if="showPasswordConfirmation" :size="18" />
                                    <Eye v-else :size="18" />
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Must match password above</p>
                            <p v-if="form.errors.password_confirmation" class="text-xs text-red-600 mt-1">{{ form.errors.password_confirmation }}</p>
                        </div>
                    </div>
                </div>

                <!-- Stokvel Information -->
                <div class="pt-4 border-t border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <CreditCard :size="20" class="text-emerald-600" />
                        Stokvel Information
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <select 
                                v-model="form.role"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                required
                            >
                                <option v-for="role in roles" :key="role" :value="role">{{ role }}</option>
                            </select>
                            <p v-if="form.errors.role" class="text-xs text-red-600 mt-1">{{ form.errors.role }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Contribution (LSL)</label>
                            <input 
                                v-model="form.monthly_contribution"
                                type="number" 
                                min="0"
                                step="0.01"
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                placeholder="500.00"
                                required
                            >
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="pt-4 border-t border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Emergency Contact</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Contact Name</label>
                            <input 
                                v-model="form.emergency_contact_name"
                                type="text" 
                                class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                placeholder="John Doe"
                                required
                            >
                            <p v-if="form.errors.emergency_contact_name" class="text-xs text-red-600 mt-1">{{ form.errors.emergency_contact_name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Contact Phone</label>
                            <div class="relative">
                                <Phone :size="18" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input 
                                    v-model="form.emergency_contact_phone"
                                    type="tel" 
                                    class="w-full pl-10 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                                    placeholder="+27 81 987 6543"
                                    required
                                >
                            </div>
                            <p v-if="form.errors.emergency_contact_phone" class="text-xs text-red-600 mt-1">{{ form.errors.emergency_contact_phone }}</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <a 
                        :href="route('members')"
                        class="px-6 py-2.5 text-gray-600 font-medium hover:bg-gray-50 rounded-xl transition-colors"
                    >
                        Cancel
                    </a>
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="px-6 py-2.5 bg-emerald-600 text-white font-medium rounded-xl hover:bg-emerald-700 transition-colors disabled:opacity-50 shadow-lg shadow-emerald-600/20"
                    >
                        {{ form.processing ? 'Adding Member...' : 'Add Member' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
