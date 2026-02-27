<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Article;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ActivityLike;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Nettoyage universel des tables
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }

        User::truncate();
        Project::truncate();
        Category::truncate();
        Activity::truncate();
        Article::truncate();
        Partner::truncate();
        Comment::truncate();
        ActivityLike::truncate();

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // 1. Création de l'Administrateur
        $admin = User::create([
            'name' => 'Admin APSVD',
            'email' => 'admin@apsvd.org',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Création d'utilisateurs pour les interactions
        $users = User::factory(10)->create(['role' => 'user']);

        // 2. Création des Projets (Indispensable pour lier aux activités)
        $projects = Project::factory()->count(5)->create();

        // 3. Création des Catégories
        $categoriesData = [
            ['name' => 'Protection', 'color' => '#B22222', 'icon' => 'heroicon-o-shield-check'],
            ['name' => 'Éducation', 'color' => '#001A3D', 'icon' => 'heroicon-o-academic-cap'],
            ['name' => 'Santé Mentale', 'color' => '#D4AF37', 'icon' => 'heroicon-o-heart'],
            ['name' => 'Droits Humains', 'color' => '#10B981', 'icon' => 'heroicon-o-scale'],
        ];

        foreach ($categoriesData as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'color' => $cat['color'],
                'icon' => $cat['icon'],
                'description' => "Actions humanitaires liées à la thématique : " . $cat['name'],
            ]);
        }

        // 4. Création des Activités (avec ta Factory mise à jour)
        Activity::factory()->count(15)->create([
            'user_id' => $admin->id
        ])->each(function ($activity) use ($users) {

            // Ajout de commentaires aléatoires (1 à 5)
            foreach ($users->random(rand(1, 5)) as $commenter) {
                Comment::create([
                    'user_id' => $commenter->id,
                    'activity_id' => $activity->id,
                    'content' => "Une initiative inspirante. L'impact de l'APSVD sur la communauté est palpable.",
                    'is_approved' => true,
                ]);
            }

            // Ajout de likes aléatoires (3 à 10)
            foreach ($users->random(rand(3, 10)) as $liker) {
                ActivityLike::create([
                    'user_id' => $liker->id,
                    'activity_id' => $activity->id,
                ]);
            }
        });

        // 5. Création de quelques Articles de Blog (Optionnel mais recommandé)
        Article::factory()->count(8)->create([
            'user_id' => $admin->id,
            'category_id' => Category::all()->random()->id
        ]);

        // 6. Création des Partenaires
        $partners = [
            ['name' => 'UNICEF', 'logo' => 'https://logo.clearbit.com/unicef.org', 'url' => 'https://www.unicef.org'],
            ['name' => 'OMS', 'logo' => 'https://logo.clearbit.com/who.int', 'url' => 'https://www.who.int'],
            ['name' => 'USAID', 'logo' => 'https://logo.clearbit.com/usaid.gov', 'url' => 'https://www.usaid.gov'],
            ['name' => 'PAM', 'logo' => 'https://logo.clearbit.com/wfp.org', 'url' => 'https://www.wfp.org'],
        ];

        foreach ($partners as $index => $p) {
            Partner::create([
                'name' => $p['name'],
                'logo' => $p['logo'],
                'website_url' => $p['url'],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
