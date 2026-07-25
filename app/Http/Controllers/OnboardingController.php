<?php

namespace App\Http\Controllers;

use App\Models\Stokvel;
use App\Models\StokvelsMember;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OnboardingController extends Controller
{
    /**
     * Show the onboarding page
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->is_superadmin || $user->email === 'superadmin@stokvelwealthpartners.com') {
            return redirect()->route('admin.dashboard');
        }

        // If user already completed onboarding, redirect to dashboard
        if ($user->hasCompletedOnboarding()) {
            return redirect()->route('dashboard');
        }

        // Check for pending join request
        $pendingRequest = \App\Models\StokvelJoinRequest::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->with('stokvel')
            ->first();

        // Check if user came from a marketplace invitation link/code
        $targetCode = request('code') ?? session('target_invitation_code');
        $targetStokvel = null;

        if ($targetCode) {
            $stokvel = Stokvel::where('invitation_code', $targetCode)->orWhere('random_id', $targetCode)->first();
            if ($stokvel) {
                $targetStokvel = [
                    'id' => $stokvel->id,
                    'name' => $stokvel->name,
                    'invitation_code' => $stokvel->invitation_code,
                    'contribution_amount' => $stokvel->contribution_amount,
                    'contribution_frequency' => $stokvel->contribution_frequency,
                    'prerequisites' => $stokvel->prerequisites ?? [],
                    'public_rules' => $stokvel->public_rules,
                ];
            }
        }

        return Inertia::render('Onboarding', [
            'pendingRequest' => $pendingRequest ? [
                'stokvel_name' => $pendingRequest->stokvel->name,
                'created_at' => $pendingRequest->created_at->diffForHumans(),
            ] : null,
            'targetStokvel' => $targetStokvel,
        ]);
    }

    /**
     * Validate an invitation code via AJAX
     */
    public function validateInvitationCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string|min:10',
        ]);

        $stokvel = Stokvel::where('invitation_code', $request->code)
            ->where('is_active', true)
            ->first();

        if (!$stokvel) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid invitation code',
            ], 404);
        }

        return response()->json([
            'valid' => true,
            'stokvel' => [
                'name' => $stokvel->name,
                'leader' => $stokvel->creator->name,
                'members_count' => $stokvel->active_members_count,
                'contribution_amount' => $stokvel->contribution_amount,
                'contribution_frequency' => $stokvel->contribution_frequency,
            ],
        ]);
    }

    /**
     * Join an existing stokvel
     */
    /**
     * Join an existing stokvel
     */
    public function joinStokvel(Request $request)
    {
        // Enforce 1-to-15 Stokvel groups per individual financial profile limit
        $activeCount = StokvelsMember::where('user_id', auth()->id())->where('is_active', true)->count();
        if ($activeCount >= 15) {
            return redirect()->route('onboarding')
                ->withErrors(['invitation_code' => 'You have reached the maximum allowed limit of 15 Stokvel groups per individual financial profile under Central Bank microfinance regulations.']);
        }

        $request->validate([
            'invitation_code' => 'required|string|exists:stokvels,invitation_code',
            'phone' => 'required|string',
            'id_number' => 'required|string|max:13',
            'address' => 'required|string',
            'message' => 'nullable|string|max:500',
        ]);

        $stokvel = Stokvel::where('invitation_code', $request->invitation_code)
            ->where('is_active', true)
            ->firstOrFail();

        // Check if user is already a member
        $existingMembership = StokvelsMember::where('stokvel_id', $stokvel->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingMembership) {
            return redirect()->route('onboarding')
                ->withErrors(['invitation_code' => 'You are already a member of this stokvel.']);
        }

        // Check for existing pending request
        $existingRequest = \App\Models\StokvelJoinRequest::where('stokvel_id', $stokvel->id)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return redirect()->route('onboarding')
                ->withErrors(['invitation_code' => 'You already have a pending request to join this stokvel.']);
        }

        // Create join request
        \App\Models\StokvelJoinRequest::create([
            'stokvel_id' => $stokvel->id,
            'user_id' => auth()->id(),
            'status' => 'pending',
            'phone' => $request->phone,
            'id_number' => $request->id_number,
            'address' => $request->address,
            'message' => $request->message,
        ]);

        return redirect()->route('onboarding')
            ->with('success', "Your request to join {$stokvel->name} has been sent. Please wait for the leader to approve it.");
    }

    /**
     * Create a new stokvel
     */
    public function createStokvel(Request $request)
    {
        // Enforce 1-to-15 Stokvel groups per individual financial profile limit
        $activeCount = StokvelsMember::where('user_id', auth()->id())->where('is_active', true)->count();
        if ($activeCount >= 15) {
            return redirect()->route('onboarding')
                ->withErrors(['group_name' => 'You have reached the maximum allowed limit of 15 Stokvel groups per individual financial profile under Central Bank microfinance regulations.']);
        }

        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
            'group_type' => 'required|in:savings,lending,investment',
            'group_description' => 'nullable|string|max:1000',
            'location' => 'required|string|max:255',
            'contribution_amount' => 'required|numeric|min:1',
            'contribution_frequency' => 'required|in:weekly,monthly,quarterly',
            'expected_members' => 'required|integer|min:1|max:1000',
            'meeting_day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'meeting_time' => 'required|date_format:H:i',
            'phone' => 'required|string',
            'id_number' => 'required|string|max:13',
            'address' => 'required|string',
            'emergency_contact_name' => 'required|string',
            'emergency_contact_phone' => 'required|string',
            'is_public' => 'nullable|boolean',
            'category' => 'nullable|string',
            'prerequisites' => 'nullable|array',
            'public_rules' => 'nullable|string',
        ]);

        $isPublic = !empty($validated['is_public']);

        // Create the stokvel
        $stokvel = Stokvel::create([
            'name' => $validated['group_name'],
            'description' => $validated['group_description'],
            'type' => $validated['group_type'],
            'invitation_code' => Stokvel::generateInvitationCode(),
            'location' => $validated['location'],
            'contribution_amount' => $validated['contribution_amount'],
            'contribution_frequency' => $validated['contribution_frequency'],
            'meeting_day' => $validated['meeting_day'],
            'meeting_time' => $validated['meeting_time'],
            'expected_members' => $validated['expected_members'],
            'creator_id' => auth()->id(),
            'is_active' => true,
            'is_public' => $isPublic,
            'public_status' => $isPublic ? 'pending_approval' : 'none',
            'category' => $validated['category'] ?? 'Savings',
            'prerequisites' => $validated['prerequisites'] ?? [],
            'public_rules' => $validated['public_rules'] ?? null,
        ]);

        // Add creator as leader and update details
        $member = $stokvel->addMember(auth()->user(), 'leader');

        $member->update([
            'phone' => $validated['phone'],
            'id_number' => $validated['id_number'],
            'address' => $validated['address'],
            'emergency_contact_name' => $validated['emergency_contact_name'],
            'emergency_contact_phone' => $validated['emergency_contact_phone'],
            'full_name' => auth()->user()->name, // Ensure full_name is set
        ]);

        // Mark onboarding as complete and set active stokvel context
        auth()->user()->completeOnboarding();
        session(['active_stokvel_id' => $stokvel->id]);

        return redirect()->route('dashboard')
            ->with('success', "Congratulations! Your stokvel '{$stokvel->name}' has been created. Invitation code: {$stokvel->invitation_code}");
    }
}
