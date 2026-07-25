<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminUsersController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('stokvels');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('random_id', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15)->through(function ($u) {
            return [
                'id' => $u->id,
                'random_id' => $u->random_id,
                'name' => $u->name,
                'email' => $u->email,
                'is_superadmin' => (bool)$u->is_superadmin,
                'onboarding_completed' => (bool)$u->onboarding_completed,
                'stokvels_count' => $u->stokvels_count,
                'created_at' => $u->created_at->format('M d, Y'),
            ];
        });

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => $request->only(['search']),
        ]);
    }

    public function show(User $user)
    {
        $memberships = \App\Models\StokvelsMember::where('user_id', $user->id)
            ->with('stokvel')
            ->get();

        $memberIds = $memberships->pluck('id');

        // Contributions
        $contributions = \App\Models\Contribution::whereIn('stokvel_member_id', $memberIds)
            ->with('stokvelMember.stokvel')
            ->get()
            ->map(function ($c) {
                $stokvel = $c->stokvelMember->stokvel ?? null;
                return [
                    'id' => 'c_' . $c->id,
                    'type' => 'contribution',
                    'category' => 'Contributions',
                    'title' => 'Paid Contribution',
                    'description' => "Paid " . number_format($c->amount, 2) . " ZAR to " . ($stokvel->name ?? 'Stokvel'),
                    'stokvel_name' => $stokvel->name ?? 'Stokvel',
                    'amount' => (float)$c->amount,
                    'status' => $c->status ?? 'Paid',
                    'timestamp' => $c->created_at->toISOString(),
                    'formatted_date' => $c->created_at->format('M d, Y H:i'),
                ];
            });

        // Loans
        $loans = \App\Models\Loan::whereIn('stokvel_member_id', $memberIds)
            ->with('stokvelMember.stokvel')
            ->get()
            ->map(function ($l) {
                $stokvel = $l->stokvelMember->stokvel ?? null;
                return [
                    'id' => 'l_' . $l->id,
                    'type' => 'loan',
                    'category' => 'Loans',
                    'title' => 'Loan Grant / Borrow',
                    'description' => "Borrowed " . number_format($l->amount, 2) . " ZAR from " . ($stokvel->name ?? 'Stokvel'),
                    'stokvel_name' => $stokvel->name ?? 'Stokvel',
                    'amount' => (float)$l->amount,
                    'status' => $l->status ?? 'Approved',
                    'timestamp' => $l->created_at->toISOString(),
                    'formatted_date' => $l->created_at->format('M d, Y H:i'),
                ];
            });

        // Posts
        $posts = \App\Models\ActivityPost::where('user_id', $user->id)
            ->with('stokvel')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => 'p_' . $p->id,
                    'type' => 'activity',
                    'category' => 'Posts',
                    'title' => 'Created Post: ' . $p->title,
                    'description' => $p->content ?? '',
                    'stokvel_name' => $p->stokvel->name ?? 'General',
                    'amount' => null,
                    'status' => 'Published',
                    'timestamp' => $p->created_at->toISOString(),
                    'formatted_date' => $p->created_at->format('M d, Y H:i'),
                ];
            });

        // Group Joins
        $groupJoins = $memberships->map(function ($m) {
            return [
                'id' => 'm_' . $m->id,
                'type' => 'member_joined',
                'category' => 'Memberships',
                'title' => 'Joined Stokvel Group',
                'description' => "Joined " . ($m->stokvel->name ?? 'Stokvel') . " as " . ucfirst($m->role ?? 'member'),
                'stokvel_name' => $m->stokvel->name ?? 'Stokvel',
                'amount' => null,
                'status' => $m->is_active ? 'Active' : 'Inactive',
                'timestamp' => $m->created_at->toISOString(),
                'formatted_date' => $m->created_at->format('M d, Y H:i'),
            ];
        });

        $timeline = $contributions
            ->concat($loans)
            ->concat($posts)
            ->concat($groupJoins)
            ->sortByDesc('timestamp')
            ->values();

        $stokvelGroups = $memberships->map(function ($m) {
            return [
                'id' => $m->stokvel->id ?? $m->id,
                'name' => $m->stokvel->name ?? 'Stokvel',
                'type' => $m->stokvel->type ?? 'savings',
                'role' => $m->role,
                'contributions_sum' => (float)$m->total_contributions,
                'joined_at' => $m->joined_at ? $m->joined_at->format('M d, Y') : $m->created_at->format('M d, Y'),
            ];
        });

        $totalContributions = \App\Models\Contribution::whereIn('stokvel_member_id', $memberIds)->where('status', 'Paid')->sum('amount');
        $totalLoans = \App\Models\Loan::whereIn('stokvel_member_id', $memberIds)->sum('amount');

        return Inertia::render('Admin/Users/Show', [
            'user' => [
                'id' => $user->id,
                'random_id' => $user->random_id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->profile_photo_url,
                'is_superadmin' => (bool)$user->is_superadmin,
                'onboarding_completed' => (bool)$user->onboarding_completed,
                'created_at' => $user->created_at->format('M d, Y'),
            ],
            'stats' => [
                'stokvels_count' => $memberships->count(),
                'max_allowed' => 15,
                'total_contributions' => (float)$totalContributions,
                'total_loans' => (float)$totalLoans,
            ],
            'stokvelGroups' => $stokvelGroups,
            'timeline' => $timeline,
        ]);
    }
}
