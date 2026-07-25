<?php

namespace App\Http\Controllers;

use App\Helpers\PermissionHelper;
use App\Models\StokvelCycle;
use App\Models\StokvelsMember;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StokvelCycleController extends Controller
{
    /**
     * Display cycles management dashboard and history log.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $membership = PermissionHelper::getActiveMembership($user);

        if (!$membership) {
            return redirect()->route('stokvels.join-or-create');
        }

        $stokvel = $membership->stokvel;
        $isLeader = PermissionHelper::isLeader($user);

        // Fetch or create default active cycle if none exists yet
        $activeCycle = $stokvel->cycles()->where('status', 'active')->first();

        if (!$activeCycle) {
            $activeCycle = StokvelCycle::create([
                'stokvel_id' => $stokvel->id,
                'name' => date('Y') . ' Financial Year',
                'start_date' => now()->startOfYear()->toDateString(),
                'end_date' => now()->endOfYear()->toDateString(),
                'status' => 'active',
                'contribution_amount' => $stokvel->contribution_amount ?? 0,
            ]);

            // Automatically attach current active members to default cycle
            $members = StokvelsMember::where('stokvel_id', $stokvel->id)->get();
            foreach ($members as $mem) {
                $activeCycle->cycleMembers()->syncWithoutDetaching([
                    $mem->id => [
                        'status' => $mem->is_active ? 'active' : 'opted_out',
                        'joined_cycle_at' => now(),
                    ]
                ]);
            }
        }

        // Fetch all cycles for this stokvel
        $cycles = StokvelCycle::where('stokvel_id', $stokvel->id)
            ->withCount(['cycleMembers' => function ($q) {
                $q->where('stokvel_cycle_members.status', 'active');
            }])
            ->withSum('contributions', 'amount')
            ->latest('id')
            ->get()
            ->map(function ($cycle) {
                return [
                    'id' => $cycle->id,
                    'name' => $cycle->name,
                    'start_date' => $cycle->start_date ? $cycle->start_date->format('Y-m-d') : null,
                    'end_date' => $cycle->end_date ? $cycle->end_date->format('Y-m-d') : null,
                    'status' => $cycle->status,
                    'contribution_amount' => (float) $cycle->contribution_amount,
                    'member_count' => $cycle->cycle_members_count ?? 0,
                    'total_collected' => (float) ($cycle->contributions_sum_amount ?? 0),
                    'is_active' => $cycle->status === 'active',
                ];
            });

        // Fetch member list for rollover selection (all members in this stokvel)
        $stokvelMembers = StokvelsMember::where('stokvel_id', $stokvel->id)
            ->with('user:id,name,email')
            ->get()
            ->map(function ($mem) {
                return [
                    'id' => $mem->id,
                    'name' => $mem->full_name ?? $mem->user->name,
                    'email' => $mem->email ?? $mem->user->email,
                    'member_id' => $mem->member_id,
                    'role' => $mem->member_role ?? $mem->role,
                    'is_currently_active' => (bool) $mem->is_active,
                ];
            });

        $activeCycleId = session('view_cycle_id_' . $stokvel->id, $activeCycle->id);

        return Inertia::render('Stokvels/Cycles/Index', [
            'stokvel' => [
                'id' => $stokvel->id,
                'name' => $stokvel->name,
                'contribution_amount' => $stokvel->contribution_amount,
            ],
            'isLeader' => $isLeader,
            'activeCycle' => $activeCycle,
            'viewCycleId' => (int) $activeCycleId,
            'cycles' => $cycles,
            'stokvelMembers' => $stokvelMembers,
        ]);
    }

    /**
     * Start a new Financial Year / Cycle and rollover selected members.
     */
    public function store(Request $request)
    {
        $user = $request->user();
        if (!PermissionHelper::isLeader($user)) {
            return back()->with('error', 'Only group leaders can manage financial cycles.');
        }

        $membership = PermissionHelper::getActiveMembership($user);
        if (!$membership) {
            return back()->with('error', 'Active stokvel not found.');
        }

        $stokvel = $membership->stokvel;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'contribution_amount' => 'required|numeric|min:0',
            'selected_member_ids' => 'required|array|min:1',
            'selected_member_ids.*' => 'exists:stokvel_members,id',
        ]);

        // Archive / Complete existing active cycles for this stokvel
        StokvelCycle::where('stokvel_id', $stokvel->id)
            ->where('status', 'active')
            ->update([
                'status' => 'completed',
                'end_date' => now()->toDateString(),
            ]);

        // Create the new active cycle
        $newCycle = StokvelCycle::create([
            'stokvel_id' => $stokvel->id,
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'status' => 'active',
            'contribution_amount' => $validated['contribution_amount'],
        ]);

        // Attach selected members to new cycle and set as active
        $selectedMemberIds = $validated['selected_member_ids'];

        // Update members active status for current cycle context
        StokvelsMember::where('stokvel_id', $stokvel->id)->each(function ($mem) use ($selectedMemberIds, $newCycle) {
            $isRolledOver = in_array($mem->id, $selectedMemberIds);
            
            $mem->update([
                'is_active' => $isRolledOver,
            ]);

            $newCycle->cycleMembers()->attach($mem->id, [
                'status' => $isRolledOver ? 'active' : 'opted_out',
                'joined_cycle_at' => now(),
            ]);
        });

        // Set active view cycle in session
        session(['view_cycle_id_' . $stokvel->id => $newCycle->id]);

        // Send notification to members
        NotificationService::notifyStokvelMembers(
            $stokvel->id,
            'announcement',
            "New Financial Year Started",
            "A new financial year cycle '{$newCycle->name}' has been created. Clean slate activated!",
            route('stokvels.cycles.index')
        );

        return back()->with('success', "New Financial Year '{$newCycle->name}' started successfully!");
    }

    /**
     * Switch view context for financial years.
     */
    public function switchContext(Request $request)
    {
        $request->validate([
            'cycle_id' => 'required|exists:stokvel_cycles,id',
        ]);

        $user = $request->user();
        $membership = PermissionHelper::getActiveMembership($user);
        if ($membership) {
            session(['view_cycle_id_' . $membership->stokvel_id => (int) $request->cycle_id]);
        }

        return back()->with('success', 'Financial year context updated.');
    }
}
