<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\VoucherRedemption;
use App\Models\StokvelsMember;
use App\Models\MemberPoints;
use App\Services\PointsService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class VouchersController extends Controller
{
    public function index(Request $request)
    {
        // Get the current user's active Stokvel membership
        $membership = \App\Helpers\PermissionHelper::getActiveMembership();

        if (!$membership) {
            return Inertia::render('Vouchers/Index', [
                'vouchers' => [],
                'myVouchers' => [],
                'pointsBalance' => 0,
                'hasStokvel' => false,
            ]);
        }

        // Get member's points balance
        $pointsBalance = PointsService::getBalance($membership->id);

        // Get available vouchers for this Stokvel
        $query = Voucher::where('stokvel_id', $membership->stokvel_id)
            ->where('is_active', true);

        // Filter by category
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $vouchers = $query->orderBy('points_required', 'asc')
            ->get()
            ->map(function ($voucher) use ($pointsBalance) {
                return [
                    'id' => $voucher->id,
                    'title' => $voucher->title,
                    'description' => $voucher->description,
                    'points_required' => $voucher->points_required,
                    'value' => (float) $voucher->value,
                    'formatted_value' => $voucher->formatted_value,
                    'image_url' => $voucher->image_url,
                    'category' => $voucher->category,
                    'category_color' => $voucher->category_color,
                    'stock_quantity' => $voucher->stock_quantity,
                    'is_available' => $voucher->isAvailable(),
                    'can_redeem' => $pointsBalance >= $voucher->points_required && $voucher->isAvailable(),
                    'expiry_date' => $voucher->expiry_date?->format('M d, Y'),
                ];
            });

        // Get member's redeemed vouchers
        $myVouchers = VoucherRedemption::where('stokvel_member_id', $membership->id)
            ->with('voucher')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($redemption) {
                return [
                    'id' => $redemption->id,
                    'title' => $redemption->voucher->title,
                    'voucher_code' => $redemption->voucher_code,
                    'points_used' => $redemption->points_used,
                    'status' => $redemption->status,
                    'status_color' => $redemption->status_color,
                    'expiry' => $redemption->formatted_expiry,
                    'redeemed_at' => $redemption->created_at->format('M d, Y'),
                    'is_expired' => $redemption->isExpired(),
                ];
            });

        return Inertia::render('Vouchers/Index', [
            'vouchers' => $vouchers,
            'myVouchers' => $myVouchers,
            'pointsBalance' => $pointsBalance,
            'hasStokvel' => true,
            'stokvelName' => $membership->stokvel->name,
            'isLeader' => $membership->role === 'leader',
            'filters' => [
                'category' => $request->category ?? 'all',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'points_required' => 'required|integer|min:1',
            'value' => 'required|numeric|min:0',
            'category' => 'required|in:Grocery,Electricity,Airtime,Fuel,Shopping,Other',
            'stock_quantity' => 'nullable|integer|min:0',
            'expiry_date' => 'nullable|date|after:today',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Get user's Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            return back()->withErrors(['error' => 'You must be a member of a Stokvel to create vouchers.']);
        }

        // Check authorization (only leaders can create)
        if ($membership->role !== 'leader') {
            abort(403, 'Only Stokvel leaders can create vouchers.');
        }

        // Handle image upload
        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('vouchers', 'public');
            $imageUrl = '/storage/' . $path;
        }

        $voucher = Voucher::create([
            'stokvel_id' => $membership->stokvel_id,
            'created_by' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'points_required' => $request->points_required,
            'value' => $request->value,
            'category' => $request->category,
            'stock_quantity' => $request->stock_quantity,
            'expiry_date' => $request->expiry_date,
            'image_url' => $imageUrl,
            'is_active' => true,
        ]);

        // Notify all Stokvel members about new voucher
        NotificationService::notifyStokvelMembers(
            $membership->stokvel_id,
            'general',
            'New Voucher Available!',
            "New {$voucher->category} voucher: {$voucher->title} ({$voucher->points_required} points)",
            route('vouchers'),
            $voucher->id,
            Voucher::class
        );

        return redirect()->back()->with('flash', [
            'banner' => 'Voucher created successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function redeem(Request $request, Voucher $voucher)
    {
        // Get user's Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $voucher->stokvel_id)
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            abort(403, 'You must be a member of this Stokvel to redeem vouchers.');
        }

        // Check if voucher is available
        if (!$voucher->isAvailable()) {
            return back()->withErrors(['error' => 'This voucher is no longer available.']);
        }

        // Check if member has enough points
        $memberPoints = MemberPoints::getOrCreateForMember($membership->id);

        if (!$memberPoints->hasEnoughPoints($voucher->points_required)) {
            return back()->withErrors(['error' => 'You do not have enough points to redeem this voucher.']);
        }

        // Deduct points
        if (!$memberPoints->deductPoints($voucher->points_required)) {
            return back()->withErrors(['error' => 'Failed to deduct points. Please try again.']);
        }

        // Decrease stock if applicable
        if ($voucher->stock_quantity !== null) {
            $voucher->decrement('stock_quantity');
        }

        // Create redemption record
        $redemption = VoucherRedemption::create([
            'voucher_id' => $voucher->id,
            'stokvel_member_id' => $membership->id,
            'points_used' => $voucher->points_required,
            'voucher_code' => VoucherRedemption::generateVoucherCode(),
            'status' => 'Active',
            'expires_at' => $voucher->expiry_date ? Carbon::parse($voucher->expiry_date) : Carbon::now()->addMonths(6),
        ]);

        // Notify member with voucher code
        NotificationService::notifyUser(
            auth()->id(),
            $membership->stokvel_id,
            'general',
            'Voucher Redeemed!',
            "Your voucher code: {$redemption->voucher_code}. Use this code to redeem your {$voucher->title}.",
            route('vouchers'),
            $redemption->id,
            VoucherRedemption::class
        );

        // Notify leaders about redemption
        NotificationService::notifyLeaders(
            $membership->stokvel_id,
            'general',
            'Voucher Redeemed',
            auth()->user()->name . " redeemed {$voucher->title} for {$voucher->points_required} points",
            route('vouchers'),
            $redemption->id,
            VoucherRedemption::class
        );

        return redirect()->back()->with('flash', [
            'banner' => "Voucher redeemed! Your code: {$redemption->voucher_code}",
            'bannerStyle' => 'success',
        ]);
    }

    public function update(Request $request, Voucher $voucher)
    {
        // Get user's Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        // Check authorization (only leaders can edit)
        if (!$membership || $membership->role !== 'leader') {
            abort(403, 'Only Stokvel leaders can edit vouchers.');
        }

        // Verify voucher belongs to same Stokvel
        if ($voucher->stokvel_id !== $membership->stokvel_id) {
            abort(403, 'You can only edit vouchers from your Stokvel.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'points_required' => 'required|integer|min:1',
            'value' => 'required|numeric|min:0',
            'category' => 'required|in:Grocery,Electricity,Airtime,Fuel,Shopping,Other',
            'stock_quantity' => 'nullable|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $voucher->update($request->only([
            'title',
            'description',
            'points_required',
            'value',
            'category',
            'stock_quantity',
            'is_active',
        ]));

        return redirect()->back()->with('flash', [
            'banner' => 'Voucher updated successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function destroy(Voucher $voucher)
    {
        // Get user's Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        // Check authorization (only leaders can delete)
        if (!$membership || $membership->role !== 'leader') {
            abort(403, 'Only Stokvel leaders can delete vouchers.');
        }

        // Verify voucher belongs to same Stokvel
        if ($voucher->stokvel_id !== $membership->stokvel_id) {
            abort(403, 'You can only delete vouchers from your Stokvel.');
        }

        $voucher->delete();

        return redirect()->back()->with('flash', [
            'banner' => 'Voucher deleted successfully!',
            'bannerStyle' => 'success',
        ]);
    }
}
