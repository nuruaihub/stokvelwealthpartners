<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use TCG\Voyager\Models\Post;

class PagesController extends Controller
{
    public function index() {

        $posts = Post::orderBy('id', 'asc')->get()->take(3);

        $featured = Post::where('featured', 1)->first();

        return view('welcome' , [ 
            'posts' => $posts
        ]);
    }

    public function pricing() {



        return view('pricing' , [ 
         
        ]);
    }

    public function about() {

        return view('about' , [ 
        ]);
    }

    public function faqs() {

        return view('faqs' , [ 
        ]);
    }

    public function contact_us() {

        return view('contactus' , [ 
        ]);
    }


    public function portfolio() {

        return view('portfolio' , [ 
        ]);
    }


    public function blog() {

        $posts = Post::orderBy('id', 'asc')->get();
 
        return view('blog' , [ 
            'posts' => $posts , 
        ]);
    }
    
    
    public function view_blog($slug) {
        
        $post = Post::where('slug', $slug)->first();
        
        $posts = Post::orderBy('id', 'asc')->where('featured','!=', 1)->where('slug','!=', $slug)->get()->take(2);
 
        return view('view_blog' , [  
            'post' => $post ,
            'posts' => $posts ,
        ]);
    }

    public function marketplace() {
        $stokvels = [];
        try {
            $apiUrl = env('STOKVEL_APP_URL', 'http://127.0.0.1:8000') . '/api/marketplace/stokvels';
            $response = \Illuminate\Support\Facades\Http::timeout(5)->get($apiUrl);
            
            if ($response->successful()) {
                $json = $response->json();
                $stokvels = $json['data'] ?? [];
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Marketplace API fetch error: ' . $e->getMessage());
            $stokvels = [];
        }

        return view('marketplace', [
            'dbStokvels' => $stokvels,
            'appBaseUrl' => env('STOKVEL_APP_URL', 'http://127.0.0.1:8000')
        ]);
    }

    public function view_stokvel($id) {
        $stokvel = null;
        try {
            $apiUrl = env('STOKVEL_APP_URL', 'http://127.0.0.1:8000') . '/api/marketplace/stokvels/' . $id;
            $response = \Illuminate\Support\Facades\Http::timeout(5)->get($apiUrl);
            
            if ($response->successful()) {
                $json = $response->json();
                $stokvel = $json['data'] ?? null;
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('View Stokvel API fetch error: ' . $e->getMessage());
            $stokvel = null;
        }

        if (!$stokvel) {
            abort(404, 'Stokvel not found');
        }

        return view('view_stokvel', [
            'stokvel' => $stokvel,
            'appBaseUrl' => env('STOKVEL_APP_URL', 'http://127.0.0.1:8000')
        ]);
    }
}
