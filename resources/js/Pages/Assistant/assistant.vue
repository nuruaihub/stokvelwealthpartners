<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, onMounted, nextTick } from 'vue';
import { Send, Bot, User, Sparkles, Trash2, Lightbulb } from 'lucide-vue-next';
import { router } from '@inertiajs/vue3';
import ConfirmDialog from 'primevue/confirmdialog';
import { useConfirm } from 'primevue/useconfirm';
import axios from 'axios';

const props = defineProps({
    chatHistory: {
        type: Array,
        default: () => []
    },
    userContext: {
        type: Object,
        default: () => ({})
    }
});

const messages = ref([]);
const newMessage = ref('');
const isTyping = ref(false);
const messagesContainer = ref(null);
const confirm = useConfirm();
const chatSessionId = ref(null);

const suggestedPrompts = [
    "What's my current contribution balance?",
    "When is the next meeting?",
    "Am I eligible for a loan?",
    "How do I make a contribution?"
];

onMounted(() => {
    // Load chat history
    if (props.chatHistory && props.chatHistory.length > 0) {
        messages.value = props.chatHistory.map((msg, index) => ({
            id: index,
            text: msg.content,
            sender: msg.role === 'user' ? 'user' : 'ai',
            timestamp: msg.timestamp
        }));
    } else {
        // Show welcome message
        const welcomeMsg = props.userContext.stokvelName 
            ? `Hello! I'm your Stokvel Wealth Partners AI Assistant for ${props.userContext.stokvelName}. I can help you with contributions, loans, events, and financial advice. How can I help you today?`
            : "Hello! I'm your Stokvel Wealth Partners AI Assistant. I can help you with Stokvel management, financial advice, and more. How can I help you today?";
        
        messages.value.push({
            id: 0,
            text: welcomeMsg,
            sender: 'ai',
            timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
        });
    }
    scrollToBottom();
});

const scrollToBottom = async () => {
    await nextTick();
    if (messagesContainer.value) {
        messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
    }
};

const sendMessage = async (messageText = null) => {
    const textToSend = messageText || newMessage.value;
    if (!textToSend.trim()) return;

    // Add user message
    const userMsg = {
        id: Date.now(),
        text: textToSend,
        sender: 'user',
        timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
    };
    messages.value.push(userMsg);
    
    newMessage.value = '';
    scrollToBottom();

    // Show typing indicator
    isTyping.value = true;

    try {
        const response = await axios.post(route('assistant.send'), {
            message: textToSend,
            chat_session_id: chatSessionId.value
        });

        if (response.data.success) {
            // Store session ID
            chatSessionId.value = response.data.chat_session_id;

            // Add AI response
            messages.value.push({
                id: Date.now() + 1,
                text: response.data.message,
                sender: 'ai',
                timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
            });
        } else {
            throw new Error(response.data.error || 'Failed to get response');
        }
    } catch (error) {
        console.error('Error sending message:', error);
        messages.value.push({
            id: Date.now() + 1,
            text: error.response?.data?.message || "I'm having trouble connecting right now. Please try again later.",
            sender: 'ai',
            timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
        });
    } finally {
        isTyping.value = false;
        scrollToBottom();
    }
};

const clearChat = () => {
    confirm.require({
        message: 'Are you sure you want to clear your entire chat history? This action cannot be undone.',
        header: 'Clear Chat History',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: async () => {
            try {
                await axios.post(route('assistant.clear'));
                
                // Clear messages and reset
                messages.value = [];
                chatSessionId.value = null;
                
                // Show welcome message
                const welcomeMsg = props.userContext.stokvelName 
                    ? `Hello! I'm your Stokvel Wealth Partners AI Assistant for ${props.userContext.stokvelName}. I can help you with contributions, loans, events, and financial advice. How can I help you today?`
                    : "Hello! I'm your Stokvel Wealth Partners AI Assistant. How can I help you today?";
                
                messages.value.push({
                    id: 0,
                    text: welcomeMsg,
                    sender: 'ai',
                    timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                });
                
                scrollToBottom();
            } catch (error) {
                console.error('Error clearing chat:', error);
                alert('Failed to clear chat. Please try again.');
            }
        }
    });
};

const useSuggestedPrompt = (prompt) => {
    sendMessage(prompt);
};
</script>

<template>
    <AppLayout title="AI Assistant">
        <ConfirmDialog />
        <div class="flex flex-col h-[calc(100vh-12rem)] md:h-[calc(100vh-8rem)]">
            <!-- Chat Header -->
            <div class="bg-white p-4 border-b border-gray-100 flex items-center justify-between shadow-sm rounded-t-2xl mx-4 mt-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white shadow-md">
                        <Bot :size="20" />
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900 flex items-center gap-2">
                            Stokvel Wealth Partners Assistant
                            <Sparkles :size="14" class="text-yellow-500 fill-yellow-500" />
                        </h2>
                        <p class="text-xs text-green-500 font-medium flex items-center gap-1">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                            Online
                        </p>
                    </div>
                </div>
                <button 
                    @click="clearChat"
                    class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                    title="Clear chat history"
                >
                    <Trash2 :size="18" />
                </button>
            </div>

            <!-- User Context Info (if available) -->
            <div v-if="userContext.stokvelName" class="mx-4 mt-2 p-3 bg-emerald-50 border border-emerald-100 rounded-xl">
                <p class="text-xs text-emerald-700">
                    <strong>{{ userContext.stokvelName }}</strong> • {{ userContext.role }} • 
                    Contributions: {{ userContext.totalContributions }} • 
                    Loans: {{ userContext.activeLoans }}
                </p>
            </div>

            <!-- Suggested Prompts (show only if no messages yet) -->
            <div v-if="messages.length <= 1" class="mx-4 mt-4 space-y-2">
                <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                    <Lightbulb :size="14" />
                    <span>Try asking:</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <button 
                        v-for="(prompt, index) in suggestedPrompts" 
                        :key="index"
                        @click="useSuggestedPrompt(prompt)"
                        class="text-left p-3 bg-white border border-gray-200 rounded-xl hover:border-indigo-300 hover:bg-indigo-50 transition-colors text-sm text-gray-700"
                    >
                        {{ prompt }}
                    </button>
                </div>
            </div>

            <!-- Messages Area -->
            <div 
                ref="messagesContainer"
                class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50 mx-4"
                :class="messages.length <= 1 ? 'mt-4' : 'mt-2'"
            >
                <div 
                    v-for="msg in messages" 
                    :key="msg.id" 
                    :class="[
                        'flex gap-3 max-w-[85%]',
                        msg.sender === 'user' ? 'ml-auto flex-row-reverse' : ''
                    ]"
                >
                    <!-- Avatar -->
                    <div 
                        :class="[
                            'w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm',
                            msg.sender === 'user' ? 'bg-gray-900 text-white' : 'bg-white text-indigo-600 border border-indigo-100'
                        ]"
                    >
                        <User v-if="msg.sender === 'user'" :size="14" />
                        <Bot v-else :size="14" />
                    </div>

                    <!-- Message Bubble -->
                    <div 
                        :class="[
                            'p-3 rounded-2xl shadow-sm text-sm leading-relaxed',
                            msg.sender === 'user' 
                                ? 'bg-gray-900 text-white rounded-tr-none' 
                                : 'bg-white text-gray-800 rounded-tl-none border border-gray-100'
                        ]"
                    >
                        <div class="whitespace-pre-wrap">{{ msg.text }}</div>
                        <p 
                            :class="[
                                'text-[10px] mt-1 text-right opacity-70',
                                msg.sender === 'user' ? 'text-gray-300' : 'text-gray-400'
                            ]"
                        >
                            {{ msg.timestamp }}
                        </p>
                    </div>
                </div>

                <!-- Typing Indicator -->
                <div v-if="isTyping" class="flex gap-3 max-w-[85%]">
                    <div class="w-8 h-8 rounded-full bg-white text-indigo-600 border border-indigo-100 flex items-center justify-center flex-shrink-0 shadow-sm">
                        <Bot :size="14" />
                    </div>
                    <div class="bg-white p-4 rounded-2xl rounded-tl-none border border-gray-100 shadow-sm flex gap-1 items-center">
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <div class="p-4 bg-white border-t border-gray-100 mx-4 mb-4 rounded-b-2xl shadow-sm">
                <form @submit.prevent="sendMessage()" class="relative">
                    <input 
                        v-model="newMessage"
                        type="text" 
                        placeholder="Ask about loans, balances, events, or get financial advice..." 
                        class="w-full pl-4 pr-12 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-indigo-500/20 text-gray-900 placeholder-gray-400 transition-all"
                        :disabled="isTyping"
                    >
                    <button 
                        type="submit"
                        :disabled="!newMessage.trim() || isTyping"
                        class="absolute right-2 top-1/2 -translate-y-1/2 p-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-md"
                    >
                        <Send :size="18" />
                    </button>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
