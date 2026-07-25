<?php

namespace App\Http\Controllers;

use App\Models\Stokvel;
use App\Models\StokvelJoinRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class MarketplaceController extends Controller
{
    /**
     * Display marketplace listing of public stokvels
     */
    public function index(Request $request)
    {
        $query = Stokvel::where('is_public', true)
            ->where('is_active', true)
            ->withCount(['members' => function ($q) {
                $q->where('is_active', true);
            }]);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('frequency')) {
            $query->where('contribution_frequency', $request->input('frequency'));
        }

        if ($request->filled('max_contribution')) {
            $query->where('contribution_amount', '<=', $request->input('max_contribution'));
        }

        $stokvels = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $categories = [
            'Investment',
            'Property',
            'Grocery',
            'Savings',
            'Rotational',
            'Social',
            'Burial'
        ];

        return Inertia::render('Marketplace/Index', [
            'stokvels' => $stokvels,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category', 'frequency', 'max_contribution']),
            'auth' => [
                'user' => Auth::user(),
            ],
        ]);
    }

    /**
     * Show public details of a specific stokvel
     */
    public function show($id)
    {
        $stokvel = Stokvel::where('is_public', true)
            ->withCount(['members' => function ($q) {
                $q->where('is_active', true);
            }])
            ->with(['creator:id,name,email'])
            ->findOrFail($id);

        $hasExistingRequest = false;
        $isAlreadyMember = false;

        if (Auth::check()) {
            $user = Auth::user();
            $hasExistingRequest = StokvelJoinRequest::where('stokvel_id', $stokvel->id)
                ->where('user_id', $user->id)
                ->exists();

            $isAlreadyMember = $stokvel->members()
                ->where('user_id', $user->id)
                ->where('is_active', true)
                ->exists();
        }

        return Inertia::render('Marketplace/Show', [
            'stokvel' => $stokvel,
            'hasExistingRequest' => $hasExistingRequest,
            'isAlreadyMember' => $isAlreadyMember,
            'auth' => [
                'user' => Auth::user(),
            ],
        ]);
    }

    /**
     * Submit a join request for a public stokvel with prerequisite documents/answers
     */
    public function submitJoinRequest(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in or create an account to request joining a stokvel.');
        }

        $stokvel = Stokvel::where('is_public', true)->findOrFail($id);

        // Check if user is already a member
        if ($stokvel->members()->where('user_id', $user->id)->where('is_active', true)->exists()) {
            return back()->with('error', 'You are already an active member of this Stokvel.');
        }

        $request->validate([
            'phone' => 'required|string|max:20',
            'id_number' => 'required|string|max:30',
            'address' => 'required|string|max:500',
            'message' => 'nullable|string|max:1000',
            'motivation' => 'nullable|string|max:1000',
            'documents' => 'nullable|array',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $submittedDocs = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $key => $file) {
                if ($file->isValid()) {
                    $path = $file->store('prerequisites', 'public');
                    $submittedDocs[$key] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => '/storage/' . $path,
                    ];
                }
            }
        }

        // Also record textual response fields for custom fields if passed
        if ($request->has('custom_answers') && is_array($request->custom_answers)) {
            $submittedDocs['custom_answers'] = $request->custom_answers;
        }

        StokvelJoinRequest::updateOrCreate(
            [
                'stokvel_id' => $stokvel->id,
                'user_id' => $user->id,
            ],
            [
                'status' => 'pending',
                'phone' => $request->phone,
                'id_number' => $request->id_number,
                'address' => $request->address,
                'message' => $request->message,
                'motivation' => $request->motivation,
                'submitted_documents' => $submittedDocs,
            ]
        );

        return back()->with('success', 'Your request to join has been submitted successfully! The stokvel members will review your details.');
    }
}
