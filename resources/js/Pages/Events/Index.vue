<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import { Calendar, MapPin, Clock, Users, ChevronRight, Plus, Edit, Trash2, X, Check, HelpCircle } from 'lucide-vue-next';
import Dialog from 'primevue/dialog';
import Button from 'primevue/button';
import ConfirmDialog from 'primevue/confirmdialog';
import { useConfirm } from 'primevue/useconfirm';

const props = defineProps({
    events: {
        type: Array,
        default: () => []
    },
    hasStokvel: {
        type: Boolean,
        default: false
    },
    stokvelName: {
        type: String,
        default: ''
    }
});

const confirm = useConfirm();
const showAddModal = ref(false);
const showEditModal = ref(false);
const editingEvent = ref(null);
const eventTypes = ['Meeting', 'Social', 'Workshop', 'Fundraiser'];

const form = useForm({
    title: '',
    date: '',
    time: '',
    location: '',
    type: 'Meeting',
    description: '',
    max_attendees: null,
});

const upcomingEvents = computed(() => {
    return props.events.filter(event => event.is_upcoming);
});

const pastEvents = computed(() => {
    return props.events.filter(event => !event.is_upcoming);
});

const getEventColor = (type) => {
    switch (type) {
        case 'Meeting': return 'bg-blue-100 text-blue-700';
        case 'Social': return 'bg-purple-100 text-purple-700';
        case 'Workshop': return 'bg-amber-100 text-amber-700';
        case 'Fundraiser': return 'bg-emerald-100 text-emerald-700';
        default: return 'bg-gray-100 text-gray-700';
    }
};

const getRsvpButtonClass = (status, userStatus) => {
    const baseClass = 'flex-1 py-2 px-3 rounded-lg text-sm font-medium transition-all flex items-center justify-center gap-1.5';
    
    if (userStatus === status) {
        switch (status) {
            case 'Going':
                return `${baseClass} bg-emerald-600 text-white shadow-md`;
            case 'Maybe':
                return `${baseClass} bg-amber-500 text-white shadow-md`;
            case 'Not Going':
                return `${baseClass} bg-red-500 text-white shadow-md`;
        }
    }
    
    return `${baseClass} bg-gray-100 text-gray-600 hover:bg-gray-200`;
};

const submit = () => {
    form.post(route('events.store'), {
        onSuccess: () => {
            showAddModal.value = false;
            form.reset();
        },
    });
};

const openEditModal = (event) => {
    editingEvent.value = event;
    form.title = event.title;
    form.description = event.description || '';
    form.date = event.event_date;
    form.time = event.event_time;
    form.location = event.location;
    form.type = event.type;
    form.max_attendees = event.max_attendees;
    showEditModal.value = true;
};

const updateEvent = () => {
    form.put(route('events.update', editingEvent.value.id), {
        onSuccess: () => {
            showEditModal.value = false;
            editingEvent.value = null;
            form.reset();
        },
    });
};

const deleteEvent = (eventId, eventTitle) => {
    confirm.require({
        message: `Are you sure you want to delete "${eventTitle}"? All RSVPs will be removed.`,
        header: 'Delete Event',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: () => {
            router.delete(route('events.destroy', eventId), {
                preserveScroll: true,
            });
        }
    });
};

const rsvp = (eventId, status) => {
    router.post(route('events.rsvp', eventId), {
        status: status
    }, {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout title="Events">
        <ConfirmDialog />
        <div class="space-y-6">
            <!-- Header -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm border border-white/10">
                            <Calendar :size="24" class="text-white" />
                        </div>
                        <div>
                            <h2 class="text-xl font-bold">Community Events</h2>
                            <p v-if="hasStokvel" class="text-emerald-100 text-sm">{{ stokvelName }}</p>
                            <p v-else class="text-emerald-100 text-sm">Upcoming meetings and social gatherings</p>
                        </div>
                    </div>
                    <button 
                        v-if="hasStokvel"
                        @click="showAddModal = true"
                        class="px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/10 rounded-xl text-sm font-semibold transition-colors flex items-center gap-2"
                    >
                        <Plus :size="18" />
                        Create Event
                    </button>
                </div>
            </div>

            <!-- No Stokvel Warning -->
            <div v-if="!hasStokvel" class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <Calendar :size="32" class="text-yellow-600" />
                </div>
                <h3 class="text-lg font-semibold text-yellow-900 mb-2">No Stokvel Membership Found</h3>
                <p class="text-yellow-700 text-sm">You need to join or create a Stokvel to view and create events.</p>
            </div>

            <template v-else>
                <!-- Next Event Hero -->
                <div v-if="upcomingEvents.length > 0" class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex flex-col md:flex-row gap-6 items-start md:items-center">
                        <div class="bg-emerald-50 rounded-2xl p-4 text-center min-w-[100px]">
                            <span class="block text-emerald-600 font-bold text-sm uppercase tracking-wider">
                                {{ new Date(upcomingEvents[0].event_date).toLocaleString('default', { month: 'short' }) }}
                            </span>
                            <span class="block text-3xl font-bold text-gray-900">
                                {{ new Date(upcomingEvents[0].event_date).getDate() }}
                            </span>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span :class="['px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide', getEventColor(upcomingEvents[0].type)]">
                                    {{ upcomingEvents[0].type }}
                                </span>
                                <span class="text-xs text-emerald-600 font-medium bg-emerald-50 px-2 py-0.5 rounded-full">Next Up</span>
                                <span v-if="upcomingEvents[0].is_at_capacity" class="text-xs text-red-600 font-medium bg-red-50 px-2 py-0.5 rounded-full">Full</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ upcomingEvents[0].title }}</h3>
                            <p v-if="upcomingEvents[0].description" class="text-sm text-gray-600 mb-3">{{ upcomingEvents[0].description }}</p>
                            <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-4">
                                <div class="flex items-center gap-1.5">
                                    <Clock :size="16" />
                                    {{ upcomingEvents[0].time }}
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <MapPin :size="16" />
                                    {{ upcomingEvents[0].location }}
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <Users :size="16" />
                                    {{ upcomingEvents[0].going_count }} Going
                                    <span v-if="upcomingEvents[0].max_attendees"> / {{ upcomingEvents[0].max_attendees }}</span>
                                </div>
                            </div>

                            <!-- RSVP Buttons -->
                            <div class="flex gap-2 mb-3">
                                <button 
                                    @click="rsvp(upcomingEvents[0].id, 'Going')"
                                    :disabled="upcomingEvents[0].is_at_capacity && upcomingEvents[0].user_rsvp_status !== 'Going'"
                                    :class="getRsvpButtonClass('Going', upcomingEvents[0].user_rsvp_status)"
                                >
                                    <Check :size="16" />
                                    Going
                                </button>
                                <button 
                                    @click="rsvp(upcomingEvents[0].id, 'Maybe')"
                                    :class="getRsvpButtonClass('Maybe', upcomingEvents[0].user_rsvp_status)"
                                >
                                    <HelpCircle :size="16" />
                                    Maybe
                                </button>
                                <button 
                                    @click="rsvp(upcomingEvents[0].id, 'Not Going')"
                                    :class="getRsvpButtonClass('Not Going', upcomingEvents[0].user_rsvp_status)"
                                >
                                    <X :size="16" />
                                    Can't Go
                                </button>
                            </div>

                            <!-- Edit/Delete Buttons -->
                            <div v-if="upcomingEvents[0].can_edit" class="flex gap-2">
                                <button 
                                    @click="openEditModal(upcomingEvents[0])"
                                    class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-medium transition-colors flex items-center gap-1"
                                >
                                    <Edit :size="14" />
                                    Edit
                                </button>
                                <button 
                                    @click="deleteEvent(upcomingEvents[0].id, upcomingEvents[0].title)"
                                    class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-medium transition-colors flex items-center gap-1"
                                >
                                    <Trash2 :size="14" />
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Events List -->
                <div v-if="upcomingEvents.length > 1">
                    <h3 class="font-bold text-gray-900 mb-4 px-1">More Upcoming Events</h3>
                    <div class="space-y-3">
                        <div 
                            v-for="event in upcomingEvents.slice(1)" 
                            :key="event.id"
                            class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow"
                        >
                            <div class="flex items-start gap-4">
                                <div class="bg-gray-50 rounded-xl p-3 text-center min-w-[70px]">
                                    <span class="block text-gray-500 font-bold text-xs uppercase">
                                        {{ new Date(event.event_date).toLocaleString('default', { month: 'short' }) }}
                                    </span>
                                    <span class="block text-xl font-bold text-gray-900">
                                        {{ new Date(event.event_date).getDate() }}
                                    </span>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                                        <span :class="['px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide', getEventColor(event.type)]">
                                            {{ event.type }}
                                        </span>
                                        <span v-if="event.is_at_capacity" class="text-xs text-red-600 font-medium bg-red-50 px-2 py-0.5 rounded-full">Full</span>
                                    </div>
                                    <h4 class="font-bold text-gray-900 mb-1">{{ event.title }}</h4>
                                    <p v-if="event.description" class="text-xs text-gray-600 mb-2 line-clamp-2">{{ event.description }}</p>
                                    <div class="flex items-center gap-3 text-xs text-gray-500 mb-3">
                                        <span class="flex items-center gap-1"><Clock :size="12" /> {{ event.time }}</span>
                                        <span class="flex items-center gap-1"><MapPin :size="12" /> {{ event.location }}</span>
                                        <span class="flex items-center gap-1">
                                            <Users :size="12" /> 
                                            {{ event.going_count }} Going
                                            <span v-if="event.max_attendees">/ {{ event.max_attendees }}</span>
                                        </span>
                                    </div>

                                    <!-- RSVP Buttons -->
                                    <div class="flex gap-2 mb-2">
                                        <button 
                                            @click="rsvp(event.id, 'Going')"
                                            :disabled="event.is_at_capacity && event.user_rsvp_status !== 'Going'"
                                            :class="getRsvpButtonClass('Going', event.user_rsvp_status)"
                                        >
                                            <Check :size="14" />
                                            Going
                                        </button>
                                        <button 
                                            @click="rsvp(event.id, 'Maybe')"
                                            :class="getRsvpButtonClass('Maybe', event.user_rsvp_status)"
                                        >
                                            <HelpCircle :size="14" />
                                            Maybe
                                        </button>
                                        <button 
                                            @click="rsvp(event.id, 'Not Going')"
                                            :class="getRsvpButtonClass('Not Going', event.user_rsvp_status)"
                                        >
                                            <X :size="14" />
                                            Can't Go
                                        </button>
                                    </div>

                                    <!-- Edit/Delete Buttons -->
                                    <div v-if="event.can_edit" class="flex gap-2">
                                        <button 
                                            @click="openEditModal(event)"
                                            class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-medium transition-colors flex items-center gap-1"
                                        >
                                            <Edit :size="14" />
                                            Edit
                                        </button>
                                        <button 
                                            @click="deleteEvent(event.id, event.title)"
                                            class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-medium transition-colors flex items-center gap-1"
                                        >
                                            <Trash2 :size="14" />
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="upcomingEvents.length === 0" class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <Calendar :size="24" class="text-gray-400" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">No upcoming events</h3>
                    <p class="text-gray-500 text-sm mt-1">Create your first event to get started</p>
                </div>
            </template>
        </div>

        <!-- Add Event Modal -->
        <Dialog 
            v-model:visible="showAddModal" 
            modal 
            header="Create New Event" 
            :style="{ width: '90vw', maxWidth: '500px' }"
            :pt="{
                root: { class: 'bg-white rounded-2xl shadow-2xl border border-gray-100' },
                header: { class: 'p-6 border-b border-gray-100' },
                title: { class: 'text-lg font-bold text-gray-900' },
                content: { class: 'p-6' },
                closeButton: { class: 'text-gray-400 hover:text-gray-600' }
            }"
        >
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Event Title *</label>
                    <input 
                        v-model="form.title"
                        type="text" 
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        placeholder="e.g., Monthly Stokvel Meeting"
                        required
                    >
                    <p v-if="form.errors.title" class="mt-1 text-xs text-red-600">{{ form.errors.title }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea 
                        v-model="form.description"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20 resize-none"
                        placeholder="Brief description of the event (optional)"
                        rows="3"
                    ></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
                        <input 
                            v-model="form.date"
                            type="date" 
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                            required
                        >
                        <p v-if="form.errors.date" class="mt-1 text-xs text-red-600">{{ form.errors.date }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Time *</label>
                        <input 
                            v-model="form.time"
                            type="time" 
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                            required
                        >
                        <p v-if="form.errors.time" class="mt-1 text-xs text-red-600">{{ form.errors.time }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location *</label>
                    <div class="relative">
                        <MapPin :size="18" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                        <input 
                            v-model="form.location"
                            type="text" 
                            class="w-full pl-10 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                            placeholder="e.g., Community Hall"
                            required
                        >
                    </div>
                    <p v-if="form.errors.location" class="mt-1 text-xs text-red-600">{{ form.errors.location }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                        <select 
                            v-model="form.type"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                            required
                        >
                            <option v-for="type in eventTypes" :key="type" :value="type">{{ type }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Max Attendees</label>
                        <input 
                            v-model="form.max_attendees"
                            type="number" 
                            min="1"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                            placeholder="Unlimited"
                        >
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button 
                        type="button" 
                        @click="showAddModal = false"
                        class="px-4 py-2 text-gray-600 font-medium hover:bg-gray-50 rounded-xl transition-colors"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="px-4 py-2 bg-emerald-600 text-white font-medium rounded-xl hover:bg-emerald-700 transition-colors disabled:opacity-50"
                    >
                        {{ form.processing ? 'Creating...' : 'Create Event' }}
                    </button>
                </div>
            </form>
        </Dialog>

        <!-- Edit Event Modal -->
        <Dialog 
            v-model:visible="showEditModal" 
            modal 
            header="Edit Event" 
            :style="{ width: '90vw', maxWidth: '500px' }"
            :pt="{
                root: { class: 'bg-white rounded-2xl shadow-2xl border border-gray-100' },
                header: { class: 'p-6 border-b border-gray-100' },
                title: { class: 'text-lg font-bold text-gray-900' },
                content: { class: 'p-6' },
                closeButton: { class: 'text-gray-400 hover:text-gray-600' }
            }"
        >
            <form @submit.prevent="updateEvent" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Event Title *</label>
                    <input 
                        v-model="form.title"
                        type="text" 
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea 
                        v-model="form.description"
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20 resize-none"
                        rows="3"
                    ></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
                        <input 
                            v-model="form.date"
                            type="date" 
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                            required
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Time *</label>
                        <input 
                            v-model="form.time"
                            type="time" 
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                            required
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location *</label>
                    <input 
                        v-model="form.location"
                        type="text" 
                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        required
                    >
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                        <select 
                            v-model="form.type"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                            required
                        >
                            <option v-for="type in eventTypes" :key="type" :value="type">{{ type }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Max Attendees</label>
                        <input 
                            v-model="form.max_attendees"
                            type="number" 
                            min="1"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500/20"
                        >
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button 
                        type="button" 
                        @click="showEditModal = false"
                        class="px-4 py-2 text-gray-600 font-medium hover:bg-gray-50 rounded-xl transition-colors"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="px-4 py-2 bg-emerald-600 text-white font-medium rounded-xl hover:bg-emerald-700 transition-colors disabled:opacity-50"
                    >
                        {{ form.processing ? 'Updating...' : 'Update Event' }}
                    </button>
                </div>
            </form>
        </Dialog>
    </AppLayout>
</template>
