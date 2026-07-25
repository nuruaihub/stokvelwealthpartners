<?php

namespace App\Http\Controllers;

use App\Models\ActivityPost;
use App\Models\StokvelsMember;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class ActivitiesFeedController extends Controller
{
    public function index(Request $request)
    {
        // Get the current user's active Stokvel membership
        $membership = \App\Helpers\PermissionHelper::getActiveMembership();

        if (!$membership) {
            return Inertia::render('Activities/Index', [
                'hasStokvel' => false,
                'posts' => [],
                'categories' => [],
            ]);
        }

        $stokvelId = $membership->stokvel_id;
        $category = $request->get('category');

        // Get posts for this Stokvel
        $query = ActivityPost::where('stokvel_id', $stokvelId)
            ->with([
                'user:id,name',
                'images',
                'likes.user:id,name',
                'comments.user:id,name'
            ])
            ->latest();

        // Filter by category if provided
        if ($category && $category !== 'All') {
            $query->where('category', $category);
        }

        $posts = $query->paginate(10);

        // Available categories
        $categories = ['All', 'Clothing', 'Food', 'Books', 'Stationery', 'Equipment', 'Furniture', 'Electronics', 'Other'];

        return Inertia::render('Activities/Index', [
            'hasStokvel' => true,
            'stokvelName' => $membership->stokvel->name,
            'posts' => $posts,
            'categories' => $categories,
            'currentCategory' => $category ?? 'All',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:Clothing,Food,Books,Stationery,Equipment,Furniture,Electronics,Other',
            'amount' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Get the current user's active Stokvel membership
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            return response()->json(['error' => 'No active Stokvel membership'], 403);
        }

        // Create the post
        $post = ActivityPost::create([
            'stokvel_id' => $membership->stokvel_id,
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'],
            'amount' => $validated['amount'] ?? null,
            'purchase_date' => $validated['purchase_date'] ?? now(),
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('activities', 'public');
                $post->images()->create([
                    'image_path' => '/storage/' . $path,
                    'order' => $index,
                ]);
            }
        }

        // Notify all Stokvel members
        $memberIds = StokvelsMember::where('stokvel_id', $membership->stokvel_id)
            ->where('is_active', true)
            ->where('user_id', '!=', auth()->id())
            ->pluck('user_id');

        foreach ($memberIds as $userId) {
            NotificationService::notifyUser(
                $userId,
                $membership->stokvel_id,
                'activity',
                'New Activity Post',
                auth()->user()->name . " posted a new {$validated['category']} activity: {$validated['title']}",
                '/activities',
                $post->id,
                'activity_post'
            );
        }

        return redirect()->route('activities')->with('success', 'Activity posted successfully!');
    }

    public function like(Request $request, ActivityPost $post)
    {
        // Check if user is in the same Stokvel
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $post->stokvel_id)
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $isLiked = $post->toggleLike(auth()->id());

        return response()->json([
            'success' => true,
            'is_liked' => $isLiked,
            'likes_count' => $post->likes()->count(),
        ]);
    }

    public function comment(Request $request, ActivityPost $post)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        // Check if user is in the same Stokvel
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $post->stokvel_id)
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $comment = $post->addComment(auth()->id(), $validated['comment']);
        $comment->load('user:id,name');

        // Notify post owner (if not commenting on own post)
        if ($post->user_id !== auth()->id()) {
            NotificationService::notifyUser(
                $post->user_id,
                $post->stokvel_id,
                'activity',
                'New Comment',
                auth()->user()->name . " commented on your post: {$post->title}",
                '/activities',
                $post->id,
                'activity_post'
            );
        }

        return response()->json([
            'success' => true,
            'comment' => $comment,
            'comments_count' => $post->comments()->count(),
        ]);
    }

    public function destroy(ActivityPost $post)
    {
        // Check if user owns the post
        if ($post->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Delete images from storage
        foreach ($post->images as $image) {
            $imagePath = str_replace('/storage/', '', $image->image_path);
            Storage::disk('public')->delete($imagePath);
        }

        $post->delete();

        return redirect()->route('activities')->with('success', 'Activity deleted successfully!');
    }
}
