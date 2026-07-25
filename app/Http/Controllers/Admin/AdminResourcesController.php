<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\Stokvel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminResourcesController extends Controller
{
    public function index()
    {
        $resources = Resource::with(['stokvel:id,name', 'uploader:id,name'])
            ->latest()
            ->paginate(15)
            ->through(function ($r) {
                return [
                    'id' => $r->id,
                    'title' => $r->title,
                    'description' => $r->description,
                    'file_path' => $r->file_path,
                    'file_type' => $r->file_type,
                    'file_size' => $r->file_size,
                    'stokvel_name' => $r->stokvel ? $r->stokvel->name : 'Global Resource',
                    'uploader_name' => $r->uploader->name ?? 'System',
                    'created_at' => $r->created_at->format('M d, Y'),
                ];
            });

        $stokvels = Stokvel::select('id', 'name')->get();

        return Inertia::render('Admin/Resources/Index', [
            'resources' => $resources,
            'stokvels' => $stokvels,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file' => 'required|file|max:10240', // 10MB max
            'stokvel_id' => 'nullable|exists:stokvels,id',
        ]);

        $file = $request->file('file');
        $path = $file->store('resources', 'public');

        Resource::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'stokvel_id' => $validated['stokvel_id'] ?? null,
            'uploaded_by' => auth()->id(),
        ]);

        return back()->with('banner', 'Resource uploaded successfully.')->with('bannerStyle', 'success');
    }

    public function destroy(Resource $resource)
    {
        $resource->delete();

        return back()->with('banner', 'Resource deleted successfully.')->with('bannerStyle', 'success');
    }
}
