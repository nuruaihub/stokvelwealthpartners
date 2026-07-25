<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\StokvelsMember;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventsController extends Controller
{
    public function index()
    {
        // Get the current user's active Stokvel membership
        $membership = \App\Helpers\PermissionHelper::getActiveMembership();

        if (!$membership) {
            return Inertia::render('Events/Index', [
                'events' => [],
                'hasStokvel' => false,
            ]);
        }

        // Get events belonging to this Stokvel
        $events = Event::where('stokvel_id', $membership->stokvel_id)
            ->with(['creator:id,name,profile_photo_path', 'rsvps.stokvelMember.user:id,name'])
            ->orderBy('event_date', 'asc')
            ->orderBy('event_time', 'asc')
            ->get()
            ->map(function ($event) use ($membership) {
                $userRsvpStatus = $event->getUserRsvpStatus();

                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'description' => $event->description,
                    'date' => $event->formatted_date,
                    'time' => $event->formatted_time,
                    'event_date' => $event->event_date->format('Y-m-d'),
                    'event_time' => $event->event_time,
                    'location' => $event->location,
                    'type' => $event->type,
                    'max_attendees' => $event->max_attendees,
                    'going_count' => $event->going_count,
                    'maybe_count' => $event->maybe_count,
                    'not_going_count' => $event->not_going_count,
                    'total_rsvps' => $event->going_count + $event->maybe_count + $event->not_going_count,
                    'is_at_capacity' => $event->isAtCapacity(),
                    'is_upcoming' => $event->isUpcoming(),
                    'user_rsvp_status' => $userRsvpStatus,
                    'creator' => $event->creator ? [
                        'id' => $event->creator->id,
                        'name' => $event->creator->name,
                        'avatar' => $event->creator->profile_photo_path,
                    ] : null,
                    'can_edit' => auth()->id() === $event->created_by ||
                        $membership->role === 'leader',
                ];
            });

        return Inertia::render('Events/Index', [
            'events' => $events,
            'hasStokvel' => true,
            'stokvelName' => $membership->stokvel->name,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'location' => 'required|string|max:255',
            'type' => 'required|string|in:Meeting,Social,Workshop,Fundraiser',
            'max_attendees' => 'nullable|integer|min:1',
        ]);

        // Get user's Stokvel
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            return back()->withErrors(['error' => 'You must be a member of a Stokvel to create events.']);
        }

        $event = Event::create([
            'stokvel_id' => $membership->stokvel_id,
            'created_by' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->date,
            'event_time' => $request->time,
            'location' => $request->location,
            'type' => $request->type,
            'max_attendees' => $request->max_attendees,
        ]);

        // Notify all Stokvel members about new event
        NotificationService::notifyStokvelMembers(
            $membership->stokvel_id,
            'event',
            'New Event: ' . $event->title,
            "A new {$event->type} event has been scheduled for {$event->formatted_date} at {$event->formatted_time}",
            route('events'),
            $event->id,
            Event::class
        );

        return redirect()->back()->with('flash', [
            'banner' => 'Event created successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function rsvp(Request $request, Event $event)
    {
        $request->validate([
            'status' => 'required|string|in:Going,Maybe,Not Going',
        ]);

        // Get user's Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $event->stokvel_id)
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            abort(403, 'You must be a member of this Stokvel to RSVP.');
        }

        // Check capacity if RSVPing as "Going"
        if ($request->status === 'Going' && $event->isAtCapacity()) {
            // Check if user already has a "Going" RSVP
            $existingRsvp = EventRsvp::where('event_id', $event->id)
                ->where('stokvel_member_id', $membership->id)
                ->first();

            if (!$existingRsvp || $existingRsvp->status !== 'Going') {
                return back()->withErrors(['error' => 'This event is at full capacity.']);
            }
        }

        // Upsert RSVP (create or update)
        EventRsvp::updateOrCreate(
            [
                'event_id' => $event->id,
                'stokvel_member_id' => $membership->id,
            ],
            [
                'status' => $request->status,
            ]
        );

        // Notify event creator about RSVP (if not the creator themselves)
        if ($event->created_by && $event->created_by !== auth()->id()) {
            NotificationService::notifyUser(
                $event->created_by,
                $event->stokvel_id,
                'rsvp',
                'New RSVP: ' . $event->title,
                auth()->user()->name . " RSVP'd '{$request->status}' to your event",
                route('events'),
                $event->id,
                Event::class
            );
        }

        return redirect()->back()->with('flash', [
            'banner' => 'RSVP updated successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function update(Request $request, Event $event)
    {
        // Check authorization
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $event->stokvel_id)
            ->where('is_active', true)
            ->first();

        $isCreator = auth()->id() === $event->created_by;
        $isLeader = $membership && $membership->role === 'leader';

        if (!$isCreator && !$isLeader) {
            abort(403, 'You do not have permission to edit this event.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'date' => 'required|date',
            'time' => 'required',
            'location' => 'required|string|max:255',
            'type' => 'required|string|in:Meeting,Social,Workshop,Fundraiser',
            'max_attendees' => 'nullable|integer|min:1',
        ]);

        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->date,
            'event_time' => $request->time,
            'location' => $request->location,
            'type' => $request->type,
            'max_attendees' => $request->max_attendees,
        ]);

        return redirect()->back()->with('flash', [
            'banner' => 'Event updated successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function destroy(Event $event)
    {
        // Check authorization
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $event->stokvel_id)
            ->where('is_active', true)
            ->first();

        $isCreator = auth()->id() === $event->created_by;
        $isLeader = $membership && $membership->role === 'leader';

        if (!$isCreator && !$isLeader) {
            abort(403, 'You do not have permission to delete this event.');
        }

        $event->delete();

        return redirect()->back()->with('flash', [
            'banner' => 'Event deleted successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function attendees(Event $event)
    {
        // Verify user belongs to the event's Stokvel
        $isMember = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $event->stokvel_id)
            ->where('is_active', true)
            ->exists();

        if (!$isMember) {
            abort(403, 'You do not have permission to view attendees.');
        }

        $attendees = EventRsvp::where('event_id', $event->id)
            ->with('stokvelMember.user:id,name,profile_photo_path')
            ->get()
            ->map(function ($rsvp) {
                return [
                    'id' => $rsvp->id,
                    'status' => $rsvp->status,
                    'user' => [
                        'id' => $rsvp->stokvelMember->user->id,
                        'name' => $rsvp->stokvelMember->user->name,
                        'avatar' => $rsvp->stokvelMember->user->profile_photo_path,
                    ],
                ];
            })
            ->groupBy('status');

        return response()->json([
            'attendees' => $attendees,
        ]);
    }
}
