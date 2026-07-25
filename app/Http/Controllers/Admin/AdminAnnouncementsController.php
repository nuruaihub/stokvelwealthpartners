<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Stokvel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminAnnouncementsController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('stokvel:id,name')
            ->latest()
            ->paginate(15)
            ->through(function ($a) {
                return [
                    'id' => $a->id,
                    'title' => $a->title,
                    'content' => $a->content,
                    'priority' => $a->priority ?? 'normal',
                    'stokvel_name' => $a->stokvel ? $a->stokvel->name : 'All Platform Members',
                    'created_at' => $a->created_at->format('M d, Y H:i'),
                ];
            });

        $stokvels = Stokvel::select('id', 'name')->get();

        return Inertia::render('Admin/Announcements/Index', [
            'announcements' => $announcements,
            'stokvels' => $stokvels,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'priority' => 'required|in:low,normal,high,urgent',
            'stokvel_id' => 'nullable|exists:stokvels,id',
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'priority' => $validated['priority'],
            'stokvel_id' => $validated['stokvel_id'] ?? null,
            'user_id' => auth()->id(),
        ]);

        return back()->with('banner', 'Platform announcement created successfully.')->with('bannerStyle', 'success');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('banner', 'Announcement deleted successfully.')->with('bannerStyle', 'success');
    }
}
