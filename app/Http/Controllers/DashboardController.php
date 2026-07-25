<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Stokvel;
use App\Models\StokvelsMember;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->is_superadmin || $user->email === 'superadmin@stokvelwealthpartners.com') {
            return redirect()->route('admin.dashboard');
        }

        // Get user's active stokvel membership
        $membership = \App\Helpers\PermissionHelper::getActiveMembership($user);

        if (!$membership) {
            return redirect()->route('stokvels.join-or-create');
        }

        $stokvel = $membership->stokvel;
        $stokvelId = $stokvel->id;

        $activeCycle = \App\Models\StokvelCycle::where('stokvel_id', $stokvelId)->where('status', 'active')->first();
        $viewCycleId = session('view_cycle_id_' . $stokvelId, $activeCycle?->id);

        // Calculate Group Balance for selected cycle
        $memberIds = StokvelsMember::where('stokvel_id', $stokvelId)
            ->pluck('id');

        $contributionsQuery = \App\Models\Contribution::whereIn('stokvel_member_id', $memberIds)
            ->where('status', 'Paid');

        if ($viewCycleId) {
            $contributionsQuery->where(function($q) use ($viewCycleId) {
                $q->where('stokvel_cycle_id', $viewCycleId)->orWhereNull('stokvel_cycle_id');
            });
        }

        $totalContributions = $contributionsQuery->sum('amount');

        // Get Active Members Count for cycle
        $activeMembers = StokvelsMember::where('stokvel_id', $stokvelId)
            ->where('is_active', true)
            ->count();

        // Calculate Bailout Fund (e.g., 10% of contributions or specific type)
        // For now, let's assume it's a separate calculation or just a placeholder logic
        $bailoutFund = $totalContributions * 0.10;

        $groupData = [
            'name' => $stokvel->name,
            'balance' => $totalContributions,
            'members' => $activeMembers,
            'bailoutFund' => $bailoutFund,
            'nextMeeting' => 'Nov 28, 2025', // Placeholder
            'isLeader' => \App\Helpers\PermissionHelper::isLeader($user),
        ];

        // Fetch Recent Activity
        $contributions = \App\Models\Contribution::whereIn('stokvel_member_id', $memberIds)
            ->with('stokvelMember.user:id,name')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => 'c_' . $item->id,
                    'type' => 'contribution',
                    'title' => 'Contribution',
                    'subtitle' => $item->stokvelMember->user->name,
                    'amount' => $item->amount,
                    'date' => $item->created_at,
                    'status' => $item->status
                ];
            });

        $loans = \App\Models\Loan::whereIn('stokvel_member_id', $memberIds)
            ->with('stokvelMember.user:id,name')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => 'l_' . $item->id,
                    'type' => 'loan',
                    'title' => 'Loan Request',
                    'subtitle' => $item->stokvelMember->user->name,
                    'amount' => $item->amount,
                    'date' => $item->created_at,
                    'status' => $item->status
                ];
            });

        $activities = \App\Models\ActivityPost::where('stokvel_id', $stokvelId)
            ->with('user:id,name')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => 'a_' . $item->id,
                    'type' => 'activity',
                    'title' => $item->title,
                    'subtitle' => $item->user->name,
                    'amount' => $item->amount, // Optional
                    'date' => $item->created_at,
                    'status' => 'posted'
                ];
            });

        // Merge and sort
        $recentActivity = $contributions->concat($loans)->concat($activities)
            ->sortByDesc('date')
            ->take(10)
            ->values();

        // Upcoming Dues (Mock for now, or fetch from Events/Deadlines)
        $upcomingDues = [
            ['member' => 'System', 'amount' => 0, 'dueDate' => 'No dues']
        ];

        // Get all members for loan form dropdown
        $members = StokvelsMember::where('stokvel_id', $stokvelId)
            ->where('is_active', true)
            ->with('user')
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->id,
                    'name' => $member->full_name ?? $member->user->name,
                    'member_id' => $member->member_id
                ];
            });

        // Fetch Pending Join Requests
        $joinRequests = \App\Models\StokvelJoinRequest::where('stokvel_id', $stokvelId)
            ->where('status', 'pending')
            ->with('user:id,name,email')
            ->latest()
            ->get()
            ->map(function ($request) {
                return [
                    'id' => $request->id,
                    'user' => [
                        'name' => $request->user->name,
                        'email' => $request->user->email,
                    ],
                    'phone' => $request->phone,
                    'id_number' => $request->id_number,
                    'address' => $request->address,
                    'message' => $request->message,
                    'created_at' => $request->created_at->diffForHumans(),
                ];
            });

        return Inertia::render('Dashboard/Index', [
            'groupData' => $groupData,
            'recentActivity' => $recentActivity,
            'upcomingDues' => $upcomingDues,
            'members' => $members,
            'joinRequests' => $joinRequests,
            'invitationCode' => $stokvel->invitation_code,
            'stokvel' => $stokvel,
        ]);
    }

    /**
     * Toggle Stokvel public visibility & update settings
     */
    public function updatePublicSettings(Request $request)
    {
        $user = $request->user();
        $membership = \App\Helpers\PermissionHelper::getActiveMembership($user);

        if (!$membership || (int) $membership->stokvel->creator_id !== (int) $user->id && $membership->role !== 'leader') {
            abort(403, 'Only Stokvel admins can update public settings.');
        }

        $request->validate([
            'is_public' => 'required|boolean',
            'category' => 'nullable|string',
            'prerequisites' => 'nullable|array',
            'public_rules' => 'nullable|string',
        ]);

        $stokvel = $membership->stokvel;
        $isPublic = !empty($request->is_public);

        $stokvel->update([
            'is_public' => $isPublic,
            'public_status' => $isPublic ? ($stokvel->public_status === 'approved' ? 'approved' : 'pending_approval') : 'none',
            'category' => $request->category ?? 'Savings',
            'prerequisites' => $request->prerequisites ?? [],
            'public_rules' => $request->public_rules ?? null,
        ]);

        return back()->with('success', 'Stokvel public settings updated. Pending verification by Super Admin.');
    }
}
