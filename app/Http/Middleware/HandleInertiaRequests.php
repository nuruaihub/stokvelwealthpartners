<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Defines the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function share(Request $request): array
    {
        $isLeader = false;
        $userRole = null;
        $userStokvels = [];
        $activeStokvel = null;
        $canAddStokvel = true;
        $stokvelCount = 0;

        $isSuperAdmin = false;

        if ($request->user()) {
            try {
                $isLeader = \App\Helpers\PermissionHelper::isLeader($request->user());
                $userRole = \App\Helpers\PermissionHelper::getUserRole($request->user());
                $isSuperAdmin = (bool)($request->user()->is_superadmin || $request->user()->email === 'superadmin@stokvelwealthpartners.com');

                $memberships = \App\Models\StokvelsMember::where('user_id', $request->user()->id)
                    ->where('is_active', true)
                    ->with('stokvel')
                    ->get();

                $stokvelCount = $memberships->count();
                $canAddStokvel = $stokvelCount < 15;

                $activeMembership = \App\Helpers\PermissionHelper::getActiveMembership($request->user());
                $activeCycleData = null;
                $viewCycleData = null;
                $stokvelCycles = [];
                $isReadOnly = false;

                if ($activeMembership && $activeMembership->stokvel) {
                    $stokvelObj = $activeMembership->stokvel;
                    $activeStokvel = [
                        'id' => $stokvelObj->id,
                        'name' => $stokvelObj->name,
                        'stokvel_type' => $stokvelObj->stokvel_type ?? 'Savings',
                        'role' => $activeMembership->role,
                    ];

                    $cyclesList = \App\Models\StokvelCycle::where('stokvel_id', $stokvelObj->id)->latest('id')->get();
                    if ($cyclesList->isEmpty()) {
                        // Create default initial cycle
                        $defCycle = \App\Models\StokvelCycle::create([
                            'stokvel_id' => $stokvelObj->id,
                            'name' => date('Y') . ' Financial Year',
                            'start_date' => now()->startOfYear()->toDateString(),
                            'end_date' => now()->endOfYear()->toDateString(),
                            'status' => 'active',
                            'contribution_amount' => $stokvelObj->contribution_amount ?? 0,
                        ]);
                        $cyclesList = collect([$defCycle]);
                    }

                    $stokvelCycles = $cyclesList->map(function($c) {
                        return [
                            'id' => $c->id,
                            'name' => $c->name,
                            'status' => $c->status,
                            'start_date' => $c->start_date ? $c->start_date->format('Y-m-d') : null,
                            'end_date' => $c->end_date ? $c->end_date->format('Y-m-d') : null,
                        ];
                    })->toArray();

                    $activeCycleObj = $cyclesList->where('status', 'active')->first() ?? $cyclesList->first();
                    $viewCycleId = session('view_cycle_id_' . $stokvelObj->id, $activeCycleObj->id);
                    $viewCycleObj = $cyclesList->where('id', $viewCycleId)->first() ?? $activeCycleObj;

                    $activeCycleData = [
                        'id' => $activeCycleObj->id,
                        'name' => $activeCycleObj->name,
                        'status' => $activeCycleObj->status,
                    ];

                    $viewCycleData = [
                        'id' => $viewCycleObj->id,
                        'name' => $viewCycleObj->name,
                        'status' => $viewCycleObj->status,
                        'is_active' => $viewCycleObj->status === 'active',
                    ];

                    $isReadOnly = $viewCycleObj->status !== 'active';
                }

                $userStokvels = $memberships->map(function ($m) {
                    return [
                        'id' => $m->stokvel->id,
                        'name' => $m->stokvel->name,
                        'stokvel_type' => $m->stokvel->stokvel_type ?? 'Savings',
                        'role' => $m->role,
                    ];
                })->values()->toArray();

            } catch (\Exception $e) {
                $isLeader = false;
                $userRole = null;
            }
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user(),
                'isLeader' => $isLeader,
                'userRole' => $userRole,
                'isSuperAdmin' => $isSuperAdmin,
            ],
            'stokvelContext' => [
                'userStokvels' => $userStokvels,
                'activeStokvel' => $activeStokvel,
                'stokvelCount' => $stokvelCount,
                'canAddStokvel' => $canAddStokvel,
                'maxLimit' => 15,
                'cycles' => $stokvelCycles ?? [],
                'activeCycle' => $activeCycleData ?? null,
                'viewCycle' => $viewCycleData ?? null,
                'isReadOnly' => $isReadOnly ?? false,
            ],
            'flash' => [
                'banner' => fn() => $request->session()->get('banner'),
                'bannerStyle' => fn() => $request->session()->get('bannerStyle'),
            ],
        ]);
    }
}
