<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Contribution;
use App\Models\StokvelsMember;
use App\Services\NotificationService;
use App\Services\PointsService;
use Carbon\Carbon;
use App\Helpers\PermissionHelper;

class ContributionsController extends Controller
{
    public function index()
    {
        // Get the current user's active Stokvel membership
        $membership = PermissionHelper::getActiveMembership();

        if (!$membership) {
            return Inertia::render('Contributions/Index', [
                'contributions' => [],
                'totalContributions' => 0,
                'members' => [],
                'hasStokvel' => false,
                'userStats' => null,
                'monthlyBreakdown' => [],
            ]);
        }

        $activeCycle = \App\Models\StokvelCycle::where('stokvel_id', $membership->stokvel_id)->where('status', 'active')->first();
        $viewCycleId = session('view_cycle_id_' . $membership->stokvel_id, $activeCycle?->id);

        // Get all members of this Stokvel
        $stokvelMemberIds = StokvelsMember::where('stokvel_id', $membership->stokvel_id)
            ->pluck('id');

        // Build contributions query scoped to cycle if available
        $contributionsQuery = Contribution::whereIn('stokvel_member_id', $stokvelMemberIds);
        if ($viewCycleId) {
            $contributionsQuery->where(function($q) use ($viewCycleId) {
                $q->where('stokvel_cycle_id', $viewCycleId)->orWhereNull('stokvel_cycle_id');
            });
        }

        // Get contributions for this Stokvel & Cycle
        $contributions = (clone $contributionsQuery)
            ->with(['stokvelMember.user:id,name,profile_photo_path'])
            ->orderBy('contribution_date', 'desc')
            ->get()
            ->map(function ($contribution) use ($membership) {
                return [
                    'id' => $contribution->id,
                    'member' => $contribution->stokvelMember->full_name ?? $contribution->stokvelMember->user->name,
                    'member_id' => $contribution->stokvel_member_id,
                    'amount' => (float) $contribution->amount,
                    'formatted_amount' => $contribution->formatted_amount,
                    'date' => $contribution->formatted_date,
                    'contribution_date' => $contribution->contribution_date->format('Y-m-d'),
                    'type' => $contribution->notes ?? 'Monthly Contribution',
                    'status' => $contribution->status,
                    'status_color' => $contribution->status_color,
                    'month_year' => $contribution->month_year,
                    'can_edit' => $membership->role === 'leader',
                ];
            });

        // Calculate total contributions for this Stokvel & Cycle
        $totalContributions = (clone $contributionsQuery)->sum('amount');

        // Get user's personal stats
        $userContributions = Contribution::where('stokvel_member_id', $membership->id)
            ->get();

        $userStats = [
            'total' => (float) $userContributions->sum('amount'),
            'count' => $userContributions->count(),
            'last_contribution' => $userContributions->first()?->formatted_date ?? 'Never',
        ];

        // Monthly breakdown (last 6 months)
        $monthlyBreakdown = Contribution::whereIn('stokvel_member_id', $stokvelMemberIds)
            ->where('contribution_date', '>=', Carbon::now()->subMonths(6))
            ->selectRaw('month_year, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('month_year')
            ->orderBy('month_year', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => $item->month_year,
                    'total' => (float) $item->total,
                    'count' => $item->count,
                ];
            });

        // Get members for dropdown
        $members = StokvelsMember::where('stokvel_id', $membership->stokvel_id)
            ->where('is_active', true)
            ->with('user:id,name')
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->id,
                    'name' => $member->full_name ?? $member->user->name,
                ];
            });

        return Inertia::render('Contributions/Index', [
            'contributions' => $contributions,
            'totalContributions' => (float) $totalContributions,
            'members' => $members,
            'hasStokvel' => true,
            'stokvelName' => $membership->stokvel->name,
            'isLeader' => $membership->role === 'leader',
            'userStats' => $userStats,
            'monthlyBreakdown' => $monthlyBreakdown,
        ]);
    }

    public function store(Request $request)
    {
        // Only leaders can record contributions
        if (!PermissionHelper::canRecordContribution()) {
            abort(403, 'Only stokvel leaders can record contributions.');
        }

        $validated = $request->validate([
            'member_id' => 'required|exists:stokvel_members,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:255',
        ]);

        // Get user's Stokvel membership
        $userMembership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        if (!$userMembership) {
            return back()->withErrors(['error' => 'You must be a member of a Stokvel to record contributions.']);
        }

        // Verify the member belongs to the same Stokvel
        $targetMember = StokvelsMember::find($validated['member_id']);
        if ($targetMember->stokvel_id !== $userMembership->stokvel_id) {
            return back()->withErrors(['error' => 'Invalid member selected.']);
        }

        // Verify cycle status
        $activeCycle = \App\Models\StokvelCycle::where('stokvel_id', $userMembership->stokvel_id)->where('status', 'active')->first();
        $viewCycleId = session('view_cycle_id_' . $userMembership->stokvel_id, $activeCycle?->id);
        
        if ($activeCycle && $viewCycleId && (int)$viewCycleId !== (int)$activeCycle->id) {
            return back()->withErrors(['error' => 'Cannot record contributions in an archived/historical financial year.']);
        }

        $contribution = Contribution::create([
            'stokvel_member_id' => $validated['member_id'],
            'stokvel_cycle_id' => $activeCycle?->id,
            'amount' => $validated['amount'],
            'contribution_date' => $validated['date'],
            'status' => 'Paid',
            'month_year' => Carbon::parse($validated['date'])->format('Y-m'),
            'notes' => $validated['notes'] ?? 'Monthly Contribution',
        ]);

        // Award points for contribution (10 points per R100)
        $pointsAwarded = PointsService::awardContributionPoints($validated['member_id'], $validated['amount']);

        // Notify the contributor
        NotificationService::notifyUser(
            $targetMember->user_id,
            $userMembership->stokvel_id,
            'contribution',
            'Contribution Recorded',
            "Your contribution of {$contribution->formatted_amount} has been recorded for " . Carbon::parse($validated['date'])->format('F Y') . ($pointsAwarded > 0 ? ". You earned {$pointsAwarded} points!" : ''),
            route('contributions'),
            $contribution->id,
            Contribution::class
        );

        // Notify leaders (if not the contributor)
        if ($targetMember->user_id !== auth()->id()) {
            NotificationService::notifyLeaders(
                $userMembership->stokvel_id,
                'contribution',
                'New Contribution',
                "{$targetMember->full_name} contributed {$contribution->formatted_amount}",
                route('contributions'),
                $contribution->id,
                Contribution::class
            );
        }

        return redirect()->back()->with('flash', [
            'banner' => 'Contribution recorded successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function update(Request $request, Contribution $contribution)
    {
        // Only leaders can edit contributions
        if (!PermissionHelper::canRecordContribution()) {
            abort(403, 'Only stokvel leaders can edit contributions.');
        }

        // Get user's Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        // Check authorization (only leaders can edit)
        if (!$membership || $membership->role !== 'leader') {
            abort(403, 'Only Stokvel leaders can edit contributions.');
        }

        // Verify contribution belongs to same Stokvel
        if ($contribution->stokvelMember->stokvel_id !== $membership->stokvel_id) {
            abort(403, 'You can only edit contributions from your Stokvel.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'status' => 'required|in:Paid,Pending,Late',
            'notes' => 'nullable|string|max:255',
        ]);

        $contribution->update([
            'amount' => $validated['amount'],
            'contribution_date' => $validated['date'],
            'status' => $validated['status'],
            'month_year' => Carbon::parse($validated['date'])->format('Y-m'),
            'notes' => $validated['notes'],
        ]);

        return redirect()->back()->with('flash', [
            'banner' => 'Contribution updated successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function destroy(Contribution $contribution)
    {
        // Only leaders can delete contributions
        if (!PermissionHelper::canRecordContribution()) {
            abort(403, 'Only stokvel leaders can delete contributions.');
        }

        // Get user's Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        // Check authorization
        if (!$membership || $membership->role !== 'leader') {
            abort(403, 'Only Stokvel leaders can delete contributions.');
        }

        // Verify contribution belongs to same Stokvel
        if ($contribution->stokvelMember->stokvel_id !== $membership->stokvel_id) {
            abort(403, 'You can only delete contributions from your Stokvel.');
        }

        $contribution->delete();

        return redirect()->back()->with('flash', [
            'banner' => 'Contribution deleted successfully!',
            'bannerStyle' => 'success',
        ]);
    }
}
