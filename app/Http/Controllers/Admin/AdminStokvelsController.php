<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stokvel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminStokvelsController extends Controller
{
    public function index(Request $request)
    {
        $query = Stokvel::with('creator:id,name,email');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('invitation_code', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        $stokvels = $query->latest()->paginate(15)->through(function ($s) {
            return [
                'id' => $s->id,
                'random_id' => $s->random_id,
                'name' => $s->name,
                'description' => $s->description,
                'type' => $s->type ?? 'savings',
                'invitation_code' => $s->invitation_code,
                'contribution_amount' => (float)$s->contribution_amount,
                'contribution_frequency' => $s->contribution_frequency,
                'is_active' => (bool)$s->is_active,
                'is_public' => (bool)$s->is_public,
                'public_status' => $s->public_status ?? 'none',
                'public_rejection_reason' => $s->public_rejection_reason,
                'category' => $s->category,
                'prerequisites' => $s->prerequisites,
                'members_count' => $s->active_members_count,
                'creator_name' => $s->creator->name ?? 'System',
                'created_at' => $s->created_at->format('M d, Y'),
            ];
        });

        return Inertia::render('Admin/Stokvels/Index', [
            'stokvels' => $stokvels,
            'filters' => $request->only(['search']),
        ]);
    }

    public function approvePublic(Stokvel $stokvel)
    {
        $stokvel->update([
            'is_public' => true,
            'public_status' => 'approved',
            'public_rejection_reason' => null,
        ]);

        return back()->with('banner', "Public status for Stokvel '{$stokvel->name}' has been APPROVED.")->with('bannerStyle', 'success');
    }

    public function rejectPublic(Request $request, Stokvel $stokvel)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $stokvel->update([
            'is_public' => false,
            'public_status' => 'rejected',
            'public_rejection_reason' => $request->reason,
        ]);

        return back()->with('banner', "Public status for Stokvel '{$stokvel->name}' has been REJECTED.")->with('bannerStyle', 'danger');
    }

    public function toggleStatus(Stokvel $stokvel)
    {
        $stokvel->update(['is_active' => !$stokvel->is_active]);

        $status = $stokvel->is_active ? 'activated' : 'deactivated';
        return back()->with('banner', "Stokvel '{$stokvel->name}' has been {$status}.")->with('bannerStyle', 'success');
    }

    public function show(Stokvel $stokvel)
    {
        $stokvel->load('creator');

        $members = \App\Models\StokvelsMember::where('stokvel_id', $stokvel->id)
            ->with(['user', 'contributions', 'loans'])
            ->get();

        $memberIds = $members->pluck('id');

        // Contributions
        $contributions = \App\Models\Contribution::whereIn('stokvel_member_id', $memberIds)
            ->with('stokvelMember.user')
            ->get()
            ->map(function ($c) {
                $user = $c->stokvelMember->user ?? null;
                return [
                    'id' => 'c_' . $c->id,
                    'type' => 'contribution',
                    'category' => 'Contributions',
                    'title' => 'Contribution Recorded',
                    'description' => "Paid " . number_format($c->amount, 2) . " ZAR via " . ($c->payment_method ?? 'Bank Transfer'),
                    'amount' => (float)$c->amount,
                    'actor' => [
                        'name' => $user->name ?? $c->stokvelMember->full_name ?? 'Member',
                        'email' => $user->email ?? '',
                        'avatar' => $user->profile_photo_url ?? null,
                    ],
                    'status' => $c->status ?? 'Paid',
                    'timestamp' => $c->created_at->toISOString(),
                    'formatted_date' => $c->created_at->format('M d, Y H:i'),
                ];
            });

        // Loans
        $loans = \App\Models\Loan::whereIn('stokvel_member_id', $memberIds)
            ->with('stokvelMember.user')
            ->get()
            ->map(function ($l) {
                $user = $l->stokvelMember->user ?? null;
                return [
                    'id' => 'l_' . $l->id,
                    'type' => 'loan',
                    'category' => 'Loans',
                    'title' => 'Loan Request / Grant',
                    'description' => "Loan of " . number_format($l->amount, 2) . " ZAR (" . ($l->purpose ?? 'General Purpose') . ")",
                    'amount' => (float)$l->amount,
                    'actor' => [
                        'name' => $user->name ?? $l->stokvelMember->full_name ?? 'Member',
                        'email' => $user->email ?? '',
                        'avatar' => $user->profile_photo_url ?? null,
                    ],
                    'status' => $l->status ?? 'Approved',
                    'timestamp' => $l->created_at->toISOString(),
                    'formatted_date' => $l->created_at->format('M d, Y H:i'),
                ];
            });

        // Activity Posts
        $posts = \App\Models\ActivityPost::where('stokvel_id', $stokvel->id)
            ->with('user')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => 'p_' . $p->id,
                    'type' => 'activity',
                    'category' => 'Posts',
                    'title' => 'Community Post: ' . $p->title,
                    'description' => $p->content ?? '',
                    'amount' => null,
                    'actor' => [
                        'name' => $p->user->name ?? 'Member',
                        'email' => $p->user->email ?? '',
                        'avatar' => $p->user->profile_photo_url ?? null,
                    ],
                    'status' => 'Published',
                    'timestamp' => $p->created_at->toISOString(),
                    'formatted_date' => $p->created_at->format('M d, Y H:i'),
                ];
            });

        // Member Joins
        $memberJoins = $members->map(function ($m) {
            return [
                'id' => 'm_' . $m->id,
                'type' => 'member_joined',
                'category' => 'Members',
                'title' => 'Joined Stokvel Group',
                'description' => "Joined as " . ucfirst($m->role ?? 'member') . " (Member ID: " . ($m->member_id ?? 'SM') . ")",
                'amount' => null,
                'actor' => [
                    'name' => $m->full_name ?? $m->user->name ?? 'New Member',
                    'email' => $m->user->email ?? $m->email ?? '',
                    'avatar' => $m->user->profile_photo_url ?? null,
                ],
                'status' => $m->is_active ? 'Active' : 'Inactive',
                'timestamp' => $m->created_at->toISOString(),
                'formatted_date' => $m->created_at->format('M d, Y H:i'),
            ];
        });

        // Merge & Sort Timeline Events
        $timeline = $contributions
            ->concat($loans)
            ->concat($posts)
            ->concat($memberJoins)
            ->sortByDesc('timestamp')
            ->values();

        $formattedMembers = $members->map(function ($m) {
            return [
                'id' => $m->id,
                'user_id' => $m->user_id,
                'name' => $m->full_name ?? $m->user->name ?? 'Member',
                'email' => $m->user->email ?? $m->email ?? '',
                'role' => $m->role,
                'member_id' => $m->member_id,
                'contributions_sum' => (float)$m->total_contributions,
                'joined_at' => $m->joined_at ? $m->joined_at->format('M d, Y') : $m->created_at->format('M d, Y'),
                'is_active' => (bool)$m->is_active,
            ];
        });

        $totalContributions = \App\Models\Contribution::whereIn('stokvel_member_id', $memberIds)->where('status', 'Paid')->sum('amount');
        $totalLoans = \App\Models\Loan::whereIn('stokvel_member_id', $memberIds)->sum('amount');

        return Inertia::render('Admin/Stokvels/Show', [
            'stokvel' => [
                'id' => $stokvel->id,
                'name' => $stokvel->name,
                'description' => $stokvel->description,
                'type' => $stokvel->type ?? 'savings',
                'invitation_code' => $stokvel->invitation_code,
                'contribution_amount' => (float)$stokvel->contribution_amount,
                'contribution_frequency' => $stokvel->contribution_frequency,
                'meeting_day' => $stokvel->meeting_day,
                'meeting_time' => $stokvel->meeting_time,
                'location' => $stokvel->location,
                'is_active' => (bool)$stokvel->is_active,
                'creator_name' => $stokvel->creator->name ?? 'System',
                'created_at' => $stokvel->created_at->format('M d, Y'),
            ],
            'stats' => [
                'members_count' => $members->count(),
                'total_contributions' => (float)$totalContributions,
                'total_loans' => (float)$totalLoans,
            ],
            'members' => $formattedMembers,
            'timeline' => $timeline,
        ]);
    }
}
