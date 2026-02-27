<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Activity;
use App\Models\GalleryImage;
use App\Policies\ArticlePolicy;
use App\Policies\ActivityPolicy;
use App\Policies\GalleryImagePolicy;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // Import important

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Définition des Gates globales
        // Cette Gate permet de vérifier si l'utilisateur a le droit d'entrer dans l'admin
        Gate::define('access-admin', function ($user) {
            return in_array($user->role, ['admin', 'editor']);
        });

        // 2. Si vous préférez mapper manuellement vos Policies (optionnel mais plus explicite)
        Gate::policy(Article::class, ArticlePolicy::class);
        Gate::policy(Activity::class, ActivityPolicy::class);
        Gate::policy(GalleryImage::class, GalleryImagePolicy::class);

        // 3. Astuce de pro : Super Admin
        // Donne tous les droits à l'admin sans même vérifier les policies
        Gate::before(function ($user, $ability) {
            return $user->role === 'admin' ? true : null;
        });

        Blade::component('layouts.admin', 'admin-layout');
    }
}
