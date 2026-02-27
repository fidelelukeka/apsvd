<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ArticleApiController;
use App\Http\Controllers\Api\GalleryApiController;
use App\Http\Controllers\Api\ActivityApiController;
use App\Http\Controllers\Api\UserManagementApiController;

/*
|--------------------------------------------------------------------------
| Routes API Publiques
|--------------------------------------------------------------------------
*/

// Consultation (Ouvert à tous : App Mobile, Front-end externe)
Route::get('/articles', [ArticleApiController::class, 'index']);
Route::get('/articles/{article}', [ArticleApiController::class, 'show']);

Route::get('/activities', [ActivityApiController::class, 'index']);
Route::get('/activities/{activity}', [ActivityApiController::class, 'show']);

Route::get('/gallery', [GalleryApiController::class, 'index']);

// Authentification (Génération du Token)
Route::post('/login', [ApiAuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Routes API Protégées (Bearer Token requis)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // --- Contenu (Seuls Admin/Editor passeront la Policy) ---
    // On utilise except pour ne pas redéfinir index et show qui sont publics
    Route::apiResource('articles', ArticleApiController::class)->except(['index', 'show']);
    Route::apiResource('activities', ActivityApiController::class)->except(['index', 'show']);

    // --- Galerie ---
    Route::post('/gallery/upload', [GalleryApiController::class, 'store']);
    Route::delete('/gallery/{galleryImage}', [GalleryApiController::class, 'destroy']);

    // --- Gestion Administrative (Réservé SuperAdmin) ---
    Route::prefix('admin')->group(function () {
        Route::get('/users', [UserManagementApiController::class, 'index']);
        Route::patch('/users/{user}/role', [UserManagementApiController::class, 'updateRole']);
        Route::delete('/users/{user}/disable', [UserManagementApiController::class, 'disable']);
        // Ajout du restore pour l'API
        Route::post('/users/{id}/restore', [UserManagementApiController::class, 'restore']);
    });

    // --- Déconnexion ---
    Route::post('/logout', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->tokens()->delete();
        return response()->json(['message' => 'Déconnexion réussie']);
        }
    );
});
