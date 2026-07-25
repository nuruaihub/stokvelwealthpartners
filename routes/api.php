<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Public Marketplace API Endpoints (Consumed by stokvel_wp_website)
|--------------------------------------------------------------------------
*/

Route::get('/marketplace/stokvels', function (Request $request) {
    $query = \App\Models\Stokvel::where('is_public', true)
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

    if ($request->filled('category') && $request->category !== 'All') {
        $query->where('category', $request->input('category'));
    }

    $stokvels = $query->orderBy('created_at', 'desc')->get();

    return response()->json([
        'success' => true,
        'data' => $stokvels,
    ]);
});

Route::get('/marketplace/stokvels/{id}', function ($id) {
    $stokvel = \App\Models\Stokvel::where('is_public', true)
        ->where('is_active', true)
        ->withCount(['members' => function ($q) {
            $q->where('is_active', true);
        }])
        ->where(function ($q) use ($id) {
            $q->where('random_id', $id)
              ->orWhere('id', $id)
              ->orWhere('slug', $id);
        })
        ->first();

    if (!$stokvel) {
        return response()->json(['success' => false, 'message' => 'Stokvel not found'], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $stokvel,
    ]);
});
