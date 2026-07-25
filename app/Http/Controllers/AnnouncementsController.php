<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\StokvelsMember;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AnnouncementsController extends Controller
{
    public function index()
    {
        // Get the current user's active Stokvel membership
        $membership = \App\Helpers\PermissionHelper::getActiveMembership();

        if (!$membership) {
            return Inertia::render('Announcements/Index', [
                'announcements' => [],
                'hasStokvel' => false,
                'isLeader' => false,
            ]);
        }

        // Get announcements belonging to this Stokvel
        $announcements = Announcement::where('stokvel_id', $membership->stokvel_id)
            ->with('creator:id,name,profile_photo_path')
            ->orderByRaw("FIELD(priority, 'Urgent', 'High', 'Normal')")
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($announcement) use ($membership) {
                return [
                    'id' => $announcement->id,
                    'title' => $announcement->title,
                    'content' => $announcement->content,
                    'priority' => $announcement->priority,
                    'priority_color' => $announcement->priority_color,
                    'date' => $announcement->formatted_date,
                    'author' => $announcement->creator ? [
                        'id' => $announcement->creator->id,
                        'name' => $announcement->creator->name,
                        'avatar' => $announcement->creator->profile_photo_path,
                    ] : ['name' => 'Unknown'],
                    'can_edit' => auth()->id() === $announcement->created_by ||
                        $membership->role === 'leader',
                ];
            });

        return Inertia::render('Announcements/Index', [
            'announcements' => $announcements,
            'hasStokvel' => true,
            'isLeader' => $membership->role === 'leader',
            'stokvelName' => $membership->stokvel->name,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
            'priority' => 'required|string|in:Normal,High,Urgent',
        ]);

        // Get user's Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            return back()->withErrors(['error' => 'You must be a member of a Stokvel to post announcements.']);
        }

        // Check if user is a leader
        if ($membership->role !== 'leader') {
            abort(403, 'Only Stokvel leaders can post announcements.');
        }

        $announcement = Announcement::create([
            'stokvel_id' => $membership->stokvel_id,
            'created_by' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
            'priority' => $request->priority,
        ]);

        // Notify all Stokvel members about new announcement
        NotificationService::notifyStokvelMembers(
            $membership->stokvel_id,
            'announcement',
            $announcement->priority === 'Urgent' ? '🚨 URGENT: ' . $announcement->title : 'New Announcement: ' . $announcement->title,
            substr($announcement->content, 0, 100) . (strlen($announcement->content) > 100 ? '...' : ''),
            route('announcements'),
            $announcement->id,
            Announcement::class
        );

        return redirect()->back()->with('flash', [
            'banner' => 'Announcement posted successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function update(Request $request, Announcement $announcement)
    {
        // Check authorization
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $announcement->stokvel_id)
            ->where('is_active', true)
            ->first();

        $isCreator = auth()->id() === $announcement->created_by;
        $isLeader = $membership && $membership->role === 'leader';

        if (!$isCreator && !$isLeader) {
            abort(403, 'You do not have permission to edit this announcement.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
            'priority' => 'required|string|in:Normal,High,Urgent',
        ]);

        $announcement->update([
            'title' => $request->title,
            'content' => $request->content,
            'priority' => $request->priority,
        ]);

        return redirect()->back()->with('flash', [
            'banner' => 'Announcement updated successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function destroy(Announcement $announcement)
    {
        // Check authorization
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $announcement->stokvel_id)
            ->where('is_active', true)
            ->first();

        $isCreator = auth()->id() === $announcement->created_by;
        $isLeader = $membership && $membership->role === 'leader';

        if (!$isCreator && !$isLeader) {
            abort(403, 'You do not have permission to delete this announcement.');
        }

        $announcement->delete();

        return redirect()->back()->with('flash', [
            'banner' => 'Announcement deleted successfully!',
            'bannerStyle' => 'success',
        ]);
    }
}
