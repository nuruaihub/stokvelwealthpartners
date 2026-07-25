<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Loan;
use App\Models\StokvelsMember;
use App\Models\Contribution;
use App\Models\LoanRequest;
use App\Helpers\PermissionHelper;
use App\Services\NotificationService;

class LoansController extends Controller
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

        // Get all members for the dropdown (only from user's stokvel)
        $members = StokvelsMember::where('stokvel_id', $stokvelId)
            ->where('is_active', true)
            ->with('user')
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->id,
                    'name' => $member->full_name ?? $member->user->name,
                    'member_id' => $member->member_id,
                ];
            });

        // Get active loans (only from user's stokvel)
        $memberIds = StokvelsMember::where('stokvel_id', $stokvelId)->pluck('id');

        $activeLoans = Loan::with('stokvelMember')
            ->whereIn('stokvel_member_id', $memberIds)
            ->where('status', 'Active')
            ->get()
            ->map(function ($loan) {
                return [
                    'id' => $loan->id,
                    'member' => $loan->stokvelMember->full_name ?? 'Unknown',
                    'purpose' => $loan->purpose,
                    'amount' => (float) $loan->amount,
                    'monthly_payment' => (float) $loan->monthly_payment,
                    'repayment_percentage' => $loan->repayment_percentage,
                    'status' => $loan->status,
                    'loan_date' => $loan->loan_date->format('Y-m-d'),
                ];
            });

        // Get loan history (repaid loans from user's stokvel)
        $loanHistory = Loan::with('stokvelMember')
            ->whereIn('stokvel_member_id', $memberIds)
            ->where('status', 'Repaid')
            ->orderBy('loan_date', 'desc')
            ->get()
            ->map(function ($loan) {
                return [
                    'id' => $loan->id,
                    'member' => $loan->stokvelMember->full_name ?? 'Unknown',
                    'purpose' => $loan->purpose,
                    'amount' => (float) $loan->amount,
                    'date' => $loan->loan_date->format('M d, Y'),
                ];
            });

        // Get loan requests for leaders or user's own requests for members
        $loanRequests = [];
        if (PermissionHelper::isLeader()) {
            // Leaders see all pending requests
            $loanRequests = LoanRequest::with('stokvelMember.user')
                ->where('stokvel_id', $stokvelId)
                ->where('status', LoanRequest::STATUS_PENDING)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($request) {
                    return [
                        'id' => $request->id,
                        'member' => $request->stokvelMember->full_name ?? $request->stokvelMember->user->name,
                        'member_id' => $request->stokvelMember->member_id,
                        'amount' => (float) $request->amount,
                        'formatted_amount' => $request->formatted_amount,
                        'purpose' => $request->purpose,
                        'duration_months' => $request->duration_months,
                        'created_at' => $request->created_at->format('M d, Y'),
                    ];
                });
        } else {
            // Members see only their own requests
            $loanRequests = LoanRequest::where('stokvel_member_id', $membership->id)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($request) {
                    return [
                        'id' => $request->id,
                        'amount' => (float) $request->amount,
                        'formatted_amount' => $request->formatted_amount,
                        'purpose' => $request->purpose,
                        'duration_months' => $request->duration_months,
                        'status' => $request->status,
                        'created_at' => $request->created_at->format('M d, Y'),
                        'rejection_reason' => $request->rejection_reason,
                    ];
                });
        }

        // Calculate total active loans (only from user's stokvel)
        $totalActiveLoans = Loan::whereIn('stokvel_member_id', $memberIds)
            ->where('status', 'Active')
            ->sum('amount');

        return Inertia::render('Loans/Index', [
            'members' => $members,
            'activeLoans' => $activeLoans,
            'loanHistory' => $loanHistory,
            'totalActiveLoans' => (float) $totalActiveLoans,
            'loanRequests' => $loanRequests,
            'isLeader' => PermissionHelper::isLeader(),
        ]);
    }

    public function store(Request $request)
    {
        // Only leaders can directly create loans
        if (!PermissionHelper::canRecordLoan()) {
            abort(403, 'Only stokvel leaders can create loans.');
        }

        $validated = $request->validate([
            'member_id' => 'required|exists:stokvel_members,id',
            'amount' => 'required|numeric|min:0',
            'purpose' => 'required|string|max:255',
            'duration_months' => 'required|integer|min:1',
        ]);

        // Calculate monthly payment
        $monthlyPayment = round($validated['amount'] / $validated['duration_months'], 2);

        // Create loan
        Loan::create([
            'stokvel_member_id' => $validated['member_id'],
            'amount' => $validated['amount'],
            'purpose' => $validated['purpose'],
            'loan_date' => now(),
            'status' => 'Active',
            'repayment_percentage' => 0,
            'monthly_payment' => $monthlyPayment,
            'duration_months' => $validated['duration_months'],
            'expected_completion_date' => now()->addMonths($validated['duration_months']),
        ]);

        return redirect()->route('loans')->with([
            'banner' => 'Loan recorded successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function payment(Request $request)
    {
        $validated = $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'amount' => 'required|numeric|min:0',
        ]);

        $loan = Loan::findOrFail($validated['loan_id']);

        // Calculate total paid amount (current balance + new payment)
        $currentPaidAmount = ($loan->amount * $loan->repayment_percentage / 100);
        $totalPaidAfterPayment = $currentPaidAmount + $validated['amount'];

        // Check for overpayment
        if ($totalPaidAfterPayment > $loan->amount) {
            $excessAmount = $totalPaidAfterPayment - $loan->amount;

            // Create contribution for the excess amount
            Contribution::create([
                'stokvel_member_id' => $loan->stokvel_member_id,
                'amount' => $excessAmount,
                'contribution_date' => now(),
                'status' => 'Paid',
                'month_year' => now()->format('Y-m'),
                'notes' => 'Loan overpayment for loan #' . $loan->id,
            ]);

            // The loan is now fully paid
            $newPercentage = 100;
        } else {
            $newPercentage = min(100, round(($totalPaidAfterPayment / $loan->amount) * 100));
        }

        // Update loan
        $loan->repayment_percentage = $newPercentage;

        // If fully paid, mark as repaid
        if ($newPercentage >= 100) {
            $loan->status = 'Repaid';
        }

        $loan->save();

        return redirect()->route('loans')->with([
            'banner' => 'Payment recorded successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    /**
     * Request a loan (for members)
     */
    public function requestLoan(Request $request)
    {
        if (!PermissionHelper::canRequestLoan()) {
            abort(403, 'You must be a member to request a loan.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'purpose' => 'required|string|max:255',
            'duration_months' => 'required|integer|min:1',
        ]);

        $membership = PermissionHelper::getActiveMembership();

        $loanRequest = LoanRequest::create([
            'stokvel_id' => $membership->stokvel_id,
            'stokvel_member_id' => $membership->id,
            'amount' => $validated['amount'],
            'purpose' => $validated['purpose'],
            'duration_months' => $validated['duration_months'],
            'status' => LoanRequest::STATUS_PENDING,
        ]);

        // Notify leaders
        NotificationService::notifyLeaders(
            $membership->stokvel_id,
            'loan_request',
            'New Loan Request',
            "{$membership->full_name} has requested a loan of {$loanRequest->formatted_amount}",
            route('loans'),
            $loanRequest->id,
            LoanRequest::class
        );

        return redirect()->route('loans')->with([
            'banner' => 'Loan request submitted successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    /**
     * Approve a loan request (for leaders)
     */
    public function approveLoanRequest(Request $request, $id)
    {
        if (!PermissionHelper::canManageLoanRequests()) {
            abort(403, 'Only stokvel leaders can approve loan requests.');
        }

        $loanRequest = LoanRequest::with('stokvelMember')->findOrFail($id);

        if (!$loanRequest->isPending()) {
            return redirect()->route('loans')->with([
                'banner' => 'This loan request has already been processed.',
                'bannerStyle' => 'error',
            ]);
        }

        // Calculate monthly payment
        $monthlyPayment = round($loanRequest->amount / $loanRequest->duration_months, 2);

        // Create the actual loan
        $loan = Loan::create([
            'stokvel_member_id' => $loanRequest->stokvel_member_id,
            'amount' => $loanRequest->amount,
            'purpose' => $loanRequest->purpose,
            'loan_date' => now(),
            'status' => 'Active',
            'repayment_percentage' => 0,
            'monthly_payment' => $monthlyPayment,
            'duration_months' => $loanRequest->duration_months,
            'expected_completion_date' => now()->addMonths($loanRequest->duration_months),
        ]);

        // Update loan request status
        $loanRequest->update([
            'status' => LoanRequest::STATUS_APPROVED,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // Notify the member
        NotificationService::notifyUser(
            $loanRequest->stokvelMember->user_id,
            $loanRequest->stokvel_id,
            'loan_approved',
            'Loan Request Approved',
            "Your loan request for {$loanRequest->formatted_amount} has been approved!",
            route('loans'),
            $loan->id,
            Loan::class
        );

        return redirect()->route('loans')->with([
            'banner' => 'Loan request approved and loan created!',
            'bannerStyle' => 'success',
        ]);
    }

    /**
     * Reject a loan request (for leaders)
     */
    public function rejectLoanRequest(Request $request, $id)
    {
        if (!PermissionHelper::canManageLoanRequests()) {
            abort(403, 'Only stokvel leaders can reject loan requests.');
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $loanRequest = LoanRequest::with('stokvelMember')->findOrFail($id);

        if (!$loanRequest->isPending()) {
            return redirect()->route('loans')->with([
                'banner' => 'This loan request has already been processed.',
                'bannerStyle' => 'error',
            ]);
        }

        // Update loan request status
        $loanRequest->update([
            'status' => LoanRequest::STATUS_REJECTED,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $validated['reason'],
        ]);

        // Notify the member
        NotificationService::notifyUser(
            $loanRequest->stokvelMember->user_id,
            $loanRequest->stokvel_id,
            'loan_rejected',
            'Loan Request Rejected',
            "Your loan request for {$loanRequest->formatted_amount} has been rejected. Reason: {$validated['reason']}",
            route('loans'),
            $loanRequest->id,
            LoanRequest::class
        );

        return redirect()->route('loans')->with([
            'banner' => 'Loan request rejected.',
            'bannerStyle' => 'success',
        ]);
    }
}
