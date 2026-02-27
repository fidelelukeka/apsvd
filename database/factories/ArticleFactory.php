<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $title = $this->faker->sentence();
        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 999),
            'content' => $this->faker->paragraphs(5, true),
            'excerpt' => $this->faker->text(150),
            // On stocke un tableau pour le champ JSON images
            'images' => [
                'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=1000',
                'https://images.unsplash.com/photo-1509099836639-18ba1795216d?q=80&w=1000'
            ],
            'user_id' => User::all()->random()->id ?? User::factory(),
            'category_id' => Category::all()->random()->id ?? Category::factory(),
            'is_published' => true,
            'is_featured' => $this->faker->boolean(),
            'likes' => $this->faker->numberBetween(0, 100),
            'dislikes' => $this->faker->numberBetween(0, 100),
            'comments_count' => $this->faker->numberBetween(0, 100),
            'shares' => $this->faker->numberBetween(0, 100),
            'views' => $this->faker->numberBetween(0, 1000),
        ];
    }
}
