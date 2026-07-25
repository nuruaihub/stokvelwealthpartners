<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\StokvelsMember;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Helpers\PermissionHelper;

class MembersController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Get user's active stokvel membership
        $membership = PermissionHelper::getActiveMembership($user);

        if (!$membership) {
            return redirect()->route('onboarding');
        }

        $stokvelId = $membership->stokvel_id;

        // Get members only from user's stokvel
        $members = StokvelsMember::where('stokvel_id', $stokvelId)
            ->with(['user', 'contributions', 'loans', 'meetingAttendance'])
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->user->random_id,
                    'name' => $member->full_name ?? $member->user->name,
                    'role' => $member->member_role,
                    'status' => $member->is_active ? 'Active' : 'Inactive',
                    'joined_date' => $member->joined_at->format('M Y'),
                    'contributions' => $member->total_contributions,
                    'avatar_url' => $member->profile_photo_url ?? $member->user->profile_photo_url,
                ];
            });

        // Get pending join requests for this stokvel with votes, comments, and submitted documents
        $pendingRequests = \App\Models\StokvelJoinRequest::where('stokvel_id', $stokvelId)
            ->where('status', 'pending')
            ->with([
                'user:id,name,email',
                'votes.user:id,name',
                'comments.user:id,name'
            ])
            ->get();

        $stokvel = \App\Models\Stokvel::find($stokvelId);

        return Inertia::render('Members/Index', [
            'members' => $members,
            'pendingRequests' => $pendingRequests,
            'stokvel' => $stokvel,
            'currentUser' => [
                'id' => $user->id,
                'is_leader' => (int) $stokvel->creator_id === (int) $user->id || $membership->role === 'leader',
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('Members/Create');
    }

    public function generateId()
    {
        $memberId = StokvelsMember::generateUniqueMemberId();
        return response()->json(['member_id' => $memberId]);
    }

    public function store(Request $request)
    {
        // Only leaders can add members
        if (!PermissionHelper::canAddMember()) {
            abort(403, 'Only stokvel leaders can add members.');
        }

        $validated = $request->validate([
            'member_id' => 'required|string|unique:stokvel_members,member_id',
            'full_name' => 'required|string|max:255',
            'id_number' => 'required|string|max:13',
            'phone' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'address' => 'required|string',
            'role' => 'required|string',
            'monthly_contribution' => 'required|numeric|min:0',
            'emergency_contact_name' => 'required|string',
            'emergency_contact_phone' => 'required|string',
        ]);

        // Get user's stokvel for new member creation
        $user = $request->user();
        $membership = StokvelsMember::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            return redirect()->route('onboarding');
        }

        // Create User and StokvelsMember in a transaction
        try {
            $member = DB::transaction(function () use ($validated, $membership) {
                // Create User account
                $newUser = \App\Models\User::create([
                    'name' => $validated['full_name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'onboarding_completed' => true,
                    'onboarded_at' => now(),
                ]);

                // Create StokvelsMember linked to user
                $member = StokvelsMember::create([
                    'stokvel_id' => $membership->stokvel_id,
                    'user_id' => $newUser->id,
                    'member_id' => $validated['member_id'],
                    'full_name' => $validated['full_name'],
                    'id_number' => $validated['id_number'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                    'address' => $validated['address'],
                    'member_role' => $validated['role'],
                    'monthly_contribution' => $validated['monthly_contribution'],
                    'emergency_contact_name' => $validated['emergency_contact_name'],
                    'emergency_contact_phone' => $validated['emergency_contact_phone'],
                    'role' => 'member', // Default Laravel role
                    'is_active' => true,
                    'joined_at' => now(),
                ]);

                return $member;
            });

            return redirect()->route('members.show', ['id' => $member->user->random_id])->with([
                'banner' => 'Member added successfully! They can now log in with their email and password.',
                'bannerStyle' => 'success',
            ]);
        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => 'Failed to create member account. The email may already be in use.'
            ])->withInput();
        }
    }

    public function show($id)
    {
        // Find user by random_id
        $user = \App\Models\User::where('random_id', $id)->firstOrFail();

        // Find the StokvelsMember associated with this user
        $member = StokvelsMember::where('user_id', $user->id)
            ->with(['user', 'contributions', 'loans', 'meetingAttendance'])
            ->firstOrFail();

        // Format contribution history
        $contributionHistory = $member->contributions->map(function ($contribution) {
            return [
                'month' => $contribution->month_year,
                'amount' => (float) $contribution->amount,
                'status' => $contribution->status,
                'date' => $contribution->contribution_date->format('Y-m-d'),
            ];
        })->sortBy('date')->values();

        // Format loans
        $loans = $member->loans->map(function ($loan) {
            return [
                'id' => $loan->id,
                'amount' => (float) $loan->amount,
                'purpose' => $loan->purpose,
                'date' => $loan->loan_date->format('Y-m-d'),
                'status' => $loan->status,
                'repayment' => $loan->repayment_percentage,
                'monthly_payment' => (float) $loan->monthly_payment,
            ];
        });

        // Format attendance
        $attendance = $member->meetingAttendance->map(function ($record) {
            return [
                'meeting' => $record->meeting_name,
                'date' => $record->meeting_date->format(' Y-m-d'),
                'attended' => $record->attended,
            ];
        })->sortBy('date')->values();

        // Calculate analytics
        $totalContributions = $member->total_contributions;
        $paidContributions = $member->contributions()->where('status', 'Paid')->count();
        $totalContributionRecords = $member->contributions()->count();
        $paymentReliability = $totalContributionRecords > 0 ? round(($paidContributions / $totalContributionRecords) * 100) : 0;

        $repaidLoans = $member->loans()->where('status', 'Repaid')->count();
        $totalLoans = $member->loans()->count();
        $loanRepaymentRate = $totalLoans > 0 ? round(($repaidLoans / $totalLoans) * 100) : 100;

        $avgContribution = $member->monthly_contribution;

        // Get group average contribution only from the same stokvel
        $groupAvgContribution = StokvelsMember::where('stokvel_id', $member->stokvel_id)
            ->avg('monthly_contribution') ?? 0;

        $memberData = [
            'id' => $member->user->random_id,
            'member_id' => $member->member_id,
            'name' => $member->full_name ?? $member->user->name,
            'id_number' => $member->id_number,
            'phone' => $member->phone,
            'email' => $member->email ?? $member->user->email,
            'address' => $member->address,
            'role' => $member->member_role,
            'status' => $member->is_active ? 'Active' : 'Inactive',
            'joined_date' => $member->joined_at->format('Y-m-d'),
            'monthly_contribution' => (float) $member->monthly_contribution,
            'total_contributions' => (float) $totalContributions,
            'active_loans' => $member->loans()->where('status', 'Active')->count(),
            'attendance_rate' => $member->attendance_rate,
            'emergency_contact' => [
                'name' => $member->emergency_contact_name,
                'phone' => $member->emergency_contact_phone,
            ],
            'avg_contribution' => [
                'member' => (float) $avgContribution,
                'group' => (float) $groupAvgContribution,
            ],
            'payment_reliability' => $paymentReliability,
            'loan_repayment_rate' => $loanRepaymentRate,
            'avatar_url' => $member->profile_photo_url ?? $member->user->profile_photo_url,
        ];

        return Inertia::render('Members/Show', [
            'member' => $memberData,
            'contributionHistory' => $contributionHistory,
            'loans' => $loans,
            'attendance' => $attendance,
        ]);
    }
}
