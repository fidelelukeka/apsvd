<?php

use App\Models\Article;
use App\Models\Partner;
use App\Models\Activity;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome', [
        'partners' => Partner::all(),
        'activities' => Activity::with('category')
            ->where('is_published', true)
            ->where('is_featured', true)
            ->latest()
            ->take(5)
            ->get(),
        'featuredArticle' => Article::where('is_featured', true)
            ->where('is_published', true)
            ->first(),
    ]);
})->name('home');

Route::resource('projects', ProjectController::class)->only(['index', 'show']);
Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/activities/{slug}', [ActivityController::class, 'show'])->name('activities.show');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/gallery', function () {
    return view('gallery', [
        'activities' => Activity::where('is_published', true)->get()
    ]);
})->name('gallery.index');

/*
|--------------------------------------------------------------------------
| Routes Authentifiées & Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. Route Dashboard (SANS le préfixe admin. pour éviter l'erreur de layout)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 2. Groupe Admin (AVEC le préfixe admin.)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // Gestion des Activités
        Route::get('/activities', [ActivityController::class, 'adminIndex'])->name('activities.index');
        Route::resource('activities', ActivityController::class)->except(['index', 'show']);

        // Gestion des Projets
        Route::get('/projects', [ProjectController::class,'adminIndex'])->name('projects.index');
        Route::resource('projects', ProjectController::class)->except(['index', 'show']);
    });
});

/*
|--------------------------------------------------------------------------
| Interactions
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/activities/{activity}/like', [ActivityController::class, 'toggleLike'])->name('activities.like');
    Route::post('/activities/{id}/comment', [ActivityController::class, 'storeComment'])->name('comments.store');
});

require __DIR__.'/auth.php';
