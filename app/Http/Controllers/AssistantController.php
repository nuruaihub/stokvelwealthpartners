<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\StokvelsMember;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use OpenAI;

class AssistantController extends Controller
{
    public function index()
    {
        // Get user's Stokvel context
        $membership = \App\Helpers\PermissionHelper::getActiveMembership();

        $context = [];
        if ($membership) {
            $totalContributions = $membership->contributions()->sum('amount');
            $activeLoans = $membership->loans()->where('status', 'approved')->count();
            $nextEvent = Event::where('stokvel_id', $membership->stokvel_id)
                ->where('event_date', '>=', now())
                ->orderBy('event_date', 'asc')
                ->first();

            $context = [
                'stokvelName' => $membership->stokvel->name,
                'role' => ucfirst($membership->role),
                'totalContributions' => 'R' . number_format($totalContributions, 2),
                'activeLoans' => $activeLoans,
                'nextEvent' => $nextEvent ? $nextEvent->title . ' on ' . $nextEvent->formatted_date : 'None scheduled',
            ];
        }

        // Get recent chat history
        $history = ChatMessage::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get()
            ->reverse()
            ->map(function ($message) {
                return [
                    'role' => $message->role,
                    'content' => $message->content,
                    'timestamp' => $message->created_at->format('g:i A'),
                ];
            });

        return Inertia::render('Assistant/Index', [
            'chatHistory' => $history,
            'userContext' => $context,
        ]);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
            'chat_session_id' => 'nullable|uuid',
        ]);

        $userMessage = $request->input('message');
        $chatSessionId = $request->input('chat_session_id') ?? Str::uuid();
        $userId = auth()->id();

        // Store user message
        ChatMessage::create([
            'chat_session_id' => $chatSessionId,
            'user_id' => $userId,
            'role' => 'user',
            'content' => $userMessage,
        ]);

        // Get user's Stokvel context
        $membership = StokvelsMember::where('user_id', $userId)
            ->where('is_active', true)
            ->with(['stokvel', 'contributions', 'loans'])
            ->first();

        $systemPrompt = $this->buildSystemPrompt($membership);

        // Get recent chat history (last 10 messages for context)
        $chatHistory = ChatMessage::where('chat_session_id', $chatSessionId)
            ->orderBy('created_at', 'asc')
            ->take(10)
            ->get(['role', 'content']);

        // Format for OpenAI
        $messages = [['role' => 'system', 'content' => $systemPrompt]];

        foreach ($chatHistory as $msg) {
            $messages[] = [
                'role' => $msg->role,
                'content' => $msg->content
            ];
        }

        try {
            // Call OpenAI API
            $client = OpenAI::client(env('OPENAI_API_KEY'));

            $response = $client->chat()->create([
                'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                'messages' => $messages,
                'max_tokens' => 500,
                'temperature' => 0.7,
            ]);

            $aiResponse = $response->choices[0]->message->content ?? 'I apologize, I could not generate a response at this time.';

            // Store AI response
            ChatMessage::create([
                'chat_session_id' => $chatSessionId,
                'user_id' => $userId,
                'role' => 'assistant',
                'content' => $aiResponse,
            ]);

            return response()->json([
                'success' => true,
                'message' => $aiResponse,
                'chat_session_id' => $chatSessionId,
            ]);
        } catch (\Exception $e) {
            Log::error('OpenAI Assistant Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'I\'m having trouble connecting right now. Please try again later.',
                'message' => 'I\'m having trouble connecting right now. Please try again later.',
            ], 500);
        }
    }

    public function clearChat(Request $request)
    {
        $userId = auth()->id();

        $deletedCount = ChatMessage::where('user_id', $userId)->delete();

        return response()->json([
            'success' => true,
            'message' => "Cleared {$deletedCount} messages.",
        ]);
    }

    private function buildSystemPrompt($membership)
    {
        if (!$membership) {
            return "You are a helpful financial assistant for Stokvel Wealth Partners, a Stokvel (savings group) management platform. The user is not currently a member of any Stokvel. Provide general advice about Stokvels, savings, and how to get started. Keep responses concise, friendly, and professional.";
        }

        $totalContributions = $membership->contributions()->sum('amount');
        $activeLoans = $membership->loans()->where('status', 'approved')->count();
        $nextEvent = Event::where('stokvel_id', $membership->stokvel_id)
            ->where('event_date', '>=', now())
            ->orderBy('event_date', 'asc')
            ->first();

        return "You are a helpful financial assistant for Stokvel Wealth Partners, a Stokvel (savings group) management platform.

Context about the user:
- Stokvel Name: {$membership->stokvel->name}
- User Role: " . ucfirst($membership->role) . "
- Total Contributions: R" . number_format($totalContributions, 2) . "
- Active Loans: {$activeLoans}
- Next Event: " . ($nextEvent ? $nextEvent->title . ' on ' . $nextEvent->formatted_date : 'None scheduled') . "

Provide helpful, accurate advice about:
- Stokvel contributions and savings
- Loan applications and repayments
- Upcoming events and meetings
- Member management (if they're a leader)
- Financial planning and budgeting

Keep responses concise (2-3 paragraphs max), friendly, and professional. Use South African Rand (R) for currency. If you don't know something specific about their account, encourage them to check the relevant section of the app.";
    }
}
