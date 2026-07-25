<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokvelsMember;

class StokvelSwitchController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'stokvel_id' => ['required', 'integer', 'exists:stokvels,id'],
        ]);

        $user = $request->user();

        $membership = StokvelsMember::where('user_id', $user->id)
            ->where('stokvel_id', $request->stokvel_id)
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            return back()->with('banner', 'You are not an active member of this Stokvel group.')->with('bannerStyle', 'danger');
        }

        session(['active_stokvel_id' => $membership->stokvel_id]);

        return back()->with('banner', "Switched to {$membership->stokvel->name}.")->with('bannerStyle', 'success');
    }
}
