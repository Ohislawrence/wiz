<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\FrontPages\FrontPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;


// Sitemap Route (must be before group to avoid prefix)
Route::get('/sitemap.xml', [FrontPageController::class, 'sitemap'])->name('sitemap');

// Front Pages - Public Routes
Route::name('frontpages.')->group(function () {
    Route::get('/', [FrontPageController::class, 'home'])->name('home');
    Route::get('/about', [FrontPageController::class, 'about'])->name('about');
    Route::get('/programs', [FrontPageController::class, 'programs'])->name('programs');
    Route::get('/contact', [FrontPageController::class, 'contact'])->name('contact');
    Route::post('/contact', [FrontPageController::class, 'contactSubmit'])->name('contact.submit');
    Route::get('/blogs', [FrontPageController::class, 'blogIndex'])->name('blogs.index');
    Route::get('/blogs/{slug}', [FrontPageController::class, 'blogShow'])->name('blogs.show');
    Route::get('/products', [FrontPageController::class, 'products'])->name('products');
    // Route::get('/gallery', [FrontPageController::class, 'gallery'])->name('gallery');
    Route::get('/privacy', [FrontPageController::class, 'privacy'])->name('privacy');
    Route::get('/terms', [FrontPageController::class, 'terms'])->name('terms');
    Route::get('/events', [FrontPageController::class, 'events'])->name('events');
    Route::get('/events/{slug}', [FrontPageController::class, 'eventShow'])->name('events.show');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



// Admin routes - only users with role 'admin'
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Blog routes (resource except show)
    // CKEditor image upload MUST come before resource route to avoid conflict
    Route::post('/blogs/upload-image', [AdminBlogController::class, 'uploadImage'])->name('blogs.upload-image');
    Route::resource('blogs', AdminBlogController::class)->except(['show']);

    // Event routes
    Route::resource('events', AdminEventController::class)->except(['show']);
});

// User routes - only users with role 'user'
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
});

require __DIR__.'/auth.php';
