<?php

use Illuminate\Support\Str;
use Laravel\Jetstream\Jetstream;
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\PagesController;
use App\Http\Controllers\SupportedCountriesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/login',  function () {
    return abort(404);
})->name('index');
 
Route::get('/cookie-policy',  function () { 
    $cookies = Jetstream::localizedMarkdownPath('cookie.md');
 
    return view('cookie-policy', [
        'cookies' => Str::markdown(file_get_contents($cookies)),
    ]);

})->name('cookie');

Route::get('/', [PagesController::class , 'index'])->name('index'); 

Route::get('/about-us', [PagesController::class , 'about'])->name('about'); 

Route::get('/frequently-asked-questions', [PagesController::class , 'faqs'])->name('faqs'); 

Route::get('/blog', [PagesController::class , 'blog'])->name('blog');

Route::get('/pricing', [PagesController::class , 'pricing'])->name('pricing');

Route::get('/portfolio', [PagesController::class , 'portfolio'])->name('portfolio'); 

Route::get('/marketplace', [PagesController::class , 'marketplace'])->name('marketplace'); 

Route::get('/marketplace/{id}', [PagesController::class , 'view_stokvel'])->name('marketplace.view'); 

Route::get('/contact-us', [PagesController::class , 'contact_us'])->name('contact_us'); 

Route::get('/blog/{slug}', [PagesController::class , 'view_blog'])->name('view_blog'); 


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
});


Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
