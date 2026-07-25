<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NotificationsController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::where('user_id', auth()->id())
            ->with('stokvel:id,name');

        // Filter by type
        if ($request->filled('type') && $request->type !== 'all') {
            $query->byType($request->type);
        }

        // Filter by read status
        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->unread();
            } elseif ($request->status === 'read') {
                $query->read();
            }
        }

        $notifications = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->through(fn($notification) => [
                'id' => $notification->id,
                'type' => $notification->type,
                'title' => $notification->title,
                'message' => $notification->message,
                'action_url' => $notification->action_url,
                'is_read' => $notification->is_read,
                'formatted_date' => $notification->formatted_date,
                'icon' => $notification->icon,
                'color' => $notification->color,
                'stokvel_name' => $notification->stokvel?->name,
            ]);

        $unreadCount = Notification::where('user_id', auth()->id())
            ->unread()
            ->count();

        return Inertia::render('Notifications/Index', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'filters' => [
                'type' => $request->type ?? 'all',
                'status' => $request->status ?? 'all',
            ],
        ]);
    }

    public function getRecent()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->recent(10)
            ->get()
            ->map(fn($notification) => [
                'id' => $notification->id,
                'type' => $notification->type,
                'title' => $notification->title,
                'message' => $notification->message,
                'action_url' => $notification->action_url,
                'is_read' => $notification->is_read,
                'formatted_date' => $notification->formatted_date,
            ]);

        $unreadCount = Notification::where('user_id', auth()->id())
            ->unread()
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markAsRead(Notification $notification)
    {
        // Ensure user owns this notification
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->unread()
            ->update(['is_read' => true]);

        return redirect()->back()->with('flash', [
            'banner' => 'All notifications marked as read!',
            'bannerStyle' => 'success',
        ]);
    }

    public function destroy(Notification $notification)
    {
        // Ensure user owns this notification
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->delete();

        return redirect()->back()->with('flash', [
            'banner' => 'Notification deleted!',
            'bannerStyle' => 'success',
        ]);
    }

    public function destroyAll()
    {
        $count = Notification::where('user_id', auth()->id())
            ->read()
            ->delete();

        return redirect()->back()->with('flash', [
            'banner' => "Deleted {$count} read notifications!",
            'bannerStyle' => 'success',
        ]);
    }
}
