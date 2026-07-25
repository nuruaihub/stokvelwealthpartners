<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Loan;
use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\Voucher;
use App\Models\VoucherRedemption;
use App\Models\StokvelsMember;
use App\Models\MemberPoints;
use App\Models\Announcement;
use App\Models\Resource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use OpenAI;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        // Get the current user's active Stokvel membership
        $membership = \App\Helpers\PermissionHelper::getActiveMembership();

        if (!$membership) {
            return Inertia::render('Analytics/Index', [
                'hasStokvel' => false,
                'metrics' => [],
                'charts' => [],
                'recentActivity' => [],
            ]);
        }

        $stokvelId = $membership->stokvel_id;

        // Get all member IDs for this Stokvel
        $memberIds = StokvelsMember::where('stokvel_id', $stokvelId)
            ->where('is_active', true)
            ->pluck('id');

        // === FINANCIAL METRICS ===
        $totalContributions = Contribution::whereIn('stokvel_member_id', $memberIds)
            ->sum('amount');

        $totalLoans = Loan::whereIn('stokvel_member_id', $memberIds)
            ->sum('amount');

        $activeLoans = Loan::whereIn('stokvel_member_id', $memberIds)
            ->where('status', 'Active')
            ->count();

        $repaidLoans = Loan::whereIn('stokvel_member_id', $memberIds)
            ->where('status', 'Repaid')
            ->count();

        $totalVouchersRedeemed = VoucherRedemption::whereIn('stokvel_member_id', $memberIds)
            ->sum('points_used');

        // === MEMBER METRICS ===
        $totalMembers = StokvelsMember::where('stokvel_id', $stokvelId)
            ->where('is_active', true)
            ->count();

        $newMembersThisMonth = StokvelsMember::where('stokvel_id', $stokvelId)
            ->where('is_active', true)
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();

        // === ENGAGEMENT METRICS ===
        $totalEvents = Event::where('stokvel_id', $stokvelId)->count();

        $totalRsvps = EventRsvp::whereHas('event', function ($q) use ($stokvelId) {
            $q->where('stokvel_id', $stokvelId);
        })->count();

        $attendanceRate = $totalEvents > 0 ? round(($totalRsvps / ($totalEvents * $totalMembers)) * 100, 1) : 0;

        $totalAnnouncements = Announcement::where('stokvel_id', $stokvelId)->count();
        $totalResources = Resource::where('stokvel_id', $stokvelId)->count();

        // === MONTHLY CONTRIBUTION TREND (Last 6 months) ===
        $monthlyContributions = Contribution::whereIn('stokvel_member_id', $memberIds)
            ->where('contribution_date', '>=', Carbon::now()->subMonths(6))
            ->selectRaw('DATE_FORMAT(contribution_date, "%Y-%m") as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => Carbon::parse($item->month . '-01')->format('M Y'),
                    'amount' => (float) $item->total,
                ];
            });

        // === LOAN STATUS DISTRIBUTION ===
        $loanDistribution = Loan::whereIn('stokvel_member_id', $memberIds)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->map(function ($item) {
                return [
                    'status' => $item->status,
                    'count' => $item->count,
                ];
            });

        // === TOP CONTRIBUTORS (Top 5) ===
        $topContributors = Contribution::whereIn('stokvel_member_id', $memberIds)
            ->selectRaw('stokvel_member_id, SUM(amount) as total')
            ->groupBy('stokvel_member_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->with('stokvelMember.user:id,name')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->stokvelMember->user->name ?? 'Unknown',
                    'total' => (float) $item->total,
                ];
            });

        // === TOP POINTS EARNERS (Top 5) ===
        $topPointsEarners = MemberPoints::whereIn('stokvel_member_id', $memberIds)
            ->orderBy('total_earned', 'desc')
            ->limit(5)
            ->with('stokvelMember.user:id,name')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->stokvelMember->user->name ?? 'Unknown',
                    'points' => $item->total_earned,
                ];
            });

        // === RECENT ACTIVITY (Last 10) ===
        $recentActivity = [];

        // Recent contributions
        $recentContributions = Contribution::whereIn('stokvel_member_id', $memberIds)
            ->with('stokvelMember.user:id,name')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'contribution',
                    'icon' => 'wallet',
                    'color' => 'emerald',
                    'title' => 'Contribution Recorded',
                    'description' => ($item->stokvelMember->user->name ?? 'Member') . ' contributed ' . $item->formatted_amount,
                    'time' => $item->created_at->diffForHumans(),
                ];
            });

        // Recent loans
        $recentLoans = Loan::whereIn('stokvel_member_id', $memberIds)
            ->with('stokvelMember.user:id,name')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'loan',
                    'icon' => 'credit-card',
                    'color' => 'blue',
                    'title' => 'Loan Issued',
                    'description' => ($item->stokvelMember->user->name ?? 'Member') . ' received ' . $item->formatted_amount,
                    'time' => $item->created_at->diffForHumans(),
                ];
            });

        // Recent events
        $recentEvents = Event::where('stokvel_id', $stokvelId)
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'event',
                    'icon' => 'calendar',
                    'color' => 'purple',
                    'title' => 'Event Created',
                    'description' => $item->title,
                    'time' => $item->created_at->diffForHumans(),
                ];
            });

        $recentActivity = $recentContributions
            ->concat($recentLoans)
            ->concat($recentEvents)
            ->sortByDesc('time')
            ->take(10)
            ->values();

        return Inertia::render('Analytics/Index', [
            'hasStokvel' => true,
            'stokvelName' => $membership->stokvel->name,
            'isLeader' => $membership->role === 'leader',
            'metrics' => [
                'totalMembers' => $totalMembers,
                'newMembersThisMonth' => $newMembersThisMonth,
                'totalContributions' => (float) $totalContributions,
                'totalLoans' => (float) $totalLoans,
                'activeLoans' => $activeLoans,
                'repaidLoans' => $repaidLoans,
                'totalVouchersRedeemed' => $totalVouchersRedeemed,
                'attendanceRate' => $attendanceRate,
                'totalEvents' => $totalEvents,
                'totalAnnouncements' => $totalAnnouncements,
                'totalResources' => $totalResources,
            ],
            'charts' => [
                'monthlyContributions' => $monthlyContributions,
                'loanDistribution' => $loanDistribution,
                'topContributors' => $topContributors,
                'topPointsEarners' => $topPointsEarners,
            ],
            'recentActivity' => $recentActivity,
        ]);
    }

    public function getAIInsights(Request $request)
    {
        // Get the current user's active Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->with('stokvel')
            ->first();

        if (!$membership) {
            return response()->json(['error' => 'No active Stokvel membership'], 403);
        }

        $stokvelId = $membership->stokvel_id;
        $cacheKey = "ai_insights_{$stokvelId}";

        // Check cache (5 minutes)
        if (Cache::has($cacheKey)) {
            return response()->json(Cache::get($cacheKey));
        }

        // Gather comprehensive data
        $memberIds = StokvelsMember::where('stokvel_id', $stokvelId)
            ->where('is_active', true)
            ->pluck('id');

        $totalMembers = $memberIds->count();
        $totalContributions = Contribution::whereIn('stokvel_member_id', $memberIds)->sum('amount');
        $contributionCount = Contribution::whereIn('stokvel_member_id', $memberIds)->count();

        $totalLoans = Loan::whereIn('stokvel_member_id', $memberIds)->sum('amount');
        $activeLoans = Loan::whereIn('stokvel_member_id', $memberIds)->where('status', 'Active')->count();
        $repaidLoans = Loan::whereIn('stokvel_member_id', $memberIds)->where('status', 'Repaid')->count();
        $repaymentRate = ($activeLoans + $repaidLoans) > 0 ? round(($repaidLoans / ($activeLoans + $repaidLoans)) * 100, 1) : 0;

        $totalEvents = Event::where('stokvel_id', $stokvelId)->count();
        $totalRsvps = EventRsvp::whereHas('event', function ($q) use ($stokvelId) {
            $q->where('stokvel_id', $stokvelId);
        })->count();
        $attendanceRate = $totalEvents > 0 ? round(($totalRsvps / ($totalEvents * $totalMembers)) * 100, 1) : 0;

        $vouchersRedeemed = VoucherRedemption::whereIn('stokvel_member_id', $memberIds)->count();
        $totalVouchers = Voucher::where('stokvel_id', $stokvelId)->where('is_active', true)->count();
        $redemptionRate = $totalVouchers > 0 ? round(($vouchersRedeemed / $totalVouchers) * 100, 1) : 0;

        // Calculate trend
        $lastMonthContributions = Contribution::whereIn('stokvel_member_id', $memberIds)
            ->whereMonth('contribution_date', Carbon::now()->subMonth()->month)
            ->sum('amount');
        $thisMonthContributions = Contribution::whereIn('stokvel_member_id', $memberIds)
            ->whereMonth('contribution_date', Carbon::now()->month)
            ->sum('amount');

        $trend = $lastMonthContributions > 0
            ? ($thisMonthContributions > $lastMonthContributions ? 'increasing' : ($thisMonthContributions < $lastMonthContributions ? 'decreasing' : 'stable'))
            : 'new';

        // Build AI prompt
        $prompt = "Analyze this Stokvel data and respond ONLY with valid JSON. No markdown, no code blocks.

Stokvel: {$membership->stokvel->name}
Data:
- Members: {$totalMembers}
- Contributions: R" . number_format($totalContributions, 2) . " ({$contributionCount} total)
- Trend: {$trend}
- Loans: R" . number_format($totalLoans, 2) . " ({$activeLoans} active, {$repaidLoans} repaid)
- Repayment Rate: {$repaymentRate}%
- Event Attendance: {$attendanceRate}%
- Voucher Redemption: {$redemptionRate}%

Return JSON with these exact keys:
{
  \"summary\": \"2-3 sentence overview\",
  \"strengths\": [\"strength 1\", \"strength 2\", \"strength 3\"],
  \"improvements\": [\"area 1\", \"area 2\", \"area 3\"],
  \"recommendations\": [\"rec 1\", \"rec 2\", \"rec 3\", \"rec 4\", \"rec 5\"],
  \"risks\": [\"risk 1 if any\"]
}";

        try {
            // Call OpenAI API
            $client = OpenAI::client(env('OPENAI_API_KEY'));

            $response = $client->chat()->create([
                'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a financial analyst. You MUST respond with ONLY valid JSON. No markdown, no code blocks, no explanations - just pure JSON.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
                'response_format' => ['type' => 'json_object'],
            ]);

            $content = $response->choices[0]->message->content;

            // Clean up response (remove markdown code blocks if present)
            $content = preg_replace('/```json\s*/', '', $content);
            $content = preg_replace('/```\s*/', '', $content);
            $content = trim($content);

            // Parse JSON response
            $insights = json_decode($content, true);

            if (!$insights || json_last_error() !== JSON_ERROR_NONE) {
                \Log::error('AI Insights JSON Parse Error', [
                    'content' => $content,
                    'error' => json_last_error_msg()
                ]);
                throw new \Exception('Invalid JSON response from AI: ' . json_last_error_msg());
            }

            // Validate required keys
            $requiredKeys = ['summary', 'strengths', 'improvements', 'recommendations'];
            foreach ($requiredKeys as $key) {
                if (!isset($insights[$key])) {
                    throw new \Exception("Missing required key: {$key}");
                }
            }

            // Ensure risks key exists
            if (!isset($insights['risks'])) {
                $insights['risks'] = [];
            }

            // Cache for 5 minutes
            Cache::put($cacheKey, $insights, now()->addMinutes(5));

            return response()->json($insights);
        } catch (\Exception $e) {
            \Log::error('AI Insights Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to generate AI insights',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
