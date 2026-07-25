<?php

namespace App\Http\Controllers;

use App\Models\StokvelJoinRequest;
use App\Models\StokvelsMember;
use App\Models\JoinRequestVote;
use App\Models\JoinRequestComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class JoinRequestController extends Controller
{
    /**
     * Approve a join request
     */
    public function approve(Request $request, $id)
    {
        $joinRequest = StokvelJoinRequest::with(['stokvel', 'user'])->findOrFail($id);

        // Verify current user is an active member with admin/leader rights or creator
        $currentMember = StokvelsMember::where('stokvel_id', $joinRequest->stokvel_id)
            ->where('user_id', Auth::id())
            ->where('is_active', true)
            ->first();

        if (!$currentMember && (int) $joinRequest->stokvel->creator_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        DB::transaction(function () use ($joinRequest) {
            // Create member if not already member
            $existing = StokvelsMember::where('stokvel_id', $joinRequest->stokvel_id)
                ->where('user_id', $joinRequest->user_id)
                ->first();

            if (!$existing) {
                StokvelsMember::create([
                    'stokvel_id' => $joinRequest->stokvel_id,
                    'user_id' => $joinRequest->user_id,
                    'member_id' => StokvelsMember::generateUniqueMemberId(),
                    'full_name' => $joinRequest->user->name,
                    'id_number' => $joinRequest->id_number,
                    'phone' => $joinRequest->phone,
                    'email' => $joinRequest->user->email,
                    'address' => $joinRequest->address,
                    'role' => 'member',
                    'member_role' => 'Member',
                    'joined_at' => now(),
                    'is_active' => true,
                    'monthly_contribution' => $joinRequest->stokvel->contribution_amount ?? 0,
                    'emergency_contact_name' => 'Pending Update',
                    'emergency_contact_phone' => 'Pending Update',
                ]);
            }

            // Mark user onboarding as complete
            if ($joinRequest->user) {
                $joinRequest->user->completeOnboarding();
            }

            // Update request status to approved
            $joinRequest->update(['status' => 'approved']);
        });

        return back()->with('success', 'Member request approved successfully.');
    }

    /**
     * Reject a join request
     */
    public function reject(Request $request, $id)
    {
        $joinRequest = StokvelJoinRequest::with(['stokvel'])->findOrFail($id);

        $currentMember = StokvelsMember::where('stokvel_id', $joinRequest->stokvel_id)
            ->where('user_id', Auth::id())
            ->where('is_active', true)
            ->first();

        if (!$currentMember && (int) $joinRequest->stokvel->creator_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $joinRequest->update(['status' => 'rejected']);

        return back()->with('success', 'Member request rejected.');
    }

    /**
     * Member voting on a join request
     */
    public function vote(Request $request, $id)
    {
        $request->validate([
            'vote' => 'required|in:approve,reject',
        ]);

        $joinRequest = StokvelJoinRequest::findOrFail($id);

        // Ensure user is an active member of the stokvel
        $isMember = StokvelsMember::where('stokvel_id', $joinRequest->stokvel_id)
            ->where('user_id', Auth::id())
            ->where('is_active', true)
            ->exists();

        if (!$isMember && (int) $joinRequest->stokvel->creator_id !== Auth::id()) {
            abort(403, 'Only members can vote on join requests.');
        }

        JoinRequestVote::updateOrCreate(
            [
                'stokvel_join_request_id' => $joinRequest->id,
                'user_id' => Auth::id(),
            ],
            [
                'vote' => $request->vote,
            ]
        );

        return back()->with('success', 'Your vote has been recorded.');
    }

    /**
     * Member comment on a join request
     */
    public function comment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $joinRequest = StokvelJoinRequest::findOrFail($id);

        $isMember = StokvelsMember::where('stokvel_id', $joinRequest->stokvel_id)
            ->where('user_id', Auth::id())
            ->where('is_active', true)
            ->exists();

        if (!$isMember && (int) $joinRequest->stokvel->creator_id !== Auth::id()) {
            abort(403, 'Only members can comment on join requests.');
        }

        JoinRequestComment::create([
            'stokvel_join_request_id' => $joinRequest->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Comment added.');
    }
}
