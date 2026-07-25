<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stokvel;
use App\Models\User;
use App\Models\Contribution;
use App\Models\Loan;
use App\Models\Announcement;
use App\Models\Resource;
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalStokvels = Stokvel::count();
        $totalUsers = User::count();
        $totalContributions = Contribution::sum('amount');
        $totalLoans = Loan::sum('amount');

        $recentStokvels = Stokvel::with('creator:id,name,email')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'type' => $s->type ?? 'savings',
                    'members' => $s->active_members_count,
                    'creator' => $s->creator->name ?? 'System',
                    'created_at' => $s->created_at->format('M d, Y'),
                ];
            });

        $recentUsers = User::latest()
            ->take(5)
            ->get()
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'random_id' => $u->random_id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'is_superadmin' => (bool)$u->is_superadmin,
                    'created_at' => $u->created_at->format('M d, Y'),
                ];
            });

        $pendingMarketplaceStokvels = Stokvel::where('public_status', 'pending_approval')
            ->with('creator:id,name,email')
            ->latest()
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'random_id' => $s->random_id,
                    'name' => $s->name,
                    'category' => $s->category,
                    'creator' => $s->creator->name ?? 'System',
                    'created_at' => $s->created_at->format('M d, Y'),
                ];
            });

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'totalStokvels' => $totalStokvels,
                'totalUsers' => $totalUsers,
                'totalContributions' => (float)$totalContributions,
                'totalLoans' => (float)$totalLoans,
                'pendingMarketplaceCount' => $pendingMarketplaceStokvels->count(),
            ],
            'recentStokvels' => $recentStokvels,
            'recentUsers' => $recentUsers,
            'pendingMarketplaceStokvels' => $pendingMarketplaceStokvels,
        ]);
    }
}
