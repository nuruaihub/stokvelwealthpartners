<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\StokvelsMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ResourcesController extends Controller
{
    public function index()
    {
        // Get the current user's active Stokvel membership
        $membership = \App\Helpers\PermissionHelper::getActiveMembership();

        if (!$membership) {
            return Inertia::render('Resources/Index', [
                'resources' => [],
                'hasStokvel' => false,
            ]);
        }

        // Get resources belonging to this Stokvel with uploader info
        $resources = Resource::where('stokvel_id', $membership->stokvel_id)
            ->with('uploader:id,name,profile_photo_path')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($resource) {
                return [
                    'id' => $resource->id,
                    'title' => $resource->title,
                    'description' => $resource->description,
                    'category' => $resource->category,
                    'file_name' => $resource->file_name,
                    'file_type' => strtoupper($resource->file_type),
                    'size' => $resource->human_file_size,
                    'date' => $resource->formatted_date,
                    'downloads' => $resource->downloads_count,
                    'uploader' => $resource->uploader ? [
                        'id' => $resource->uploader->id,
                        'name' => $resource->uploader->name,
                        'avatar' => $resource->uploader->profile_photo_path,
                    ] : null,
                    'can_delete' => auth()->id() === $resource->uploaded_by ||
                        StokvelsMember::where('user_id', auth()->id())
                        ->where('stokvel_id', $resource->stokvel_id)
                        ->where('role', 'leader')
                        ->exists(),
                ];
            });

        return Inertia::render('Resources/Index', [
            'resources' => $resources,
            'hasStokvel' => true,
            'stokvelName' => $membership->stokvel->name,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|string|in:Legal,Forms,Minutes,Policy,Financial,Other',
            'file' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg',
        ]);

        // Get user's Stokvel
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('is_active', true)
            ->first();

        if (!$membership) {
            return back()->withErrors(['error' => 'You must be a member of a Stokvel to upload resources.']);
        }

        $file = $request->file('file');
        $stokvelId = $membership->stokvel_id;

        // Generate unique file name
        $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());

        // Store file in stokvel-specific directory
        $filePath = $file->storeAs(
            "resources/{$stokvelId}",
            $fileName,
            'public'
        );

        // Create resource record
        Resource::create([
            'stokvel_id' => $stokvelId,
            'uploaded_by' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'file_type' => strtolower($file->getClientOriginalExtension()),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ]);

        return redirect()->back()->with('flash', [
            'banner' => 'Resource uploaded successfully!',
            'bannerStyle' => 'success',
        ]);
    }

    public function download(Resource $resource)
    {
        // Verify user belongs to the resource's Stokvel
        $isMember = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $resource->stokvel_id)
            ->where('is_active', true)
            ->exists();

        if (!$isMember) {
            abort(403, 'You do not have permission to download this resource.');
        }

        // Increment download count
        $resource->incrementDownloads();

        // Return file download
        return Storage::disk('public')->download(
            $resource->file_path,
            $resource->file_name
        );
    }

    public function destroy(Resource $resource)
    {
        // Check authorization: user must be uploader OR Stokvel leader
        $membership = StokvelsMember::where('user_id', auth()->id())
            ->where('stokvel_id', $resource->stokvel_id)
            ->where('is_active', true)
            ->first();

        $isUploader = auth()->id() === $resource->uploaded_by;
        $isLeader = $membership && $membership->role === 'leader';

        if (!$isUploader && !$isLeader) {
            abort(403, 'You do not have permission to delete this resource.');
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($resource->file_path)) {
            Storage::disk('public')->delete($resource->file_path);
        }

        // Delete database record
        $resource->delete();

        return redirect()->back()->with('flash', [
            'banner' => 'Resource deleted successfully!',
            'bannerStyle' => 'success',
        ]);
    }
}
