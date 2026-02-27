<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use App\Models\Project; // Ajout du modèle Project
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(6);

        // Liste d'images Unsplash pertinentes pour l'humanitaire
        $poolImages = [
            'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=1000',
            'https://images.unsplash.com/photo-1509099836639-18ba1795216d?q=80&w=1000',
            'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?q=80&w=1000',
            'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?q=80&w=1000',
            'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?q=80&w=1000',
            'https://images.unsplash.com/photo-1524069290683-0457abfe42c3?q=80&w=1000',
        ];

        // Sélection aléatoire de 2 à 5 images
        $selectedImages = $this->faker->randomElements($poolImages, rand(2, 5));

        $markdownDescription = "# " . $title . "\n\n" .
            "## Introduction\n" .
            $this->faker->paragraphs(2, true) . "\n\n" .
            "> " . $this->faker->sentence(10) . "\n\n" .
            "### Objectifs du projet\n" .
            "* " . $this->faker->sentence(5) . "\n" .
            "* " . $this->faker->sentence(5) . "\n\n" .
            "## Analyse du terrain\n" .
            $this->faker->paragraphs(2, true);

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 1000),
            'description' => $markdownDescription,
            'images' => $selectedImages, // Tableau JSON
            'category_id' => Category::all()->random()->id ?? Category::factory(),
            'project_id' => Project::all()->random()->id ?? null, // Lie l'activité à un projet existant
            'event_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'location' => $this->faker->city() . ', RD Congo',
            'user_id' => User::all()->random()->id ?? User::factory(),
            'is_published' => true,
            'is_featured' => $this->faker->boolean(20),
            'views' => $this->faker->numberBetween(50, 2000),
        ];
    }
}
